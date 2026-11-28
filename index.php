<?php
// Halaman index sengaja dikosongkan (sesuai ketentuan ujian).
// Silakan isi dengan halaman awal / dashboard aplikasi kalian.
require __DIR__ . '/config/database.php';

$hasil      = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM kapal WHERE status = 'aktif'");
$kapalAktif = (int) mysqli_fetch_assoc($hasil)['jml'];

$hasil = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS jml FROM jadwal
     WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())"
);
$jadwalBulanIni = (int) mysqli_fetch_assoc($hasil)['jml'];

$judul   = 'Dashboard';
$halaman = 'dashboard';
require __DIR__ . '/partials/header.php';
?>

<h1 class="h5 mb-3">Dashboard</h1>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card text-bg-primary border-0 h-100">
      <div class="card-body">
        <div class="text-uppercase small opacity-75">Kapal Aktif</div>
        <div class="display-6 fw-bold"><?= $kapalAktif ?></div>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card text-bg-warning border-0 h-100">
      <div class="card-body">
        <div class="text-uppercase small opacity-75">Jadwal Bulan Ini</div>
        <div class="display-6 fw-bold"><?= $jadwalBulanIni ?></div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>