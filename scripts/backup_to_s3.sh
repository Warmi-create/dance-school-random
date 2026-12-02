

set -e

PROJECT_DIR="/home/olga/dance_school"
BACKUP_DIR="$PROJECT_DIR/backups"
TIMESTAMP=$(date +"%Y-%m-%d_%H-%M-%S")
BACKUP_NAME="pulse_backup_${TIMESTAMP}"
ARCHIVE_PATH="${BACKUP_DIR}/${BACKUP_NAME}.tar.gz"

# 1. Загружаем переменные окружения (.env)
if [ -f "$PROJECT_DIR/.env" ]; then
    export $(grep -v '^#' "$PROJECT_DIR/.env" | xargs)
fi

echo "[$(date)] Шаг 1: Создание дампа базы данных MariaDB..."
docker exec dance_db mariadb-dump -u root -p"${MYSQL_ROOT_PASSWORD}" "${MYSQL_DATABASE}" > "${BACKUP_DIR}/dump.sql"

echo "[$(date)] Шаг 2: Упаковка файлов сайта и базы данных в архив..."
tar -czf "${ARCHIVE_PATH}" -C "$PROJECT_DIR" wp_data -C "${BACKUP_DIR}" dump.sql

# Удаляем сырой sql файл, так как он уже внутри архива
rm -f "${BACKUP_DIR}/dump.sql"

echo "[$(date)] Шаг 3: Отправка архива в облачное хранилище S3..."
rclone copy "${ARCHIVE_PATH}" timeweb_s3:dance-backup-olga/backups/

echo "[$(date)] Шаг 4: Очистка старых локальных архивов (храним локально 3 последних дня)..."
find "${BACKUP_DIR}" -name "pulse_backup_*.tar.gz" -type f -mtime +3 -delete

echo "[$(date)] УСПЕХ: Бэкап ${BACKUP_NAME}.tar.gz успешно создан и отправлен в S3!"
