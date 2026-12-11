<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$DB_HOST = getenv('DB_HOST') ?: '127.0.0.1';
$DB_NAME = getenv('DB_NAME') ?: 'latihansql';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';

try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (Throwable $e) {
    http_response_code(500);
    die('Koneksi database gagal. Periksa MySQL dan pengaturan config/database.php.');
}

// Migrasi aman: menambahkan kolom katalog yang belum tersedia.
$columns = [
    'penerbit' => 'ALTER TABLE buku ADD COLUMN penerbit VARCHAR(150) NULL',
    'isbn' => 'ALTER TABLE buku ADD COLUMN isbn VARCHAR(30) NULL',
    'stok' => 'ALTER TABLE buku ADD COLUMN stok INT NOT NULL DEFAULT 1',
    'lokasi_rak' => 'ALTER TABLE buku ADD COLUMN lokasi_rak VARCHAR(50) NULL',
    'deskripsi' => 'ALTER TABLE buku ADD COLUMN deskripsi TEXT NULL',
    'cover' => 'ALTER TABLE buku ADD COLUMN cover VARCHAR(255) NULL'
];
foreach ($columns as $column => $sql) {
    $check = $conn->query("SHOW COLUMNS FROM buku LIKE '" . $conn->real_escape_string($column) . "'");
    if ($check->num_rows === 0) $conn->query($sql);
}
// Hash password PHP memerlukan ruang minimal 255 karakter.
$conn->query("ALTER TABLE petugas MODIFY password VARCHAR(255) NULL DEFAULT ''");
// Kolom update pada dump awal belum memiliki nilai default; aplikasi mengisi otomatis.
$conn->query("ALTER TABLE buku MODIFY `update` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
