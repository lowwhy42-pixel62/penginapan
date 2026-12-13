<?php
require 'config.php';
need_login();
$judul = 'Booking';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'tambah') {
        $kamar = q($pdo, "SELECT * FROM kamar WHERE id=?", [$_POST['kamar_id']])->fetch();
        $malam = max(1, (strtotime($_POST['checkout']) - strtotime($_POST['checkin'])) / 86400);
        if (!$kamar || $_POST['checkout'] <= $_POST['checkin']) {
            flash('Tanggal check-out harus setelah check-in.');
        } else {
            $bentrok = one($pdo, "SELECT COUNT(*) FROM booking WHERE kamar_id=? AND status IN ('pending','confirmed','checkin') AND checkin < ? AND checkout > ?",
                [$kamar['id'], $_POST['checkout'], $_POST['checkin']]);
            if ($bentrok) {
                flash('Kamar ' . $kamar['nomor'] . ' sudah dibooking pada tanggal tersebut.');
            } else {
                $kode = 'BK-' . str_pad(one($pdo, "SELECT COALESCE(MAX(id),0)+1 FROM booking"), 4, '0', STR_PAD_LEFT);
                q($pdo, "INSERT INTO booking (kode,tamu_id,kamar_id,checkin,checkout,total,status,catatan) VALUES (?,?,?,?,?,?,?,?)",
                    [$kode, $_POST['tamu_id'], $kamar['id'], $_POST['checkin'], $_POST['checkout'], $malam * $kamar['harga'], 'pending', $_POST['catatan']]);
                log_aktivitas($pdo, 'Booking baru', "$kode - Kamar {$kamar['nomor']}", 'booking');
                flash("Booking $kode berhasil dibuat.");
            }
        }
    } elseif ($aksi === 'status') {
        $b = q($pdo, "SELECT b.*, k.nomor, t.nama FROM booking b JOIN kamar k ON k.id=b.kamar_id JOIN tamu t ON t.id=b.tamu_id WHERE b.id=?", [$_POST['id']])->fetch();
        $st = $_POST['status'];
        if ($b && in_array($st, ['confirmed','checkin','checkout','cancelled'])) {
            q($pdo, "UPDATE booking SET status=? WHERE id=?", [$st, $b['id']]);
            if ($st === 'checkin')  { q($pdo, "UPDATE kamar SET status='terisi' WHERE id=?", [$b['kamar_id']]);      log_aktivitas($pdo, 'Check-in baru', "{$b['nama']} - Kamar {$b['nomor']}", 'checkin'); }
            if ($st === 'checkout') { q($pdo, "UPDATE kamar SET status='dibersihkan' WHERE id=?", [$b['kamar_id']]); log_aktivitas($pdo, 'Check-out', "{$b['nama']} - Kamar {$b['nomor']}", 'checkout'); }
            if ($st === 'confirmed') log_aktivitas($pdo, 'Booking dikonfirmasi', $b['kode'] . ' - ' . $b['nama'], 'booking');
            if ($st === 'cancelled') log_aktivitas($pdo, 'Booking dibatalkan', $b['kode'] . ' - ' . $b['nama'], 'booking');
            flash("Status {$b['kode']} diubah menjadi $st.");
        }
    } elseif ($aksi === 'hapus') {
        q($pdo, "DELETE FROM booking WHERE id=?", [$_POST['id']]);
        flash('Booking dihapus.');
    }
    header('Location: booking.php'); exit;
}

$f = $_GET['status'] ?? '';
$sql = "SELECT b.*, t.nama, k.nomor, k.tipe FROM booking b JOIN tamu t ON t.id=b.tamu_id JOIN kamar k ON k.id=b.kamar_id";
$data = $f ? q($pdo, "$sql WHERE b.status=? ORDER BY b.checkin DESC", [$f])->fetchAll() : q($pdo, "$sql ORDER BY b.checkin DESC")->fetchAll();
$tamu = q($pdo, "SELECT id,nama FROM tamu ORDER BY nama")->fetchAll();
$kamar = q($pdo, "SELECT id,nomor,tipe,harga FROM kamar WHERE status<>'maintenance' ORDER BY nomor")->fetchAll();

include 'inc/header.php';
?>
<h1>Booking</h1>
<p class="muted">Buat booking baru dan ubah status tamu: konfirmasi, check-in, check-out, atau batal.</p>

<section class="panel">
  <h4>Booking baru</h4>
  <form method="post" class="form-grid">
    <input type="hidden" name="aksi" value="tambah">
    <div><label>Tamu</label><select name="tamu_id" required><?php foreach ($tamu as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['nama']) ?></option><?php endforeach; ?></select></div>
    <div><label>Kamar</label><select name="kamar_id" required><?php foreach ($kamar as $k): ?><option value="<?= $k['id'] ?>"><?= e($k['nomor'] . ' - ' . $k['tipe'] . ' (' . rp($k['harga']) . ')') ?></option><?php endforeach; ?></select></div>
    <div><label>Check-in</label><input type="date" name="checkin" value="<?= date('Y-m-d') ?>" required></div>
    <div><label>Check-out</label><input type="date" name="checkout" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required></div>
    <div class="lebar"><label>Catatan</label><input name="catatan" maxlength="255"></div>
    <div><button class="btn primary">Simpan booking</button></div>
  </form>
</section>

<div class="chips" style="margin:16px 0">
  <a href="booking.php" class="<?= $f === '' ? 'aktif' : '' ?>">Semua</a>
  <?php foreach (['pending','confirmed','checkin','checkout','cancelled'] as $s): ?>
    <a href="?status=<?= $s ?>" class="<?= $f === $s ? 'aktif' : '' ?>"><?= ucfirst($s) ?></a>
  <?php endforeach; ?>
</div>

<section class="panel scroll">
<table>
  <tr><th>Kode</th><th>Tamu</th><th>Kamar</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
  <?php foreach ($data as $b): ?>
  <tr>
    <td><?= e($b['kode']) ?></td><td><?= e($b['nama']) ?></td><td><?= e($b['nomor'] . ' (' . $b['tipe'] . ')') ?></td>
    <td><?= tgl($b['checkin']) ?></td><td><?= tgl($b['checkout']) ?></td><td><?= rp($b['total']) ?></td>
    <td><span class="badge <?= e($b['status']) ?>"><?= e($b['status']) ?></span></td>
    <td class="aksi">
      <?php
      $next = ['pending'=>[['confirmed','Konfirmasi']], 'confirmed'=>[['checkin','Check-in']], 'checkin'=>[['checkout','Check-out']]][$b['status']] ?? [];
      if (in_array($b['status'], ['pending','confirmed'])) $next[] = ['cancelled','Batal'];
      foreach ($next as [$st, $lbl]): ?>
        <form method="post"><input type="hidden" name="aksi" value="status"><input type="hidden" name="id" value="<?= $b['id'] ?>"><input type="hidden" name="status" value="<?= $st ?>"><button class="btn sm"><?= $lbl ?></button></form>
      <?php endforeach; ?>
      <form method="post" onsubmit="return confirm('Hapus booking ini?')"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="btn sm danger">Hapus</button></form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$data): ?><tr><td colspan="8" class="muted">Belum ada booking. Buat booking pertama di formulir di atas.</td></tr><?php endif; ?>
</table>
</section>
<?php include 'inc/footer.php'; ?>
