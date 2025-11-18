<?php
session_start();
include 'koneksi.php';

$id_produk = $_POST['id_produk'];
$jumlah    = $_POST['jumlah'];

// Simpan data ke session keranjang
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Jika produk sudah ada di keranjang, tambahkan jumlahnya
if (isset($_SESSION['keranjang'][$id_produk])) {
    $_SESSION['keranjang'][$id_produk] += $jumlah;
} else {
    $_SESSION['keranjang'][$id_produk] = $jumlah;
}

echo "<script>alert('Produk berhasil ditambahkan ke keranjang!');</script>";
echo "<script>location='keranjang.php';</script>";
?>
