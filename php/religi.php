<?php include 'header.php';
include '../php/config.php';
$query = "SELECT * FROM daftar_destinasi WHERE kategori = 'religi'"; 
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Situs resmi pemerintahan Kota Cirebon. Informasi terkini, layanan publik, dan berita seputar Kota Cirebon.">
  <title>ExploreCirebon</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
    rel="stylesheet">
</head>

<body style="font-family: 'Plus Jakarta Sans', sans-serif;" class="bg-[linear-gradient(to_bottom,_#212859,_#212859,_#484F7F,_#5E66A0)] min-h-screen text-white">
  <section id="kategori" class="flex flex-col items-center justify-center px-4 py-12">
    <div class="flex justify-center space-x-10 text-white font-medium text-xl mb-24 border-b border-white pb-2 pt-12">
      <p class="hover:underline underline-offset-4"><a href="budaya.php">Budaya</a></p>
      <p class="hover:underline underline-offset-4"><a href="kuliner.php">Kuliner</a></p>
      <p class="hover:underline underline-offset-4 font-semibold"><a href="religi.php">Religi</a></p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10 mb-20">
      <?php while($row = mysqli_fetch_assoc($result)): 
        $id_destinasi = $row['id_destinasi'];
        $rating_result = mysqli_query($conn, "SELECT AVG(rating) AS rata FROM ulasan WHERE id_destinasi = '$id_destinasi'");
        $rating_data = mysqli_fetch_assoc($rating_result);
        $rata_rating = round($rating_data['rata'], 1);
        $rating_floor = floor($rata_rating);
      ?>
    <div class="bg-white rounded-xl shadow-lg overflow-hidden text-black w-full max-w-sm mx-auto flex flex-col h-full">
        <img src="../gambar/<?php echo $row['gambar']; ?>" alt="<?php echo $row['nama']; ?>" class="w-full h-64 object-cover">
        <div class="p-4 flex-1 flex flex-col justify-between">
          <div>
            <h3 class="font-bold text-lg mb-1"><?php echo $row['nama']; ?></h3>
            <div class="text-yellow-400 text-sm mb-1">
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <?php if ($i <= $rating_floor): ?>
                  <i class="fa-solid fa-star"></i>
                <?php else: ?>
                  <i class="fa-regular fa-star"></i>
                <?php endif; ?>
              <?php endfor; ?>
              <span class="text-gray-600 text-xs ml-1"><?php echo $rata_rating ? "($rata_rating)" : "(Belum ada ulasan)"; ?></span>
            </div>

            <div class="flex items-center text-sm mb-1 text-gray-700">
              <i class="fa-solid fa-location-dot mr-2 text-[#212859]"></i>
              <span><?php echo $row['lokasi']; ?></span>
            </div>
            <?php if ($row['telepon']): ?>
            <div class="flex items-center text-sm text-gray-700">
              <i class="fa-solid fa-phone mr-2 text-[#212859]"></i>
              <span><?php echo $row['telepon']; ?></span>
            </div>
            <?php endif; ?>
          </div>

          <div class="mt-4">
            <a href="detail.php?id=<?php echo $row['id_destinasi']; ?>" class="inline-block px-4 py-1 rounded bg-[#212859] text-white text-sm hover:bg-[#2e3570] transition">Lihat Detail</a>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </section>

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
</body>

</html>
