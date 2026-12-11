<?php
$pageTitle = 'Dashboard';
$bookCount = (int)$conn->query('SELECT COUNT(*) AS total FROM buku')->fetch_assoc()['total'];
$staffCount = (int)$conn->query('SELECT COUNT(*) AS total FROM petugas')->fetch_assoc()['total'];
$stockCount = (int)$conn->query('SELECT COALESCE(SUM(stok),0) AS total FROM buku')->fetch_assoc()['total'];
require __DIR__ . '/../includes/header.php';
?>
<div class="rounded-3xl bg-[#eadccc] p-8 md:p-12 mb-7">
 <p class="text-xs tracking-[.25em] text-[#8a6040]">YOUR KNOWLEDGE SPACE</p>
 <h2 class="text-4xl font-serif mt-3 max-w-xl">Setiap buku membuka jendela dunia.</h2>
 <p class="text-stone-600 mt-3">Pantau dan perbarui koleksi perpustakaan dari satu tempat.</p>
 <a href="index.php?page=buku" class="inline-block mt-6 bg-[#4b3022] text-white rounded-xl px-5 py-3 text-sm">Kelola Koleksi →</a>
</div>
<div class="grid sm:grid-cols-3 gap-5">
 <div class="stat-card"><p>Total Judul Buku</p><strong><?=$bookCount?></strong></div>
 <div class="stat-card"><p>Total Eksemplar</p><strong><?=$stockCount?></strong></div>
 <div class="stat-card"><p>Total Petugas</p><strong><?=$staffCount?></strong></div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
