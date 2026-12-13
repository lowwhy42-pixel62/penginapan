<?php
require 'config.php';
need_login();
$judul = 'Data Tamu';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'simpan') {
        $p = [trim($_POST['nama']), trim($_POST['no_identitas']), trim($_POST['telepon']), trim($_POST['email']), trim($_POST['alamat'])];
        if (!empty($_POST['id'])) {
            q($pdo, "UPDATE tamu SET nama=?,no_identitas=?,telepon=?,email=?,alamat=? WHERE id=?", [...$p, $_POST['id']]);
            flash('Data tamu diperbarui.');
        } else {
            q($pdo, "INSERT INTO tamu (nama,no_identitas,telepon,email,alamat) VALUES (?,?,?,?,?)", $p);
            flash('Tamu ditambahkan.');
        }
    } elseif ($aksi === 'hapus') {
        q($pdo, "DELETE FROM tamu WHERE id=?", [$_POST['id']]);
        flash('Tamu dihapus beserta booking-nya.');
    }
    header('Location: tamu.php'); exit;
}

$edit = !empty($_GET['edit']) ? q($pdo, "SELECT * FROM tamu WHERE id=?", [$_GET['edit']])->fetch() : null;
$cari = trim($_GET['cari'] ?? '');
$data = $cari
  ? q($pdo, "SELECT * FROM tamu WHERE nama LIKE ? OR telepon LIKE ? ORDER BY nama", ["%$cari%", "%$cari%"])->fetchAll()
  : q($pdo, "SELECT * FROM tamu ORDER BY nama")->fetchAll();
include 'inc/header.php';
?>
<h1>Data Tamu</h1>
<p class="muted">Simpan data tamu untuk dipakai saat booking.</p>

<section class="panel">
  <h4><?= $edit ? 'Ubah tamu' : 'Tambah tamu' ?></h4>
  <form method="post" class="form-grid">
    <input type="hidden" name="aksi" value="simpan"><input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
    <div><label>Nama</label><input name="nama" required value="<?= e($edit['nama'] ?? '') ?>"></div>
    <div><label>No. identitas (KTP/Paspor)</label><input name="no_identitas" value="<?= e($edit['no_identitas'] ?? '') ?>"></div>
    <div><label>Telepon</label><input name="telepon" value="<?= e($edit['telepon'] ?? '') ?>"></div>
    <div><label>Email</label><input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>"></div>
    <div class="lebar"><label>Alamat</label><input name="alamat" value="<?= e($edit['alamat'] ?? '') ?>"></div>
    <div><button class="btn primary">Simpan tamu</button> <?php if ($edit): ?><a class="btn" href="tamu.php">Batal</a><?php endif; ?></div>
  </form>
</section>

<form method="get" class="filter" style="margin-top:16px"><input name="cari" placeholder="Cari nama atau telepon" value="<?= e($cari) ?>"><button class="btn">Cari</button></form>

<section class="panel scroll">
<table>
  <tr><th>Nama</th><th>No. identitas</th><th>Telepon</th><th>Email</th><th>Alamat</th><th>Aksi</th></tr>
  <?php foreach ($data as $t): ?>
  <tr>
    <td><b><?= e($t['nama']) ?></b></td><td><?= e($t['no_identitas']) ?></td><td><?= e($t['telepon']) ?></td><td><?= e($t['email']) ?></td><td><?= e($t['alamat']) ?></td>
    <td class="aksi"><a class="btn sm" href="?edit=<?= $t['id'] ?>">Ubah</a>
      <form method="post" onsubmit="return confirm('Hapus tamu ini beserta booking-nya?')"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $t['id'] ?>"><button class="btn sm danger">Hapus</button></form></td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$data): ?><tr><td colspan="6" class="muted">Tamu tidak ditemukan.</td></tr><?php endif; ?>
</table>
</section>
<?php include 'inc/footer.php'; ?>
