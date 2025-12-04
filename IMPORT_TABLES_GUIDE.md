# 📥 Import Tables Guide - Fix All Errors

## ❌ Error yang Terjadi

Anda mendapat error karena tabel berikut belum ada:
- `reservations`
- `fine_payments`
- `audit_logs`
- `notifications`

## ✅ Solusi: Import Tabel yang Diperlukan

### **Cara 1: Import File SQL (Paling Mudah)**

1. **Buka phpMyAdmin:**
   ```
   http://localhost/phpmyadmin
   ```

2. **Pilih Database:**
   - Klik database **"library_db"** di sidebar kiri

3. **Buka Tab SQL:**
   - Klik tab **"SQL"** di bagian atas

4. **Import File:**
   - Klik tombol **"Choose File"** atau **"Browse"**
   - Navigate ke folder:
     ```
     C:\xampp\htdocs\library-management-system\database\
     ```
   - Pilih file: **`create_missing_tables.sql`**
   - Klik **"Go"** atau **"Jalankan"**

5. **Verify:**
   - Harus muncul pesan: "Tables created successfully!"
   - Atau "4 queries executed successfully"

6. **Check Tables:**
   - Di phpMyAdmin, klik database "library_db"
   - Harus muncul tabel baru:
     - ✅ `fine_payments`
     - ✅ `reservations`
     - ✅ `audit_logs`
     - ✅ `notifications`

---

### **Cara 2: Copy-Paste SQL Manual**

Jika import file gagal, copy-paste SQL ini ke phpMyAdmin SQL tab:

#### **1. Create fine_payments table:**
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
    FOREIGN KEY (processed_by) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_loan (loan_id),
    INDEX idx_member (member_id),
    INDEX idx_payment_date (payment_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### **2. Create reservations table:**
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
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE,
    INDEX idx_member (member_id),
    INDEX idx_book (book_id),
    INDEX idx_status (status),
    INDEX idx_expiry (expiry_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### **3. Create audit_logs table:**
```sql
CREATE TABLE IF NOT EXISTS audit_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    table_name VARCHAR(50) NOT NULL,
    record_id INT NOT NULL,
    action ENUM('INSERT', 'UPDATE', 'DELETE') NOT NULL,
    old_values JSON,
    new_values JSON,
    user_id INT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_table_record (table_name, record_id),
    INDEX idx_user (user_id),
    INDEX idx_created (created_at),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### **4. Create notifications table:**
```sql
CREATE TABLE IF NOT EXISTS notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    member_id INT,
    type ENUM('overdue', 'reservation', 'reminder', 'system') NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_member (member_id),
    INDEX idx_read (is_read),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Jalankan satu per satu** di phpMyAdmin SQL tab.

---

## ✅ Verifikasi Setelah Import

### **Check Tables:**
```sql
SHOW TABLES;
```

Harus muncul:
- ✅ books
- ✅ categories
- ✅ loans
- ✅ members
- ✅ users
- ✅ fine_payments ← NEW
- ✅ reservations ← NEW
- ✅ audit_logs ← NEW
- ✅ notifications ← NEW

### **Test Pages:**
1. **Analytics:** `http://localhost/library-management-system/pages/analytics.php`
   - Harus tidak ada error
   - Menampilkan data (meskipun 0)

2. **Reservations:** `http://localhost/library-management-system/pages/reservations.php`
   - Harus tidak ada error
   - Bisa create reservation baru

3. **Fine Payments:** `http://localhost/library-management-system/pages/fine_payments.php`
   - Harus tidak ada error
   - Bisa record payment

4. **Audit Logs:** `http://localhost/library-management-system/pages/audit_logs.php`
   - Harus tidak ada error
   - Menampilkan log (jika ada)

---

## 🎯 Quick Checklist

```
[ ] Buka phpMyAdmin
[ ] Pilih database library_db
[ ] Tab "SQL"
[ ] Import create_missing_tables.sql
[ ] Klik "Jalankan"
[ ] Muncul "Tables created successfully!"
[ ] Verify dengan SHOW TABLES
[ ] 4 tabel baru ada (fine_payments, reservations, audit_logs, notifications)
[ ] Clear browser cache
[ ] Refresh semua pages
[ ] Tidak ada error lagi!
```

---

## 📁 File SQL yang Tersedia

1. **`database/create_missing_tables.sql`** ✅ **RECOMMENDED**
   - Hanya membuat 4 tabel yang diperlukan
   - Simple dan cepat
   - Cukup untuk fix semua error

2. **`database/advanced_features.sql`** (Optional)
   - Lengkap dengan triggers, procedures, events
   - Untuk fitur advanced
   - Import setelah create_missing_tables.sql berhasil

---

## 🐛 Troubleshooting

### **Problem: "Table already exists"**
- ✅ Ini normal, berarti tabel sudah ada
- Lanjut ke verifikasi

### **Problem: "Access denied"**
- Pastikan login sebagai `root`
- Atau user dengan privilege CREATE TABLE

### **Problem: "Foreign key constraint fails"**
- Pastikan tabel `loans`, `members`, `users` sudah ada
- Import `library_db.sql` dulu jika belum

### **Problem: "Syntax error"**
- Pastikan copy-paste SQL lengkap
- Tidak ada karakter yang terpotong
- Coba jalankan satu per satu

---

## ✅ Setelah Import Berhasil

Semua halaman akan:
- ✅ Tidak ada error lagi
- ✅ Menampilkan data dengan benar
- ✅ Bisa digunakan untuk create/edit data
- ✅ Semua fitur berfungsi

---

**Import tabel sekarang dan semua error akan hilang! 🎉**

