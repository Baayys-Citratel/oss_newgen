# #!/bin/bash

# echo "📦 Memastikan database SQLite tersedia..."

# # Pastikan file database SQLite ada
# if [ ! -f /app/database/database.sqlite ]; then
#   echo "📁 Membuat file database SQLite..."
#   touch /app/database/database.sqlite
# fi

# # Generate APP_KEY jika belum ada
# if [ ! -f /app/.env ] || ! grep -q 'APP_KEY=base64:' /app/.env; then
#   echo "🔑 Generate APP_KEY..."
#   php artisan key:generate
# fi

# echo "⚙️ Caching config & routes..."
# php artisan config:clear
# php artisan config:cache
# php artisan route:cache

# echo "🛠️ Jalankan migrasi..."
# php artisan migrate --force

# exec "$@"
