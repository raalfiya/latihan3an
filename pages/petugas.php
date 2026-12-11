<?php
$pageTitle = 'Data Petugas';
$message = '';
$error = '';

if (isset($_POST['save_staff'])) {
    $id = (int)($_POST['id_petugas'] ?? 0);
    $nama = trim($_POST['nama_petugas'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $nohp = trim($_POST['no_hp'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if ($nama === '') {
        $error = 'Nama petugas wajib diisi.';
    } else {
        $check = $conn->prepare('SELECT id_petugas FROM petugas WHERE nama_petugas=? AND id_petugas<>? LIMIT 1');
        $check->bind_param('si', $nama, $id);
        $check->execute();
        if ($check->get_result()->num_rows > 0) $error = 'Nama petugas sudah digunakan. Gunakan nama yang berbeda.';
    }
    if ($error === '' && $id > 0) {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('UPDATE petugas SET nama_petugas=?, alamat=?, no_hp=?, password=? WHERE id_petugas=?');
            $stmt->bind_param('ssssi', $nama, $alamat, $nohp, $hash, $id);
        } else {
            $stmt = $conn->prepare('UPDATE petugas SET nama_petugas=?, alamat=?, no_hp=? WHERE id_petugas=?');
            $stmt->bind_param('sssi', $nama, $alamat, $nohp, $id);
        }
        $stmt->execute();
        if ((int)currentStaff()['id'] === $id) $_SESSION['staff']['nama'] = $nama;
        redirect('index.php?page=petugas&saved=1');
    } elseif ($error === '' && $id === 0) {
        if ($password === '') $error = 'Password wajib diisi untuk petugas baru.';
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO petugas (nama_petugas, alamat, no_hp, password) VALUES (?,?,?,?)');
            $stmt->bind_param('ssss', $nama, $alamat, $nohp, $hash);
            $stmt->execute();
            redirect('index.php?page=petugas&added=1');
        }
    }
}

if (isset($_POST['delete_staff'])) {
    $id = (int)$_POST['id_petugas'];
    if ($id === (int)currentStaff()['id']) {
        $error = 'Akun yang sedang digunakan tidak dapat dihapus.';
    } else {
        try {
            $stmt = $conn->prepare('DELETE FROM petugas WHERE id_petugas=?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            redirect('index.php?page=petugas&deleted=1');
        } catch (mysqli_sql_exception $ex) {
            $error = 'Petugas tidak dapat dihapus karena masih terhubung dengan data buku.';
        }
    }
}

$staffList = $conn->query('SELECT id_petugas, nama_petugas, alamat, no_hp FROM petugas ORDER BY id_petugas DESC')->fetch_all(MYSQLI_ASSOC);
$editStaff = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT id_petugas, nama_petugas, alamat, no_hp FROM petugas WHERE id_petugas=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $editStaff = $stmt->get_result()->fetch_assoc();
}
require __DIR__ . '/../includes/header.php';
?>
<div class="flex flex-wrap justify-between gap-4 items-center mb-6">
 <div><h2 class="text-xl font-semibold">Daftar petugas</h2><p class="text-sm text-stone-500 mt-1"><?=count($staffList)?> petugas terdaftar</p></div>
 <a href="index.php?page=petugas&add=1" class="btn-primary">＋ Tambah Petugas</a>
</div>
<?php if(isset($_GET['added'])): ?><div class="notice-success">Petugas baru berhasil ditambahkan.</div><?php endif; ?>
<?php if(isset($_GET['saved'])): ?><div class="notice-success">Data petugas berhasil diperbarui.</div><?php endif; ?>
<?php if(isset($_GET['deleted'])): ?><div class="notice-success">Petugas berhasil dihapus.</div><?php endif; ?>
<?php if($error): ?><div class="notice-error"><?=e($error)?></div><?php endif; ?>
<?php if(isset($_GET['add']) || $editStaff || $error): ?>
<form method="post" class="bg-white border border-stone-200 rounded-2xl p-6 mb-7 grid md:grid-cols-2 gap-4">
<input type="hidden" name="id_petugas" value="<?=e($editStaff['id_petugas']??'')?>">
<h3 class="md:col-span-2 text-xl font-serif"><?= $editStaff?'Edit petugas':'Tambah petugas baru'?></h3>
<label class="text-sm font-medium">Nama petugas<input name="nama_petugas" required value="<?=e($editStaff['nama_petugas']??($_POST['nama_petugas']??''))?>" class="field-input"></label>
<label class="text-sm font-medium">Nomor HP<input name="no_hp" value="<?=e($editStaff['no_hp']??($_POST['no_hp']??''))?>" class="field-input"></label>
<label class="md:col-span-2 text-sm font-medium">Alamat<textarea name="alamat" rows="2" class="field-input"><?=e($editStaff['alamat']??($_POST['alamat']??''))?></textarea></label>
<label class="md:col-span-2 text-sm font-medium">Password <?= $editStaff?'(kosongkan jika tidak ingin mengubah)':'' ?><input name="password" type="password" <?= $editStaff?'':'required'?> class="field-input" placeholder="Masukkan password"></label>
<div class="md:col-span-2 flex gap-3"><button name="save_staff" class="btn-primary">Simpan Petugas</button><a href="index.php?page=petugas" class="btn-secondary">Batal</a></div>
</form>
<?php endif; ?>
<div class="bg-white border border-stone-200 rounded-2xl overflow-hidden">
<div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-[#eadccc]"><tr><th class="text-left p-4">Nama</th><th class="text-left p-4">Alamat</th><th class="text-left p-4">No. HP</th><th class="text-left p-4">Aksi</th></tr></thead><tbody>
<?php foreach($staffList as $staff): ?><tr class="border-t border-stone-100"><td class="p-4 font-semibold"><?=e($staff['nama_petugas'])?><?=((int)$staff['id_petugas']===(int)currentStaff()['id'])?' (Anda)':''?></td><td class="p-4"><?=e($staff['alamat'])?></td><td class="p-4"><?=e($staff['no_hp'])?></td><td class="p-4"><div class="flex gap-3"><a class="text-[#805337] font-semibold" href="index.php?page=petugas&edit=<?=$staff['id_petugas']?>">Edit</a><form method="post" onsubmit="return confirm('Hapus petugas ini?')"><input type="hidden" name="id_petugas" value="<?=$staff['id_petugas']?>"><button name="delete_staff" class="text-red-600 font-semibold">Hapus</button></form></div></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
