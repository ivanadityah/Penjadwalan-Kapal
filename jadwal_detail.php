<?php
// ============================================================
// ujian_kompetensi/jadwal_detail.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENAMPILKAN DETAIL SATU JADWAL.
// Alur yang benar:
//   1. Ambil id_jadwal dari $_GET['id'].
//   2. SELECT satu baris jadwal + JOIN tabel kapal (prepared statement)
//      supaya bisa menampilkan nama_kapal.
//   3. Tampilkan seluruh kolom jadwal dalam tabel detail.
//   4. Tambahkan tombol "Kembali" ke jadwal.php.
//
// Contoh pola: lihat contoh.php (bagian DETAIL).
// ============================================================
require __DIR__ . '/config/database.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare(
    $koneksi,
    'SELECT j.*, k.kode_kapal, k.nama_kapal, k.jenis, k.kapasitas
     FROM jadwal j
     JOIN kapal k ON j.id_kapal = k.id_kapal
     WHERE j.id_jadwal = ?'
);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$j = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

$warna = ['terjadwal' => 'primary', 'berangkat' => 'warning', 'selesai' => 'success', 'batal' => 'danger'];

$judul   = 'Detail Jadwal';
$halaman = 'jadwal';
require __DIR__ . '/partials/header.php';
?>

<?php if (!$j): ?>
  <div class="alert alert-warning">Jadwal tidak ditemukan.</div>
  <a class="btn btn-outline-secondary" href="jadwal.php">&laquo; Kembali ke daftar</a>
<?php else: ?>
  <h1 class="h3 mb-3">Detail Jadwal #<?= (int) $j['id_jadwal'] ?></h1>

  <div class="card">
    <div class="card-body">
      <table class="table mb-0">
        <tr>
          <th class="w-25">Kapal</th>
          <td><?= htmlspecialchars($j['nama_kapal']) ?> (<code><?= htmlspecialchars($j['kode_kapal']) ?></code>)</td>
        </tr>
        <tr>
          <th>Jenis / Kapasitas</th>
          <td><?= htmlspecialchars($j['jenis']) ?> &middot; <?= number_format((int) $j['kapasitas'], 0, ',', '.') ?> penumpang</td>
        </tr>
        <tr><th>Tanggal</th><td><?= date('d-m-Y', strtotime($j['tanggal'])) ?></td></tr>
        <tr><th>Asal</th><td><?= htmlspecialchars($j['asal']) ?></td></tr>
        <tr><th>Tujuan</th><td><?= htmlspecialchars($j['tujuan']) ?></td></tr>
        <tr><th>Jam Berangkat</th><td><?= htmlspecialchars(substr($j['jam_berangkat'], 0, 5)) ?></td></tr>
        <tr><th>Jam Tiba</th><td><?= htmlspecialchars(substr($j['jam_tiba'], 0, 5)) ?></td></tr>
        <tr><th>Harga</th><td>Rp <?= number_format((float) $j['harga'], 0, ',', '.') ?></td></tr>
        <tr>
          <th>Status</th>
          <td>
            <span class="badge text-bg-<?= $warna[$j['status']] ?? 'secondary' ?>">
              <?= htmlspecialchars(ucfirst($j['status'])) ?>
            </span>
          </td>
        </tr>
      </table>
    </div>
  </div>

  <a class="btn btn-outline-secondary mt-3" href="jadwal.php">&laquo; Kembali ke daftar</a>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>