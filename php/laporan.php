<?php
session_start();
include 'header.php';
require_once 'config.php';


$destinasiQuery = $conn->query("SELECT id_destinasi, nama FROM daftar_destinasi WHERE kategori IN ('budaya', 'religi')");
$daftarDestinasi = [];
while ($row = $destinasiQuery->fetch_assoc()) {
  $daftarDestinasi[] = $row;
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['id_pengguna'])) {
  $id_pengguna = $_SESSION['id_pengguna'];
  $id_destinasi = $_POST['destinasi'];
  $judul = htmlspecialchars($_POST['judul']);
  $detail = htmlspecialchars($_POST['deskripsi']);
  $foto_bukti = null;

  if (!empty($_FILES['gambar']['name'])) {
    $target_dir = "uploads/";
    $file_ext = pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION);
    $file_name = uniqid("laporan_") . '.' . $file_ext;
    $target_file = $target_dir . basename($file_name);

    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
      $foto_bukti = $file_name;
    }
  }

  // Simpan ke database
  $stmt = $conn->prepare("INSERT INTO laporan (id_pengguna, id_destinasi, judul_kerusakan, detail_kerusakan, foto_bukti) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("issss", $id_pengguna, $id_destinasi, $judul, $detail, $foto_bukti);
  if ($stmt->execute()) {
    echo "<script>alert('Laporan berhasil dikirim!'); window.location.href='index.php';</script>";
  } else {
    echo "<script>alert('Terjadi kesalahan saat mengirim laporan.');</script>";
  }

  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Form Pelaporan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body style="font-family: 'Plus Jakarta Sans', sans-serif;" class="bg-[linear-gradient(to_bottom,_#212859,_#212859,_#484F7F,_#5E66A0)] min-h-screen flex flex-col text-white">
  <main class="flex-1 flex justify-center items-center pt-32 pb-16 px-6">
    <div class="w-full max-w-xl p-8 rounded-xl shadow-lg bg-white/10 backdrop-blur-md">
      <h1 class="text-3xl text-white text-start mb-6 font-bold">Form Pelaporan</h1>

      <form action="" method="POST" enctype="multipart/form-data">
        <select name="destinasi" required class="w-full p-4 mb-5 border border-white rounded-xl text-white placeholder-white/80 bg-transparent focus:outline-none focus:ring-2 focus:ring-white">
          <option value="" disabled selected class="text-black">Pilih Nama Destinasi</option>
          <?php foreach ($daftarDestinasi as $destinasi): ?>
            <option value="<?= htmlspecialchars($destinasi['id_destinasi']) ?>" class="text-black">
              <?= htmlspecialchars($destinasi['nama']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <input type="text" name="judul" required placeholder="Judul Kerusakan, misalnya: Kerusakan pada dinding"
          class="w-full p-4 mb-5 border border-white rounded-xl text-white placeholder-white/80 bg-transparent focus:outline-none focus:ring-2 focus:ring-white" />

        <textarea name="deskripsi" required placeholder="Jelaskan detail kerusakan yang ditemukan"
          class="w-full p-4 mb-5 border border-white rounded-xl text-white placeholder-white/80 bg-transparent focus:outline-none focus:ring-2 focus:ring-white h-28 resize-none"></textarea>

        <input type="file" name="gambar" accept="image/*"
          class="w-full p-3 mb-6 text-white border border-white rounded-xl bg-transparent file:text-white file:bg-[#1c67bc] file:border-0 file:rounded-md file:px-4 file:py-2" />

        <?php if (!isset($_SESSION['id_pengguna'])): ?>
          <p class="text-red-300 italic text-sm mb-4">⚠️ Anda harus login untuk mengirim laporan.</p>
<button type="button" onclick="window.location.href='login.php'"
  class="w-full py-4 mt-2 bg-[#4e86ff] hover:bg-[#0f3e74] transition duration-300 rounded-xl text-white font-bold">
  Login untuk Mengirim Laporan
</button>

        <?php else: ?>
          <button type="submit" class="w-full py-4 mt-2 bg-[#4e86ff] hover:bg-[#0f3e74] transition duration-300 rounded-xl text-white font-bold">
            Kirim Pengaduan
          </button>
        <?php endif; ?>
      </form>
    </div>
  </main>
    <footer class="w-full bg-[#212859] text-white py-8">
      <div class="flex flex-wrap justify-between items-start w-full px-10 gap-10">
        <div class="flex-1 min-w-[250px]">
          <img src="../gambar/logo.svg" alt="Logo Explore Cirebon" class="h-12 mb-2" />
          <h4 class="mb-2">📍 Lokasi</h4>
          <p>
            Jl. Brigjen Darsono No.5,<br />
            Bypass, Kedawung,<br />
            Kota Cirebon,<br />
            Jawa Barat 45153, Indonesia
          </p>
        </div>
        <div class="flex-1 min-w-[250px]">
          <h4 class="mb-2">🔗 Media Sosial</h4>
          <div class="flex space-x-5 text-2xl">
            <a href="https://www.instagram.com/disbudparkotacirebon/" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://www.youtube.com/channel/UCrQu6gxb9zVqDRUCTFzCS-w" target="_blank"><i class="fab fa-youtube"></i></a>
            <a href="https://www.facebook.com/disporbudpar.disporbudpar" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="https://x.com/@disbudpar_crb" target="_blank"><i class="fab fa-x-twitter"></i></a>
          </div>
        </div>
      </div>
      <div class="text-center border-t border-white mt-6 pt-4 text-sm">
        <p>Hak Cipta © 2025 Explore Cirebon</p>
      </div>
    </footer>
</body>

</html>
