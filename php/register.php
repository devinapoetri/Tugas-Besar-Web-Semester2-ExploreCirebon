<?php
session_start();
require_once 'config.php';
include 'header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $email = $_POST['email'];

    $_SESSION['input_username'] = $username;
    $_SESSION['input_email'] = $email;

    $stmt = $conn->prepare("SELECT id_pengguna FROM pengguna WHERE username = ?");
    if (!$stmt) {
        $_SESSION['error'] = "Query gagal disiapkan: " . $conn->error;
    } else {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $_SESSION['error'] = "Username sudah digunakan.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'pengguna';

            $stmt_insert = $conn->prepare("INSERT INTO pengguna (username, email, password, role) VALUES (?, ?, ?, ?)");
            if (!$stmt_insert) {
                $_SESSION['error'] = "Query insert gagal: " . $conn->error;
            } else {
                $stmt_insert->bind_param("ssss", $username, $email, $hashed_password, $role);
                if ($stmt_insert->execute()) {
                    unset($_SESSION['input_username']);
                    unset($_SESSION['input_email']);
                    $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
                    header("Location: ../php/login.php");
                    exit();
                } else {
                    $_SESSION['error'] = "Gagal menyimpan data: " . $stmt_insert->error;
                }
                $stmt_insert->close();
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrasi Akun Baru</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans&display=swap" rel="stylesheet" />
</head>

<body style="font-family: 'Plus Jakarta Sans', sans-serif;" class="bg-[linear-gradient(to_bottom,_#212859,_#212859,_#484F7F,_#5E66A0)] min-h-screen text-white">

  <main class="flex-1 flex justify-center items-center pt-24 pb-16">
    <div class="w-[450px] p-8 rounded-xl shadow-lg bg-white/10 backdrop-blur-md">
      <h1 class="text-3xl text-white font-bold mb-6">Daftar Akun Baru</h1>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="text-red-400 mb-4"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
      <?php endif; ?>

      <form action="register.php" method="post">
        <input type="text" name="username" placeholder="Masukkan Username"
          class="w-full p-4 mb-4 border border-white rounded-xl text-white placeholder-white/80 bg-transparent"
          required value="<?= isset($_SESSION['input_username']) ? htmlspecialchars($_SESSION['input_username']) : '' ?>" />

        <input type="email" name="email" placeholder="Masukkan Email"
          class="w-full p-4 mb-4 border border-white rounded-xl text-white placeholder-white/80 bg-transparent"
          required value="<?= isset($_SESSION['input_email']) ? htmlspecialchars($_SESSION['input_email']) : '' ?>" />

        <input type="password" name="password" placeholder="Masukkan Kata Sandi"
          class="w-full p-4 mb-4 border border-white rounded-xl text-white placeholder-white/80 bg-transparent"
          required />

        <button type="submit"
          class="w-full p-4 mt-4 bg-[#4e86ff] hover:bg-[#0f3e74] transition duration-300 rounded-xl text-white font-bold">
          Daftar
        </button>

        <p class="mt-6 text-center">Sudah punya akun?
          <a href="login.php" class="font-semibold hover:underline">Masuk</a>
        </p>
      </form>
    </div>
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
</body>
</html>
