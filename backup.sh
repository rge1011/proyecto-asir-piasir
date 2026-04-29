#!/bin/bash
# =============================================================
#  backup.sh — Copia de seguridad semanal
#  Proyecto ASIR 2025/2026 · Rubén Gil Escriche · rge1011.com
#  Ejecutar como: sudo bash backup.sh
# =============================================================

# ── Configuración ─────────────────────────────────────────────
BACKUP_DIR="/home/ruben/backups"
PROJECT_DIR="/home/ruben/docker-project"
DB_CONTAINER="mariadb"
DB_USER="root"
DB_PASS="prueba123"
DATABASES=("wp_docker" "prestashop")
RETAIN_DAYS=7
DATE=$(date +%Y-%m-%d_%H-%M)
LOG="$BACKUP_DIR/backup.log"

# ── Colores para log ──────────────────────────────────────────
OK="\e[32m[OK]\e[0m"
ERR="\e[31m[ERROR]\e[0m"
INFO="\e[36m[INFO]\e[0m"

# ── Función de log ────────────────────────────────────────────
log() {
    echo -e "$(date '+%Y-%m-%d %H:%M:%S') $1" | tee -a "$LOG"
}

# ── Crear directorio de backups ───────────────────────────────
mkdir -p "$BACKUP_DIR"
log "$INFO ============================================"
log "$INFO Inicio de backup · $DATE"
log "$INFO ============================================"

# ── 1. Backup de bases de datos ───────────────────────────────
log "$INFO Exportando bases de datos..."

for DB in "${DATABASES[@]}"; do
    FILE="$BACKUP_DIR/db_${DB}_${DATE}.sql.gz"
    docker exec "$DB_CONTAINER" \
        mysqldump -u"$DB_USER" -p"$DB_PASS" "$DB" 2>/dev/null \
        | gzip > "$FILE"

    if [ $? -eq 0 ] && [ -s "$FILE" ]; then
        SIZE=$(du -sh "$FILE" | cut -f1)
        log "$OK Base de datos '$DB' → $(basename $FILE) ($SIZE)"
    else
        log "$ERR Fallo al exportar '$DB'"
        rm -f "$FILE"
    fi
done

# ── 2. Backup de volúmenes Docker ─────────────────────────────
log "$INFO Comprimiendo volúmenes Docker..."

VOLUMES=(
    "docker-project_wordpress_data:/var/lib/docker/volumes/docker-project_wordpress_data/_data"
    "docker-project_prestashop_data:/var/lib/docker/volumes/docker-project_prestashop_data/_data"
    "docker-project_db_data:/var/lib/docker/volumes/docker-project_db_data/_data"
)

for ENTRY in "${VOLUMES[@]}"; do
    NAME="${ENTRY%%:*}"
    PATH_VOL="${ENTRY##*:}"
    FILE="$BACKUP_DIR/vol_${NAME}_${DATE}.tar.gz"

    if [ -d "$PATH_VOL" ]; then
        tar -czf "$FILE" -C "$PATH_VOL" . 2>/dev/null
        if [ $? -eq 0 ] && [ -s "$FILE" ]; then
            SIZE=$(du -sh "$FILE" | cut -f1)
            log "$OK Volumen '$NAME' → $(basename $FILE) ($SIZE)"
        else
            log "$ERR Fallo al comprimir volumen '$NAME'"
            rm -f "$FILE"
        fi
    else
        log "$ERR Directorio no encontrado: $PATH_VOL"
    fi
done

# ── 3. Backup de la web corporativa ──────────────────────────
log "$INFO Comprimiendo web corporativa..."
FILE="$BACKUP_DIR/web_corporativa_${DATE}.tar.gz"
tar -czf "$FILE" -C "$PROJECT_DIR" web/ 2>/dev/null
if [ $? -eq 0 ] && [ -s "$FILE" ]; then
    SIZE=$(du -sh "$FILE" | cut -f1)
    log "$OK Web corporativa → $(basename $FILE) ($SIZE)"
else
    log "$ERR Fallo al comprimir web corporativa"
    rm -f "$FILE"
fi

# ── 4. Rotación: borrar backups con más de $RETAIN_DAYS días ──
log "$INFO Eliminando backups con más de $RETAIN_DAYS días..."
DELETED=$(find "$BACKUP_DIR" -maxdepth 1 -name "*.gz" -mtime +$RETAIN_DAYS -print -delete | wc -l)
log "$OK $DELETED fichero(s) eliminado(s)"

# ── Resumen ───────────────────────────────────────────────────
TOTAL=$(du -sh "$BACKUP_DIR" --exclude="$LOG" 2>/dev/null | cut -f1)
log "$INFO ============================================"
log "$INFO Backup completado · Espacio usado: $TOTAL"
log "$INFO ============================================"
