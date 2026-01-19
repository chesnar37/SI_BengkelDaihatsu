<?php
include '../koneksi.php';

$no_pkb = $_GET['no_pkb'];
$id = $_GET['id'];

// Cek dulu apakah data ada
$cek = mysqli_query($conn, "SELECT * FROM detail_pkb WHERE no_pkb = '$no_pkb' AND id_pekerjaan_sparepart = '$id'");
if (mysqli_num_rows($cek) == 0) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='detailpkb-lihat.php';</script>";
    exit;
}

// Proses hapus
$hapus = mysqli_query($conn, "DELETE FROM detail_pkb WHERE no_pkb = '$no_pkb' AND id_pekerjaan_sparepart = '$id'");

if ($hapus) {
    echo "<script>alert('Data berhasil dihapus'); window.location.href='detailpkb-lihat.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data'); window.location.href='detailpkb-lihat.php';</script>";
}
?>
