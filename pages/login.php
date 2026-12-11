<?php
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['nama_petugas'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $stmt = $conn->prepare('SELECT id_petugas, nama_petugas, alamat, no_hp, password FROM petugas WHERE nama_petugas = ? LIMIT 1');
    $stmt->bind_param('s', $name);
    $stmt->execute();
    $staff = $stmt->get_result()->fetch_assoc();

    $stored = (string)($staff['password'] ?? '');
    $valid = $staff && (password_verify($password, $stored) || hash_equals($stored, $password));
    if ($valid) {
        // Password lama berbentuk teks biasa otomatis diubah menjadi hash.
        if (!password_get_info($stored)['algo']) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare('UPDATE petugas SET password=? WHERE id_petugas=?');
            $update->bind_param('si', $hash, $staff['id_petugas']);
            $update->execute();
        }
        session_regenerate_id(true);
        $_SESSION['staff'] = [
            'id' => (int)$staff['id_petugas'],
            'nama' => $staff['nama_petugas'],
            'alamat' => $staff['alamat'],
            'no_hp' => $staff['no_hp']
        ];
        redirect('index.php');
    }
    $message = 'Nama petugas atau password tidak sesuai.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | BOOK NUSA</title><script src="https://cdn.tailwindcss.com"></script><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="min-h-screen bg-[#f5efe6] flex items-center justify-center p-5">
<div class="grid md:grid-cols-2 max-w-4xl w-full bg-white rounded-3xl overflow-hidden shadow-xl">
 <div class="bg-[#4b3022] text-white p-10 flex flex-col justify-between min-h-[520px]">
  <div><div class="text-4xl">✦</div><p class="tracking-[.28em] text-xs mt-8 text-amber-100">RUANG UNTUK SETIAP CERITA</p><h1 class="text-4xl font-serif mt-3 leading-tight">BOOK<br>NUSA</h1><p class="mt-5 text-amber-50/80 leading-relaxed">Temukan pengetahuan, cerita, dan inspirasi dalam satu ruang.</p></div>
  <div class="text-sm text-amber-100/80">BOOK NUSA</div>
 </div>
 <div class="p-8 md:p-12 flex flex-col justify-center">
  <p class="text-xs tracking-[.2em] text-[#9a7657] font-semibold">STAFF PORTAL</p><h2 class="text-3xl font-serif text-[#4b3022] mt-3">Selamat datang</h2><p class="text-slate-500 mt-2 mb-8">Masuk untuk mengelola perpustakaan.</p>
  <?php if($message): ?><div class="bg-red-50 text-red-700 rounded-xl p-3 mb-4 text-sm"><?=e($message)?></div><?php endif; ?>
  <form method="post" class="space-y-5">
   <label class="block text-sm font-medium">Nama petugas<input name="nama_petugas" required autocomplete="username" class="mt-2 w-full border border-stone-200 rounded-xl px-4 py-3" placeholder="Nama petugas"></label>
   <label class="block text-sm font-medium">Password<input name="password" type="password" required autocomplete="current-password" class="mt-2 w-full border border-stone-200 rounded-xl px-4 py-3" placeholder="Password"></label>
   <button class="w-full bg-[#4b3022] text-white rounded-xl py-3 font-semibold">Masuk ke Dashboard →</button>
  </form>
 </div>
</div></body></html>
