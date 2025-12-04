# Fix Members 26-50 Issue - Guide

## Problem
Members dengan `member_id` 26-50 tidak ada di database, sehingga loans yang mereferensikan mereka gagal dengan foreign key constraint error.

## Solution

### Step 1: Verifikasi
Jalankan query ini di phpMyAdmin untuk melihat kondisi saat ini:

```sql
-- Check current members
SELECT member_id, member_code, full_name 
FROM members 
ORDER BY member_id;

-- Check max member_id
SELECT MAX(member_id) as max_member_id, COUNT(*) as total_members
FROM members;
```

### Step 2: Insert Members
Jalankan file `database/verify_and_fix_members.sql` di phpMyAdmin:

1. Buka phpMyAdmin
2. Pilih database `library_db`
3. Klik tab **SQL**
4. Copy-paste isi file `database/verify_and_fix_members.sql`
5. Klik **Go**

Atau jalankan bagian INSERT saja:

```sql
INSERT IGNORE INTO members (member_code, full_name, email, phone, address, date_of_birth, gender, join_date, expiry_date, status) VALUES
('MEM016', 'Peter Chen', 'peter.chen@email.com', '081234567805', 'Jl. Kelapa Gading No. 111, Jakarta', '1994-02-10', 'Male', '2025-01-05', '2026-01-05', 'active'),
-- ... (lihat file verify_and_fix_members.sql untuk lengkapnya)
```

### Step 3: Verifikasi Member IDs
Setelah insert, cek `member_id` yang sebenarnya:

```sql
SELECT member_id, member_code, full_name 
FROM members 
WHERE member_code BETWEEN 'MEM016' AND 'MEM050' 
ORDER BY member_id;
```

**PENTING**: Catat `member_id` yang sebenarnya! Mungkin tidak 16-50 jika ada members lain.

### Step 4: Update Loans (Jika Perlu)
Jika `member_id` tidak sesuai (misalnya MEM016 punya member_id 20, bukan 16), ada 2 opsi:

**Opsi A**: Update loans untuk menggunakan member_id yang benar
**Opsi B**: Hapus loans yang error dan insert ulang dengan member_id yang benar

### Step 5: Import Analytics Data
Setelah members 16-50 ada, jalankan kembali `add_analytics_data.sql`:

1. Buka phpMyAdmin
2. Pilih database `library_db`
3. Klik tab **SQL**
4. Copy-paste isi `database/add_analytics_data.sql`
5. Klik **Go**

## Catatan

- `INSERT IGNORE` akan melewati members yang sudah ada (berdasarkan `member_code`)
- `member_id` adalah AUTO_INCREMENT, jadi urutannya mungkin tidak selalu 16-50
- Jika ada members lain yang di-insert di antara, `member_id` akan berbeda

## Quick Fix

Jika ingin cepat, jalankan ini:

```sql
-- Insert members 16-50
-- (Copy dari verify_and_fix_members.sql)

-- Lalu cek member_id mereka
SELECT member_id, member_code 
FROM members 
WHERE member_code BETWEEN 'MEM016' AND 'MEM050' 
ORDER BY member_code;
```

Setelah itu, jika `member_id` berbeda, kita bisa update loans atau buat versi baru dengan member_id yang benar.

