<?php
session_start();
$koneksi = mysqli_connect("localhost", "root", "", "toko_skincare");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}


$nama_tabel_asli = "";
$daftar_nama_tabel = ['transaksi', 'orders', 'pembelian', 'tb_transaksi', 'transaction', 'tb_pembelian'];

foreach ($daftar_nama_tabel as $tabel) {
    $cek = mysqli_query($koneksi, "SHOW TABLES LIKE '$tabel'");
    if (mysqli_num_rows($cek) > 0) {
        $nama_tabel_asli = $tabel;
        break;
    }
}

if (empty($nama_tabel_asli)) {
    $nama_tabel_asli = "transaksi"; 
}

$total_bayar = isset($_POST['total_bayar']) ? intval($_POST['total_bayar']) : 1850000;
$tanggal_sekarang = date('Y-m-d H:i:s');
$nomor_nota = "INV-2026-00" . rand(1, 9);

$query_simpan = mysqli_query($koneksi, "INSERT INTO $nama_tabel_asli VALUES ('', '$nomor_nota', '$tanggal_sekarang', '$total_bayar', 'Selesai Dibayar')");

header("Location: riwayat_transaksi.php");
exit();
?>