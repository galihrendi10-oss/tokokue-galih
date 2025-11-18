<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #fff8f0;">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">🍰 Toko Kue Online</a>
  </div>
</nav>

<div class="container mt-5">
  <h3 class="mb-4 text-center">🛒 Keranjang Belanja</h3>

  <?php
  if (empty($_SESSION['keranjang'])) {
      echo "<div class='alert alert-warning text-center'>Keranjang masih kosong!</div>";
  } else {
  ?>

  <table class="table table-bordered text-center">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $total = 0;
      foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
          $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id_produk'");
          $data = mysqli_fetch_array($query);
          $subtotal = $data['harga'] * $jumlah;
          $total += $subtotal;
      ?>
      <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $data['nama_produk']; ?></td>
        <td>Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></td>
        <td><?php echo $jumlah; ?></td>
        <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
        <td><a href="hapus_keranjang.php?id=<?php echo $id_produk; ?>" class="btn btn-danger btn-sm">Hapus</a></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>

  <div class="text-end">
    <h4>Total Belanja: <span class="text-danger">Rp <?php echo number_format($total, 0, ',', '.'); ?></span></h4>
    <a href="index.php" class="btn btn-secondary">← Lanjut Belanja</a>
    <a href="checkout.php" class="btn btn-success">Checkout</a>
  </div>

  <?php } ?>
</div>

<footer class="bg-dark text-white text-center p-3 mt-4">
  <p>&copy; <?php echo date('Y'); ?> Toko Kue Online</p>
</footer>

</body>
</html>
