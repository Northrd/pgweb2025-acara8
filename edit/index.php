<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kecamatan</title>
</head>
<body>
    <h2>Form Edit</h2>

<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pgweb_acara08";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$id = $_GET["id"];
$sql = "SELECT * FROM data_kecamatan WHERE id='$id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<form action='edit.php' onsubmit='return validateForm(event)' method='post'>";
    while ($row = $result->fetch_assoc()) {
        echo "
            <input type='hidden' name='id' value='" . $row['id'] . "'><br>

            <label for='kec'>Kecamatan:</label><br>
            <input type='text' id='kec' name='kecamatan' value='" . $row['kecamatan'] . "'><br>

            <label for='long'>Longitude:</label><br>
            <input type='text' id='long' name='longitude' value='" . $row['longitude'] . "'><br>

            <label for='lat'>Latitude:</label><br>
            <input type='text' id='lat' name='latitude' value='" . $row['latitude'] . "'><br>

            <label for='luas'>Luas:</label><br>
            <input type='text' id='luas' name='luas' value='" . $row['luas'] . "'><br>

            <label for='jml_pddk'>Jumlah Penduduk:</label><br>
            <input type='text' id='jml_pddk' name='jumlah_penduduk' value='" . $row['jumlah_penduduk'] . "'><br><br>
        ";
    }
    echo "<input type='submit' value='Simpan'>";
    echo "</form>";
} else {
    echo "Data tidak ditemukan.";
}
$conn->close();
?>

<p id="informasi"></p>

<script>
function validateForm(event) {
    let luas = document.getElementById("luas").value;
    let info = document.getElementById("informasi");
    info.innerHTML = ""; // Reset pesan

    if (isNaN(luas) || luas < 1) {
        info.innerHTML = "⚠️ Data luas harus angka dan lebih besar dari 0";
        event.preventDefault(); // hentikan submit
        return false;
    }
    return true; // lanjut submit kalau valid
}
</script>

</body>
</html>
