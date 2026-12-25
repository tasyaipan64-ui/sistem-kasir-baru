# Sistem Informasi Kasir

Aplikasi kasir/penjualan berbasis web menggunakan PHP, MySQL, dan CSS.

## Fitur
- Login dan logout dengan peran admin dan kasir
- Kelola kategori dan produk
- Transaksi penjualan, struk, dan cetak struk
- Riwayat transaksi dan laporan penjualan per tanggal
- Dashboard statistik dan manajemen pengguna
- Tampilan animatif dengan efek suara

## Cara menjalankan
1. Install XAMPP, lalu jalankan Apache dan MySQL.
2. Salin folder proyek ke `C:\xampp\htdocs\kasir`.
3. Buka phpMyAdmin, buat database `db_kasir`, lalu import `database/db_kasir.sql`.
4. Sesuaikan port MySQL di `config/koneksi.php` (bawaan XAMPP: 3306).
5. Buat akun admin pertama di tabel `users`. Password harus berupa hash dari fungsi `password_hash()` di PHP.
6. Buka `http://localhost/kasir`.