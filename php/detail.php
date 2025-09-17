<?php
session_start();
include 'header.php';
include 'config.php';

$id = $_GET['id'];
$query = "SELECT * FROM daftar_destinasi WHERE id_destinasi = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Cek kategori untuk ambil detail
$kategori = $data['kategori'];
$detail = null;

if ($kategori == 'budaya') {
    $q = "SELECT db.* FROM budaya b
          JOIN detail_budaya db ON b.id_budaya = db.id_budaya
          WHERE b.id_destinasi = '$id'";
    $res = mysqli_query($conn, $q);
    $detail = mysqli_fetch_assoc($res);
} elseif ($kategori == 'kuliner') {
    $q = "SELECT dk.* FROM kuliner k
          JOIN detail_kuliner dk ON k.id_kuliner = dk.id_kuliner
          WHERE k.id_destinasi = '$id'";
    $res = mysqli_query($conn, $q);
    $detail = mysqli_fetch_assoc($res);
} elseif ($kategori == 'religi') {
    $q = "SELECT dr.* FROM religi r
          JOIN detail_religi dr ON r.id_religi = dr.id_religi
          WHERE r.id_destinasi = '$id'";
    $res = mysqli_query($conn, $q);
    $detail = mysqli_fetch_assoc($res);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $data['nama']; ?> - Explore Cirebon</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans&display=swap" rel="stylesheet">
</head>

<body style="font-family: 'Plus Jakarta Sans', sans-serif;"  class="bg-[linear-gradient(to_bottom,_#212859,_#212859,_#484F7F,_#5E66A0)] min-h-screen text-white">

  <!-- Hero Section -->
  <section class="w-full h-[400px] bg-cover bg-center relative" style="background-image: url('../gambar/<?php echo $data['gambar']; ?>');">
    <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-end px-10 pb-10 text-white">
      <h1 class="text-4xl font-bold"><?php echo $data['nama']; ?></h1>
      <p class="text-sm"><?php echo $data['lokasi']; ?></p>
    </div>
  </section>

  <!-- Tabs -->
  <div class="bg-[#2f376c] text-white flex space-x-6 px-10 py-4 font-medium text-md">
    <a href="#overview" class="hover:underline underline-offset-4">Overview</a>
    <a href="#ulasan" class="hover:underline underline-offset-4">Ulasan</a>
    <a href="#tambah" class="hover:underline underline-offset-4">Tambah Ulasan</a>
  </div>

  <!-- Overview Section -->
  <main id="overview" class="py-10 px-10 text-white bg-gradient-to-b from-[#212859] to-[#5E66A0] min-h-[60vh]">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
      <!-- Deskripsi -->
      <div class="md:col-span-2 bg-white bg-opacity-10 p-6 rounded-xl backdrop-blur-md shadow">
        <h2 class="text-xl font-semibold mb-4">Overview</h2>
        <p class="text-justify leading-relaxed"><?php echo $data['deskripsi']; ?></p>
      </div>

      <!-- Kontak -->
      <div class="bg-white bg-opacity-10 p-6 rounded-xl backdrop-blur-md shadow space-y-4">
        <div class="flex items-center space-x-2">
          <i class="fas fa-phone-alt"></i>
          <span><?php echo $data['telepon']; ?></span>
        </div>
        <div class="flex items-center space-x-2">
          <i class="fas fa-clock"></i>
          <span><?php echo $detail['jam_operasional'] ?? $data['jam_operasional']; ?></span>
        </div>
        <div class="flex items-center space-x-2">
          <i class="fas fa-ticket-alt"></i>
          <span><?php echo $detail['harga_tiket'] ?? $data['harga_tiket']; ?></span>
        </div>
        <div class="flex items-center space-x-2">
          <i class="fas fa-globe"></i>
          <a href="<?php echo $data['medsos']; ?>" target="_blank" class="hover:underline">
            <?php echo $data['medsos']; ?>
          </a>
        </div>
      </div>
    </div>

<section id="ulasan" class="text-white px-10 pt-10">
  <h2 class="text-xl font-semibold mb-4">Ulasan Pengunjung</h2>

  <?php
  // Pastikan $id sudah di-set dan valid
  $id = mysqli_real_escape_string($conn, $id);

  $ulasan_query = "SELECT u.*, p.username FROM ulasan u
                   JOIN identitas_pengguna p ON u.id_profil = p.id_profil
                   WHERE u.id_destinasi = '$id'
                   ORDER BY tgl_ulasan DESC";
  $ulasan_result = mysqli_query($conn, $ulasan_query);

  if (mysqli_num_rows($ulasan_result) > 0):
    while ($ulasan = mysqli_fetch_assoc($ulasan_result)):
  ?>
    <div class="bg-white bg-opacity-10 p-4 rounded-lg mb-4 backdrop-blur-md">
      <p class="font-semibold">
        <?php echo !empty($ulasan['username']) ? htmlspecialchars($ulasan['username']) : $username; ?> 
        <span class="text-yellow-400">★ <?php echo intval($ulasan['rating']); ?></span>
      </p>
      <p class="text-sm italic text-gray-300"><?php echo date('d M Y', strtotime($ulasan['tgl_ulasan'])); ?></p>
      <p class="mt-2"><?php echo nl2br(htmlspecialchars($ulasan['komentar'])); ?></p>
    </div>
  <?php 
    endwhile; 
  else: 
  ?>
    <p>Belum ada ulasan.</p>
  <?php endif; ?>
</section>


<!-- Tambah Ulasan -->
<section id="tambah" class="text-white px-10 pt-16 pb-10">
  <h2 class="text-xl font-semibold mb-4">Tambah Ulasan</h2>


  <?php if (isset($_SESSION['id_pengguna'])): ?>
    <form action="tambah_ulasan.php" method="POST" class="space-y-4 bg-white bg-opacity-10 p-6 rounded-xl backdrop-blur-md">
      <input type="hidden" name="id_destinasi" value="<?php echo $data['id_destinasi']; ?>">
      <input type="hidden" name="id_pengguna" value="<?php echo $_SESSION['id_pengguna']; ?>">

      <label class="block mb-2">Rating:</label>
      <div id="rating-stars" class="flex space-x-2 text-2xl text-yellow-400 cursor-pointer">
        <i class="fa-regular fa-star" data-value="1"></i>
        <i class="fa-regular fa-star" data-value="2"></i>
        <i class="fa-regular fa-star" data-value="3"></i>
        <i class="fa-regular fa-star" data-value="4"></i>
        <i class="fa-regular fa-star" data-value="5"></i>
      </div>
      <input type="hidden" name="rating" id="rating-value" required>

      <label class="block">Komentar:</label>
      <textarea name="komentar" rows="4" required class="w-full px-3 py-2 rounded text-black"></textarea>

      <button type="submit" class="px-6 py-2 bg-yellow-400 text-black font-bold rounded hover:bg-yellow-300">
        Kirim Ulasan
      </button>
    </form>

  <?php else: ?>
    <!-- Jika belum login, tampilkan peringatan -->
    <div class="space-y-4 bg-white bg-opacity-10 p-6 rounded-xl backdrop-blur-md text-center">
      <p class="text-yellow-300 font-medium text-lg">⚠️ Anda harus login untuk memberikan ulasan.</p>
      <a href="login.php" class="inline-block mt-4 px-4 py-2 bg-[#4e86ff] text-white font-bold rounded-lg hover:bg-[#0f3e74]">
        Login Sekarang
      </a>
    </div>
  <?php endif; ?>
</section>

  </main>
  <footer class="w-full bg-[#212859] text-white py-8">
    <div class="flex flex-wrap justify-between items-start w-full px-10 gap-10">
      <div class="flex-1 min-w-[250px]">
        <img src="../gambar/logo.svg" alt="Logo Explore Cirebon" class="h-12 mb-2" />
        <h4 class="mb-2">📍 Lokasi</h4>
        <p>Jl. Brigjen Darsono No.5,<br />Bypass, Kedawung,<br />Kota Cirebon,<br />Jawa Barat 45153, Indonesia</p>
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

  <script>
  const stars = document.querySelectorAll('#rating-stars i');
  const ratingInput = document.getElementById('rating-value');

  stars.forEach((star, index) => {
    star.addEventListener('click', () => {
      ratingInput.value = star.dataset.value;

      stars.forEach((s, i) => {
        if (i < index + 1) {
          s.classList.remove('fa-regular');
          s.classList.add('fa-solid');
        } else {
          s.classList.remove('fa-solid');
          s.classList.add('fa-regular');
        }
      });
    });
  });
</script>

</body>
</html>
