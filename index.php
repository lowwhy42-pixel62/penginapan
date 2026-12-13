<?php
require 'config.php';
need_login();
$judul = 'Dashboard Hotel';

// Periode
$r = $_GET['r'] ?? 'hari';
$today = date('Y-m-d');
switch ($r) {
    case 'minggu': $d1 = date('Y-m-d', strtotime('monday this week')); $d2 = date('Y-m-d', strtotime('sunday this week')); break;
    case 'bulan':  $d1 = date('Y-m-01'); $d2 = date('Y-m-t'); break;
    case 'tahun':  $d1 = date('Y-01-01'); $d2 = date('Y-12-31'); break;
    default:       $r = 'hari'; $d1 = $d2 = $today;
}
if (!empty($_GET['dari']) && !empty($_GET['sampai'])) { $d1 = $_GET['dari']; $d2 = $_GET['sampai']; $r = 'custom'; }

$checkin   = one($pdo, "SELECT COUNT(*) FROM booking WHERE checkin BETWEEN ? AND ? AND status<>'cancelled'", [$d1,$d2]);
$checkout  = one($pdo, "SELECT COUNT(*) FROM booking WHERE checkout BETWEEN ? AND ? AND status<>'cancelled'", [$d1,$d2]);
$revenue   = one($pdo, "SELECT COALESCE(SUM(total),0) FROM booking WHERE checkin BETWEEN ? AND ? AND status IN ('confirmed','checkin','checkout')", [$d1,$d2]);

$b_total   = one($pdo, "SELECT COUNT(*) FROM booking WHERE checkin BETWEEN ? AND ?", [$d1,$d2]);
$b_conf    = one($pdo, "SELECT COUNT(*) FROM booking WHERE checkin BETWEEN ? AND ? AND status IN ('confirmed','checkin','checkout')", [$d1,$d2]);
$b_pend    = one($pdo, "SELECT COUNT(*) FROM booking WHERE checkin BETWEEN ? AND ? AND status='pending'", [$d1,$d2]);
$b_cancel  = one($pdo, "SELECT COUNT(*) FROM booking WHERE checkin BETWEEN ? AND ? AND status='cancelled'", [$d1,$d2]);

$k_total   = one($pdo, "SELECT COUNT(*) FROM kamar");
$k_sedia   = one($pdo, "SELECT COUNT(*) FROM kamar WHERE status='tersedia'");
$k_isi     = one($pdo, "SELECT COUNT(*) FROM kamar WHERE status='terisi'");
$k_siap    = one($pdo, "SELECT COUNT(*) FROM kamar WHERE status IN ('maintenance','dibersihkan')");
$hunian    = $k_total ? round($k_isi / $k_total * 100, 1) : 0;
$pct = fn($n) => $k_total ? round($n / $k_total * 100, 1) : 0;
$p_isi = $pct($k_isi); $p_sedia = $pct($k_sedia);

// Grafik 7 hari terakhir sampai akhir periode
$end = min($d2, $today) ?: $today;
$hari = []; $max = 1;
for ($i = 6; $i >= 0; $i--) {
    $t = date('Y-m-d', strtotime("$end -$i day"));
    $ci = one($pdo, "SELECT COUNT(*) FROM booking WHERE checkin=? AND status<>'cancelled'", [$t]);
    $co = one($pdo, "SELECT COUNT(*) FROM booking WHERE checkout=? AND status<>'cancelled'", [$t]);
    $hari[] = [date('d/m', strtotime($t)), $ci, $co];
    $max = max($max, $ci, $co);
}
$akt = q($pdo, "SELECT * FROM aktivitas ORDER BY waktu DESC, id DESC LIMIT 6")->fetchAll();
$ikon = ['checkin'=>'⇥','checkout'=>'⇤','kamar'=>'▤','pembayaran'=>'$','booking'=>'✎'];

include 'inc/header.php';
?>
<h1>Dashboard Hotel</h1>
<p class="muted">Ringkasan operasional dan performa penginapan.</p>

<form class="filter" method="get">
  <div class="chips">
    <?php foreach (['hari'=>'Hari ini','minggu'=>'Minggu ini','bulan'=>'Bulan ini','tahun'=>'Tahun ini'] as $k=>$v): ?>
      <a href="?r=<?= $k ?>" class="<?= $r === $k ? 'aktif' : '' ?>"><?= $v ?></a>
    <?php endforeach; ?>
  </div>
  <div class="range">
    <input type="date" name="dari" value="<?= e($d1) ?>"> <span>s/d</span>
    <input type="date" name="sampai" value="<?= e($d2) ?>">
    <button class="btn">Terapkan</button>
  </div>
