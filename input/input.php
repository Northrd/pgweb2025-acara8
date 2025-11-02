<?php
$kecamatan = $_POST['kecamatan'];
$luas = $_POST['luas'];
$jumlah_penduduk = $_POST['jumlah_penduduk'];
$longitude = $_POST['longitude'];
$latitude = $_POST['latitude'];

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'pgweb_acara08';

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: ". $conn->connect_error);
}
$sql = "INSERT INTO data_kecamatan (kecamatan, luas, jumlah_penduduk, longitude, latitude) VALUES ('".$kecamatan."', '".$luas."', '".$jumlah_penduduk."', '".$longitude."', '".$latitude."')";

if ($conn->query($sql)=== TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: ".$sql."<br>". $conn->error;
}
$conn->close() ;

header("Location: ../index.php");
?>