<?php
// ─────────────────────────────────────────────
//  CONFIGURACIÓN
// ─────────────────────────────────────────────
define('DB_HOST', 'db');
define('DB_USER', 'root');
define('DB_PASS', 'prueba123');

// ─────────────────────────────────────────────
//  FUNCIONES AUXILIARES
// ─────────────────────────────────────────────

// Comprueba host:puerto (nombres Docker internos)
function checkPort(string $host, int $port, int $timeout = 2): bool {
    $sock = @fsockopen($host, $port, $errno, $errstr, $timeout);
    if ($sock) { fclose($sock); return true; }
    return false;
}

// RAM desde /proc/meminfo
function getRamInfo(): array {
    if (!file_exists('/proc/meminfo')) return [];
    $lines = file('/proc/meminfo', FILE_IGNORE_NEW_LINES);
    $mem = [];
    foreach ($lines as $line) {
        if (preg_match('/^(\w+):\s+(\d+)\s+kB/', $line, $m)) {
            $mem[$m[1]] = (int)$m[2];
        }
    }
    $total   = $mem['MemTotal']  ?? 0;
    $free    = $mem['MemFree']   ?? 0;
    $buffers = $mem['Buffers']   ?? 0;
    $cached  = $mem['Cached']    ?? 0;
    $used    = $total - $free - $buffers - $cached;
    return [
        'total' => round($total / 1024),
        'used'  => round($used  / 1024),
        'free'  => round(($free + $buffers + $cached) / 1024),
        'pct'   => $total > 0 ? round($used / $total * 100) : 0,
    ];
}

// Uptime desde /proc/uptime
function getUptime(): string {
    if (!file_exists('/proc/uptime')) return 'N/D';
    $seconds = (int)explode(' ', file_get_contents('/proc/uptime'))[0];
    $days  = floor($seconds / 86400);
    $hours = floor(($seconds % 86400) / 3600);
    $mins  = floor(($seconds % 3600)  / 60);
    if ($days  > 0) return "{$days}d {$hours}h {$mins}m";
    if ($hours > 0) return "{$hours}h {$mins}m";
    return "{$mins}m";
}

// Expiración SSL via fichero
function getSslExpiry(string $domain): array {
    $paths = [
        'rge1011.com'        => '/etc/letsencrypt/live/rge1011.com-0001/fullchain.pem',
        'blog.rge1011.com'   => '/etc/letsencrypt/live/blog.rge1011.com/fullchain.pem',
        'tienda.rge1011.com' => '/etc/letsencrypt/live/tienda.rge1011.com/fullchain.pem',
    ];
    $file = $paths[$domain] ?? '';
    if (!$file || !file_exists($file)) return ['valid' => false, 'expiry' => 'No encontrado', 'days' => 0];
    $cert  = openssl_x509_parse(file_get_contents($file));
    $expTs = $cert['validTo_time_t'];
    $days  = (int)(($expTs - time()) / 86400);
    return [
        'valid'  => $days > 0,
        'expiry' => date('d/m/Y', $expTs),
        'days'   => $days,
    ];
}

// Datos WordPress via mysqli
function getWordPressData(): array {
    $data = ['users' => [], 'posts' => [], 'error' => ''];
    $db = @new mysqli(DB_HOST, DB_USER, DB_PASS, 'wp_docker');
    if ($db->connect_error) { $data['error'] = $db->connect_error; return $data; }
    $db->set_charset('utf8');

    $res = $db->query(
        "SELECT u.user_login,
                (SELECT meta_value FROM wp_usermeta
                 WHERE user_id = u.ID AND meta_key = 'wp_capabilities' LIMIT 1) AS caps
         FROM wp_users u LIMIT 10"
    );
    while ($row = $res->fetch_assoc()) {
        $caps = $row['caps'] ? array_keys(unserialize($row['caps'])) : ['subscriber'];
        $rol  = match(true) {
            in_array('administrator', $caps) => 'Administrador',
            in_array('editor',        $caps) => 'Editor',
            in_array('author',        $caps) => 'Autor',
            default                           => 'Usuario',
        };
        $data['users'][] = ['name' => $row['user_login'], 'rol' => $rol];
    }

    $res = $db->query(
        "SELECT post_title, LEFT(post_content, 60) AS excerpt
         FROM wp_posts
         WHERE post_status = 'publish' AND post_type = 'post'
         ORDER BY post_date DESC LIMIT 5"
    );
    while ($row = $res->fetch_assoc()) { $data['posts'][] = $row; }
    $db->close();
    return $data;
}

