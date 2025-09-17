<?php
include 'config.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET['id'])) {
  $hapus_id = $_GET['id'];

  // Cek kategori
  $cekKategori = $conn->query("SELECT kategori, gambar FROM daftar_destinasi WHERE id_destinasi='$hapus_id'");
  if ($cekKategori && $row = $cekKategori->fetch_assoc()) {
    $kategori = $row['kategori'];
    $gambar = $row['gambar'];

    // Hapus file gambar
    if ($gambar && file_exists("../uploads/$gambar")) {
      unlink("../uploads/$gambar");
    }

    // Proses penghapusan berdasarkan kategori
    if ($kategori == 'budaya') {
      $q = $conn->query("SELECT id_budaya FROM budaya WHERE id_destinasi='$hapus_id'");
      if ($q && $row = $q->fetch_assoc()) {
        $id = $row['id_budaya'];
        $conn->query("DELETE FROM detail_budaya WHERE id_budaya='$id'");
        $conn->query("DELETE FROM budaya WHERE id_budaya='$id'");
      }
    } elseif ($kategori == 'kuliner') {
      $q = $conn->query("SELECT id_kuliner FROM kuliner WHERE id_destinasi='$hapus_id'");
      if ($q && $row = $q->fetch_assoc()) {
        $id = $row['id_kuliner'];
        $conn->query("DELETE FROM detail_kuliner WHERE id_kuliner='$id'");
        $conn->query("DELETE FROM kuliner WHERE id_kuliner='$id'");
      }
    } elseif ($kategori == 'religi') {
      $q = $conn->query("SELECT id_religi FROM religi WHERE id_destinasi='$hapus_id'");
      if ($q && $row = $q->fetch_assoc()) {
        $id = $row['id_religi'];
        $conn->query("DELETE FROM detail_religi WHERE id_religi='$id'");
        $conn->query("DELETE FROM religi WHERE id_religi='$id'");
      }
    }

    // Hapus juga ulasan dan laporan jika ada
    $conn->query("DELETE FROM ulasan WHERE id_destinasi='$hapus_id'");
    $conn->query("DELETE FROM laporan WHERE id_destinasi='$hapus_id'");

    // Terakhir hapus dari daftar_destinasi
    if ($conn->query("DELETE FROM daftar_destinasi WHERE id_destinasi='$hapus_id'")) {
      echo "<script>alert('Data berhasil dihapus'); window.location='dashboard.php';</script>";
    } else {
      echo "Gagal menghapus destinasi: " . $conn->error;
    }

  } else {
    echo "<script>alert('Destinasi tidak ditemukan'); window.location='dashboard.php';</script>";
  }
} else {
  echo "<script>alert('ID tidak ditemukan'); window.location='dashboard.php';</script>";
}
?>
