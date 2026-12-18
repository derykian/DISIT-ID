# DISIT.ID — Platform E-Commerce Distro & Urban Streetwear

**DISIT.ID** adalah aplikasi web *e-commerce* berbasis **Laravel 12** yang dirancang khusus untuk penjualan produk *apparel* dan aksesoris *streetwear*. Aplikasi ini dilengkapi sistem kalkulasi diskon berbasis kalender otomatis, pembayaran Virtual Account instan, integrasi peta interaktif untuk penentuan alamat pengiriman, serta pelacakan posisi paket secara *real-time*.

---

## Fitur Utama Aplikasi

### 1. Sisi Pelanggan (Frontend & Transaksi)
* **Katalog & Varian Produk Interaktif:** Menampilkan daftar produk lengkap dengan pilihan ukuran, varian warna interaktif, serta informasi stok terkini.
* **Sistem Promo Kalender Otomatis:** Menghitung diskon secara otomatis pada produk pilihan berdasarkan tanggal sistem:
  * **Promo Akhir Tahun (Desember):** Diskon otomatis **15%**.
  * **Promo Tanggal Kembar (`01.01` – `12.12`):** Diskon otomatis **20%**.
* **Keranjang Belanja Dinamis:** Mendukung penambahan, pengurangan jumlah (*quantity*), penghapusan item, dan akumulasi potongan diskon secara otomatis.
* **Checkout & Peta Lokasi Otomatis:** Integrasi **Leaflet.js (OpenStreetMap)** dan **BigDataCloud Reverse Geocoding API** yang memungkinkan pengguna memilih titik lokasi di peta atau menggunakan GPS perangkat untuk mengisi alamat, kota/kabupaten, dan kode pos secara otomatis.
* **Pembayaran Virtual Account Praktis:** Nomor Virtual Account unik dengan tombol salin cepat (*1-click copy*), penghitung waktu mundur (*countdown timer*), QRIS, dan simulasi verifikasi otomatis tanpa perlu unggah bukti manual.
* **Pelacakan Lokasi Pengiriman (*Live Order Tracking*):** Indikator progres pengiriman 4 tahap (*Dibayar → Dikemas → Dikirim Kurir → Sampai Tujuan*) dilengkapi nomor resi dan catatan posisi terkini paket.
* **Cetak Nota Resmi (PDF):** Pengunduhan bukti pemesanan/invoice dalam format PDF langsung dari riwayat transaksi.

### 2. Sisi Administrator (Backend & Operasional)
* **Dashboard Ringkasan Operasional:** Memantau total pendapatan bersih, total pesanan masuk, status transaksi *pending*, dan jumlah katalog produk.
* **Manajemen Status, Resi & Lokasi Paket:** Admin dapat memperbarui tahapan pesanan (`PENDING`, `DIPROSES`, `DIKIRIM`, `DITERIMA`, `DITOLAK`), menginput nomor resi ekspedisi, serta memperbarui posisi lokasi paket terkini.
* **Laporan Rekapitulasi Bulanan:** Filter riwayat transaksi dan total omzet berdasarkan bulan dan tahun.

---

## Spesifikasi Teknologi (Tech Stack)
* **Framework Backend:** Laravel 12 (PHP 8.2+)
* **Database:** MySQL / MariaDB
* **Frontend:** Blade Templating Engine, HTML5, CSS3, Vanilla JavaScript
* **Peta & Geocoding:** Leaflet.js, OpenStreetMap, BigDataCloud Reverse Geocoding API
* **Web Server & Environment:** Apache / Nginx (Laragon)

---

## Panduan Instalasi & Menjalankan Proyek Secara Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal Anda:

### 1. Clone Repositori
```bash
git clone https://github.com/derykian/DISIT-ID.git
cd DISIT-ID
```

### 2. Instal Dependensi PHP
Pastikan **Composer** sudah terinstal, lalu jalankan perintah berikut:
```bash
composer install
```

### 3. Konfigurasi File `.env`
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` dan sesuaikan pengaturan database MySQL Anda:
```env
APP_NAME="DISIT.ID"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=disit
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key & Migrasi Database
Buat database baru bernama `disit` di MySQL/phpMyAdmin, lalu jalankan:
```bash
php artisan key:generate
php artisan migrate
```
*(Opsional: Jika tersedia file cadangan `disit.sql` di dalam repositori, Anda dapat langsung meng-import file tersebut ke database `disit`).*

### 5. Jalankan Server Lokal
```bash
php artisan serve
```
Buka browser dan akses alamat: **`http://127.0.0.1:8000`**

---

## Tim Pengembang
Proyek *Capstone* Pengembangan Aplikasi Web — **Kelompok DISIT.ID**
