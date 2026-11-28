<?php
// ============================================================
// ujian_kompetensi/laporan_jadwal.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MEMBUAT LAPORAN JADWAL.
// Alur yang benar:
//   1. require config/database.php.
//   2. SELECT daftar kapal untuk dropdown filter.
//   3. SELECT jadwal + JOIN kapal; bila filter kapal dipilih,
//      tambahkan WHERE id_kapal = ? (prepared statement).
//   4. Tampilkan tabel laporan + total pendapatan (SUM harga).
//   5. Tambahkan tombol "Cetak" (window.print()).
//
// Contoh pola: lihat contoh_laporan.php (filter + JOIN + total + cetak).
// ============================================================
require __DIR__ . '/config/database.php';

// Filter kapal dari URL (0 = semua kapal)
$filterId = (int) ($_GET['id_kapal'] ?? 0);

// 2. Dropdown filter: semua kapal
$daftarKapal = [];
$hasil = mysqli_query($koneksi, 'SELECT id_kapal, kode_kapal, nama_kapal FROM kapal ORDER BY nama_kapal');
while ($hasil && $b = mysqli_fetch_assoc($hasil)) {
    $daftarKapal[] = $b;
}

// 3. SELECT jadwal + JOIN kapal, difilter bila kapal dipilih (prepared statement)
$stmt = mysqli_prepare(
    $koneksi,
    'SELECT j.id_jadwal, k.nama_kapal, j.tanggal, j.asal, j.tujuan,
            j.jam_berangkat, j.jam_tiba, j.harga, j.status
     FROM jadwal j
     JOIN kapal k ON j.id_kapal = k.id_kapal
     WHERE (? = 0 OR j.id_kapal = ?)
     ORDER BY j.tanggal, j.jam_berangkat'
);
mysqli_stmt_bind_param($stmt, 'ii', $filterId, $filterId);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$daftar = [];
while ($b = mysqli_fetch_assoc($hasil)) {
    $daftar[] = $b;
}
mysqli_stmt_close($stmt);

// 4. Total pendapatan: SUM(harga) dengan filter yang sama
$stmt = mysqli_prepare(
    $koneksi,
    'SELECT COALESCE(SUM(harga), 0) AS total FROM jadwal WHERE (? = 0 OR id_kapal = ?)'
);
mysqli_stmt_bind_param($stmt, 'ii', $filterId, $filterId);
mysqli_stmt_execute($stmt);
$total = (float) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
mysqli_stmt_close($stmt);

// Nama kapal terpilih (untuk judul laporan)
$namaFilter = 'Semua Kapal';
foreach ($daftarKapal as $k) {
    if ((int) $k['id_kapal'] === $filterId) {
        $namaFilter = $k['nama_kapal'];
    }
}

$judul   = 'Laporan Jadwal';
$halaman = 'laporan';
require __DIR__ . '/partials/header.php';
?>

<div class="d-print-none d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Laporan Jadwal</h1>
  <!-- 5. Tombol cetak -->
  <button class="btn btn-outline-primary" type="button" onclick="window.print()">Cetak</button>
</div>

<!-- Filter kapal -->
<div class="card mb-4 d-print-none">
  <div class="card-body">
    <form method="get" action="laporan_jadwal.php" class="row g-2 align-items-end">
      <div class="col-md-6">
        <label class="form-label" for="id_kapal">Filter Kapal</label>
        <select class="form-select" id="id_kapal" name="id_kapal">
          <option value="0">-- semua kapal --</option>
          <?php foreach ($daftarKapal as $k): ?>
            <option value="<?= (int) $k['id_kapal'] ?>" <?= $filterId === (int) $k['id_kapal'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($k['kode_kapal'] . ' — ' . $k['nama_kapal']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Tampilkan</button>
        <a class="btn btn-outline-secondary" href="laporan_jadwal.php">Reset</a>
      </div>
    </form>
  </div>
</div>

<!-- Judul laporan (ikut tercetak) -->
<div class="mb-3">
  <h2 class="h5 mb-1">Laporan Jadwal Keberangkatan Kapal</h2>
  <div class="text-secondary small">
    Kapal: <?= htmlspecialchars($namaFilter) ?> &middot; Dicetak: <?= date('d-m-Y') ?>
  </div>
</div>

<!-- Tabel laporan -->
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th>No</th>
          <th>Kapal</th>
          <th>Tanggal</th>
          <th>Asal</th>
          <th>Tujuan</th>
          <th>Berangkat</th>
          <th>Tiba</th>
          <th>Status</th>
          <th class="text-end">Harga</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($daftar) === 0): ?>
          <tr><td colspan="9" class="text-center text-secondary py-4">Belum ada data.</td></tr>
        <?php else: ?>
          <?php $no = 1; foreach ($daftar as $j): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($j['nama_kapal']) ?></td>
              <td><?= date('d-m-Y', strtotime($j['tanggal'])) ?></td>
              <td><?= htmlspecialchars($j['asal']) ?></td>
              <td><?= htmlspecialchars($j['tujuan']) ?></td>
              <td><?= htmlspecialchars(substr($j['jam_berangkat'], 0, 5)) ?></td>
              <td><?= htmlspecialchars(substr($j['jam_tiba'], 0, 5)) ?></td>
              <td><?= htmlspecialchars(ucfirst($j['status'])) ?></td>
              <td class="text-end">Rp <?= number_format((float) $j['harga'], 0, ',', '.') ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
      <tfoot class="table-light">
        <tr>
          <th colspan="8" class="text-end">TOTAL PENDAPATAN</th>
          <th class="text-end">Rp <?= number_format($total, 0, ',', '.') ?></th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>