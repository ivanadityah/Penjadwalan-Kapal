<?php
// ============================================================
// ujian_kompetensi/kapal_edit.php
// TUGAS SISWA (nilai bonus) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENGUBAH data kapal.
// Alur yang benar:
//   1. Ambil id_kapal dari $_GET['id'].
//   2. SELECT data kapal berdasarkan id (prepared statement).
//   3. Tampilkan form yang SUDAH TERISI .
//   4. Saat form di-submit (POST), jalankan UPDATE (prepared statement),
//      lalu arahkan kembali ke kapal.php?status=simpan.
//
// Contoh pola: lihat kasirsmk/produk_edit.php dan contoh.php.
// ============================================================
require __DIR__ . '/config/database.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: kapal.php');
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    'SELECT * FROM kapal WHERE id_kapal = ?'
);

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$kapal = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($stmt);

if (!$kapal) {
    header('Location: kapal.php');
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    'SELECT COUNT(*) AS jumlah
     FROM jadwal
     WHERE id_kapal = ?'
);

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$cekJadwal = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($stmt);

$sudahAdaJadwal = (int) $cekJadwal['jumlah'] > 0;

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($sudahAdaJadwal) {
        $error = 'Kapal tidak dapat diubah karena sudah digunakan dalam jadwal!';
    } else {

        $kode_kapal = trim($_POST['kode_kapal'] ?? '');
        $nama_kapal = trim($_POST['nama_kapal'] ?? '');
        $jenis      = trim($_POST['jenis'] ?? '');
        $kapasitas  = (int) ($_POST['kapasitas'] ?? 0);
        $status     = $_POST['status'] ?? '';

        if (
            $kode_kapal === '' ||
            $nama_kapal === '' ||
            $jenis === '' ||
            $kapasitas <= 0 ||
            !in_array($status, ['aktif', 'perbaikan', 'nonaktif'], true)
        ) {
            $error = 'Semua data harus diisi dengan benar!';
        } else {

            $stmt = mysqli_prepare(
                $koneksi,
                'UPDATE kapal
                 SET kode_kapal = ?,
                     nama_kapal = ?,
                     jenis = ?,
                     kapasitas = ?,
                     status = ?
                 WHERE id_kapal = ?'
            );

            mysqli_stmt_bind_param(
                $stmt,
                'sssisi',
                $kode_kapal,
                $nama_kapal,
                $jenis,
                $kapasitas,
                $status,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);

                header('Location: kapal.php?status=simpan');
                exit;
            } else {
                $error = 'Gagal mengubah data kapal: ' .
                         mysqli_stmt_error($stmt);

                mysqli_stmt_close($stmt);
            }
        }

        $kapal['kode_kapal'] = $kode_kapal;
        $kapal['nama_kapal'] = $nama_kapal;
        $kapal['jenis'] = $jenis;
        $kapal['kapasitas'] = $kapasitas;
        $kapal['status'] = $status;
    }
}

$judul = 'Edit Kapal';
$halaman = 'kapal';

require __DIR__ . '/partials/header.php';
?>

<div class="mb-3">
    <h1 class="h3">Edit Data Kapal</h1>
    <p class="text-secondary">
        Ubah informasi kapal di bawah ini.
    </p>
</div>

<?php if ($sudahAdaJadwal): ?>

    <div class="alert alert-danger">
        <strong>Data kapal tidak dapat diubah!</strong>
        <p class="mb-0">
            Kapal ini sudah digunakan dalam
            <?= (int) $cekJadwal['jumlah'] ?> jadwal.
            Hapus atau pindahkan jadwal terlebih dahulu
            sebelum mengubah data kapal.
        </p>
    </div>

    <a href="kapal.php" class="btn btn-secondary">
        Kembali
    </a>

<?php else: ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">

            <form method="post" action="kapal_edit.php?id=<?= $id ?>">

                <div class="mb-3">
                    <label class="form-label">Kode Kapal</label>
                    <input
                        type="text"
                        name="kode_kapal"
                        class="form-control"
                        value="<?= htmlspecialchars($kapal['kode_kapal']) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Kapal</label>
                    <input
                        type="text"
                        name="nama_kapal"
                        class="form-control"
                        value="<?= htmlspecialchars($kapal['nama_kapal']) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kapal</label>
                    <input
                        type="text"
                        name="jenis"
                        class="form-control"
                        value="<?= htmlspecialchars($kapal['jenis']) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kapasitas</label>
                    <input
                        type="number"
                        name="kapasitas"
                        class="form-control"
                        value="<?= htmlspecialchars((string) $kapal['kapasitas']) ?>"
                        min="1"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>

                        <option value="aktif"
                            <?= $kapal['status'] === 'aktif' ? 'selected' : '' ?>>
                            Aktif
                        </option>

                        <option value="perbaikan"
                            <?= $kapal['status'] === 'perbaikan' ? 'selected' : '' ?>>
                            Perbaikan
                        </option>

                        <option value="nonaktif"
                            <?= $kapal['status'] === 'nonaktif' ? 'selected' : '' ?>>
                            Nonaktif
                        </option>

                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="kapal.php" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>