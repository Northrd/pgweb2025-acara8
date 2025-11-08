<?php
// Ambil id dari URL
$id = $_GET["id"];

// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pgweb_acara08";

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Query hapus data
$sql = "DELETE FROM data_kecamatan WHERE id = '$id'";

if ($conn->query($sql) === TRUE) {
    // Jika berhasil, kembali ke halaman utama
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Tutup koneksi
$conn->close();
?>