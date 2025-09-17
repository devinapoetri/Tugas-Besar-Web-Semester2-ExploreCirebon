<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>

<header style="font-family: 'Plus Jakarta Sans', sans-serif;" class="bg-[#212859] text-white flex justify-between items-center px-6 py-3 fixed top-0 w-full z-50">
  <div class="logo">
    <a href="index.php">
      <img src="../gambar/logo.svg" alt="Logo Kota Cirebon" class="h-12">
    </a>
  </div>
  <nav>
    <ul class="flex items-center gap-4 font-semibold">
      <li><a href="index.php" class="hover:text-blue-300">Beranda</a></li>
      <li><a href="laporan.php" class="hover:text-blue-300">Pelaporan</a></li>
      <li><a href="kebijakanprivasi.php" class="hover:text-blue-300">Kebijakan Privasi</a></li>
      <?php if (isset($_SESSION['id_pengguna'])): ?>
        <li><span class="text-white">👋 Hai, <?= htmlspecialchars($_SESSION['username']); ?></span></li>
        <li><a href="../php/logout.php" class="border border-2 border-white hover:bg-white-300 text-white px-2 py-1 rounded-lg">Logout</a></li>
      <?php else: ?>
        <li><a href="login.php" class="border border-2 border-white hover:bg-white-300 text-white px-2 py-1 rounded-lg">Login</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</header>
