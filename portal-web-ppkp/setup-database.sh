#!/bin/bash

# Setup Database untuk Portal Web PPKP
echo "=== Setup Database Portal Web PPKP ==="

# Pastikan berada di direktori yang benar
cd /workspace/portal-web-ppkp

# Buat database SQLite jika belum ada
echo "1. Membuat database SQLite..."
touch database/database.sqlite
chmod 664 database/database.sqlite

# Generate APP_KEY jika belum ada
echo "2. Generate Application Key..."
if command -v php >/dev/null 2>&1; then
    php artisan key:generate --force
else
    echo "PHP tidak ditemukan. Silakan install PHP terlebih dahulu."
    exit 1
fi

# Jalankan migrasi
echo "3. Menjalankan migrasi database..."
php artisan migrate --force

# Jalankan seeder untuk admin
echo "4. Menjalankan seeder admin..."
php artisan db:seed --class=AdminSeeder --force

# Jalankan semua seeder jika diperlukan
echo "5. Menjalankan semua seeder..."
php artisan db:seed --force

# Set permission yang benar
echo "6. Setting permissions..."
chmod -R 755 storage bootstrap/cache
chmod -R 664 database/database.sqlite

echo ""
echo "=== Setup Database Selesai ==="
echo ""
echo "Akun Admin yang tersedia:"
echo "1. Super Admin:"
echo "   Email: pusdatinppkp@gmail.com"
echo "   Password: PpKp2024!SuperAdmin"
echo ""
echo "2. Admin Regular:"
echo "   Email: it.ppkp2013@gmail.com"
echo "   Password: PpKp2024!Admin"
echo ""
echo "3. Content Manager:"
echo "   Email: content@ppkp.jakarta.go.id"
echo "   Password: PpKp2024!Content"
echo ""
echo "4. Medical Admin:"
echo "   Email: medical@ppkp.jakarta.go.id"
echo "   Password: PpKp2024!Medical"
echo ""
echo "PENTING: Ganti password default setelah login pertama!"
echo ""
echo "URL Admin: http://your-domain.com/admin/login"