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
?>

$hasil = mysqli_query(
        $koneksi,
        'SELECT k.nama_kapal, j.tanggal, j.asal, j.tujuan, j.jam_berangkat, j.jam_tiba, j.harga, j.status
        FROM jadwal j
        JOIN kapal k ON j.id_kapal = k.id_kapal
        ORDER BY j.tanggal'
    );

    if (!$hasil) {
        $errorTabel = mysqli_error($koneksi);
    }