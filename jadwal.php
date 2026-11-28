<?php
// ============================================================
// ujian_kompetensi/jadwal.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENAMPILKAN DAFTAR JADWAL.
// Alur yang benar:
//   1. require config/database.php.
//   2. SELECT dari tabel jadwal + JOIN tabel kapal
//      (tampilkan nama_kapal, bukan id_kapal).
//   3. Kolom yang wajib tampil: nama kapal, tanggal, asal, tujuan,
//      jam_berangkat, jam_tiba, harga, status.
//   4. Tambahkan tombol "Tambah" (ke jadwal_tambah.php) dan
//      link "Detail" (ke jadwal_detail.php?id=...).
//
// Contoh pola: lihat contoh.php (bagian daftar dengan JOIN).
// ============================================================
require __DIR__ . '/config/database.php';

$hasil = mysqli_query(
    $koneksi,
    'SELECT j.id_jadwal, k.nama_kapal, j.tanggal, j.asal, j.tujuan,
            j.jam_berangkat, j.jam_tiba, j.harga, j.status
     FROM jadwal j
     JOIN kapal k ON j.id_kapal = k.id_kapal
     ORDER BY j.tanggal'
);

$errorTabel = '';
if (!$hasil) {
    $errorTabel = mysqli_error($koneksi);
}

$judul   = 'Jadwal Kapal';
$halaman = 'jadwal';
require __DIR__ . '/partials/header.php';
?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Daftar Jadwal</h5>
    <a class="btn btn-primary btn-sm" href="jadwal_tambah.php">Tambah</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th>Nama Kapal</th>
          <th>Tanggal</th>
          <th>Asal</th>
          <th>Tujuan</th>
          <th>Jam Berangkat</th>
          <th>Jam Tiba</th>
          <th>Harga</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($errorTabel !== ''): ?>
          <tr>
            <td colspan="9" class="text-center text-danger py-4">
              <?= htmlspecialchars($errorTabel) ?>
            </td>
          </tr>
        <?php elseif (mysqli_num_rows($hasil) === 0): ?>
          <tr>
            <td colspan="9" class="text-center text-secondary py-4">Belum ada jadwal.</td>
          </tr>
        <?php else: ?>
          <?php while ($jadwal = mysqli_fetch_assoc($hasil)): ?>
            <tr>
              <td><?= htmlspecialchars($jadwal['nama_kapal']) ?></td>
              <td><?= htmlspecialchars($jadwal['tanggal']) ?></td>
              <td><?= htmlspecialchars($jadwal['asal']) ?></td>
              <td><?= htmlspecialchars($jadwal['tujuan']) ?></td>
              <td><?= htmlspecialchars($jadwal['jam_berangkat']) ?></td>
              <td><?= htmlspecialchars($jadwal['jam_tiba']) ?></td>
              <td>Rp <?= number_format((float) $jadwal['harga'], 0, ',', '.') ?></td>
              <td><?= htmlspecialchars($jadwal['status']) ?></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary"
                   href="jadwal_detail.php?id=<?= urlencode($jadwal['id_jadwal']) ?>">Detail</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>