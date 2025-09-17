<?php
include 'config.php';

$nama = $kategori = $lokasi = $medsos = $telepon = $deskripsi = $jam_operasional = $harga_tiket = "";
$gambar = "";
$edit = false;
$tanggal_dibuat = $tanggal_diperbarui = date('Y-m-d H:i:s');

if (isset($_GET['id'])) {
  $edit = true;
  $id = $_GET['id'];
  $result = $conn->query("SELECT * FROM daftar_destinasi WHERE id_destinasi = '$id'");
  if ($result && $result->num_rows > 0) {
    $data = $result->fetch_assoc();
    extract($data);
  }
}

function generateId($conn, $table, $prefix, $column) {
  $result = $conn->query("SELECT MAX($column) as maxId FROM $table");
  if ($result && $row = $result->fetch_assoc()) {
    $maxId = $row['maxId'];
    $num = intval(substr($maxId, 1)) + 1;
    return $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
  }
  return $prefix . '001';
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id_destinasi = $_POST['id_destinasi'];
  $nama = $_POST['nama'];
  $kategori = $_POST['kategori'];
  $lokasi = $_POST['lokasi'];
  $medsos = $_POST['medsos'];
  $telepon = $_POST['telepon'];
  $deskripsi = $_POST['deskripsi'];
  $jam_operasional = $_POST['jam_operasional'];
  $harga_tiket = $_POST['harga_tiket'];

  // Upload gambar
  if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../uploads/';
    $gambar = basename($_FILES['gambar']['name']);
    move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $gambar);
  } elseif ($edit) {
    $gambar = $_POST['gambar_lama'];
  }

  if ($edit) {
    $conn->query("UPDATE daftar_destinasi SET
      nama='$nama', kategori='$kategori', lokasi='$lokasi', gambar='$gambar', medsos='$medsos',
      telepon='$telepon', deskripsi='$deskripsi', jam_operasional='$jam_operasional',
      harga_tiket='$harga_tiket', tanggal_diperbarui=NOW()
      WHERE id_destinasi='$id_destinasi'");
} else {
  // Simpan ke daftar_destinasi
  $conn->query("INSERT INTO daftar_destinasi (
    id_destinasi, nama, kategori, lokasi, gambar, medsos, telepon, deskripsi, jam_operasional, harga_tiket
  ) VALUES (
    '$id_destinasi', '$nama', '$kategori', '$lokasi', '$gambar', '$medsos', '$telepon', '$deskripsi', '$jam_operasional', '$harga_tiket')");

  // Setelah berhasil insert ke daftar_destinasi, masukkan juga ke tabel kategori sesuai pilihannya
if ($kategori === 'budaya') {
  $id_budaya = generateId($conn, 'budaya', 'B', 'id_budaya');
  $conn->query("INSERT INTO budaya (id_budaya, id_destinasi) VALUES ('$id_budaya', '$id_destinasi')");
} elseif ($kategori === 'kuliner') {
  $id_kuliner = generateId($conn, 'kuliner', 'K', 'id_kuliner');
  $conn->query("INSERT INTO kuliner (id_kuliner, id_destinasi) VALUES ('$id_kuliner', '$id_destinasi')");
} elseif ($kategori === 'religi') {
  $id_religi = generateId($conn, 'religi', 'R', 'id_religi');
  $conn->query("INSERT INTO religi (id_religi, id_destinasi) VALUES ('$id_religi', '$id_destinasi')");
}

}


  header('Location: dashboard.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Destinasi</title>
  <link rel="stylesheet" href="../css/laporan.css">
</head>
<header class="bg-[#212859] text-white flex justify-between items-center px-6 py-3 sticky top-0">
  <div class="logo">
    <a href="index.php">
      <img src="../gambar/logo.svg" alt="Logo Kota Cirebon" class="h-12">
    </a>
  </div>
</header>
<body style="font-family: 'Plus Jakarta Sans', sans-serif;">
  <main>
    <div class="container">
      <h1>Tambah Destinasi Baru</h1>
      <form method="POST" enctype="multipart/form-data">
        <input class="input-field" type="text" name="nama" placeholder="Nama Destinasi" required>
        
        <select name="kategori" class="input-field" required>
          <option value="" disabled selected>Pilih Kategori</option>
          <option value="budaya">Budaya</option>
          <option value="kuliner">Kuliner</option>
          <option value="religi">Religi</option>
        </select>
        
        <input class="input-field" type="text" name="id_destinasi" placeholder="ID Destinasi" required>
        <input class="input-field" type="text" name="lokasi" placeholder="Lokasi" required>
        <input class="input-field" type="text" name="medsos" placeholder="Akun Media Sosial (opsional)">
        <input class="input-field" type="text" name="telepon" placeholder="Nomor Telepon">
        <textarea class="input-field" name="deskripsi" placeholder="Deskripsi"></textarea>
        <input class="input-field" type="text" name="jam_operasional" placeholder="Jam Operasional" required>
        <input class="input-field" type="text" name="harga_tiket" placeholder="Harga Tiket Masuk">
        <input class="input-field" type="file" name="gambar" accept="image/*" required>
        
        <button class="complain-button" type="submit">Tambah Destinasi</button>
      </form>
    </div>
  </main>
</body>
</html>