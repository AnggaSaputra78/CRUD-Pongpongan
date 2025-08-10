<?php
// koneksi ke database
$host = "localhost"; 
$user = "root"; // username MySQL (default di XAMPP/Laragon)
$pass = "";     // password MySQL (default kosong di XAMPP/Laragon)
$db   = "desa_pongpongan"; // ganti sesuai nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ambil data dari form
$nama            = mysqli_real_escape_string($conn, $_POST['nama']);
$alamat          = mysqli_real_escape_string($conn, $_POST['alamat']);
$no_kk           = mysqli_real_escape_string($conn, $_POST['no_kk']);
$nik             = mysqli_real_escape_string($conn, $_POST['nik']);
$jenis_kelamin   = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
$status_pekerjaan= mysqli_real_escape_string($conn, $_POST['status_pekerjaan']);

// query insert
$sql = "INSERT INTO warga (nama, alamat, no_kk, nik, jenis_kelamin, status_pekerjaan) 
        VALUES ('$nama', '$alamat', '$no_kk', '$nik', '$jenis_kelamin', '$status_pekerjaan')";

if (mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Data berhasil disimpan!');
            window.location.href = 'index.php';
          </script>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>
