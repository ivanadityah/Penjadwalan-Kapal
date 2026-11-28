<?php
// ============================================================
// ujian_kompetensi/jadwal_tambah.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENAMBAH jadwal baru.
// Alur yang benar:
//   1. require config/database.php.
//   2. SELECT daftar kapal untuk mengisi dropdown (SELECT).
//   3. Tampilkan form: pilih kapal (dropdown), asal, tujuan, tanggal
//      (type=date), jam_berangkat, jam_tiba (type=time), harga, status.
//   4. Validasi: kapal wajib dipilih, tanggal & jam wajib diisi.
//   5. Saat submit (POST), jalankan INSERT (prepared statement),
//      lalu arahkan kembali ke jadwal.php?status=simpan.
//
// Contoh pola: lihat contoh.php (bagian form tambah + dropdown).
// ============================================================
require __DIR__ . '/config/database.php';

$errors       = [];
$idKapal      = '';
$asal         = '';
$tujuan       = '';
$tanggal      = '';
$jamBerangkat = '';
$jamTiba      = '';
$harga        = '';
$status       = 'terjadwal';

$daftarKapal = [];
$hasil = mysqli_query($koneksi,
    "SELECT id_kapal, kode_kapal, nama_kapal FROM kapal WHERE status = 'aktif' ORDER BY nama_kapal");
while ($hasil && $b = mysqli_fetch_assoc($hasil)) {
    $daftarKapal[] = $b;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idKapal      = trim($_POST['id_kapal'] ?? '');
    $asal         = trim($_POST['asal'] ?? '');
    $tujuan       = trim($_POST['tujuan'] ?? '');
    $tanggal      = trim($_POST['tanggal'] ?? '');
    $jamBerangkat = trim($_POST['jam_berangkat'] ?? '');
    $jamTiba      = trim($_POST['jam_tiba'] ?? '');
    $harga        = trim($_POST['harga'] ?? '');
    $status       = $_POST['status'] ?? 'terjadwal';

    if ($idKapal === '')      $errors[] = 'Kapal wajib dipilih.';
    if ($asal === '')         $errors[] = 'Asal wajib diisi.';
    if ($tujuan === '')       $errors[] = 'Tujuan wajib diisi.';
    if ($tanggal === '')      $errors[] = 'Tanggal wajib diisi.';
    if ($jamBerangkat === '') $errors[] = 'Jam berangkat wajib diisi.';
    if ($jamTiba === '')      $errors[] = 'Jam tiba wajib diisi.';
    if ($harga === '' || !is_numeric($harga) || $harga < 0) {
        $errors[] = 'Harga harus berupa angka (minimal 0).';
    }
    if (!in_array($status, ['terjadwal', 'berangkat', 'selesai', 'batal'], true)) {
        $errors[] = 'Status tidak valid.';
    }

    if (count($errors) === 0) {
        $idKapalInt = (int) $idKapal;
        $hargaNum   = (float) $harga;

        $stmt = mysqli_prepare($koneksi,
            'INSERT INTO jadwal (id_kapal, asal, tujuan, tanggal, jam_berangkat, jam_tiba, harga, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'isssssds',
            $idKapalInt, $asal, $tujuan, $tanggal, $jamBerangkat, $jamTiba, $hargaNum, $status);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: jadwal.php?status=simpan');
            exit;
        }
        $errors[] = 'Gagal menyimpan: ' . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    }
}
$judul   = 'Tambah Jadwal';
$halaman = 'jadwal';
require __DIR__ . '/partials/header.php';
?>

<h1 class="h3 mb-3">Tambah Jadwal</h1>

<?php if (count($errors) > 0): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errors as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" action="jadwal_tambah.php">
      <div class="row g-3">

        <div class="col-md-6">
          <label class="form-label" for="id_kapal">Kapal</label>
          <select class="form-select" id="id_kapal" name="id_kapal" required>
            <option value="">-- pilih kapal --</option>
            <?php foreach ($daftarKapal as $k): ?>
              <option value="<?= (int) $k['id_kapal'] ?>"
                <?= $idKapal === (string) $k['id_kapal'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($k['kode_kapal'] . ' — ' . $k['nama_kapal']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label" for="tanggal">Tanggal</label>
          <input class="form-control" type="date" id="tanggal" name="tanggal"
                 value="<?= htmlspecialchars($tanggal) ?>" required>
        </div>

        <div class="col-md-3">
          <label class="form-label" for="harga">Harga (Rp)</label>
          <input class="form-control" type="number" id="harga" name="harga"
                 min="0" step="1000" value="<?= htmlspecialchars($harga) ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label" for="asal">Asal</label>
          <input class="form-control" type="text" id="asal" name="asal" maxlength="50"
                 value="<?= htmlspecialchars($asal) ?>" placeholder="Contoh: Tanjung Priok" required>
        </div>

        <div class="col-md-6">
          <label class="form-label" for="tujuan">Tujuan</label>
          <input class="form-control" type="text" id="tujuan" name="tujuan" maxlength="50"
                 value="<?= htmlspecialchars($tujuan) ?>" placeholder="Contoh: Belawan" required>
        </div>

        <div class="col-md-3">
          <label class="form-label" for="jam_berangkat">Jam Berangkat</label>
          <input class="form-control" type="time" id="jam_berangkat" name="jam_berangkat"
                 value="<?= htmlspecialchars($jamBerangkat) ?>" required>
        </div>

        <div class="col-md-3">
          <label class="form-label" for="jam_tiba">Jam Tiba</label>
          <input class="form-control" type="time" id="jam_tiba" name="jam_tiba"
                 value="<?= htmlspecialchars($jamTiba) ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label d-block">Status</label>
          <?php foreach (['terjadwal', 'berangkat', 'selesai', 'batal'] as $s): ?>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="status"
                     id="st_<?= $s ?>" value="<?= $s ?>" <?= $status === $s ? 'checked' : '' ?>>
              <label class="form-check-label" for="st_<?= $s ?>"><?= ucfirst($s) ?></label>
            </div>
          <?php endforeach; ?>
        </div>

      </div>

      <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-outline-secondary" href="jadwal.php">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>