<?php
// Sesuaikan dengan setting MySQL kamu
$servername = "localhost";
$username = "root";
$password = ""; // kosongkan jika default XAMPP
$dbname = "pgweb_7";

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM penduduk";
$result = $conn->query($sql);

echo "<a href='index.html'> Form Input</a><br><br>";
echo "<a href='peta.php'> Web GIS</a><br><br>";

if ($result->num_rows > 0) {
    echo "<h2>Data Penduduk</h2>";
    echo "<table border='1' cellspacing='0' cellpadding='5'>
            <tr>
                <th>Kecamatan</th>
                <th>Longitude</th>
                <th>Latitude</th>
                <th>Luas</th>
                <th>Jumlah Penduduk</th>
                <th colspan='2'>Aksi</th>
            </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["kecamatan"]."</td>
                <td>".$row["longitude"]."</td>
                <td>".$row["latitude"]."</td>
                <td>".$row["luas"]."</td>
                <td align='right'>".$row["jumlah_penduduk"]."</td>
                <td><a href=delete.php?id=".$row["id"].">hapus</a></td>
                <td><a href=edit/index.php?id=".$row["id"].">edit</a></td>
            </tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}

$conn->close();
?>