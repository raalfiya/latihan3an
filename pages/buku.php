<?php
$pageTitle = 'Koleksi Buku';

if (isset($_POST['save_book'])) {
    $id = (int)($_POST['id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $tahun = (int)($_POST['tahun_terbit'] ?? 0);
    $penerbit = trim($_POST['penerbit'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $stok = max(0, (int)($_POST['stok'] ?? 1));
    $rak = trim($_POST['lokasi_rak'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $cover = uploadCover($_FILES['cover'] ?? [], trim($_POST['old_cover'] ?? ''));

    if ($judul === '' || $penulis === '' || $kategori === '' || $tahun < 1000 || $tahun > 2155) {
        redirect('index.php?page=buku&error=validasi');
    }

    if ($id > 0) {
        $stmt = $conn->prepare('UPDATE buku SET judul=?, penulis=?, kategori=?, tahun_terbit=?, penerbit=?, isbn=?, stok=?, lokasi_rak=?, deskripsi=?, cover=? WHERE id=?');
        $stmt->bind_param('sssississsi', $judul, $penulis, $kategori, $tahun, $penerbit, $isbn, $stok, $rak, $deskripsi, $cover, $id);
    } else {
        $petugas = (int)currentStaff()['id'];
        $stmt = $conn->prepare('INSERT INTO buku (judul, penulis, petugas, kategori, tahun_terbit, penerbit, isbn, stok, lokasi_rak, deskripsi, cover) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->bind_param('ssisississs', $judul, $penulis, $petugas, $kategori, $tahun, $penerbit, $isbn, $stok, $rak, $deskripsi, $cover);
    }
    $stmt->execute();
    redirect('index.php?page=buku&saved=1');
}

if (isset($_POST['delete_book'])) {
    $id = (int)$_POST['id'];
    $stmt = $conn->prepare('SELECT cover FROM buku WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $del = $conn->prepare('DELETE FROM buku WHERE id=?');
    $del->bind_param('i', $id);
    $del->execute();
    if (!empty($row['cover'])) {
        $path = __DIR__ . '/../uploads/' . basename($row['cover']);
        if (is_file($path)) @unlink($path);
    }
    redirect('index.php?page=buku&deleted=1');
}

$books = $conn->query('SELECT * FROM buku ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT * FROM buku WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}
require __DIR__ . '/../includes/header.php';
?>
<div class="flex flex-wrap justify-between gap-4 items-center mb-6">
 <div><h2 class="text-xl font-semibold">Daftar koleksi</h2><p class="text-sm text-stone-500 mt-1"><?=count($books)?> judul terdaftar</p></div>
 <a href="index.php?page=buku&add=1" class="btn-primary">＋ Tambah Buku</a>
</div>
<?php if(isset($_GET['saved'])): ?><div class="notice-success">Data buku berhasil disimpan.</div><?php endif; ?>
<?php if(isset($_GET['deleted'])): ?><div class="notice-success">Data buku berhasil dihapus.</div><?php endif; ?>
<?php if(isset($_GET['error'])): ?><div class="notice-error">Periksa judul, penulis, kategori, dan tahun terbit.</div><?php endif; ?>
<?php if(isset($_GET['add']) || $edit): ?>
<form method="post" enctype="multipart/form-data" class="bg-white border border-stone-200 rounded-2xl p-6 mb-7 grid md:grid-cols-2 gap-4">
<input type="hidden" name="id" value="<?=e($edit['id']??'')?>"><input type="hidden" name="old_cover" value="<?=e($edit['cover']??'')?>">
<h3 class="md:col-span-2 text-xl font-serif"><?= $edit?'Edit data buku':'Tambah buku baru'?></h3>
<?php $fields=['judul'=>'Judul buku','penulis'=>'Penulis / Pengarang','tahun_terbit'=>'Tahun terbit','penerbit'=>'Penerbit','isbn'=>'ISBN','stok'=>'Jumlah stok','lokasi_rak'=>'Lokasi rak'];
foreach($fields as $key=>$label): ?>
<label class="text-sm font-medium"><?=$label?><input name="<?=$key?>" <?=in_array($key,['judul','penulis','tahun_terbit','stok'])?'required':''?> type="<?=in_array($key,['tahun_terbit','stok'])?'number':'text'?>" value="<?=e($edit[$key]??($key==='stok'?'1':''))?>" class="field-input"></label>
<?php endforeach; ?>
<label class="text-sm font-medium">Jenis / Kategori buku
<select name="kategori" required class="field-input"><option value="">Pilih kategori</option><?php foreach(['Novel','Sejarah','Sastra','Fiksi','Nonfiksi','Pendidikan','Fantasi','Romansa','Fiksi Sejarah','Referensi','Komik','Biografi','Sejarah','Lainnya'] as $opt): ?><option value="<?=e($opt)?>" <?=($edit['kategori']??'')===$opt?'selected':''?>><?=e($opt)?></option><?php endforeach; ?></select></label>
<label class="text-sm font-medium">Cover buku (JPG/PNG/WEBP, maks. 4 MB)<input type="file" name="cover" accept=".jpg,.jpeg,.png,.webp" class="mt-2 block w-full text-sm"><?php if(!empty($edit['cover'])): ?><span class="text-xs text-stone-500">Cover saat ini: <?=e($edit['cover'])?></span><?php endif; ?></label>
<label class="md:col-span-2 text-sm font-medium">Deskripsi<textarea name="deskripsi" rows="3" class="field-input"><?=e($edit['deskripsi']??'')?></textarea></label>
<div class="md:col-span-2 flex gap-3"><button name="save_book" class="btn-primary">Simpan Buku</button><a href="index.php?page=buku" class="btn-secondary">Batal</a></div>
</form>
<?php endif; ?>
<div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
<?php foreach($books as $b): ?><article class="bg-white border border-stone-200 rounded-2xl overflow-hidden flex min-h-48">
<div class="w-32 shrink-0 bg-[#eadccc] flex items-center justify-center overflow-hidden">
<?php if(!empty($b['cover']) && is_file(__DIR__.'/../uploads/'.basename($b['cover']))): ?><img src="<?=e('uploads/'.basename($b['cover']))?>" alt="Cover <?=e($b['judul'])?>" class="w-full h-full object-cover"><?php else: ?><div class="text-center text-stone-500"><div class="text-4xl">📖</div><span class="text-[10px]">Belum ada cover</span></div><?php endif; ?>
</div>
<div class="p-4 min-w-0 flex-1"><span class="text-[10px] uppercase tracking-widest text-[#8a6040]"><?=e($b['kategori'])?></span><h3 class="font-semibold mt-1 leading-snug"><?=e($b['judul'])?></h3><p class="text-xs text-stone-500 mt-1"><?=e($b['penulis'])?></p><p class="text-xs text-stone-500 mt-1"><?=e($b['penerbit']??'')?><?=!empty($b['penerbit'])?' · ':''?><?=e($b['tahun_terbit'])?></p><p class="text-xs text-stone-500 mt-2">Stok: <?=e($b['stok']??1)?> · Rak: <?=e($b['lokasi_rak']?:'-')?></p>
<div class="flex gap-3 mt-3 text-xs font-semibold"><a class="text-[#805337]" href="index.php?page=buku&edit=<?=$b['id']?>">Edit</a><form method="post" onsubmit="return confirm('Hapus buku ini?')"><input type="hidden" name="id" value="<?=$b['id']?>"><button name="delete_book" class="text-red-600">Hapus</button></form></div></div></article><?php endforeach; ?>
<?php if(!$books): ?><p class="text-stone-500">Belum ada buku. Tambahkan koleksi pertama.</p><?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
