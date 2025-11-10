<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pgweb_7";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$sql = "SELECT * FROM penduduk";
$result = $conn->query($sql);

$dataPoints = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $dataPoints[] = [
            "id" => $row["id"],
            "kecamatan" => $row["kecamatan"],
            "lat" => floatval($row["latitude"]),
            "lon" => floatval($row["longitude"]),
            "luas" => $row["luas"],
            "jumlah" => $row["jumlah_penduduk"]
        ];
    }
}
$conn->close();
$pointsJSON = json_encode($dataPoints);
?>

<!DOCTYPE html>
<html>
<head>
    <title>WEB GIS Kabupaten Sleman</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header judul di tengah atas */
        .header {
            text-align: center;
            font-weight: bold;
            font-size: 20px;
            padding: 12px;
            background-color: #bb7be6ff;
            color: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            z-index: 1000;
        }

        /* Kontainer utama tabel dan peta berdampingan */
        .main-content {
            display: flex;
            flex: 1;
            height: calc(100vh - 60px);
        }

        /* Bagian kiri (tabel) */
        .table-container {
            width: 38%;
            overflow-y: auto;
            padding: 15px;
            background-color: #f9f9f9;
            border-right: 1px solid #ccc;
            box-sizing: border-box;
        }

        h3 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 7px;
            text-align: left;
        }

        th {
            background-color: #bb7be6ff;
            color: white;
            position: sticky;
            top: 0;
        }

        td a {
            text-decoration: none;
            color: #bb7be6ff;
            font-weight: bold;
        }

        td a:hover {
            text-decoration: underline;
        }

        /* Tombol kembali di bawah tabel */
        .button-group {
            margin-top: 15px;
            text-align: center;
        }

        .back-link {
            display: inline-block;
            margin: 5px;
            text-decoration: none;
            color: white;
            background-color: #bb7be6ff;
            padding: 8px 14px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            transition: 0.2s;
        }

        .back-link:hover {
            background-color: #a161d9;
        }

        /* Bagian kanan (peta) */
        #map {
            flex: 1;
            height: 100%;
            width: 100%;
        }
    </style>
</head>
<body>

<!-- Judul di atas tengah -->
<div class="header">WEB GIS Kabupaten Sleman</div>

<div class="main-content">
    <!-- Kolom kiri: tabel data -->
    <div class="table-container">
        <h3>Data Penduduk Kecamatan</h3>
        <table>
            <tr>
                <th>Kecamatan</th>
                <th>Longitude</th>
                <th>Latitude</th>
                <th>Luas (km²)</th>
                <th>Jumlah Penduduk</th>
                <th colspan="2">Aksi</th>
            </tr>
            <?php
            $data = json_decode($pointsJSON, true);
            foreach ($data as $row) {
                echo "<tr>
                    <td>{$row['kecamatan']}</td>
                    <td>{$row['lon']}</td>
                    <td>{$row['lat']}</td>
                    <td>{$row['luas']}</td>
                    <td>{$row['jumlah']}</td>
                    <td><a href='delete.php?id={$row['id']}'>hapus</a></td>
                    <td><a href='edit/index.php?id={$row['id']}'>edit</a></td>
                </tr>";
            }
            ?>
        </table>

        <!-- Dua tombol kembali di bawah tabel -->
        <div class="button-group">
            <a href="index2.php" class="back-link">← Kembali ke Tabel Data Penduduk</a>
            <a href="index.html" class="back-link">← Kembali ke Form Input</a>
        </div>
    </div>

    <!-- Kolom kanan: peta -->
    <div id="map"></div>
</div>

<script>
var data = <?php echo $pointsJSON; ?>;

var map = L.map('map').setView([-7.75, 110.35], 11);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 18,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

data.forEach(function(item) {
    if (item.lat && item.lon) {
        L.marker([item.lat, item.lon])
            .addTo(map)
            .bindPopup(
                "<b>" + item.kecamatan + "</b><br>" +
                "Koordinat: " + item.lat + ", " + item.lon + "<br>" +
                "Luas: " + item.luas + "<br>" +
                "Jumlah Penduduk: " + item.jumlah
            );
    }
});
</script>

</body>
</html>
