# RPL-KASIR-KAFE
# ☕ Sistem Kasir Kafe Berbasis Web (MVC)

## Deskripsi

Sistem Kasir Kafe merupakan aplikasi berbasis web yang dibangun menggunakan PHP Native dengan arsitektur **Model-View-Controller (MVC)**. Sistem ini digunakan untuk membantu proses pemesanan menu melalui QR Code meja, pembayaran menggunakan QRIS, pengelolaan pesanan oleh kasir, serta pemantauan laporan oleh pemilik kafe.

Sistem memiliki tiga jenis pengguna, yaitu:

- **Pembeli**
- **Kasir**
- **Pemilik**

---

# Teknologi yang Digunakan

- PHP 8.x
- MySQL / MariaDB
- HTML5
- Tailwind CSS
- JavaScript
- Laragon / XAMPP
- MVC Architecture

---

# Struktur Folder

```text
kasir-kafev2
│
├── app
│   ├── config
│   ├── controllers
│   ├── core
│   ├── models
│   └── views
│
├── public
│   ├── index.php
│   └── .htaccess
│
├── README.md
└── ...
```

---

# Persyaratan

Sebelum menjalankan aplikasi, pastikan telah menginstal:

- Laragon atau XAMPP
- PHP 8.0 atau lebih baru
- MySQL / MariaDB
- Web Browser (Google Chrome, Microsoft Edge, Mozilla Firefox)

---

# Cara Menjalankan Project

## 1. Clone atau Extract Project

Letakkan project ke dalam folder:

**Laragon**

```text
C:\laragon\www\
```

atau

**XAMPP**

```text
C:\xampp\htdocs\
```

---

## 2. Jalankan Web Server

Buka Laragon kemudian klik:

```
Start All
```

Pastikan:

- Apache aktif
- MySQL aktif

---

## 3. Import Database

1. Buka phpMyAdmin.
2. Buat database baru dengan nama:

```text
db_kasir_kafe
```

3. Import file database (.sql) yang telah disediakan.

---

## 4. Konfigurasi Database

Pastikan file:

```text
app/config/config.php
```

memiliki konfigurasi berikut:

```php
DB_HOST = 127.0.0.1
DB_PORT = 3306
DB_NAME = db_kasir_kafe
DB_USER = root
DB_PASS = ''
```

Sesuaikan apabila username atau password MySQL berbeda.

---

## 5. Menjalankan Aplikasi

Buka browser kemudian akses:

```
http://kasir-kafev2.test/public
```

atau

```
http://localhost/kasir-kafev2/public
```

---

# Hak Akses Pengguna

## 1. Pembeli

Pembeli dapat:

- Memindai QR Code meja.
- Melihat daftar menu.
- Menambahkan menu ke keranjang.
- Melakukan checkout.
- Melakukan pembayaran menggunakan QRIS.
- Melihat status pesanan secara real-time.

---

## 2. Kasir

Kasir dapat:

- Login ke sistem.
- Melihat daftar pesanan yang telah dibayar.
- Mengubah status pesanan.
- Mengelola data menu.
- Mengelola stok menu.
- Melihat riwayat transaksi.

---

## 3. Pemilik

Pemilik memiliki seluruh hak akses kasir serta dapat:

- Melihat dashboard.
- Mengelola akun kasir.
- Melihat laporan penjualan.
- Mengekspor laporan.
- Memantau seluruh transaksi.

---

# Fitur Sistem

### Pembeli

- Scan QR Code meja
- Melihat daftar menu
- Filter menu berdasarkan kategori
- Keranjang belanja
- Checkout
- Pembayaran QRIS
- Monitoring status pesanan

### Kasir

- Login
- Dashboard
- Pesanan masuk
- Update status pesanan
- Manajemen menu
- Manajemen stok
- Riwayat transaksi

### Pemilik

- Dashboard
- Laporan penjualan
- Ekspor laporan
- Manajemen akun kasir
- Monitoring transaksi

---

# Keamanan

Sistem menerapkan beberapa mekanisme keamanan, antara lain:

- Session Login
- Session Timeout (15 menit)
- Role Based Access Control (RBAC)
- Validasi Input
- Validasi Stok
- Escape Output (`htmlspecialchars`)
- Validasi Status Pesanan
- Validasi Hak Akses

---

# Alur Singkat Penggunaan

1. Pembeli melakukan scan QR Code meja.
2. Sistem menyimpan informasi meja aktif.
3. Pembeli memilih menu.
4. Pembeli melakukan checkout.
5. Sistem membuat pesanan.
6. Pembeli melakukan pembayaran QRIS.
7. Setelah pembayaran berhasil, pesanan masuk ke halaman kasir.
8. Kasir memproses pesanan hingga selesai.
9. Pemilik dapat memantau transaksi melalui dashboard dan laporan.

---

# Pengembangan

Project ini dikembangkan menggunakan pola arsitektur MVC sehingga memudahkan proses pengembangan, pemeliharaan, dan penambahan fitur di masa mendatang.

---

# Lisensi

Project ini dibuat untuk keperluan akademik, tugas akhir, kerja praktik, atau pembelajaran pengembangan aplikasi web berbasis PHP Native dengan arsitektur MVC.# KASIRKAFE-RPL
# KASIRKAFE-RPL
