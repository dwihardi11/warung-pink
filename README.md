# Warung Pink Prasmanan

Website company profile untuk usaha catering prasmanan. Dibangun dengan PHP native dan Bootstrap 5, dilengkapi dengan panel admin untuk mengelola konten website.

## Tentang Proyek

Warung Pink Prasmanan adalah website landing page untuk usaha catering yang menampilkan informasi layanan, galeri menu, testimoni pelanggan, dan formulir kontak. Website ini memiliki panel administrasi terpisah untuk mengelola seluruh konten secara dinamis tanpa perlu mengedit kode.

## Fitur Utama

Website Publik:
- Halaman utama dengan hero section dan navigasi responsif
- Profil perusahaan dengan visi dan misi
- Daftar paket layanan prasmanan dengan harga
- Galeri menu dengan filter kategori
- Testimoni dari pelanggan dan partner
- Formulir kontak dengan integrasi WhatsApp
- Desain responsif untuk semua ukuran layar

Panel Admin:
- Dashboard dengan ringkasan statistik
- Kelola paket layanan dan harga
- Kelola galeri menu
- Kelola testimoni pelanggan
- Lihat dan kelola pesan dari pengunjung
- Pengaturan website seperti nama, kontak, dan media sosial

## Teknologi

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Bootstrap 5.3
- AOS Animation Library
- Bootstrap Icons

## Persyaratan Sistem

- Web server Apache atau Nginx dengan PHP
- XAMPP, Laragon, atau sejenisnya untuk development lokal
- PHP dengan ekstensi PDO MySQL
- MySQL atau MariaDB

## Cara Instalasi

1. Clone repository ini ke folder web server Anda:
   ```
   git clone https://github.com/username/warung-pink.git
   ```

2. Import database dengan menjalankan file SQL:
   ```
   mysql -u root -p < database/warung_pink.sql
   ```
   Atau import melalui phpMyAdmin dengan membuka file database/warung_pink.sql

3. Sesuaikan konfigurasi database di file config/database.php:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'warung_pink');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

4. Akses website melalui browser:
   - Website: http://localhost/warung-pink
   - Admin: http://localhost/warung-pink/admin

5. Login ke panel admin dengan kredensial default:
   - Username: admin
   - Password: admin123

   Segera ganti password setelah login pertama kali.

## Struktur Folder

```
warung-pink/
├── admin/              # Panel administrasi
│   ├── assets/         # CSS dan JS khusus admin
│   ├── includes/       # Header, sidebar, dan auth
│   ├── index.php       # Dashboard admin
│   ├── services.php    # Kelola paket layanan
│   ├── gallery.php     # Kelola galeri
│   ├── testimonials.php # Kelola testimoni
│   ├── messages.php    # Lihat pesan
│   └── settings.php    # Pengaturan website
├── assets/             # File statis website
│   ├── css/            # Stylesheet
│   └── js/             # JavaScript
├── config/             # Konfigurasi database
├── database/           # File SQL untuk setup
├── includes/           # Header dan footer website
├── sections/           # Bagian-bagian halaman utama
└── index.php           # Halaman utama website
```

## Konfigurasi

Semua pengaturan website dapat diubah melalui panel admin di menu Settings, termasuk:
- Nama dan tagline website
- Nomor telepon dan WhatsApp
- Alamat email dan lokasi
- Link media sosial
- Jam operasional
- Minimum order

## Keamanan

- Password tersimpan dengan enkripsi bcrypt
- Query database menggunakan prepared statements
- Output di-sanitize untuk mencegah XSS
- Session-based authentication untuk admin

## Lisensi

Proyek ini dibuat untuk keperluan pembelajaran dan dapat digunakan secara bebas.
