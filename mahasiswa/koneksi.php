<?php
$koneksi = mysqli_connect("localhost", "root", "", "mahasiswa"); 

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
} else {

    echo "<script>alert('Koneksi database berhasil!');</script>";
}
?>
