# 📥 Panduan Instalasi Detail

## Library Management System - Installation Guide

### 📋 System Requirements

#### Minimum Requirements:
- **PHP:** Version 7.4 atau lebih tinggi
- **MySQL:** Version 5.7 atau lebih tinggi
- **Web Server:** Apache 2.4+ atau Nginx 1.18+
- **RAM:** Minimum 512 MB
- **Disk Space:** Minimum 100 MB
- **Browser:** Chrome 90+, Firefox 88+, Safari 14+, Edge 90+

#### Recommended Requirements:
- **PHP:** Version 8.0+
- **MySQL:** Version 8.0+
- **RAM:** 1 GB atau lebih
- **Disk Space:** 500 MB (untuk pertumbuhan data)

---

## 🚀 Metode Instalasi

### Metode 1: Menggunakan XAMPP (Recommended untuk Windows)

#### Step 1: Install XAMPP
1. Download XAMPP dari https://www.apachefriends.org/
2. Install XAMPP di `C:\xampp` (default)
3. Jalankan XAMPP Control Panel
4. Start Apache dan MySQL

#### Step 2: Copy Project
1. Copy folder project ke `C:\xampp\htdocs\`
2. Rename folder menjadi `library-management-system`

#### Step 3: Setup Database
1. Buka browser, akses http://localhost/phpmyadmin
2. Klik "New" untuk membuat database baru
3. Nama database: `library_db`
4. Collation: `utf8mb4_unicode_ci`
5. Klik tab "Import"
6. Pilih file `database/library_db.sql`
7. Klik "Go" untuk import

#### Step 4: Konfigurasi Database
1. Buka file `config/database.php`
2. Pastikan konfigurasi sesuai:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Kosong untuk XAMPP default
define('DB_NAME', 'library_db');
```

#### Step 5: Akses Aplikasi
- Buka browser
- Akses: http://localhost/library-management-system/
- Login dengan:
  - Username: `admin`
  - Password: `admin123`

---

### Metode 2: Menggunakan PHP Built-in Server

#### Step 1: Install PHP dan MySQL
```bash
# Ubuntu/Debian
sudo apt update
sudo apt install php8.1 php8.1-mysql php8.1-mbstring php8.1-xml mysql-server

# Windows (menggunakan Chocolatey)
choco install php mysql
```

#### Step 2: Clone/Download Project
```bash
git clone <repository-url>
cd library-management-system
```

#### Step 3: Setup Database
```bash
# Login ke MySQL
mysql -u root -p

# Buat database
CREATE DATABASE library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;

# Import SQL
mysql -u root -p library_db < database/library_db.sql
```

#### Step 4: Konfigurasi
Edit `config/database.php` sesuai kredensial MySQL Anda.

#### Step 5: Run Server
```bash
php -S localhost:8000
```

Akses: http://localhost:8000/

---

### Metode 3: Menggunakan Docker (Advanced)

#### Step 1: Create docker-compose.yml
```yaml
version: '3.8'
services:
  php-apache:
    image: php:8.1-apache
    ports:
      - "8080:80"
    volumes:
      - .:/var/www/html
    depends_on:
      - mysql
      
  mysql:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: root
      MYSQL_DATABASE: library_db
    ports:
      - "3306:3306"
    volumes:
      - ./database/library_db.sql:/docker-entrypoint-initdb.d/init.sql
```

#### Step 2: Run Docker
```bash
docker-compose up -d
```

#### Step 3: Install PHP Extensions
```bash
docker exec -it <container-id> docker-php-ext-install pdo pdo_mysql mysqli
```

---

## 🔧 Konfigurasi Lanjutan

### 1. Mengubah Session Timeout
Edit `config/session.php`:
```php
define('SESSION_TIMEOUT', 3600); // 1 jam (dalam detik)
```

### 2. Mengaktifkan Error Reporting (Development)
Edit `config/database.php`:
```php
// Tambahkan di bagian atas file
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### 3. Setup Email Notifications (Future)
Edit `config/mail.php` (create file):
```php
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-password');
```

---

## ✅ Verifikasi Instalasi

### Test Checklist:
- [ ] Bisa mengakses halaman login
- [ ] Bisa login dengan akun default
- [ ] Dashboard menampilkan statistik
- [ ] Bisa tambah/edit/hapus data anggota
- [ ] Bisa tambah/edit/hapus data buku
- [ ] Bisa membuat peminjaman baru
- [ ] Bisa melakukan pengembalian buku
- [ ] Export CSV berfungsi
- [ ] DataTables loading dengan benar

---

## 🔐 Keamanan Setelah Instalasi

### 1. Ubah Password Default
```sql
-- Login ke MySQL
mysql -u root -p library_db

-- Update password
UPDATE users 
SET password = '$2y$10$newHashedPasswordHere'
WHERE username = 'admin';
```

Generate password hash:
```php
<?php
echo password_hash('new_password', PASSWORD_DEFAULT);
?>
```

### 2. Disable Error Display (Production)
Edit php.ini atau .htaccess:
```
display_errors = Off
log_errors = On
error_log = /path/to/error.log
```

### 3. Set File Permissions (Linux)
```bash
chmod 755 -R .
chmod 644 config/database.php
```

---

## 🐛 Common Issues & Solutions

### Issue 1: "Access denied for user"
**Cause:** Wrong MySQL credentials  
**Solution:** 
- Check `config/database.php`
- Verify MySQL username/password
- Test connection: `mysql -u root -p`

### Issue 2: "Table 'library_db.users' doesn't exist"
**Cause:** Database not imported  
**Solution:**
- Import `database/library_db.sql` again
- Check database name is `library_db`

### Issue 3: "Fatal error: Call to undefined function password_hash()"
**Cause:** PHP version too old  
**Solution:**
- Update to PHP 7.4 or higher
- Check: `php -v`

### Issue 4: CSS/JS not loading
**Cause:** CDN blocked or wrong path  
**Solution:**
- Check internet connection (for CDN)
- Verify file paths in header.php

### Issue 5: Session not working
**Cause:** Session path not writable  
**Solution:**
```bash
# Linux
sudo chmod 777 /var/lib/php/sessions

# Windows (XAMPP)
Check C:\xampp\tmp folder exists
```

---

## 📞 Support

Jika mengalami masalah saat instalasi:
1. Cek file `README.md` untuk troubleshooting
2. Pastikan semua requirements terpenuhi
3. Cek error log: `php error.log` atau MySQL error log

---

## 🎓 Tutorial Video (Optional)

Link tutorial instalasi step-by-step:
- [Video: XAMPP Installation](#)
- [Video: Database Setup](#)
- [Video: First Login](#)

---

**Instalasi Berhasil? 🎉**  
Selamat! Anda siap menggunakan Library Management System.

Next: Baca [README.md](README.md) untuk panduan penggunaan.



