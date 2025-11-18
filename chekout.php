<?php
session_start();
include 'koneksi.php';

// Jika keranjang kosong, arahkan ke halaman utama
if (empty($_SESSION['keranjang'])) {
    echo "<script>alert('Keranjang masih kosong, silakan belanja dulu!');</script>";
    echo "<script>location='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Checkout - Toko Kue Online</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #fff8f0;">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">🍰 Toko Kue Online</a>
  </div>
</nav>

<div class="container mt-5">
  <h3 class="mb-4 text-center">Checkout Pesanan</h3>

  <form method="post" action="">
    <div class="row">
      <div class="col-md-6">
        <div class="card p-3 mb-3">
          <h5>Data Pemesan</h5>
          <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="mb-2">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required></textarea>
          </div>
          <div class="mb-2">
            <label>No. Telepon</label>
            <input type="text" name="telepon" class="form-control" required>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card p-3">
          <h5>Ringkasan Belanja</h5>
          <table class="table table-sm">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $total = 0;
              foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
                  $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id_produk'");
                  $data = mysqli_fetch_array($query);
                  $subtotal = $data['harga'] * $jumlah;
                  $total += $subtotal;
              ?>
              <tr>
                <td><?php echo $data['nama_produk']; ?></td>
                <td><?php echo $jumlah; ?></td>
                <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>

          <h5 class="text-end text-danger">Total: Rp <?php echo number_format($total, 0, ',', '.'); ?></h5>

          <button type="submit" name="checkout" class="btn btn-success w-100 mt-3">Selesaikan Pesanan</button>
        </div>
      </div>
    </div>
  </form>
</div>

<footer class="bg-dark text-white text-center p-3 mt-4">
  <p>&copy; <?php echo date('Y'); ?> Toko Kue Online</p>
</footer>

</body>
</html>

<?php
// Proses simpan ke database setelah tombol checkout ditekan
if (isset($_POST['checkout'])) {
    $nama     = $_POST['nama'];
    $alamat   = $_POST['alamat'];
    $telepon  = $_POST['telepon'];
    $tanggal  = date("Y-m-d H:i:s");

    // Simpan pelanggan baru
    mysqli_query($koneksi, "INSERT INTO pelanggan (nama, alamat, telepon, email, password)
                            VALUES ('$nama', '$alamat', '$telepon', '-', '-')");
    $id_pelanggan = mysqli_insert_id($koneksi);

    // Simpan pesanan
    mysqli_query($koneksi, "INSERT INTO pesanan (id_pelanggan, tanggal, total_harga, status)
                            VALUES ('$id_pelanggan', '$tanggal', '$total', 'Pending')");
    $id_pesanan = mysqli_insert_id($koneksi);

    // Simpan detail pesanan
    foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
        $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id_produk'");
        $data = mysqli_fetch_array($query);
        $subtotal = $data['harga'] * $jumlah;

        mysqli_query($koneksi, "INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, subtotal)
                                VALUES ('$id_pesanan', '$id_produk', '$jumlah', '$subtotal')");
    }

    // Kosongkan keranjang
    unset($_SESSION['keranjang']);

    echo "<script>alert('Pesanan berhasil disimpan! Terima kasih telah berbelanja 😊');</script>";
    echo "<script>location='index.php';</script>";
}
?>