</form>

<h3 class="seksi">Aktivitas periode ini</h3>
<div class="grid4">
  <div class="stat biru"><small>Check-in</small><b><?= $checkin ?></b><span>tamu masuk</span></div>
  <div class="stat cyan"><small>Check-out</small><b><?= $checkout ?></b><span>tamu keluar</span></div>
  <div class="stat hijau"><small>Tingkat hunian</small><b><?= $hunian ?>%</b><span><?= $k_isi ?> dari <?= $k_total ?> kamar terisi</span></div>
  <div class="stat oranye"><small>Revenue periode</small><b class="kecil"><?= rp($revenue) ?></b><span>booking aktif</span></div>
</div>

<h3 class="seksi">Ringkasan booking (<?= tgl($d1) ?> s/d <?= tgl($d2) ?>)</h3>
<div class="grid4">
  <div class="kartu b-biru"><small>Total booking</small><b><?= $b_total ?></b></div>
  <div class="kartu b-hijau"><small>Booking confirmed</small><b><?= $b_conf ?></b></div>
  <div class="kartu b-kuning"><small>Booking pending</small><b><?= $b_pend ?></b></div>
  <div class="kartu b-merah"><small>Booking cancelled</small><b><?= $b_cancel ?></b></div>
</div>

<h3 class="seksi">Status kamar</h3>
<div class="grid4">
  <div class="kartu b-ungu"><small>Total kamar</small><b><?= $k_total ?></b><em>Kamar aktif terdaftar</em></div>
  <div class="kartu b-hijau"><small>Kamar tersedia</small><b><?= $k_sedia ?></b><em>Siap dipakai</em></div>
  <div class="kartu b-biru"><small>Kamar terisi</small><b><?= $k_isi ?></b><em>Sedang dihuni</em></div>
  <div class="kartu b-merah"><small>Tidak siap</small><b><?= $k_siap ?></b><em>Maintenance / housekeeping</em></div>
</div>

<div class="grid3">
  <section class="panel">
    <h4>Occupancy overview</h4>
    <div class="donut-wrap">
      <div class="donut" style="background:conic-gradient(#2563eb 0 <?= $p_isi ?>%, #10b981 <?= $p_isi ?>% <?= $p_isi + $p_sedia ?>%, #ef4444 <?= $p_isi + $p_sedia ?>% 100%)">
        <div><b><?= $hunian ?>%</b><small>Occupancy</small></div>
      </div>
      <ul class="legend">
        <li><i style="background:#2563eb"></i>Terisi <b><?= $k_isi ?></b></li>
        <li><i style="background:#10b981"></i>Tersedia <b><?= $k_sedia ?></b></li>
        <li><i style="background:#ef4444"></i>Tidak siap <b><?= $k_siap ?></b></li>
      </ul>
    </div>
  </section>

  <section class="panel">
    <h4>Check-in vs check-out (7 hari)</h4>
    <div class="bars">
      <?php foreach ($hari as [$lbl, $ci, $co]): ?>
        <div class="bar-col">
          <div class="pair">
            <span class="bar in" style="height:<?= $ci / $max * 100 ?>%" title="Check-in: <?= $ci ?>"></span>
            <span class="bar out" style="height:<?= $co / $max * 100 ?>%" title="Check-out: <?= $co ?>"></span>
          </div>
          <small><?= $lbl ?></small>
        </div>
      <?php endforeach; ?>
    </div>
    <ul class="legend row"><li><i style="background:#2563eb"></i>Check-in</li><li><i style="background:#10b981"></i>Check-out</li></ul>
  </section>

  <section class="panel">
    <h4>Aktivitas terbaru</h4>
    <ul class="aktivitas">
      <?php foreach ($akt as $a): ?>
        <li><span class="ik <?= e($a['jenis']) ?>"><?= $ikon[$a['jenis']] ?? '•' ?></span>
          <div><b><?= e($a['judul']) ?></b><small><?= e($a['detail']) ?></small></div>
          <time><?= date('H:i', strtotime($a['waktu'])) ?></time></li>
      <?php endforeach; ?>
      <?php if (!$akt): ?><li class="muted">Belum ada aktivitas.</li><?php endif; ?>
    </ul>
  </section>
</div>
<?php include 'inc/footer.php'; ?>
