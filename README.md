# 📚 Library Management System

Sistem Manajemen Perpustakaan berbasis web yang lengkap dengan fitur CRUD, statistik, dan laporan. Dibangun menggunakan PHP, MySQL, Bootstrap 5, dan Chart.js.

![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple)
![License](https://img.shields.io/badge/License-MIT-green)

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
- [Struktur Database](#-struktur-database)
- [Instalasi](#-instalasi)
- [Cara Penggunaan](#-cara-penggunaan)
- [Screenshot](#-screenshot)
- [Fitur Database](#-fitur-database)
- [Struktur Folder](#-struktur-folder)
- [Akun Default](#-akun-default)
- [Troubleshooting](#-troubleshooting)

## ✨ Fitur Utama

### 1. **Dashboard Interaktif**
   - Statistik real-time (total buku, anggota aktif, peminjaman, denda)
   - Grafik visualisasi data menggunakan Chart.js
   - Daftar peminjaman terbaru
   - Buku paling populer

### 2. **Manajemen Anggota (Members)**
   - ✅ CRUD lengkap (Create, Read, Update, Delete)
   - 🔍 Pencarian dan filter berdasarkan status
   - 👁️ Detail profil anggota dengan riwayat peminjaman
   - 📊 Statistik peminjaman per anggota

### 3. **Manajemen Buku (Books)**
   - ✅ CRUD lengkap dengan kategori
   - 📖 Tracking ketersediaan buku
   - 🔍 Pencarian berdasarkan ISBN, judul, penulis, penerbit
   - 🏷️ Filter berdasarkan kategori
   - 📊 Riwayat peminjaman per buku

### 4. **Manajemen Kategori (Categories)**
   - ✅ CRUD lengkap
   - 📊 Jumlah buku per kategori
   - 🎨 Tampilan grid yang menarik

### 5. **Manajemen Peminjaman (Loans)**
   - ✅ Peminjaman buku dengan validasi
   - ✅ Pengembalian buku dengan perhitungan denda otomatis
   - 🔍 Pencarian dan filter berdasarkan status
   - ⚠️ Tracking buku yang terlambat (overdue)
   - 💰 Perhitungan denda otomatis (Rp 5.000/hari)

### 6. **Fitur Tambahan**
   - 📊 **Export ke CSV** untuk semua data
   - 🔐 **Sistem Login & Session Management**
   - 📱 **Responsive Design** (mobile-friendly)
   - 🔄 **DataTables** dengan sorting dan pagination
   - ✅ **Validasi Form** (client & server side)
   - 🎨 **UI/UX Modern** dengan Bootstrap 5
   - 📈 **Complex JOIN Queries** untuk relasi data

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP 7.4+ (Native, tanpa framework)
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **CSS Framework:** Bootstrap 5.3
- **Icons:** Bootstrap Icons 1.11
- **Charts:** Chart.js 4.4
- **Tables:** DataTables 1.13
- **Database Connection:** PDO (PHP Data Objects)

## 🗄️ Struktur Database

### ERD (Entity Relationship Diagram)

```
┌─────────────┐       ┌──────────────┐       ┌─────────────┐
│   USERS     │       │    LOANS     │       │   MEMBERS   │
├─────────────┤       ├──────────────┤       ├─────────────┤
│ user_id (PK)│───┐   │ loan_id (PK) │   ┌───│ member_id(PK)│
│ username    │   │   │ member_id(FK)│───┘   │ member_code │
│ password    │   └───│ user_id (FK) │       │ full_name   │
│ full_name   │       │ book_id (FK) │───┐   │ email       │
│ email       │       │ loan_date    │   │   │ phone       │
│ role        │       │ due_date     │   │   │ status      │
└─────────────┘       │ return_date  │   │   └─────────────┘
                      │ status       │   │
                      │ fine_amount  │   │
                      └──────────────┘   │
                                         │
                      ┌──────────────┐   │
                      │    BOOKS     │◄──┘
                      ├──────────────┤
                      │ book_id (PK) │
                      │ isbn         │
                      │ title        │
                      │ author       │
                      │ category_id  │───┐
                      │ quantity     │   │
                      │ available_qty│   │
                      └──────────────┘   │
                                         │
                      ┌──────────────┐   │
                      │ CATEGORIES   │◄──┘
                      ├──────────────┤
                      │category_id(PK)│
                      │category_name │
                      │description   │
                      └──────────────┘
```

### 5 Tabel Utama:

1. **users** - Menyimpan data admin/staff sistem
2. **members** - Menyimpan data anggota perpustakaan
3. **books** - Menyimpan data buku
4. **categories** - Menyimpan kategori buku
5. **loans** - Menyimpan data peminjaman (dengan relasi ke members, books, dan users)

## 📥 Instalasi

### Prasyarat:
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web Server (Apache/Nginx) atau XAMPP/WAMP
- Browser modern (Chrome, Firefox, Edge)

### Langkah Instalasi:

#### 1. Clone atau Download Project
```bash
git clone <repository-url>
cd library-management-system
```

#### 2. Setup Database

**a. Buat Database:**
```sql
CREATE DATABASE library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**b. Import SQL File:**
```bash
mysql -u root -p library_db < database/library_db.sql
```

Atau melalui phpMyAdmin:
- Buka phpMyAdmin
- Buat database baru: `library_db`
- Import file: `database/library_db.sql`

#### 3. Konfigurasi Database

Edit file `config/database.php` sesuai dengan konfigurasi MySQL Anda:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Sesuaikan dengan user MySQL Anda
define('DB_PASS', '');              // Sesuaikan dengan password MySQL Anda
define('DB_NAME', 'library_db');
```

#### 4. Setup Web Server

**Untuk XAMPP/WAMP:**
- Copy folder project ke `htdocs` (XAMPP) atau `www` (WAMP)
- Akses melalui browser: `http://localhost/library-management-system/`

**Untuk PHP Built-in Server:**
```bash
cd library-management-system
php -S localhost:8000
```
Akses: `http://localhost:8000/`

#### 5. Login ke Sistem

Gunakan salah satu akun default (lihat [Akun Default](#-akun-default))

## 📖 Cara Penggunaan

### Login
1. Buka browser dan akses aplikasi
2. Login dengan akun default (admin/staff1)
3. Password default: `admin123`

### Dashboard
- Melihat statistik keseluruhan sistem
- Memantau peminjaman aktif dan overdue
- Melihat grafik distribusi buku per kategori
- Melihat buku paling populer

### Manajemen Anggota
1. **Tambah Anggota:** Klik tombol "Add New Member"
2. **Edit Anggota:** Klik icon pensil pada daftar anggota
3. **Lihat Detail:** Klik icon mata untuk melihat profil dan riwayat
4. **Hapus Anggota:** Klik icon trash (hanya jika tidak ada peminjaman aktif)
5. **Pencarian:** Gunakan kotak pencarian untuk filter data

### Manajemen Buku
1. **Tambah Buku:** Klik "Add New Book", isi form
2. **Edit Buku:** Update informasi buku, stok, dan lokasi
3. **Lihat Detail:** Melihat informasi lengkap dan riwayat peminjaman
4. **Filter:** Berdasarkan kategori atau pencarian

### Manajemen Peminjaman
1. **Buat Peminjaman Baru:**
   - Klik "New Loan"
   - Pilih anggota (harus status aktif)
   - Pilih buku (harus tersedia)
   - Sistem otomatis set due date 14 hari

2. **Pengembalian Buku:**
   - Klik tombol "Return" pada peminjaman aktif
   - Sistem otomatis hitung denda jika terlambat (Rp 5.000/hari)

3. **Tracking Overdue:**
   - Filter status "Overdue" untuk melihat peminjaman terlambat
   - Sistem otomatis update status berdasarkan due date

### Export Data
- Klik tombol "Export CSV" pada setiap halaman
- File CSV akan otomatis ter-download

## 📸 Screenshot

### Dashboard
![Dashboard](docs/screenshots/dashboard.png)
*Dashboard dengan statistik real-time dan grafik*

### Members Management
![Members](docs/screenshots/members.png)
*Manajemen anggota dengan fitur CRUD lengkap*

### Books Management
![Books](docs/screenshots/books.png)
*Katalog buku dengan pencarian dan filter*

### Loans Management
![Loans](docs/screenshots/loans.png)
*Manajemen peminjaman dengan tracking status*

## 🔍 Fitur Database

### 1. JOIN Queries (Minimal 5)

```sql
-- 1. Loans dengan detail Member, Book, Category, dan User
SELECT l.*, m.full_name, b.title, c.category_name, u.full_name as processed_by
FROM loans l
INNER JOIN members m ON l.member_id = m.member_id
INNER JOIN books b ON l.book_id = b.book_id
INNER JOIN categories c ON b.category_id = c.category_id
INNER JOIN users u ON l.user_id = u.user_id;

-- 2. Books dengan Category
SELECT b.*, c.category_name 
FROM books b 
INNER JOIN categories c ON b.category_id = c.category_id;

-- 3. Member dengan statistik peminjaman
SELECT m.*, COUNT(l.loan_id) as total_loans
FROM members m
LEFT JOIN loans l ON m.member_id = l.member_id
GROUP BY m.member_id;

-- 4. Books dengan jumlah peminjaman
SELECT b.*, COUNT(l.loan_id) as times_borrowed
FROM books b
LEFT JOIN loans l ON b.book_id = l.book_id
GROUP BY b.book_id;

-- 5. Categories dengan jumlah buku
SELECT c.*, COUNT(b.book_id) as book_count
FROM categories c
LEFT JOIN books b ON c.category_id = b.category_id
GROUP BY c.category_id;
```

### 2. Aggregate Functions (COUNT, SUM, AVG)

```sql
-- Total statistik dashboard
SELECT 
    (SELECT COUNT(*) FROM books) as total_books,
    (SELECT COUNT(*) FROM members WHERE status='active') as active_members,
    (SELECT COUNT(*) FROM loans WHERE status='borrowed') as borrowed_books,
    (SELECT SUM(fine_amount) FROM loans WHERE status='returned') as total_fines;

-- Statistik per anggota
SELECT 
    m.full_name,
    COUNT(l.loan_id) as total_loans,
    SUM(CASE WHEN l.status='overdue' THEN 1 ELSE 0 END) as overdue_count,
    SUM(l.fine_amount) as total_fines
FROM members m
LEFT JOIN loans l ON m.member_id = l.member_id
GROUP BY m.member_id;
```

### 3. Views untuk Reporting

```sql
-- View: Books with Category
CREATE VIEW v_books_with_category AS
SELECT b.*, c.category_name FROM books b
INNER JOIN categories c ON b.category_id = c.category_id;

-- View: Loan Details
CREATE VIEW v_loan_details AS
SELECT l.*, m.member_code, b.title, b.isbn
FROM loans l
INNER JOIN members m ON l.member_id = m.member_id
INNER JOIN books b ON l.book_id = b.book_id;
```

### 4. Stored Procedures

```sql
-- Procedure: Borrow Book
CALL sp_borrow_book(member_id, book_id, user_id, @result);

-- Procedure: Return Book
CALL sp_return_book(loan_id, @result);
```

## 📁 Struktur Folder

```
library-management-system/
│
├── api/                        # API endpoints
│   ├── check_availability.php  # Check book availability
│   ├── check_member_status.php # Check member status
│   └── export_csv.php          # Export data to CSV
│
├── assets/                     # Static assets
│   ├── css/
│   │   └── style.css          # Custom CSS
│   └── js/
│       └── script.js          # Custom JavaScript
│
├── config/                     # Configuration files
│   ├── database.php           # Database connection
│   └── session.php            # Session management
│
├── database/                   # Database files
│   └── library_db.sql         # Database schema + sample data
│
├── includes/                   # Reusable components
│   ├── header.php             # Header with navigation
│   └── footer.php             # Footer
│
├── pages/                      # Main application pages
│   ├── dashboard.php          # Main dashboard
│   │
│   ├── members.php            # Members list
│   ├── member_form.php        # Add/Edit member
│   ├── member_view.php        # Member details
│   ├── member_delete.php      # Delete member
│   │
│   ├── books.php              # Books list
│   ├── book_form.php          # Add/Edit book
│   ├── book_view.php          # Book details
│   ├── book_delete.php        # Delete book
│   │
│   ├── categories.php         # Categories management
│   ├── category_save.php      # Save category
│   ├── category_delete.php    # Delete category
│   │
│   ├── loans.php              # Loans list
│   ├── loan_create.php        # Create loan
│   ├── loan_return.php        # Return book
│   └── loan_view.php          # Loan details
│
├── index.php                   # Entry point
├── login.php                   # Login page
├── logout.php                  # Logout script
└── README.md                   # Documentation
```

## 🔑 Akun Default

### Admin Account
```
Username: admin
Password: admin123
Role: Administrator
```

### Staff Accounts
```
Username: staff1
Password: admin123
Role: Staff

Username: staff2
Password: admin123
Role: Staff

Username: staff3
Password: admin123
Role: Staff
```

⚠️ **PENTING:** Segera ubah password default setelah instalasi untuk keamanan!

## 🎯 Best Practices yang Diimplementasikan

1. **Security:**
   - Password hashing menggunakan `password_hash()`
   - Prepared statements untuk mencegah SQL Injection
   - Session management dengan timeout
   - Input validation (client & server side)

2. **Code Quality:**
   - Kode terstruktur dan mudah dibaca
   - Komentar yang jelas pada setiap fungsi
   - Reusable components (header, footer)
   - Consistent naming conventions

3. **Database:**
   - Foreign key constraints untuk integritas data
   - Indexes pada kolom yang sering di-query
   - ON DELETE RESTRICT untuk mencegah cascade delete
   - Timestamps untuk audit trail

4. **User Experience:**
   - Responsive design untuk mobile
   - Loading states dan animations
   - Flash messages untuk feedback
   - Confirmation dialogs untuk aksi penting

## 🐛 Troubleshooting

### Problem: Tidak bisa login
**Solution:** 
- Pastikan database sudah diimport dengan benar
- Cek konfigurasi database di `config/database.php`
- Pastikan service MySQL sudah running

### Problem: Error "Table not found"
**Solution:**
- Import ulang file `database/library_db.sql`
- Pastikan nama database adalah `library_db`

### Problem: Export CSV tidak bekerja
**Solution:**
- Pastikan folder `api/` bisa diakses
- Cek permission folder

### Problem: Session timeout terlalu cepat
**Solution:**
- Edit `SESSION_TIMEOUT` di `config/session.php`
- Default: 1800 detik (30 menit)

### Problem: DataTables tidak tampil
**Solution:**
- Pastikan koneksi internet (untuk CDN)
- Cek browser console untuk error JavaScript

## 📝 License

Project ini dibuat untuk keperluan tugas Database Management.  
Feel free to use and modify for educational purposes.

## 👨‍💻 Developer

Developed with ❤️ for Database Management Course

---

## 🚀 Future Enhancements

Fitur yang bisa ditambahkan di masa depan:
- [ ] Export to PDF
- [ ] Email notifications untuk overdue
- [ ] Barcode scanning untuk buku
- [ ] Multi-language support
- [ ] Advanced reporting dengan filtering
- [ ] Member portal untuk cek status peminjaman
- [ ] REST API untuk mobile app
- [ ] Book recommendation system

---

**Happy Coding! 📚**



