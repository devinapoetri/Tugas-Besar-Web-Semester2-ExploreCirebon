<?php
include 'config.php';

$id = $_GET['id'] ?? '';
if (!$id) {
    echo "<script>alert('Id tidak ditemukan');</script>";
  exit;
}

$sql = "SELECT * FROM daftar_destinasi WHERE id_destinasi = '$id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
  echo "Data tidak ditemukan.";
  exit;
}

$data = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = $_POST['nama'];
  $kategori = $_POST['kategori'];
  $lokasi = $_POST['lokasi'];
  $medsos = $_POST['medsos'];
  $telepon = $_POST['telepon'];
  $deskripsi = $_POST['deskripsi'];
  $jam_operasional = $_POST['jam_operasional'];
  $harga_tiket = $_POST['harga_tiket'];

  // Upload gambar baru jika ada
  $gambar = $data['gambar'];
  if ($_FILES['gambar']['name']) {
    $gambar = uniqid() . '_' . $_FILES['gambar']['name'];
    move_uploaded_file($_FILES['gambar']['tmp_name'], "../uploads/$gambar");
  }

  $update = "UPDATE daftar_destinasi SET 
              nama='$nama',
              kategori='$kategori',
              lokasi='$lokasi',
              medsos='$medsos',
              telepon='$telepon',
              deskripsi='$deskripsi',
              jam_operasional='$jam_operasional',
              harga_tiket='$harga_tiket',
              gambar='$gambar',
              tanggal_diperbarui=NOW()
              WHERE id_destinasi='$id'";

  if ($conn->query($update)) {
    header("Location: dashboard.php");
    exit;
  } else {
    echo "Gagal mengupdate data.";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Destinasi</title>
  <link rel="stylesheet" href="../css/laporan.css">
</head>
<body style="font-family: 'Plus Jakarta Sans', sans-serif;">
  <main>
    <div class="container">
      <h1>Edit Destinasi</h1>
      <form method="POST" enctype="multipart/form-data">
        <input class="input-field" type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
        
        <select name="kategori" class="input-field" required>
          <option value="budaya" <?= $data['kategori'] == 'budaya' ? 'selected' : '' ?>>Budaya</option>
          <option value="kuliner" <?= $data['kategori'] == 'kuliner' ? 'selected' : '' ?>>Kuliner</option>
          <option value="religi" <?= $data['kategori'] == 'religi' ? 'selected' : '' ?>>Religi</option>
        </select>

        <input class="input-field" type="text" name="lokasi" value="<?= htmlspecialchars($data['lokasi']) ?>">
        <input class="input-field" type="text" name="medsos" value="<?= htmlspecialchars($data['medsos']) ?>">
        <input class="input-field" type="text" name="telepon" value="<?= htmlspecialchars($data['telepon']) ?>">
        <textarea class="input-field" name="deskripsi"><?= htmlspecialchars($data['deskripsi']) ?></textarea>
        <input class="input-field" type="text" name="jam_operasional" value="<?= htmlspecialchars($data['jam_operasional']) ?>">
        <input class="input-field" type="text" name="harga_tiket" value="<?= htmlspecialchars($data['harga_tiket']) ?>">
        <input class="input-field" type="file" name="gambar" accept="image/*">

        <?php if ($data['gambar']): ?>
          <p style="margin: 10px 0;">Gambar saat ini:</p>
          <img src="../uploads/<?= $data['gambar'] ?>" alt="Gambar Destinasi" width="120" style="border-radius: 10px; margin-bottom: 15px;"><br>
        <?php endif; ?>

        <button class="complain-button" type="submit">Simpan Perubahan</button>
      </form>
    </div>
  </main>
</body>
</html>

