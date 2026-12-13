<?php
require 'config.php';
need_login();
$judul = 'Manajemen Kamar';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    try {
        if ($aksi === 'simpan') {
            $p = [trim($_POST['nomor']), trim($_POST['tipe']), (int)$_POST['lantai'], (int)$_POST['kapasitas'], (int)$_POST['harga'], $_POST['status']];
            if (!empty($_POST['id'])) {
                q($pdo, "UPDATE kamar SET nomor=?,tipe=?,lantai=?,kapasitas=?,harga=?,status=? WHERE id=?", [...$p, $_POST['id']]);
                flash('Data kamar diperbarui.');
            } else {
                q($pdo, "INSERT INTO kamar (nomor,tipe,lantai,kapasitas,harga,status) VALUES (?,?,?,?,?,?)", $p);
                flash('Kamar ditambahkan.');
            }
        } elseif ($aksi === 'status') {
            q($pdo, "UPDATE kamar SET status=? WHERE id=?", [$_POST['status'], $_POST['id']]);
            $nomor = one($pdo, "SELECT nomor FROM kamar WHERE id=?", [$_POST['id']]);
            if ($_POST['status'] === 'tersedia') log_aktivitas($pdo, "Kamar $nomor dibersihkan", 'Housekeeping selesai', 'kamar');
            flash("Status kamar $nomor diubah.");
        } elseif ($aksi === 'hapus') {
            q($pdo, "DELETE FROM kamar WHERE id=?", [$_POST['id']]);
            flash('Kamar dihapus.');
        }
    } catch (PDOException $ex) {
        flash('Gagal menyimpan: nomor kamar sudah dipakai atau data tidak valid.');
    }
    header('Location: kamar.php'); exit;
}

$edit = !empty($_GET['edit']) ? q($pdo, "SELECT * FROM kamar WHERE id=?", [$_GET['edit']])->fetch() : null;
$data = q($pdo, "SELECT * FROM kamar ORDER BY nomor")->fetchAll();
$stt = ['tersedia','terisi','dibersihkan','maintenance'];
include 'inc/header.php';
?>
<h1>Manajemen Kamar</h1>
<p class="muted">Tambah kamar, atur harga, dan perbarui status kamar.</p>

<section class="panel">
  <h4><?= $edit ? 'Ubah kamar ' . e($edit['nomor']) : 'Tambah kamar' ?></h4>
  <form method="post" class="form-grid">
    <input type="hidden" name="aksi" value="simpan"><input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
    <div><label>Nomor</label><input name="nomor" required value="<?= e($edit['nomor'] ?? '') ?>"></div>
    <div><label>Tipe</label><input name="tipe" required value="<?= e($edit['tipe'] ?? '') ?>" placeholder="Standard / Deluxe / Suite"></div>
    <div><label>Lantai</label><input type="number" name="lantai" min="1" required value="<?= e($edit['lantai'] ?? 1) ?>"></div>
    <div><label>Kapasitas</label><input type="number" name="kapasitas" min="1" required value="<?= e($edit['kapasitas'] ?? 2) ?>"></div>
    <div><label>Harga per malam (Rp)</label><input type="number" name="harga" min="0" required value="<?= e($edit['harga'] ?? '') ?>"></div>
    <div><label>Status</label><select name="status"><?php foreach ($stt as $s): ?><option <?= ($edit['status'] ?? 'tersedia') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
    <div><button class="btn primary">Simpan kamar</button> <?php if ($edit): ?><a class="btn" href="kamar.php">Batal</a><?php endif; ?></div>
  </form>
</section>

<section class="panel scroll" style="margin-top:16px">
<table>
  <tr><th>Nomor</th><th>Tipe</th><th>Lantai</th><th>Kapasitas</th><th>Harga/malam</th><th>Status</th><th>Aksi</th></tr>
  <?php foreach ($data as $k): ?>
  <tr>
    <td><b><?= e($k['nomor']) ?></b></td><td><?= e($k['tipe']) ?></td><td><?= $k['lantai'] ?></td><td><?= $k['kapasitas'] ?> orang</td><td><?= rp($k['harga']) ?></td>
    <td><span class="badge k-<?= e($k['status']) ?>"><?= e($k['status']) ?></span></td>
    <td class="aksi">
      <?php if (in_array($k['status'], ['dibersihkan','maintenance'])): ?>
        <form method="post"><input type="hidden" name="aksi" value="status"><input type="hidden" name="id" value="<?= $k['id'] ?>"><input type="hidden" name="status" value="tersedia"><button class="btn sm">Siap dipakai</button></form>
      <?php endif; ?>
      <a class="btn sm" href="?edit=<?= $k['id'] ?>">Ubah</a>
      <form method="post" onsubmit="return confirm('Hapus kamar ini beserta booking-nya?')"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $k['id'] ?>"><button class="btn sm danger">Hapus</button></form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</section>
<?php include 'inc/footer.php'; ?>
