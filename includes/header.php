<?php
$pageTitle = $pageTitle ?? 'BOOK NUSA';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<title><?=e($pageTitle)?> | BOOK NUSA</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-[#f5efe6] text-[#3d2b20] min-h-screen">
<div class="min-h-screen md:flex">
<?php require __DIR__ . '/sidebar.php'; ?>
<main class="flex-1 p-5 md:p-10 max-w-[1500px]">
<header class="flex justify-between items-center mb-9">
  <div><p class="text-xs tracking-[.2em] text-[#9a7657] font-semibold">BOOK NUSA / STAFF</p>
  <h1 class="text-3xl font-serif mt-2"><?=e($pageTitle)?></h1></div>
  <div class="hidden sm:block text-right text-sm text-stone-500">
    <div id="booknusa-date" class="font-medium text-[#806d5e]"><?=date('d M Y')?></div>
    <div id="booknusa-clock" class="text-xl font-semibold tracking-wide text-[#4b3022]" aria-live="off">--:--:--</div>
    <b class="text-[#4b3022]"><?=e(currentStaff()['nama'] ?? '')?></b>
  </div>
</header>
