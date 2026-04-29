<?php $year = date('Y'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RGE1011 · Infraestructura Web Segura</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg-from: #0f0c29;
      --bg-mid:  #1a0533;
      --bg-to:   #0c1445;
      --glass:   rgba(255,255,255,0.06);
      --glass-border: rgba(255,255,255,0.12);
      --glass-hover:  rgba(255,255,255,0.10);
      --text:    #f0eeff;
      --muted:   rgba(240,238,255,0.45);
      --accent1: #a78bfa;
      --accent2: #38bdf8;
      --accent3: #f472b6;
      --glow1:   rgba(167,139,250,0.5);
      --glow2:   rgba(56,189,248,0.4);
      --glow3:   rgba(244,114,182,0.35);
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Outfit', sans-serif;
      background: linear-gradient(135deg, var(--bg-from), var(--bg-mid), var(--bg-to));
      background-attachment: fixed;
      color: var(--text);
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* ── ORBS ── */
    .orb {
      position: fixed;
      border-radius: 50%;
      filter: blur(80px);
      pointer-events: none;
      z-index: 0;
      animation: float 12s ease-in-out infinite;
    }
    .orb-1 { width: 500px; height: 500px; background: var(--glow1); top: -150px; left: -100px; animation-delay: 0s; }
    .orb-2 { width: 400px; height: 400px; background: var(--glow2); bottom: 100px; right: -100px; animation-delay: 4s; }
    .orb-3 { width: 300px; height: 300px; background: var(--glow3); top: 40%; left: 50%; animation-delay: 8s; }

    @keyframes float {
      0%, 100% { transform: translate(0, 0) scale(1); }
      33%       { transform: translate(30px, -20px) scale(1.05); }
      66%       { transform: translate(-20px, 15px) scale(0.97); }
    }

    /* ── NAV ── */
    nav {
      position: fixed;
      top: 1.5rem; left: 50%;
      transform: translateX(-50%);
      z-index: 100;
      width: min(900px, calc(100% - 3rem));
      background: rgba(255,255,255,0.07);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid var(--glass-border);
      border-radius: 999px;
      padding: 0.75rem 1.5rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .nav-logo {
      font-weight: 700;
      font-size: 1rem;
      letter-spacing: 0.05em;
      background: linear-gradient(90deg, var(--accent1), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .nav-links {
      display: flex;
      gap: 0.25rem;
      list-style: none;
    }

    .nav-links a {
      padding: 0.4rem 1rem;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 500;
      color: var(--muted);
      text-decoration: none;
      transition: all 0.2s;
    }

    .nav-links a:hover {
      background: rgba(255,255,255,0.1);
      color: var(--text);
    }

    /* ── HERO ── */
    .hero {
      position: relative;
      z-index: 1;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 10rem 2rem 5rem;
    }

    .hero-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: rgba(167,139,250,0.12);
      border: 1px solid rgba(167,139,250,0.25);
      backdrop-filter: blur(10px);
      border-radius: 999px;
      padding: 0.4rem 1.2rem;
      font-size: 0.75rem;
      font-family: 'JetBrains Mono', monospace;
      color: var(--accent1);
      letter-spacing: 0.05em;
      margin-bottom: 2.5rem;
      animation: fade-down 0.8s ease both;
    }

    .hero-pill::before {
      content: '';
      width: 7px; height: 7px;
      border-radius: 50%;
      background: var(--accent1);
      box-shadow: 0 0 8px var(--accent1);
      animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; box-shadow: 0 0 8px var(--accent1); }
      50%       { opacity: 0.4; box-shadow: none; }
    }

    h1 {
      font-size: clamp(3rem, 9vw, 6.5rem);
      font-weight: 700;
      line-height: 1.05;
      letter-spacing: -0.025em;
      margin-bottom: 1.5rem;
      animation: fade-down 0.8s 0.1s ease both;
    }

    h1 .shimmer {
      background: linear-gradient(90deg, var(--accent1), var(--accent2), var(--accent3), var(--accent1));
      background-size: 300%;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: shimmer 5s linear infinite;
    }

    @keyframes shimmer {
      from { background-position: 0%; }
      to   { background-position: 300%; }
    }

    .hero-sub {
      max-width: 520px;
      font-size: 1rem;
      font-weight: 300;
      line-height: 1.85;
      color: var(--muted);
      margin-bottom: 3rem;
      animation: fade-down 0.8s 0.2s ease both;
    }

    .hero-btns {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      justify-content: center;
      animation: fade-down 0.8s 0.3s ease both;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.8rem 2rem;
      border-radius: 999px;
      font-family: 'Outfit', sans-serif;
      font-size: 0.88rem;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.25s;
      letter-spacing: 0.01em;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--accent1), var(--accent2));
      color: #fff;
      box-shadow: 0 0 30px rgba(167,139,250,0.4), inset 0 1px 0 rgba(255,255,255,0.2);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 0 50px rgba(167,139,250,0.6), inset 0 1px 0 rgba(255,255,255,0.2);
    }

    .btn-glass {
      background: var(--glass);
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(12px);
      color: var(--text);
    }

    .btn-glass:hover {
      background: var(--glass-hover);
      transform: translateY(-2px);
    }

    /* ── STATS BAR ── */
    .stats-bar {
      position: relative;
      z-index: 1;
      max-width: 900px;
      margin: 0 auto;
      padding: 0 2rem 5rem;
      animation: fade-down 0.8s 0.4s ease both;
    }

    .stats-inner {
      background: var(--glass);
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 1.5rem 2rem;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 1px;
    }

    .stat {
      text-align: center;
      padding: 0.75rem 1rem;
      position: relative;
    }

    .stat:not(:last-child)::after {
      content: '';
      position: absolute;
      right: 0; top: 20%; bottom: 20%;
      width: 1px;
      background: var(--glass-border);
    }

    .stat-val {
      font-size: 1.6rem;
      font-weight: 700;
      background: linear-gradient(135deg, var(--accent1), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      line-height: 1;
      margin-bottom: 0.3rem;
    }

    .stat-label {
      font-size: 0.72rem;
      color: var(--muted);
      font-weight: 400;
      letter-spacing: 0.05em;
    }

    /* ── SECTION ── */
    .section {
      position: relative;
      z-index: 1;
      max-width: 1000px;
      margin: 0 auto;
      padding: 5rem 2rem;
    }

    .sec-label {
      font-family: 'JetBrains Mono', monospace;
      font-size: 0.7rem;
      letter-spacing: 0.15em;
      color: var(--accent1);
      text-transform: uppercase;
      margin-bottom: 0.75rem;
    }

    h2 {
      font-size: clamp(1.8rem, 4vw, 2.8rem);
      font-weight: 700;
      letter-spacing: -0.02em;
      margin-bottom: 1rem;
    }

    .sec-sub {
      color: var(--muted);
      font-size: 0.95rem;
      font-weight: 300;
      line-height: 1.8;
      max-width: 520px;
      margin-bottom: 3rem;
    }

    /* ── ARCH GRID ── */
    .arch-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1rem;
    }

    .arch-card {
      background: var(--glass);
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(16px);
      border-radius: 20px;
      padding: 2rem;
      transition: all 0.3s;
      position: relative;
      overflow: hidden;
    }

    .arch-card::before {
      content: '';
      position: absolute;
      inset: 0;
      border-radius: 20px;
      background: linear-gradient(135deg, rgba(167,139,250,0.06), transparent);
      opacity: 0;
      transition: opacity 0.3s;
    }

    .arch-card:hover { transform: translateY(-4px); background: var(--glass-hover); }
    .arch-card:hover::before { opacity: 1; }

    .arch-icon {
      width: 44px; height: 44px;
      border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.3rem;
      margin-bottom: 1.2rem;
      backdrop-filter: blur(10px);
    }

    .arch-card h3 {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 0.6rem;
    }

    .arch-card p {
      font-size: 0.82rem;
      color: var(--muted);
      line-height: 1.75;
      font-weight: 300;
    }

    /* ── STACK ── */
    .stack {
      background: var(--glass);
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(16px);
      border-radius: 20px;
      overflow: hidden;
      margin-top: 2rem;
    }

    .stack-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1rem 1.75rem;
      border-bottom: 1px solid rgba(255,255,255,0.05);
      transition: background 0.2s;
      gap: 1rem;
    }

    .stack-row:last-child { border-bottom: none; }
    .stack-row:hover { background: rgba(255,255,255,0.04); }

    .stack-row .lbl {
      font-family: 'JetBrains Mono', monospace;
      font-size: 0.7rem;
      color: var(--muted);
      letter-spacing: 0.08em;
      width: 160px;
      flex-shrink: 0;
    }

    .stack-row .val {
      font-size: 0.82rem;
      font-weight: 500;
      flex: 1;
    }

    .pill {
      font-family: 'JetBrains Mono', monospace;
      font-size: 0.62rem;
      padding: 0.25rem 0.7rem;
      border-radius: 999px;
      letter-spacing: 0.05em;
      white-space: nowrap;
    }

    .pill-purple { background: rgba(167,139,250,0.15); color: var(--accent1); border: 1px solid rgba(167,139,250,0.25); }
    .pill-blue   { background: rgba(56,189,248,0.12);  color: var(--accent2); border: 1px solid rgba(56,189,248,0.2); }
    .pill-pink   { background: rgba(244,114,182,0.12); color: var(--accent3); border: 1px solid rgba(244,114,182,0.2); }

    /* ── SERVICIOS ── */
    .services-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1.5rem;
    }

    .service-card {
      background: var(--glass);
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(20px);
      border-radius: 24px;
      padding: 2.5rem;
      text-decoration: none;
      color: inherit;
      display: flex;
      flex-direction: column;
      gap: 1rem;
      position: relative;
      overflow: hidden;
      transition: all 0.3s;
    }

    .service-card::after {
      content: '';
      position: absolute;
      inset: 0;
      border-radius: 24px;
      opacity: 0;
      transition: opacity 0.3s;
    }

    .service-card.blog::after   { background: radial-gradient(circle at top left, rgba(167,139,250,0.15), transparent 60%); }
    .service-card.tienda::after { background: radial-gradient(circle at top left, rgba(56,189,248,0.12), transparent 60%); }

    .service-card:hover {
      transform: translateY(-6px);
      border-color: rgba(255,255,255,0.2);
      box-shadow: 0 30px 60px rgba(0,0,0,0.3);
    }

    .service-card:hover::after { opacity: 1; }

    .service-tag {
      position: absolute;
      top: 1.5rem; right: 1.5rem;
      font-family: 'JetBrains Mono', monospace;
      font-size: 0.65rem;
    }

    .svc-icon {
      font-size: 2.5rem;
      line-height: 1;
      position: relative;
      z-index: 1;
    }

    .service-card h3 {
      font-size: 1.4rem;
      font-weight: 700;
      position: relative;
      z-index: 1;
    }

    .service-card p {
      font-size: 0.82rem;
      color: var(--muted);
      line-height: 1.75;
      font-weight: 300;
      flex: 1;
      position: relative;
      z-index: 1;
    }

    .service-link {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      font-size: 0.8rem;
      font-weight: 600;
      position: relative;
      z-index: 1;
      transition: gap 0.2s;
    }

    .service-card.blog   .service-link { color: var(--accent1); }
    .service-card.tienda .service-link { color: var(--accent2); }
    .service-card:hover  .service-link { gap: 0.7rem; }

    /* ── TECNOLOGÍAS ── */
    .tech-wrap {
      display: flex;
      flex-wrap: wrap;
      gap: 0.6rem;
    }

    .tech-chip {
      background: var(--glass);
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(10px);
      border-radius: 999px;
      padding: 0.45rem 1rem;
      font-size: 0.78rem;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 0.4rem;
      transition: all 0.2s;
      cursor: default;
    }

    .tech-chip:hover {
      background: rgba(167,139,250,0.12);
      border-color: rgba(167,139,250,0.3);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .tech-dot {
      width: 6px; height: 6px;
      border-radius: 50%;
    }

    /* ── FOOTER ── */
    footer {
      position: relative;
      z-index: 1;
      text-align: center;
      padding: 3rem 2rem;
      border-top: 1px solid var(--glass-border);
    }

    .footer-logo {
      font-size: 1.5rem;
      font-weight: 700;
      background: linear-gradient(90deg, var(--accent1), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 0.75rem;
    }

    footer p {
      font-size: 0.78rem;
      color: var(--muted);
      font-weight: 300;
      line-height: 2;
    }

    /* ── ANIMATIONS ── */
    @keyframes fade-down {
      from { opacity: 0; transform: translateY(-16px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }

    .reveal.visible { opacity: 1; transform: translateY(0); }

    /* ── RESPONSIVE ── */
    @media (max-width: 640px) {
      .nav-links       { display: none; }
      .arch-grid       { grid-template-columns: 1fr; }
      .services-grid   { grid-template-columns: 1fr; }
      .stats-inner     { grid-template-columns: repeat(2,1fr); }
      .stat:nth-child(2)::after { display: none; }
    }
  </style>
</head>
<body>

  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>

  <!-- NAV -->
  <nav>
    <div class="nav-logo">rge1011.com</div>
    <ul class="nav-links">
      <li><a href="#arquitectura">Arquitectura</a></li>
      <li><a href="#servicios">Servicios</a></li>
      <li><a href="#tecnologias">Tecnologías</a></li>
    </ul>
  </nav>

  <!-- HERO -->
  <div class="hero">
    <div class="hero-pill">PIASIR 2025/2026 · 2º ASIR · En producción</div>
    <h1>
      Infraestructura<br>
      <span class="shimmer">web segura</span>
    </h1>
    <p class="hero-sub">
      Servidor VPS real con Nginx como reverse proxy, contenedores Docker aislados,
      certificados SSL automáticos y seguridad en profundidad con ModSecurity, Fail2ban y UFW.
    </p>
    <div class="hero-btns">
      <a href="https://blog.rge1011.com" class="btn btn-primary" target="_blank">✍️ Blog WordPress</a>
      <a href="https://tienda.rge1011.com" class="btn btn-primary" target="_blank">🛒 Tienda PrestaShop</a>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats-bar">
    <div class="stats-inner">
      <div class="stat">
        <div class="stat-val">3</div>
        <div class="stat-label">Servicios web</div>
      </div>
      <div class="stat">
        <div class="stat-val">4</div>
        <div class="stat-label">Contenedores Docker</div>
      </div>
      <div class="stat">
        <div class="stat-val">3</div>
        <div class="stat-label">Certificados SSL</div>
      </div>
      <div class="stat">
        <div class="stat-val">3</div>
        <div class="stat-label">Capas de seguridad</div>
      </div>
    </div>
  </div>

  <!-- ARQUITECTURA -->
  <div class="section" id="arquitectura">
    <p class="sec-label reveal">// arquitectura</p>
    <h2 class="reveal">Cómo funciona el sistema</h2>
    <p class="sec-sub reveal">Todo el tráfico externo pasa por Nginx, que termina el cifrado SSL/TLS y redirige cada petición al servicio correspondiente según el subdominio.</p>
    <div class="arch-grid reveal">
      <div class="arch-card">
        <div class="arch-icon" style="background:rgba(167,139,250,0.15);">🛡️</div>
        <h3>Reverse Proxy</h3>
        <p>Nginx recibe todo el tráfico HTTPS en el puerto 443. Ningún servicio interno queda expuesto directamente a Internet.</p>
      </div>
      <div class="arch-card">
        <div class="arch-icon" style="background:rgba(56,189,248,0.12);">📦</div>
        <h3>Contenedores Docker</h3>
        <p>WordPress, PrestaShop, web corporativa y MariaDB corren en contenedores aislados comunicados por red interna webnet.</p>
      </div>
      <div class="arch-card">
        <div class="arch-icon" style="background:rgba(244,114,182,0.12);">🔒</div>
        <h3>SSL Automático</h3>
        <p>Certificados ECDSA de Let's Encrypt gestionados con Certbot. Renovación automática para los tres dominios del sistema.</p>
      </div>
      <div class="arch-card">
        <div class="arch-icon" style="background:rgba(167,139,250,0.15);">🔥</div>
        <h3>Seguridad en capas</h3>
        <p>UFW filtra por puerto, Fail2ban bloquea IPs atacantes y ModSecurity con OWASP CRS inspecciona cada petición HTTP.</p>
      </div>
    </div>

    <div class="stack reveal">
      <div class="stack-row">
        <span class="lbl">Internet</span>
        <span class="val">HTTPS :443 · HTTP :80 → 301</span>
        <span class="pill pill-pink">Entrada</span>
      </div>
      <div class="stack-row">
        <span class="lbl">Host</span>
        <span class="val">Nginx · ModSecurity · UFW · Fail2ban</span>
        <span class="pill pill-purple">Host</span>
      </div>
      <div class="stack-row">
        <span class="lbl">rge1011.com</span>
        <span class="val">phpweb · Apache · :8090</span>
        <span class="pill pill-blue">Docker</span>
      </div>
      <div class="stack-row">
        <span class="lbl">blog.rge1011.com</span>
        <span class="val">WordPress · PHP 8.2 · :8085</span>
        <span class="pill pill-blue">Docker</span>
      </div>
      <div class="stack-row">
        <span class="lbl">tienda.rge1011.com</span>
        <span class="val">PrestaShop · PHP · :8086</span>
        <span class="pill pill-blue">Docker</span>
      </div>
      <div class="stack-row">
        <span class="lbl">Base de datos</span>
        <span class="val">MariaDB 10.6 · sin puerto externo</span>
        <span class="pill pill-purple">Interno</span>
      </div>
    </div>
  </div>

  <!-- SERVICIOS -->
  <div class="section" id="servicios">
    <p class="sec-label reveal">// servicios</p>
    <h2 class="reveal">Servicios disponibles</h2>
    <p class="sec-sub reveal">Tres servicios independientes bajo subdominios propios, cada uno aislado en su contenedor con certificado SSL válido.</p>
    <div class="services-grid">
      <a href="https://blog.rge1011.com" class="service-card blog reveal" target="_blank" rel="noopener">
        <span class="service-tag pill pill-purple">WordPress</span>
        <div class="svc-icon">✍️</div>
        <h3>Blog técnico</h3>
        <p>WordPress con PHP 8.2 y Apache en contenedor Docker. Base de datos MariaDB dedicada y volumen persistente.</p>
        <span class="service-link">blog.rge1011.com →</span>
      </a>
      <a href="https://tienda.rge1011.com" class="service-card tienda reveal" target="_blank" rel="noopener">
        <span class="service-tag pill pill-blue">PrestaShop</span>
        <div class="svc-icon">🛒</div>
        <h3>Tienda online</h3>
        <p>E-commerce con catálogo de productos gestionable. Panel de administración bajo ruta aleatoria por seguridad.</p>
        <span class="service-link">tienda.rge1011.com →</span>
      </a>
    </div>
  </div>

  <!-- TECNOLOGÍAS -->
  <div class="section" id="tecnologias">
    <p class="sec-label reveal">// tecnologías</p>
    <h2 class="reveal">Stack tecnológico</h2>
    <p class="sec-sub reveal">Desplegado en producción real sobre VPS IONOS · Ubuntu Server 22.04 LTS · 1 vCPU · 2 GB RAM.</p>
    <div class="tech-wrap reveal">
      <?php
      $techs = [
        ['Nginx',             '#22c55e'],
        ['Docker',            '#0db7ed'],
        ['Docker Compose',    '#6366f1'],
        ['WordPress',         '#21759b'],
        ['PrestaShop',        '#df0067'],
        ['MariaDB 10.6',      '#c0765a'],
        ['PHP 8.2',           '#7b7fb5'],
        ['Apache 2.4',        '#d22128'],
        ["Let's Encrypt",     '#00acee'],
        ['Certbot',           '#00d4aa'],
        ['ModSecurity',       '#e74c3c'],
        ['OWASP CRS',         '#f97316'],
        ['Fail2ban',          '#facc15'],
        ['UFW',               '#38bdf8'],
        ['Ubuntu 22.04 LTS',  '#e95420'],
        ['SSH · clave pública','#a78bfa'],
      ];
      foreach ($techs as [$name, $color]) {
        echo '<span class="tech-chip"><span class="tech-dot" style="background:' . $color . '"></span>' . htmlspecialchars($name) . '</span>';
      }
      ?>
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    <div class="footer-logo">rge1011.com</div>
    <p>Rubén Gil Escriche · 2º ASIR · thePower FP Oficial</p>
    <p>Proyecto Intermodular PIASIR 2025/2026 · <?php echo $year; ?></p>
  </footer>

  <script>
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry, i) => {
        if (entry.isIntersecting) {
          setTimeout(() => entry.target.classList.add('visible'), i * 100);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  </script>

</body>
</html>
