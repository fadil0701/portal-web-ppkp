#!/bin/bash

# Quick Fix untuk Login Issues - Portal Web PPKP
echo "=== Quick Fix Login Portal Web PPKP ==="

# Pastikan berada di direktori yang benar
cd /workspace/portal-web-ppkp

# 1. Buat database SQLite
echo "1. Membuat database SQLite..."
touch database/database.sqlite
chmod 664 database/database.sqlite

# 2. Cek apakah .env sudah ada
if [ ! -f .env ]; then
    echo "2. File .env tidak ada, membuat dari .env.example..."
    cp .env.example .env
    
    # Update konfigurasi database di .env
    sed -i 's/DB_CONNECTION=sqlite/DB_CONNECTION=sqlite/' .env
    sed -i 's|# DB_DATABASE=laravel|DB_DATABASE=/workspace/portal-web-ppkp/database/database.sqlite|' .env
else
    echo "2. File .env sudah ada"
fi

# 3. Cek apakah PHP tersedia
if command -v php >/dev/null 2>&1; then
    echo "3. PHP ditemukan, menjalankan setup Laravel..."
    
    # Generate APP_KEY
    php artisan key:generate --force
    
    # Jalankan migrasi
    php artisan migrate --force
    
    # Jalankan seeder admin
    php artisan db:seed --class=AdminSeeder --force
    
    echo "Setup Laravel selesai!"
else
    echo "3. PHP tidak ditemukan!"
    echo ""
    echo "SOLUSI:"
    echo "1. Install PHP terlebih dahulu dengan menjalankan: ./install-requirements.sh"
    echo "2. Atau install manual:"
    echo "   sudo apt update"
    echo "   sudo apt install php8.2 php8.2-cli php8.2-sqlite3 php8.2-mbstring"
    echo "3. Setelah PHP terinstall, jalankan lagi: ./quick-fix-login.sh"
    echo ""
    exit 1
fi

# 4. Set permissions
echo "4. Setting permissions..."
chmod -R 755 storage bootstrap/cache 2>/dev/null || true
chmod 664 database/database.sqlite

echo ""
echo "=== Quick Fix Selesai ==="
echo ""
echo "Akun Admin untuk Login:"
echo "========================"
echo "Super Admin:"
echo "  Email: pusdatinppkp@gmail.com"
echo "  Password: PpKp2024!SuperAdmin"
echo ""
echo "Admin Regular:"
echo "  Email: it.ppkp2013@gmail.com"
echo "  Password: PpKp2024!Admin"
echo ""
echo "URL Login: http://your-domain.com/admin/login"
echo ""
echo "Jika masih tidak bisa login, cek file TROUBLESHOOTING-LOGIN.md"