<?php
session_start();
include 'header.php';
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta gname="description" content="Situs resmi pemerintahan Kota Cirebon. Informasi terkini, layanan publik, dan berita seputar Kota Cirebon." />
    <title>ExploreCirebon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans&display=swap" rel="stylesheet" />
  </head>

<body style="font-family: 'Plus Jakarta Sans', sans-serif;"  class="bg-[linear-gradient(to_bottom,_#212859,_#212859,_#484F7F,_#5E66A0)] min-h-screen text-white">
    <main>
      <!-- Section Home -->
      <section class="home py-16 text-center h-screen flex items-center justify-center">
        <div class="container mx-auto px-8">
          <h1 class="text-5xl font-semibold mb-4 pt-24">Halo, Selamat Datang di Kota Cirebon!</h1>
          <p class="text-lg font-medium">Yuk Jelajahi Kota Cirebon, Kota Wali yang kaya akan sejarah, tradisi, dan pesona budaya yang tiada duanya!</p>
          <a href="#kategori">
            <button class="mt-4 bg-white text-[#3c3a99] px-6 py-2 rounded-full font-bold hover:bg-gray-300">Ayo Jelajahi !</button>
          </a>
        </div>
      </section>

      <!-- Section Profil -->
      <section id="profil" class="py-16">
        <div class="flex flex-col md:flex-row items-start gap-16 max-w-6xl mx-auto px-4">
          <div id="map" class="md:w-2/5 h-[300px] rounded-lg relative z-10"></div>
          <div class="md:w-1/2">
            <h2 class="text-2xl font-bold mb-4">Tentang Cirebon</h2>
            <p class="leading-relaxed">
              Cirebon merupakan salah satu kota di pesisir utara Jawa Barat yang memiliki daya tarik unik sebagai tempat bertemunya beragam budaya Sunda, Jawa, Arab, Tionghoa, hingga Eropa. Perpaduan budaya ini membentuk identitas Cirebon yang khas,
              tercermin dalam sejarahnya yang kaya, arsitektur keraton yang megah, tradisi lokal yang masih terjaga, hingga kuliner legendaris yang menggugah selera. Tak hanya itu, Cirebon juga menawarkan pesona wisata alam dan religi yang menjadikannya
              destinasi menarik bagi wisatawan dari berbagai penjuru.
            </p>
          </div>
        </div>
      </section>

      <section id="kategori" class="min-h-screen flex items-center justify-center py-16">
        <div class="container mx-auto px-8">
          <h1 class="text-3xl font-bold text-center mb-8">Kategori Wisata</h1>
          <p class="text-lg text-center mb-12">Temukan keindahan sejarah, seni, dan kearifan lokal yang membuat Cirebon begitu istimewa.</p>
          <div class="grid md:grid-cols-3 gap-8">
            <!-- Budaya -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
              <a href="budaya.php">
                <img src="https://posmetro.co.id/wp-content/uploads/2024/09/merdeka.jpg" class="w-full h-64 object-cover brightness-75" />
                <div class="p-4">
                  <h2 class="text-xl font-bold text-blue-800 text-center hover:text-blue-500">Budaya</h2>
                </div>
              </a>
            </div>
            <!-- Kuliner -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
              <a href="kuliner.php">
                <img src="https://nabanizer.com/wp-content/uploads/2022/03/nasi-jamblang-cirebon.webp" class="w-full h-64 object-cover brightness-75" />
                <div class="p-4">
                  <h2 class="text-xl font-bold text-blue-800 text-center hover:text-blue-500">Kuliner</h2>
                </div>
              </a>
            </div>
            <!-- Religi -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
              <a href="religi.php">
                <img src="https://www.bluebirdgroup.com/storage/files/shares/articles/Masjid%20Agung%20Sang%20Cipta%20Rasa.jpg" class="w-full h-64 object-cover brightness-75" />
                <div class="p-4">
                  <h2 class="text-xl font-bold text-blue-800 text-center hover:text-blue-500">Religi</h2>
                </div>
              </a>
            </div>
          </div>
        </div>
      </section>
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

    <script>
      var map = L.map('map').setView([-6.732, 108.552], 13);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
      }).addTo(map);
      setTimeout(() => {
        map.invalidateSize();
      }, );
    </script>
  </body>
</html>
