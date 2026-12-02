

set -e

PROJECT_DIR="/home/olga/dance_school"
RESTORE_DIR="$PROJECT_DIR/backups/restore_temp"

# Загружаем пароли
if [ -f "$PROJECT_DIR/.env" ]; then
    export $(grep -v '^#' "$PROJECT_DIR/.env" | xargs)
fi

echo "[1/5] Поиск самого свежего бэкапа в S3..."
LATEST_BACKUP=$(rclone lsf timeweb_s3:dance-backup-olga/backups/ | sort -r | head -n 1)

if [ -z "$LATEST_BACKUP" ]; then
    echo "Ошибка: бэкапы в S3 не найдены!"
    exit 1
fi

echo "Найден бэкап: $LATEST_BACKUP"
mkdir -p "$RESTORE_DIR"

echo "[2/5] Скачивание архива из S3..."
rclone copy "timeweb_s3:dance-backup-olga/backups/$LATEST_BACKUP" "$RESTORE_DIR/"

echo "[3/5] Распаковка файлов..."
tar -xzf "$RESTORE_DIR/$LATEST_BACKUP" -C "$RESTORE_DIR"

echo "[4/5] Восстановление базы данных..."
docker exec -i dance_db mariadb -u root -p"${MYSQL_ROOT_PASSWORD}" "${MYSQL_DATABASE}" < "$RESTORE_DIR/dump.sql"

echo "[5/5] Восстановление файлов WordPress..."
cp -r "$RESTORE_DIR/wp_data/"* "$PROJECT_DIR/wp_data/"

echo "Очистка временных файлов..."
rm -rf "$RESTORE_DIR"

echo "Перезапуск веб-сервера..."
docker compose -f "$PROJECT_DIR/docker-compose.yml" restart wordpress nginx

echo " САЙТ УСПЕШНО ВОССТАНОВЛЕН ИЗ S3: $LATEST_BACKUP"
