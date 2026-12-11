BOOK NUSA — Aplikasi Manajemen Perpustakaan

Kebutuhan:
- PHP 8+ dengan ekstensi mysqli
- MySQL 8+
- Apache (XAMPP/Laragon) atau server PHP lokal

Instalasi:
1. Salin folder book_nusa ke folder web server (misalnya htdocs).
2. Buka phpMyAdmin atau HeidiSQL, lalu import database/latihansql.sql.
3. Pastikan database bernama latihansql.
4. Sesuaikan config/database.php atau environment DB_HOST, DB_NAME, DB_USER, DB_PASS.
   Default lokal: host 127.0.0.1, database latihansql, user root, password kosong.
5. Buka http://localhost/book_nusa/ (sesuaikan nama folder bila diubah).

Login awal sesuai data pada SQL:
Nama petugas: Rahma
Password: Rahma123

Catatan akun:
- Login dan menu Data Petugas menggunakan tabel `petugas`.
- Menambah/mengubah akun di menu Data Petugas langsung menyimpan ke MySQL; akun tersebut dapat dipakai login berikutnya.
- Password baru disimpan dalam bentuk hash. Password lama berbentuk teks biasa akan di-hash otomatis setelah login berhasil.
- Tabel `users` pada dump merupakan tabel terpisah dan tidak digunakan oleh alur login aplikasi ini.
- Aplikasi menambahkan kolom katalog yang belum ada dan mengatur kolom `buku.update` agar terisi otomatis saat koneksi pertama.
