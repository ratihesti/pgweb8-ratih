<?php 
    $id = $_POST['id']; 
    $kecamatan = $_POST['kecamatan']; 
    $longitude = $_POST['longitude']; 
    $latitude = $_POST['latitude']; 
    $luas = $_POST['luas']; 
    $jumlah_penduduk = $_POST['jumlah_penduduk']; 

    /* Koneksi ke database MySQL lokal */
    $servername = "localhost"; 
    $username = "root"; 
    $password = ""; /* kosongkan jika root tidak memiliki password */
    $dbname = "pgweb_7"; 

    /* Membuat koneksi */
    $conn = new mysqli($servername, $username, $password, $dbname); 

    /* Periksa koneksi */
    if ($conn->connect_error) { 
        die("Koneksi gagal: " . $conn->connect_error); 
    } 

    /* Query untuk memperbarui data berdasarkan ID */
    $sql = "UPDATE penduduk 
            SET kecamatan='$kecamatan', 
                longitude=$longitude, 
                latitude=$latitude, 
                luas=$luas, 
                jumlah_penduduk=$jumlah_penduduk 
            WHERE id=$id"; 

    /* Eksekusi query */
    if ($conn->query($sql) === TRUE) { 
        echo "Data dengan ID $id berhasil diedit."; 
    } else { 
        echo "Terjadi kesalahan: " . $conn->error; 
    } 

    /* Tutup koneksi */
    $conn->close(); 

    /* Arahkan kembali ke halaman utama */
    header("Location: ../peta.php"); 
    exit();
?>