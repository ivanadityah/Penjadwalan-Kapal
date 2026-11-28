<?php
// ============================================================
// ujian_kompetensi/kapal_hapus.php
// TUGAS SISWA (nilai bonus) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENGHAPUS data kapal.
// Alur yang benar:
//   1. Ambil id_kapal dari $_GET['id'] untuk menampilkan konfirmasi.
//   2. Tampilkan pesan: "Yakin hapus kapal ini?" + form konfirmasi (POST).
//   3. Saat form di-submit (POST), CEK DULU apakah kapal sudah dipakai:
//        SELECT COUNT(*) FROM jadwal WHERE id_kapal = ?
//   4. Kalau COUNT > 0, TOLAK (tampilkan: kapal sudah dipakai di jadwal).
//   5. Kalau COUNT = 0, baru jalankan DELETE (prepared statement),
//      lalu arahkan kembali ke kapal.php?status=simpan.
//
// Ingat: aksi hapus memakai POST, bukan link GET.
// Contoh pola: lihat kasirsmk/supplier_hapus.php.
// ============================================================
require __DIR__ . '/config/database.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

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

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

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

    if ((int) $cekJadwal['jumlah'] > 0) {

        $error = 'Kapal tidak dapat dihapus karena sudah dipakai di jadwal!';

    } else {

        // Hapus data kapal
        $stmt = mysqli_prepare(
            $koneksi,
            'DELETE FROM kapal WHERE id_kapal = ?'
        );

        mysqli_stmt_bind_param($stmt, 'i', $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

            header('Location: kapal.php?status=simpan');
            exit;
        } else {
            $error = 'Gagal menghapus kapal: ' .
                     mysqli_stmt_error($stmt);

            mysqli_stmt_close($stmt);
        }
    }
}

$judul = 'Hapus Kapal';
$halaman = 'kapal';

require __DIR__ . '/partials/header.php';
?>

<div class="mb-3">
    <h1 class="h3">Hapus Data Kapal</h1>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">

        <p>Yakin hapus kapal ini?</p>

        <table class="table">
            <tr>
                <th>Kode Kapal</th>
                <td><?= htmlspecialchars($kapal['kode_kapal']) ?></td>
            </tr>
            <tr>
                <th>Nama Kapal</th>
                <td><?= htmlspecialchars($kapal['nama_kapal']) ?></td>
            </tr>
            <tr>
                <th>Jenis Kapal</th>
                <td><?= htmlspecialchars($kapal['jenis']) ?></td>
            </tr>
        </table>

        <form method="post" action="kapal_hapus.php?id=<?= $id ?>">
            <input type="hidden" name="id" value="<?= $id ?>">

            <button type="submit" class="btn btn-danger">
                Ya, Hapus Kapal
            </button>

            <a href="kapal.php" class="btn btn-secondary">
                Batal
            </a>
        </form>

    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>