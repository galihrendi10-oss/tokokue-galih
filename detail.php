<?php
include 'koneksi.php';

$id = $_GET['id']; // ambil id produk dari URL
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Detail Kue - <?php echo $data['nama_produk']; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #fff8f0;">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">🍰 Toko Kue Online</a>
  </div>
</nav>

<div class="container mt-5">
  <div class="row">
    <div class="col-md-5">
      <img src="gambar/<?php echo $data['gambar']; ?>" class="img-fluid rounded shadow">
    </div>
    <div class="col-md-7">
      <h2><?php echo $data['nama_produk']; ?></h2>
      <p class="text-muted"><?php echo $data['deskripsi']; ?></p>
      <h4 class="text-danger">Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></h4>
      <form method="post" action="tambah_keranjang.php">
        <input type="hidden" name="id_produk" value="<?php echo $data['id_produk']; ?>">
        <label>Jumlah:</label>
        <input type="number" name="jumlah" value="1" min="1" class="form-control w-25 mb-3" required>
        <button type="submit" class="btn btn-success">🛒 Tambah ke Keranjang</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>

<footer class="bg-dark text-white text-center p-3 mt-4">
  <p>&copy; <?php echo date('Y'); ?> Toko Kue Online</p>
</footer>

</body>
</html>
