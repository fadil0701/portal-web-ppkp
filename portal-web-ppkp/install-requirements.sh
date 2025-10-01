#!/bin/bash

# Install Requirements untuk Portal Web PPKP
echo "=== Install Requirements Portal Web PPKP ==="

# Update system
echo "1. Update system packages..."
sudo apt update

# Install PHP dan extensions yang diperlukan
echo "2. Install PHP dan extensions..."
sudo apt install -y php8.2 php8.2-cli php8.2-fpm php8.2-mysql php8.2-sqlite3 php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip php8.2-gd php8.2-intl php8.2-bcmath

# Install Composer
echo "3. Install Composer..."
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer

# Install Node.js dan npm
echo "4. Install Node.js dan npm..."
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install -y nodejs

# Install Nginx (jika belum ada)
echo "5. Install Nginx..."
sudo apt install -y nginx

# Install SQLite
echo "6. Install SQLite..."
sudo apt install -y sqlite3

echo ""
echo "=== Installation Selesai ==="
echo ""
echo "Verifikasi instalasi:"
php --version
composer --version
node --version
npm --version
nginx -v
sqlite3 --version

echo ""
echo "Selanjutnya jalankan:"
echo "1. composer install --optimize-autoloader --no-dev"
echo "2. npm install && npm run build"
echo "3. ./setup-database.sh"