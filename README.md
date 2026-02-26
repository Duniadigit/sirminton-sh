# 🏸 SIRMINTON-SH — Sistem Booking GOR Badminton

## Struktur File
```
sirminton-sh/
├── config.php          ← Konfigurasi database
├── index.php           ← Halaman utama (jadwal + info GOR)
├── login.php           ← Login & Registrasi
├── booking.php         ← Form booking lapangan
├── logout.php          ← Logout
├── setup.sql           ← Script database (jalankan sekali)
└── admin/
    └── index.php       ← Dashboard admin
```

---

## CARA INSTALL DI LARAGON

### Langkah 1 — Taruh folder ke Laragon
Copy folder `sirminton-sh` ke:
```
C:\laragon\www\sirminton-sh
```

### Langkah 2 — Buat Database
1. Buka Laragon → Start All
2. Buka browser → `http://localhost/phpmyadmin`
3. Klik "New" → buat database bernama: `sirminton_sh`
4. Pilih database `sirminton_sh` → klik tab "SQL"
5. Copy-paste isi file `setup.sql` → klik "Go"

### Langkah 3 — Buka Website
Buka browser dan akses:
```
http://localhost/sirminton-sh
```

---

## LOGIN DEFAULT

### Admin
- **Email:** admin@sirminton.com
- **Password:** password

### Booker (User)
- Bisa daftar sendiri di halaman Login → tab "Daftar"

---

## FITUR WEBSITE

### 🌐 Halaman Publik (index.php)
- Info GOR dan daftar lapangan
- Jadwal booking seminggu (ditampilkan per hari)
- Fasilitas GOR
- Jam operasional

### 📋 Form Booking (booking.php)
- Pilih lapangan (Lapangan 1, 2, 3)
- Isi nama pemesan
- Pilih hari & tanggal
- Pilih jam mulai & durasi
- Input jumlah DP
- Ringkasan booking real-time
- Bukti booking setelah submit

### 🔐 Login/Register (login.php)
- Tab Login dan Daftar dalam 1 halaman
- Login admin → diarahkan ke admin panel
- Login booker → diarahkan ke beranda

### ⚙ Admin Panel (admin/index.php)
- Statistik booking minggu ini
- Tabel semua booking (7 hari ke depan)
- Konfirmasi / batalkan booking
- Hapus booking
- Filter berdasarkan status, tanggal, nama

---

## RESPONSIVE DESIGN
- ✅ Desktop: full sidebar layout
- ✅ Tablet: grid 2 kolom
- ✅ Mobile: hamburger menu, stacked layout

---

## TEKNOLOGI
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Backend:** PHP 7.4+ / 8.x
- **Database:** MySQL (via Laragon)
- **Font:** Bebas Neue + Outfit (Google Fonts)
