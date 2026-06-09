# BarberBot - Sistem Reservasi Barbershop

BarberBot adalah aplikasi berbasis web yang dirancang untuk mempermudah pelanggan dalam melakukan reservasi layanan potong rambut secara online. Proyek ini dikembangkan menggunakan bahasa pemrograman PHP native dengan basis data MySQL/MariaDB.

Saat ini, pengembangan sistem difokuskan pada **Sisi Pelanggan (Customer-Side)** yang telah selesai dan siap digunakan. Fitur untuk **Sisi Admin/Pengelola** masih dalam tahap perencanaan dan memerlukan pengembangan lebih lanjut.

---

## 🚀 Fitur Utama (Sisi Pelanggan)

- **Registrasi & Autentikasi Pengguna**: Sistem pendaftaran akun baru dan login dengan sistem keamanan enkripsi password (`password_hash`).
- **Pemesanan Layanan (Reservasi)**: Pelanggan dapat memilih cabang terdekat, memilih paket potongan rambut, serta menentukan tanggal kunjungan.
- **Sistem Antrian Otomatis**: Nomor antrian di-generate secara otomatis (`A-001`, `A-002`, dst.) menggunakan *Database Trigger* berdasarkan tanggal reservasi yang dipilih.
- **Informasi Antrian & Status**: Pelanggan dapat memantau status reservasi (Menunggu, Selesai, Dibatalkan) secara langsung.
- **Manajemen Akun**: Pengguna dapat memperbarui data profil mereka secara mandiri.

---

## 📁 Struktur Folder & File Projek

Projek ini memiliki struktur direktori yang rapi dan terorganisir untuk memisahkan logika aplikasi dengan tampilan visual:

```text
barbershop/
├── assets/             # Berisi berkas static penunjang tampilan (CSS & JavaScript)
├── config/             # Berisi konfigurasi dasar aplikasi
│   └── koneksi.php     # File koneksi ke database MySQL
├── method/             # Berisi fungsi-fungsi manipulasi database (CRUD & Business Logic)
│   ├── cabang.php      # Fungsi-fungsi terkait pengelolaan data cabang
│   ├── crud-akun.php   # Fungsi-fungsi terkait manajemen profil & akun user
│   ├── crud-reservasi.php # Fungsi-fungsi pengolahan data transaksi reservasi
│   └── paket.php       # Fungsi-fungsi terkait pengelolaan paket layanan
├── public/             # Menyimpan aset gambar dan media yang digunakan di website
├── akun.php            # Halaman detail & edit profil pelanggan
├── antrian.php         # Halaman untuk melihat daftar antrian aktif milik pelanggan
├── barberbot.sql       # File ekspor basis data (Database Schema & Seed Data)
├── home.php            # Halaman dashboard utama setelah pelanggan login
├── index.php           # Halaman landing page sekaligus form login utama
├── logout.php          # Logika untuk membersihkan session dan keluar sistem
├── register.php        # Halaman pendaftaran akun baru bagi pelanggan
└── reservasi.php       # Halaman form pembuatan janji/reservasi baru
```

---

## 🛠️ Panduan Instalasi & Penggunaan Lokal

### 1. Prasyarat Sistem
Pastikan perangkat Anda sudah terpasang web server lokal dengan spesifikasi berikut:
- **PHP** versi 8.0 atau yang lebih baru
- **MySQL / MariaDB**
- Aplikasi bundle seperti **XAMPP**, Laragon, atau sejenisnya.

### 2. Langkah-Langkah Instalasi
1. **Unduh atau Clone Repositori**
   Unduh projek ini dan tempatkan folder `barbershop` di dalam direktori root server lokal Anda:
   - XAMPP: `C:\xampp\htdocs\`
   - Laragon: `C:\laragon\www\`

2. **Impor Database**
   - Aktifkan modul **Apache** dan **MySQL** di control panel XAMPP Anda.
   - Buka browser dan akses **[phpMyAdmin](http://localhost/phpmyadmin/)**.
   - Buat database baru dengan nama `barberbot`.
   - Pilih database `barberbot`, lalu masuk ke menu **Import**.
   - Pilih file `barberbot.sql` yang berada di root direktori projek ini, kemudian klik **Go** / **Import**.

3. **Konfigurasi Koneksi**
   Jika Anda menggunakan pengaturan MySQL default pada local server (host: `localhost`, user: `root`, password: ``, database: `barberbot`), Anda tidak perlu melakukan perubahan apa pun. 
   Namun jika ada perbedaan konfigurasi, silakan sesuaikan pengaturannya pada file:
   `config/koneksi.php`

4. **Jalankan Aplikasi**
   Buka browser Anda dan akses URL berikut:
   ```text
   http://localhost/barbershop/
   ```

## 🚧 Rencana Pengembangan (Sisi Admin)
Di masa mendatang, sistem ini direncanakan untuk ditambahkan modul manajemen admin dengan fitur:
- Dashboard monitoring total pendapatan dan statistik pengunjung harian.
- Fitur CRUD (Create, Read, Update, Delete) untuk mengelola data cabang barbershop.
- Fitur CRUD untuk mengubah/menambah daftar paket layanan dan harganya.
- Panel verifikasi/validasi kedatangan pelanggan berdasarkan nomor antrian.
