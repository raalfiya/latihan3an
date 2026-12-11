<?php
$currentPage = $_GET['page'] ?? 'dashboard';
?>
<aside class="md:w-64 bg-[#4b3022] text-white p-6 md:min-h-screen">
  <a href="index.php" class="text-2xl font-serif tracking-wide">✦ BOOK NUSA</a>
  <div class="text-[10px] tracking-[.25em] text-amber-100 mt-1">LIBRARY MANAGEMENT</div>
  <div class="border-t border-white/15 my-7"></div>
  <p class="text-xs uppercase tracking-widest text-amber-100/60 mb-3">Menu utama</p>
  <nav class="space-y-2">
    <a class="sidebar-link <?= $currentPage==='dashboard'?'active':'' ?>" href="index.php">⌂　Dashboard</a>
    <a class="sidebar-link <?= $currentPage==='buku'?'active':'' ?>" href="index.php?page=buku">▤　Data Buku</a>
    <a class="sidebar-link <?= $currentPage==='petugas'?'active':'' ?>" href="index.php?page=petugas">♙　Data Petugas</a>
  </nav>
  <div class="mt-12 text-sm text-amber-50/80"><?=e(currentStaff()['nama'] ?? '')?>
    <p class="text-xs mt-1">Petugas Perpustakaan</p>
    <a class="inline-block mt-5 underline text-xs" href="index.php?logout=1">Keluar</a>
  </div>
  <div class="mt-12 text-xs leading-6 text-amber-100/60">BOOK NUSA</div>
</aside>
