<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['id_pengguna'])) {
  header("Location: login.php");
  exit;
}

if (isset($_GET['hapus_id'])) {
  $hapus_id = intval($_GET['hapus_id']);
  $conn->query("DELETE FROM daftar_destinasi WHERE id_destinasi = $hapus_id");
  header("Location: kelola_destinasi.php");
  exit;
}

if (isset($_GET['hapus_laporan_id'])) {
  $hapus_laporan_id = intval($_GET['hapus_laporan_id']);
  $conn->query("DELETE FROM laporan WHERE id_laporan = $hapus_laporan_id");
  header("Location: kelola_destinasi.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kelola Destinasi</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">
</head>

<body class="min-h-screen bg-[linear-gradient(to_bottom,_#212859,_#212859,_#484F7F,_#5E66A0)] ">

  <header class="bg-[#212859] text-white flex justify-between items-center px-6 py-3 sticky top-0">
    <div class="logo">
      <a href="index.php">
        <img src="../gambar/logo.svg" alt="Logo Kota Cirebon" class="h-12">
      </a>
    </div>
    <nav>
      <ul class="flex items-center gap-4 font-medium">
        <?php if (isset($_SESSION['id_pengguna'])): ?>
          <li><span class="text-white">👋 Hai, <?= htmlspecialchars($_SESSION['username']); ?></span></li>
          <li><a href="../php/logout.php"
              class="border border-2 border-white hover:bg-white-300 text-white px-2 py-1 rounded">Logout</a></li>
        <?php else: ?>
          <li><a href="login.php"
              class="border border-2 border-white hover:bg-white-300 text-white px-2 py-1 rounded">Login</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>

  <main class="max-width mx-auto mt-6 p-4 rounded shadow overflow-x-auto">
    <h1 class="text-3xl text-white font-bold mb-6">Kelola Destinasi</h1>

    <a href="tambah_destinasi.php" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-teal-700">
      <i class="fa fa-plus mr-2"></i> Tambah Destinasi Baru
    </a>

    <table class="min-w-full border border-gray-300 text-xs md:text-sm rounded-lg">
      <thead class="bg-gray-200 text-gray-700">
        <tr>
          <th class="px-2 py-1 border">ID</th>
          <th class="px-3 py-1 border">Nama</th>
          <th class="px-3 py-1 border">Kategori</th>
          <th class="px-3 py-1 border">Lokasi</th>
          <th class="px-3 py-1 border">Gambar</th>
          <th class="px-3 py-1 border">Medsos</th>
          <th class="px-3 py-1 border">Telepon</th>
          <th class="px-3 py-1 border">Deskripsi</th>
          <th class="px-3 py-1 border">Jam Operasional</th>
          <th class="px-3 py-1 border">Harga Tiket</th>
          <th class="px-3 py-1 border">Tanggal Dibuat</th>
          <th class="px-3 py-1 border">Tanggal Diperbarui</th>
          <th class="px-3 py-1 border">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT id_destinasi, nama, kategori, lokasi, gambar, medsos, telepon, deskripsi, jam_operasional, harga_tiket, tanggal_dibuat, tanggal_diperbarui
                FROM daftar_destinasi
                ORDER BY tanggal_dibuat DESC";

        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0):
          while ($row = $result->fetch_assoc()):
            $harga = preg_replace('/[^0-9]/', '', $row['harga_tiket']); // Bersihkan "Rp" dan titik
            ?>
            <tr class="bg-white shadow hover:bg-gray-50 border-t align-top text-[10px] md:text-xs">
              <td class="px-2 py-1 border"><?= htmlspecialchars($row['id_destinasi']) ?></td>
              <td class="px-3 py-1 border"><?= htmlspecialchars($row['nama']) ?></td>
              <td class="px-3 py-1 border"><?= htmlspecialchars($row['kategori']) ?: '-' ?></td>
              <td class="px-3 py-1 border"><?= htmlspecialchars($row['lokasi']) ?></td>
              <td class="px-3 py-1 border">
                <?php if ($row['gambar'] && file_exists("../uploads/" . $row['gambar'])): ?>
                  <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="Gambar"
                    class="w-16 h-12 object-cover rounded" />
                <?php else: ?>
                  <span class="text-gray-400 italic">Tidak ada</span>
                <?php endif; ?>
              </td>
              <td class="px-3 py-1 border">
                <?php if ($row['medsos']): ?>
                  <a href="<?= htmlspecialchars($row['medsos']) ?>" target="_blank"
                    class="text-blue-600 hover:underline">Link</a>
                <?php else: ?>
                  <span class="text-gray-400 italic">-</span>
                <?php endif; ?>
              </td>
              <td class="px-3 py-1 border"><?= htmlspecialchars($row['telepon']) ?: '-' ?></td>
              <td class="px-3 py-1 border max-w-xs truncate" title="<?= htmlspecialchars($row['deskripsi']) ?>">
                <?= nl2br(htmlspecialchars(substr($row['deskripsi'], 0, 60))) ?>...</td>
              <td class="px-3 py-1 border"><?= htmlspecialchars($row['jam_operasional']) ?: '-' ?></td>
              <td class="px-3 py-1 border">Rp <?= number_format((int) $harga, 0, ',', '.') ?></td>
              <td class="px-3 py-1 border"><?= htmlspecialchars($row['tanggal_dibuat']) ?></td>
              <td class="px-3 py-1 border"><?= htmlspecialchars($row['tanggal_diperbarui']) ?></td>
              <td class="px-3 py-1 border whitespace-nowrap">
                <a href="edit_destinasi.php?id=<?= $row['id_destinasi'] ?>" class="text-blue-600 hover:text-blue-800 mr-2"
                  title="Edit"><i class="fa fa-pen-to-square"></i></a>
                <a href="hapus_destinasi.php?id=<?= $row['id_destinasi'] ?>"
                  onclick="return confirm('Yakin ingin hapus destinasi ini?')" class="text-red-600 hover:text-red-800"
                  title="Hapus"><i class="fa fa-trash"></i></a>
              </td>
            </tr>
            <?php
          endwhile;
        else:
          ?>
          <tr>
            <td colspan="13" class="text-center py-4">Tidak ada data destinasi.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <section class="mt-16">
      <h2 class="text-3xl text-white font-bold mb-4">📢 Daftar Laporan Pengguna</h2>
      <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full border border-gray-300 text-sm ">
          <thead class="bg-gray-200 text-gray-700">
            <tr>
              <th class="px-4 py-2 border">ID</th>
              <th class="px-4 py-2 border">ID Pengguna</th>
              <th class="px-4 py-2 border">Username</th>
              <th class="px-4 py-2 border">Email</th>
              <th class="px-4 py-2 border">ID Destinasi</th>
              <th class="px-4 py-2 border">Tanggal Lapor</th>
              <th class="px-4 py-2 border">Judul Kerusakan</th>
              <th class="px-4 py-2 border">Detail Kerusakan</th>
              <th class="px-4 py-2 border">Status</th>
              <th class="px-4 py-2 border">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $laporan_query = $conn->query("
      SELECT 
          l.id_laporan, l.id_pengguna, l.id_destinasi, l.tanggal_lapor, l.judul_kerusakan, l.detail_kerusakan, l.status, p.username, p.email
      FROM laporan l
      JOIN pengguna p ON l.id_pengguna = p.id_pengguna
      ORDER BY l.tanggal_lapor DESC
  ");
            while ($laporan = $laporan_query->fetch_assoc()):
              ?>
              <tr class="hover:bg-gray-50 border-t align-top">
                <td class="px-4 py-2 border"><?= $laporan['id_laporan'] ?></td>
                <td class="px-4 py-2 border"><?= htmlspecialchars($laporan['id_pengguna']) ?></td>
                <td class="px-4 py-2 border"><?= htmlspecialchars($laporan['username']) ?></td>
                <td class="px-4 py-2 border"><?= htmlspecialchars($laporan['email']) ?></td>
                <td class="px-4 py-2 border"><?= htmlspecialchars($laporan['id_destinasi']) ?></td>
                <td class="px-4 py-2 border"><?= $laporan['tanggal_lapor'] ?></td>
                <td class="px-4 py-2 border"><?= htmlspecialchars($laporan['judul_kerusakan']) ?></td>
                <td class="px-4 py-2 border"><?= nl2br(htmlspecialchars($laporan['detail_kerusakan'])) ?></td>
                <td class="px-4 py-2 border"><?= htmlspecialchars($laporan['status']) ?></td>
                <td class="px-4 py-2 border whitespace-nowrap">
                  <a href="edit_laporan.php?id=<?= $laporan['id_laporan'] ?>"
                    class="text-blue-600 hover:text-blue-800 mr-2" title="Edit Laporan">
                    <i class="fa fa-pen-to-square"></i>
                  </a>
                  <a href="?hapus_laporan_id=<?= $laporan['id_laporan'] ?>"
                    onclick="return confirm('Yakin ingin hapus laporan ini?')" class="text-red-600 hover:text-red-800"
                    title="Hapus Laporan">
                    <i class="fa fa-trash"></i>
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </section>

    </section>

  </main>

  <footer class="mt-10 p-4 text-center text-white text-sm">
    Hak Cipta © 2025 Explore Cirebon
  </footer>

</body>

</html>