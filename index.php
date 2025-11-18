<?php
// Hubungkan ke database
include 'koneksi.php'; // pastikan file koneksi.php sudah benar

// Jalankan query ambil semua data dari tabel 'kue'
$query = mysqli_query($koneksi, "SELECT * FROM kue");

// Periksa jika query gagal
if (!$query) {
    die("Query error: " . mysqli_error($koneksi));
}

// Tampilkan data produk
while ($data = mysqli_fetch_array($query)) {
    echo "<div style='margin-bottom: 20px;'>";
    echo "<h3>" . htmlspecialchars($data['nama_produk']) . "</h3>";
    echo "<p>Harga: Rp " . number_format($data['harga'], 0, ',', '.') . "</p>";
    echo "<img src='gambar/" . htmlspecialchars($data['gambar']) . "' width='150'><br>";
    echo "<a href='detail.php?id=" . urlencode($data['id_produk']) . "'>Lihat Detail</a>";
    echo "</div><hr>";
}
?>