// Datos PrestaShop via mysqli
function getPrestaShopData(): array {
    $data = ['customers' => [], 'orders' => [], 'error' => ''];
    $db = @new mysqli(DB_HOST, DB_USER, DB_PASS, 'prestashop');
    if ($db->connect_error) { $data['error'] = $db->connect_error; return $data; }
    $db->set_charset('utf8');

    $res = $db->query(
        "SELECT id_customer, email FROM ps_customer
         WHERE deleted = 0 ORDER BY id_customer DESC LIMIT 5"
    );
    while ($row = $res->fetch_assoc()) { $data['customers'][] = $row; }

    $res = $db->query(
        "SELECT id_order, total_paid FROM ps_orders
         ORDER BY id_order DESC LIMIT 5"
    );
    while ($row = $res->fetch_assoc()) { $data['orders'][] = $row; }
    $db->close();
    return $data;
}

// ─────────────────────────────────────────────
//  RECOGIDA DE DATOS
// ─────────────────────────────────────────────
$domains = ['rge1011.com', 'blog.rge1011.com', 'tienda.rge1011.com'];

$services = [
    ['name' => 'Nginx',      'up' => checkPort('127.0.0.1', 80)],
    ['name' => 'phpweb',     'up' => checkPort('127.0.0.1', 80)],
    ['name' => 'WordPress',  'up' => checkPort('wordpress',  80)],
    ['name' => 'PrestaShop', 'up' => checkPort('prestashop', 80)],
    ['name' => 'MariaDB',    'up' => checkPort('db',       3306)],
];

$portMap = [
    'Nginx' => '443', 'phpweb' => '8090',
    'WordPress' => '8085', 'PrestaShop' => '8086', 'MariaDB' => '3306',
];

$ssl    = [];
foreach ($domains as $d) { $ssl[$d] = getSslExpiry($d); }

