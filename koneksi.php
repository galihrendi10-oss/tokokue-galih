<?php
$koneksi = mysqli_connect("localhost", "root", "12345", "tokokue");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
