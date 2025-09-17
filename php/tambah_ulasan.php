<?php
session_start();
include 'config.php';

$id_destinasi = $_POST['id_destinasi'];

if (!isset($_SESSION['id_pengguna'])) {
    die("Anda harus login terlebih dahulu.");
}

// Ambil id_profil berdasarkan id_pengguna
$id_pengguna = $_SESSION['id_pengguna'];
$sql = "SELECT id_profil FROM identitas_pengguna WHERE id_pengguna = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_pengguna);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Profil tidak ditemukan.");
}

$id_profil = $data['id_profil'];

$rating = $_POST['rating'];
$komentar = mysqli_real_escape_string($conn, $_POST['komentar']);
$tanggal = date("Y-m-d");
$id_ulasan = 'U' . str_pad(rand(1, 99999), 4, '0', STR_PAD_LEFT);

$query = "INSERT INTO ulasan (id_ulasan, id_destinasi, id_profil, rating, komentar, tgl_ulasan)
          VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);
$stmt->bind_param("sssdss", $id_ulasan, $id_destinasi, $id_profil, $rating, $komentar, $tanggal);

if ($stmt->execute()) {
    header("Location:detail.php?id=$id_destinasi#ulasan");
} else {
    echo "Gagal menyimpan ulasan: " . $stmt->error;
}
?>
