# 🔧 Fix Analytics Page Error - Complete Guide

## ❌ Error yang Terjadi

```
Warning: Undefined variable $stats
Warning: Trying to access array offset on value of type null
```

## ✅ Solusi Lengkap

### **Step 1: Import Missing Tables**

Error terjadi karena tabel `fine_payments` dan `reservations` belum ada. Import salah satu file berikut:

#### **Opsi A: Import File Sederhana (Recommended)**
1. Buka phpMyAdmin
2. Pilih database `library_db`
3. Tab "SQL"
4. Import file: `database/create_missing_tables.sql`
5. Klik "Jalankan"

#### **Opsi B: Import File Lengkap (Advanced Features)**
1. Buka phpMyAdmin
2. Pilih database `library_db`
3. Tab "SQL"
4. Import file: `database/advanced_features.sql`
5. Klik "Jalankan"
6. Enable event scheduler:
   ```sql
   SET GLOBAL event_scheduler = ON;
   ```

### **Step 2: Verify Tables Created**

Di phpMyAdmin SQL tab, jalankan:
```sql
SHOW TABLES;
```

Harus muncul:
- ✅ `fine_payments`
- ✅ `reservations`
- ✅ `audit_logs` (jika import advanced_features.sql)
- ✅ `notifications` (jika import advanced_features.sql)

### **Step 3: Clear Browser Cache**

1. Tekan `Ctrl + Shift + Delete`
2. Clear cache dan cookies
3. Refresh halaman analytics

### **Step 4: Test Analytics Page**

Akses:
```
http://localhost/library-management-system/pages/analytics.php
```

Error seharusnya sudah hilang!

---

## 🎯 Quick Fix (Jika Masih Error)

### **Method 1: Disable Error Reporting (Temporary)**

Edit file `pages/analytics.php`, tambahkan di bagian paling atas (setelah `<?php`):

```php
<?php
// Disable error reporting for undefined variables (temporary fix)
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', 0);

// ... rest of code
```

**Note:** Ini hanya menyembunyikan error, bukan memperbaikinya. Lebih baik import tabel yang diperlukan.

### **Method 2: Manual Create Tables**

Jika import SQL gagal, buat tabel manual:

#### **Create fine_payments:**
```sql
CREATE TABLE IF NOT EXISTS fine_payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT NOT NULL,
    member_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    payment_method ENUM('cash', 'transfer', 'card', 'other') DEFAULT 'cash',
    receipt_number VARCHAR(50) UNIQUE,
    notes TEXT,
    processed_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (loan_id) REFERENCES loans(loan_id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    FOREIGN KEY (processed_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### **Create reservations:**
```sql
CREATE TABLE IF NOT EXISTS reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    book_id INT NOT NULL,
    reservation_date DATE NOT NULL,
    expiry_date DATE NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled', 'expired') DEFAULT 'pending',
    notification_sent BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

## ✅ Checklist

```
[ ] Import create_missing_tables.sql atau advanced_features.sql
[ ] Verify tables created dengan SHOW TABLES
[ ] Clear browser cache
[ ] Refresh analytics page
[ ] Error sudah hilang
[ ] Data tampil dengan benar
```

---

## 🐛 Troubleshooting

### **Problem: "Table already exists"**
- ✅ Ini normal, berarti tabel sudah ada
- Lanjut ke step berikutnya

### **Problem: "Access denied"**
- Pastikan login sebagai `root`
- Atau user dengan privilege CREATE TABLE

### **Problem: "Foreign key constraint fails"**
- Pastikan tabel `loans`, `members`, `users` sudah ada
- Import `library_db.sql` dulu jika belum

### **Problem: Masih ada error setelah import**
- Clear browser cache
- Restart Apache di XAMPP
- Check PHP error log

---

## 📋 File SQL yang Tersedia

1. **`database/create_missing_tables.sql`** - Hanya tabel yang diperlukan untuk analytics
2. **`database/advanced_features.sql`** - Lengkap dengan triggers, procedures, events

**Rekomendasi:** Import `create_missing_tables.sql` dulu untuk fix error, kemudian import `advanced_features.sql` untuk fitur lengkap.

---

**Setelah import, error akan hilang! 🎉**