$ram    = getRamInfo();
$uptime = getUptime();
$wp     = getWordPressData();
$ps     = getPrestaShopData();
$now    = date('d/m/Y H:i:s');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Monitor del Sistema · rge1011.com</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Syne:wght@700;800&display=swap');
  :root {
    --bg: #040d18; --surface: #071428; --border: #0e2a4a;
    --accent: #00e5c0; --accent2: #1a6fc4; --danger: #ff4d6d;
    --warn: #f4a261; --text: #b8d4ee; --muted: #4a6f8a;
    --mono: 'JetBrains Mono', monospace; --sans: 'Syne', sans-serif;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { background: var(--bg); color: var(--text); font-family: var(--mono); font-size: 13px; line-height: 1.6; padding: 2rem 1rem; min-height: 100vh; }
  body::before { content: ''; position: fixed; inset: 0; z-index: -1; background-image: linear-gradient(rgba(0,229,192,.03) 1px, transparent 1px), linear-gradient(90deg, rgba(0,229,192,.03) 1px, transparent 1px); background-size: 40px 40px; }
  .wrapper { max-width: 860px; margin: 0 auto; }
  header { text-align: center; margin-bottom: 2.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border); }
  header h1 { font-family: var(--sans); font-size: 1.8rem; font-weight: 800; color: #fff; }
  header h1 span { color: var(--accent); }
  .meta { margin-top: .5rem; color: var(--muted); font-size: 11px; letter-spacing: .5px; }
  .grid { display: grid; gap: 1.25rem; }
  .grid-2 { grid-template-columns: 1fr 1fr; }
  @media (max-width: 600px) { .grid-2 { grid-template-columns: 1fr; } }
  .mt { margin-top: 1.25rem; }
  .card { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; overflow: hidden; }
  .card-header { padding: .65rem 1.1rem; background: rgba(26,111,196,.12); border-bottom: 1px solid var(--border); font-family: var(--sans); font-size: .75rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--accent); }
  .card-body { padding: 1rem 1.1rem; }
  table { width: 100%; border-collapse: collapse; }
  th { font-size: 10px; letter-spacing: 1px; text-transform: uppercase; color: var(--muted); padding: .3rem .5rem; border-bottom: 1px solid var(--border); text-align: left; }
  td { padding: .45rem .5rem; border-bottom: 1px solid rgba(14,42,74,.6); font-size: 12px; color: var(--text); }
  tr:last-child td { border-bottom: none; }
  .badge { display: inline-block; padding: .15rem .55rem; border-radius: 4px; font-size: 11px; font-weight: 600; }
  .ok   { background: rgba(0,229,192,.12);  color: var(--accent); border: 1px solid rgba(0,229,192,.25); }
  .err  { background: rgba(255,77,109,.12); color: var(--danger);  border: 1px solid rgba(255,77,109,.25); }
  .warn { background: rgba(244,162,97,.12); color: var(--warn);    border: 1px solid rgba(244,162,97,.25); }
  .dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 7px; vertical-align: middle; }
  .dot-ok  { background: var(--accent); box-shadow: 0 0 6px var(--accent); }
  .dot-err { background: var(--danger); box-shadow: 0 0 6px var(--danger); }
  .ram-bar-bg { background: var(--border); border-radius: 4px; height: 8px; overflow: hidden; margin-top: 6px; }
  .ram-bar-fill { height: 100%; border-radius: 4px; }
  .bar-ok   { background: linear-gradient(90deg, var(--accent2), var(--accent)); }
  .bar-warn { background: linear-gradient(90deg, #e07b39, var(--warn)); }
  .bar-err  { background: linear-gradient(90deg, #c9283e, var(--danger)); }
  .stat-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: .3rem; }
  .stat-val { color: #fff; font-weight: 600; }
  .days-ok { color: var(--accent); } .days-warn { color: var(--warn); } .days-err { color: var(--danger); }
  .db-err { color: var(--danger); font-size: 11px; }
  footer { margin-top: 2rem; text-align: center; color: var(--muted); font-size: 10px; letter-spacing: .5px; padding-top: 1rem; border-top: 1px solid var(--border); }
  footer a { color: var(--accent2); text-decoration: none; }
</style>
</head>
<body>
<div class="wrapper">

  <header>
    <h1>Monitor <span>del Sistema</span></h1>
    <p class="meta">rge1011.com &nbsp;·&nbsp; <?= $now ?> &nbsp;·&nbsp; Uptime: <?= $uptime ?></p>
  </header>

  <div class="grid grid-2">
    <div class="card">
      <div class="card-header">Servicios</div>
      <div class="card-body">
        <table>
          <tr><th>Contenedor</th><th>Puerto</th><th>Estado</th></tr>
          <?php foreach ($services as $svc):
            $cls  = $svc['up'] ? 'dot-ok' : 'dot-err';
            $bcls = $svc['up'] ? 'ok'     : 'err';
            $lbl  = $svc['up'] ? 'Activo' : 'Caído';
          ?>
          <tr>
            <td><span class="dot <?= $cls ?>"></span><?= $svc['name'] ?></td>
            <td style="color:var(--muted)"><?= $portMap[$svc['name']] ?></td>
            <td><span class="badge <?= $bcls ?>"><?= $lbl ?></span></td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header">Recursos del servidor</div>
      <div class="card-body">
        <?php if ($ram): ?>
        <div class="stat-row">
          <span>RAM usada</span>
          <span class="stat-val"><?= $ram['used'] ?> MB / <?= $ram['total'] ?> MB</span>
        </div>
        <?php $barCls = $ram['pct'] < 70 ? 'bar-ok' : ($ram['pct'] < 85 ? 'bar-warn' : 'bar-err'); ?>
        <div class="ram-bar-bg">
          <div class="ram-bar-fill <?= $barCls ?>" style="width:<?= $ram['pct'] ?>%"></div>
        </div>
        <p style="margin-top:.5rem;color:var(--muted);font-size:11px">
          <?= $ram['pct'] ?>% utilizado &nbsp;·&nbsp; <?= $ram['free'] ?> MB libres
        </p>
        <hr style="border:none;border-top:1px solid var(--border);margin:1rem 0">
        <div class="stat-row">
          <span>Uptime</span>
          <span class="stat-val"><?= $uptime ?></span>
        </div>
        <div class="stat-row" style="margin-top:.5rem">
          <span>Load avg (1/5/15 min)</span>
          <?php $load = sys_getloadavg(); ?>
          <span class="stat-val"><?= implode(' / ', array_map(fn($v) => number_format($v,2), $load)) ?></span>
        </div>
        <?php else: ?>
        <p style="color:var(--muted)">No disponible</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="card mt">
    <div class="card-header">Certificados SSL · Let's Encrypt</div>
    <div class="card-body">
      <table>
        <tr><th>Dominio</th><th>Expira</th><th>Días restantes</th><th>Estado</th></tr>
        <?php foreach ($ssl as $domain => $cert):
          $dcls = $cert['days'] > 30 ? 'days-ok'  : ($cert['days'] > 10 ? 'days-warn' : 'days-err');
          $bcls = $cert['days'] > 30 ? 'ok'        : ($cert['days'] > 10 ? 'warn'       : 'err');
          $lbl  = $cert['days'] > 30 ? 'Válido'    : ($cert['days'] > 10 ? 'Renovar'    : 'Urgente');
        ?>
        <tr>
          <td><?= $domain ?></td>
          <td><?= $cert['expiry'] ?></td>
          <td class="<?= $dcls ?>"><?= $cert['valid'] ? $cert['days'].' días' : '–' ?></td>
          <td><span class="badge <?= $bcls ?>"><?= $lbl ?></span></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div class="grid grid-2 mt">
    <div class="card">
      <div class="card-header">WordPress · Usuarios</div>
      <div class="card-body">
        <?php if ($wp['error']): ?>
          <p class="db-err"><?= htmlspecialchars($wp['error']) ?></p>
        <?php elseif ($wp['users']): ?>
          <table>
            <tr><th>Usuario</th><th>Rol</th></tr>
            <?php foreach ($wp['users'] as $u): ?>
            <tr>
              <td><?= htmlspecialchars($u['name']) ?></td>
              <td><span class="badge ok"><?= $u['rol'] ?></span></td>
            </tr>
            <?php endforeach; ?>
          </table>
        <?php else: ?>
          <p style="color:var(--muted)">Sin usuarios</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="card">
      <div class="card-header">PrestaShop · Clientes</div>
      <div class="card-body">
        <?php if ($ps['error']): ?>
          <p class="db-err"><?= htmlspecialchars($ps['error']) ?></p>
        <?php elseif ($ps['customers']): ?>
          <table>
            <tr><th>ID</th><th>Email</th></tr>
            <?php foreach ($ps['customers'] as $c): ?>
            <tr>
              <td style="color:var(--muted)"><?= $c['id_customer'] ?></td>
              <td><?= htmlspecialchars($c['email']) ?></td>
            </tr>
            <?php endforeach; ?>
          </table>
        <?php else: ?>
          <p style="color:var(--muted)">Sin clientes</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="grid grid-2 mt">
    <div class="card">
      <div class="card-header">WordPress · Últimas entradas</div>
      <div class="card-body">
        <?php if ($wp['posts']): ?>
          <table>
            <tr><th>Título</th><th>Extracto</th></tr>
            <?php foreach ($wp['posts'] as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['post_title']) ?></td>
              <td style="color:var(--muted)"><?= htmlspecialchars(strip_tags($p['excerpt'] ?? '')) ?>…</td>
            </tr>
            <?php endforeach; ?>
          </table>
        <?php else: ?>
          <p style="color:var(--muted)">Sin entradas publicadas</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="card">
      <div class="card-header">PrestaShop · Últimos pedidos</div>
      <div class="card-body">
        <?php if ($ps['orders']): ?>
          <table>
            <tr><th>ID Pedido</th><th>Total</th></tr>
            <?php foreach ($ps['orders'] as $o): ?>
            <tr>
              <td style="color:var(--muted)">#<?= $o['id_order'] ?></td>
              <td><?= number_format((float)$o['total_paid'], 2, ',', '.') ?> €</td>
            </tr>
            <?php endforeach; ?>
          </table>
        <?php else: ?>
          <p style="color:var(--muted)">Sin pedidos</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <footer>
    <p>rge1011.com &nbsp;·&nbsp; Infraestructura web segura · Docker + Nginx + MariaDB</p>
    <p style="margin-top:.3rem">
      <a href="https://rge1011.com">Web</a> &nbsp;·&nbsp;
      <a href="https://blog.rge1011.com">Blog</a> &nbsp;·&nbsp;
      <a href="https://tienda.rge1011.com">Tienda</a>
    </p>
  </footer>

</div>
</body>
</html>
