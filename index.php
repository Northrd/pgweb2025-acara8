<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEB GIS - Data Kecamatan DIY</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>
        body {
            background-color: #f8fafc;
        }
        #map {
            height: 500px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .table-container {
            margin-top: 20px;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h1, h4 {
            font-weight: bold;
            text-align: center;
        }
        h1 {
            margin-top: 20px;
            color: #0d6efd;
        }
        h4 {
            color: #495057;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>WEB GIS</h1>
        <h4>Peta dan Data Kecamatan DIY</h4>

        <!-- Peta -->
        <div id="map"></div>

        <?php
        // Koneksi ke database
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "pgweb_acara08";

        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("<div class='alert alert-danger'>Koneksi gagal: " . $conn->connect_error . "</div>");
        }

        $sql = "SELECT * FROM data_kecamatan";
        $result = $conn->query($sql);

        echo "<div class='text-center mb-3'>
                <a href='input/index.html' class='btn btn-primary'>➕ Tambah Data</a>
            </div>";

        if ($result->num_rows > 0) {
            echo "<div class='table-container'>
                    <table class='table table-striped table-hover text-center align-middle'>
                        <thead class='table-primary'>
                            <tr>
                                <th>Kecamatan</th>
                                <th>Luas (km²)</th>
                                <th>Jumlah Penduduk</th>
                                <th>Longitude</th>
                                <th>Latitude</th>
                                <th colspan='2'>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>";
            
            $data = [];
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>" . htmlspecialchars($row["kecamatan"]) . "</td>
                    <td>" . htmlspecialchars($row["luas"]) . "</td>
                    <td>" . htmlspecialchars($row["jumlah_penduduk"]) . "</td>
                    <td>" . htmlspecialchars($row["longitude"]) . "</td>
                    <td>" . htmlspecialchars($row["latitude"]) . "</td>
                    <td><a href='edit/index.php?id=" . $row["id"] . "' class='btn btn-warning btn-sm'>Edit</a></td>
                    <td><a href='delete.php?id=" . $row["id"] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus data?\")'>Hapus</a></td>
                </tr>";

                $data[] = $row;
            }

            echo "</tbody></table></div>";
        } else {
            echo "<div class='alert alert-info text-center'>Tidak ada data ditemukan.</div>";
        }

        $conn->close();
        ?>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Inisialisasi peta
        var map = L.map('map').setView([-7.7956, 110.3695], 9);

        // Tambahkan layer peta dari OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Ambil data dari PHP
        var dataKecamatan = <?php echo json_encode($data); ?>;

        // Tambahkan marker ke peta
        dataKecamatan.forEach(function(item) {
            if (item.latitude && item.longitude) {
                L.marker([item.latitude, item.longitude])
                    .addTo(map)
                    .bindPopup(
                        "<b>" + item.kecamatan + "</b><br>" +
                        "Luas: " + item.luas + " km²<br>" +
                        "Penduduk: " + item.jumlah_penduduk
                    );
            }
        });
    </script>
</body>
</html>
