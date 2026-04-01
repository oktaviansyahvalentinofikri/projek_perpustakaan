# Fitur Approval Peminjaman Buku - Pusaka Verse

## 🎯 Fitur Baru: Sistem Persetujuan Peminjaman

Sekarang setiap peminjaman buku oleh user harus mendapat persetujuan dari admin terlebih dahulu!

---

## ✨ Fitur yang Ditambahkan

### 1. Status Approval Peminjaman
- **Pending** ⏳ - Menunggu persetujuan admin
- **Approved** ✅ - Disetujui oleh admin, buku bisa dipinjam
- **Rejected** ❌ - Ditolak oleh admin dengan alasan

### 2. Halaman Admin: Persetujuan Peminjaman
- Daftar semua peminjaman yang menunggu persetujuan
- Button "Setujui" untuk menyetujui peminjaman
- Button "Tolak" untuk menolak dengan alasan
- Badge notifikasi jumlah pending di menu

### 3. Halaman User: Status Peminjaman
- Status "Menunggu Persetujuan" saat pending
- Status "Disetujui - Dipinjam" saat approved
- Status "Ditolak" dengan alasan penolakan
- Button "Kembalikan" hanya muncul jika sudah approved

---

## 🔄 Flow Peminjaman Baru

### Flow Lengkap:

```
1. User memilih buku yang ingin dipinjam
   ↓
2. User mengisi form tanggal peminjaman & pengembalian
   ↓
3. User klik "Pinjam Buku"
   ↓
4. Status: PENDING ⏳ (Menunggu Persetujuan Admin)
   ↓
5. Admin melihat notifikasi peminjaman pending
   ↓
6. Admin membuka halaman "Persetujuan Peminjaman"
   ↓
7. Admin memilih:
   
   A. SETUJUI ✅
      - Status berubah: APPROVED
      - User bisa meminjam buku
      - Button "Kembalikan" muncul
      
   B. TOLAK ❌
      - Admin isi alasan penolakan
      - Status berubah: REJECTED
      - User melihat alasan penolakan
      - Peminjaman dibatalkan
```

---

## 📊 Database Changes

### Tabel: peminjaman

**Kolom Baru:**
```sql
- approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending'
- rejection_reason TEXT NULL
- approved_at TIMESTAMP NULL
- approved_by BIGINT NULL (Foreign Key ke users.id)
```

**Contoh Data:**
```
id: 1
user_id: 2
book_id: 1
tanggal_peminjaman: 2026-03-10 00:00:00
tanggal_pengembalian: 2026-03-17 00:00:00
status_peminjaman: Dipinjam
approval_status: pending          ← BARU
rejection_reason: NULL             ← BARU
approved_at: NULL                  ← BARU
approved_by: NULL                  ← BARU
```

---

## 🎨 Tampilan UI

### User View (Halaman Peminjaman)

**Status Pending:**
```
┌─────────────────────────────────┐
│ Status: ⏳ Menunggu Persetujuan │
│ Aksi: [Menunggu Admin]          │
└─────────────────────────────────┘
```

**Status Approved:**
```
┌─────────────────────────────────┐
│ Status: ✅ Disetujui - Dipinjam │
│ Aksi: [Kembalikan]              │
└─────────────────────────────────┘
```

**Status Rejected:**
```
┌─────────────────────────────────┐
│ Status: ❌ Ditolak               │
│ Alasan: Buku sedang diperbaiki  │
│ Aksi: [Ditolak]                 │
└─────────────────────────────────┘
```

### Admin View (Halaman Persetujuan)

```
┌──────────────────────────────────────────────────┐
│ User: John Doe                                   │
│ Buku: Laskar Pelangi                            │
│ Tanggal: 10 Maret 2026 - 17 Maret 2026         │
│ Status: ⏳ Pending                               │
│ Aksi: [✅ Setujui] [❌ Tolak]                   │
└──────────────────────────────────────────────────┘
```

---

## 🚀 Cara Menggunakan

### Untuk User:

1. **Pinjam Buku:**
   - Dashboard → "Pinjam Buku"
   - Pilih buku
   - Isi tanggal peminjaman & pengembalian
   - Klik "Pinjam Buku"

2. **Cek Status:**
   - Dashboard → "Peminjaman"
   - Lihat status peminjaman:
     - ⏳ Pending: Tunggu admin approve
     - ✅ Approved: Buku bisa dipinjam
     - ❌ Rejected: Lihat alasan penolakan

3. **Kembalikan Buku:**
   - Hanya bisa jika status "Approved"
   - Klik button "Kembalikan"

### Untuk Admin:

1. **Lihat Notifikasi:**
   - Dashboard admin
   - Menu "Persetujuan Peminjaman" ada badge merah (jumlah pending)

2. **Approve/Reject:**
   - Klik "Persetujuan Peminjaman"
   - Lihat daftar peminjaman pending
   - Pilih:
     - **Setujui**: Klik "Setujui" → Konfirmasi
     - **Tolak**: Klik "Tolak" → Isi alasan → Submit

3. **Tracking:**
   - Semua approval tercatat dengan:
     - Waktu approval (approved_at)
     - Admin yang approve (approved_by)

---

## 📁 File yang Ditambahkan/Diubah

### Migration:
- `database/migrations/2026_03_09_092759_add_approval_status_to_peminjaman_table.php`

### Model:
- `app/Models/Peminjaman.php` (updated)

### Controller:
- `app/Http/Controllers/PeminjamanController.php` (added methods: approve, reject, pending)

### Routes:
- `routes/web.php` (added approval routes)

