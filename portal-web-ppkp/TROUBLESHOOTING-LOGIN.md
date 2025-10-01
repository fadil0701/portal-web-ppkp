# Troubleshooting Login Issues - Portal Web PPKP

## Masalah yang Ditemukan

Berdasarkan analisis kode, ada beberapa masalah yang menyebabkan tidak bisa login:

### 1. **Database Belum Dibuat**
- File `database/database.sqlite` tidak ada
- Migrasi belum dijalankan
- Tabel `admins` belum dibuat

### 2. **Environment Configuration**
- File `.env` tidak ada atau tidak dikonfigurasi dengan benar
- APP_KEY belum di-generate

### 3. **Seeder Belum Dijalankan**
- Data admin belum dimasukkan ke database

## Solusi Lengkap

### Langkah 1: Setup Environment
```bash
# Pastikan file .env sudah ada (sudah dibuat otomatis)
# Atau copy dari .env.example
cp .env.example .env
```

### Langkah 2: Install Dependencies (jika belum)
```bash
# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node.js dependencies
npm install
npm run build
```

### Langkah 3: Setup Database
```bash
# Jalankan script setup otomatis
./setup-database.sh

# Atau manual:
touch database/database.sqlite
php artisan key:generate --force
php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force
```

### Langkah 4: Set Permissions
```bash
chmod -R 755 storage bootstrap/cache
chmod 664 database/database.sqlite
chown -R www-data:www-data storage bootstrap/cache database/database.sqlite
```

## Akun Admin Default

Setelah setup selesai, gunakan akun berikut untuk login:

### Super Administrator
- **Email:** `pusdatinppkp@gmail.com`
- **Password:** `PpKp2024!SuperAdmin`
- **Role:** Super Admin (akses penuh)

### Administrator Regular
- **Email:** `it.ppkp2013@gmail.com`
- **Password:** `PpKp2024!Admin`
- **Role:** Admin

### Content Manager
- **Email:** `content@ppkp.jakarta.go.id`
- **Password:** `PpKp2024!Content`
- **Role:** Admin (khusus konten)

### Medical Administrator
- **Email:** `medical@ppkp.jakarta.go.id`
- **Password:** `PpKp2024!Medical`
- **Role:** Admin (khusus medis)

## URL Login Admin
```
http://your-domain.com/admin/login
```

## Troubleshooting Tambahan

### Jika Masih Tidak Bisa Login:

1. **Cek Database Connection:**
```bash
php artisan tinker
>>> \App\Models\Admin::count()
```

2. **Cek Apakah Admin Ada:**
```bash
php artisan tinker
>>> \App\Models\Admin::where('email', 'pusdatinppkp@gmail.com')->first()
```

3. **Reset Password Manual:**
```bash
php artisan tinker
>>> $admin = \App\Models\Admin::where('email', 'pusdatinppkp@gmail.com')->first()
>>> $admin->password = \Hash::make('PpKp2024!SuperAdmin')
>>> $admin->save()
```

4. **Cek Log Errors:**
```bash
tail -f storage/logs/laravel.log
```

### Error Messages Common:

- **"Kredensial tidak valid"** → Password salah atau user tidak ada
- **"Akun admin tidak aktif"** → Set `is_active = true` di database
- **"SQLSTATE[HY000]"** → Database connection error
- **"Class 'App\Models\Admin' not found"** → Autoload issue, jalankan `composer dump-autoload`

## Keamanan

⚠️ **PENTING:** Setelah login pertama kali:

1. **Ganti semua password default**
2. **Nonaktifkan akun yang tidak diperlukan**
3. **Set APP_DEBUG=false di production**
4. **Backup database secara berkala**

## File Konfigurasi Penting

- `config/auth.php` - Konfigurasi authentication
- `app/Http/Controllers/Admin/AuthController.php` - Login logic
- `app/Http/Middleware/AdminMiddleware.php` - Admin middleware
- `database/seeders/AdminSeeder.php` - Data admin default

## Kontak Support

Jika masih ada masalah, hubungi tim IT PPKP dengan informasi:
- Error message lengkap
- Screenshot halaman login
- Log file dari `storage/logs/laravel.log`