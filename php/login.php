<?php
session_start();
include 'header.php';
require_once 'config.php';

$error = '';
if (isset($_GET['error'])) {
    if ($_GET['error'] == 'username')
        $error = 'Email tidak ditemukan.';
    elseif ($_GET['error'] == 'password')
        $error = 'Password salah.';
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id_pengguna, username, password, role FROM pengguna WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['id_pengguna'] = $user['id_pengguna'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            $stmt_profil = $conn->prepare("SELECT id_profil FROM identitas_pengguna WHERE id_pengguna = ?");
            $stmt_profil->bind_param("s", $user['id_pengguna']);
            $stmt_profil->execute();
            $result_profil = $stmt_profil->get_result();

            if ($result_profil->num_rows > 0) {
                $profil = $result_profil->fetch_assoc();
                $_SESSION['id_profil'] = $profil['id_profil'];
            }

            $stmt_profil->close();

            if ($user['role'] === 'admin') {
                header("Location: dashboard.php");
            } else {
                header("Location: index.php");
            }
        }
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body style="font-family: 'Plus Jakarta Sans', sans-serif;" class="bg-[linear-gradient(to_bottom,_#212859,_#212859,_#484F7F,_#5E66A0)] min-h-screen text-white">
  <main class="flex-1 flex justify-center items-center pt-32 pb-16">
    <div class="w-[450px] p-8 rounded-xl shadow-lg bg-white/10 backdrop-blur-md">
      <h1 class="text-3xl text-white text-start mb-6 font-bold">Login</h1>

      <?php if ($error): ?>
        <div class="text-red-400 mb-4"><?php echo $error; ?></div>
      <?php endif; ?>

      <form action="" method="post">
        <input type="email" name="email" placeholder="Email" class="w-full p-4 mb-5 border border-white rounded-xl text-white placeholder-white/80 bg-transparent" required>
        <input type="password" name="password" placeholder="Password" class="w-full p-4 mb-5 border border-white rounded-xl text-white placeholder-white/80 bg-transparent" required>

        <a href="#" class="text-sm inline-block mb-5 hover:underline">Lupa kata sandi?</a>

        <button type="submit" class="w-full p-4 mt-4 bg-[#4e86ff] hover:bg-[#0f3e74] transition duration-300 rounded-xl text-white font-bold">Login</button>

        <p class="mt-6 text-center text-white">Belum mempunyai akun? 
          <a href="register.php" class="font-semibold hover:underline">Daftar Sekarang!</a>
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