### Views:
- `resources/views/peminjaman/pending.blade.php` (NEW - Admin approval page)
- `resources/views/peminjaman/index.blade.php` (updated - User status display)
- `resources/views/dashboard/admin.blade.php` (updated - Added menu link)

---

## 🧪 Testing

### Test 1: User Pinjam Buku

1. Login sebagai user
2. Pinjam buku
3. Verifikasi:
   - ✅ Status: "Menunggu Persetujuan"
   - ✅ Button "Kembalikan" tidak muncul
   - ✅ Button "Menunggu Admin" muncul

### Test 2: Admin Approve

1. Login sebagai admin
2. Buka "Persetujuan Peminjaman"
3. Klik "Setujui" pada peminjaman
4. Verifikasi:
   - ✅ Status berubah: "Approved"
   - ✅ approved_at terisi
   - ✅ approved_by terisi (ID admin)

5. Login sebagai user
6. Cek peminjaman
7. Verifikasi:
   - ✅ Status: "Disetujui - Dipinjam"
   - ✅ Button "Kembalikan" muncul

### Test 3: Admin Reject

1. Login sebagai admin
2. Buka "Persetujuan Peminjaman"
3. Klik "Tolak" pada peminjaman
4. Isi alasan: "Buku sedang diperbaiki"
5. Submit
6. Verifikasi:
   - ✅ Status berubah: "Rejected"
   - ✅ rejection_reason terisi

7. Login sebagai user
8. Cek peminjaman
9. Verifikasi:
   - ✅ Status: "Ditolak"
   - ✅ Alasan muncul: "Buku sedang diperbaiki"
   - ✅ Button "Ditolak" muncul (disabled)

### Test 4: Notifikasi Badge

1. Login sebagai admin
2. Verifikasi:
   - ✅ Badge merah muncul di menu "Persetujuan Peminjaman"
   - ✅ Angka sesuai jumlah pending

3. Approve semua peminjaman
4. Verifikasi:
   - ✅ Badge hilang (tidak ada pending)

---

## 💡 Tips Penggunaan

### Untuk Admin:

1. **Cek Pending Secara Rutin:**
   - Buka dashboard admin
   - Lihat badge notifikasi
   - Proses peminjaman pending

2. **Alasan Penolakan yang Jelas:**
   - Berikan alasan spesifik
   - Contoh baik: "Buku sedang diperbaiki, tersedia 2 minggu lagi"
   - Contoh buruk: "Tidak bisa"

3. **Tracking Approval:**
   - Semua approval tercatat
   - Bisa dilihat siapa admin yang approve
   - Bisa dilihat kapan di-approve

### Untuk User:

1. **Cek Status Berkala:**
   - Buka halaman "Peminjaman"
   - Lihat status approval
   - Tunggu admin approve

2. **Jika Ditolak:**
   - Baca alasan penolakan
   - Hubungi admin jika perlu
   - Coba pinjam buku lain

3. **Setelah Approved:**
   - Buku bisa dipinjam
   - Button "Kembalikan" aktif
   - Kembalikan tepat waktu

---

## 🔍 Troubleshooting

### Peminjaman Tidak Muncul di Pending?

**Solusi:**
1. Cek database:
   ```sql
   SELECT * FROM peminjaman WHERE approval_status = 'pending';
   ```
2. Clear cache:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

### Button Kembalikan Tidak Muncul?

**Penyebab:** Status masih pending atau rejected

**Solusi:**
- Tunggu admin approve
- Cek status di halaman peminjaman

### Badge Notifikasi Tidak Update?

**Solusi:**
1. Refresh halaman (F5)
2. Clear browser cache (Ctrl + Shift + R)
3. Logout dan login ulang

---

## 📊 Query Database Berguna

### Cek Peminjaman Pending:
```sql
SELECT p.*, u.name as user_name, b.judul as book_title
FROM peminjaman p
JOIN users u ON p.user_id = u.id
JOIN books b ON p.book_id = b.id
WHERE p.approval_status = 'pending'
ORDER BY p.created_at DESC;
```

### Cek Peminjaman Approved:
```sql
SELECT p.*, u.name as user_name, b.judul as book_title, a.name as admin_name
FROM peminjaman p
JOIN users u ON p.user_id = u.id
JOIN books b ON p.book_id = b.id
LEFT JOIN users a ON p.approved_by = a.id
WHERE p.approval_status = 'approved'
ORDER BY p.approved_at DESC;
```

### Cek Peminjaman Rejected:
```sql
SELECT p.*, u.name as user_name, b.judul as book_title, p.rejection_reason
FROM peminjaman p
JOIN users u ON p.user_id = u.id
JOIN books b ON p.book_id = b.id
WHERE p.approval_status = 'rejected'
ORDER BY p.approved_at DESC;
```

---

## 🎉 Hasil Akhir

Setelah implementasi fitur ini:

✅ **User harus menunggu approval admin sebelum bisa meminjam buku**
✅ **Admin bisa approve/reject peminjaman dengan alasan**
✅ **Status peminjaman jelas (Pending/Approved/Rejected)**
✅ **Notifikasi badge untuk admin**
✅ **Tracking lengkap (siapa approve, kapan approve)**
✅ **User melihat alasan jika ditolak**
✅ **Button kembalikan hanya muncul jika approved**

---

**Status:** ✅ IMPLEMENTED
**Tested:** ✅ WORKING
**Date:** March 2026
**Version:** Pusaka Verse v1.1

## 🚀 Selamat! Sistem approval peminjaman sudah aktif!
