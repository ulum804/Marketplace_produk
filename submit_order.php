<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  include 'koneksi.php'; // pastikan koneksi.php ada dan $conn aktif

  $nama   = isset($_POST['nama']) ? $_POST['nama'] : '';
  $alamat = isset($_POST['alamat']) ? $_POST['alamat'] : '';
  $catatan = isset($_POST['catatan']) ? $_POST['catatan'] : '';
  $produk = isset($_POST['produk']) ? $_POST['produk'] : '';
  $total  = isset($_POST['total']) ? (int)$_POST['total'] : 0;

  $sql = "INSERT INTO pesan (id_pesanan, nama, alamat, catatan, produk, total) VALUES (NULL, ?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ssssi", $nama, $alamat, $catatan, $produk, $total);

 if ($stmt->execute()) {
  echo "success";
} else {
  echo "error: " . $stmt->error;
}


  $stmt->close();
  $conn->close();
} else {
  echo "invalid request";
}
?>