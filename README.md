# Galeri Foto - PHP Native

Project: Website Galeri Foto menggunakan PHP Native, MySQL, dan Bootstrap 5.

## Langkah jalankan di Laragon
1. Copy folder `galeri-foto` ke `C:/laragon/www/`.
2. Buka phpMyAdmin atau CLI MySQL -> import `database.sql`.
3. Sesuaikan `includes/config.php` jika perlu (DB credentials).
4. Buka browser `http://localhost/galeri-foto/create_admin.php` untuk membuat admin (default admin@localhost / admin123), lalu **hapus** file `create_admin.php` untuk keamanan.
5. Pastikan folder `uploads/` writable.
6. Akses `http://localhost/galeri-foto/` untuk galeri publik, dan `http://localhost/galeri-foto/admin/login.php` untuk admin.

## Catatan
- Jangan gunakan `create_admin.php` di server produksi.
- Tambahkan .htaccess atau konfigurasi webserver sesuai kebutuhan.
