<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    $query = "INSERT INTO mahasiswa (nama, nim, jurusan) 
              VALUES ('$nama', '$nim', '$jurusan')";
    
    $result = mysqli_query($koneksi, $query); 

    if ($result) {
        echo "<script>
                alert('Data mahasiswa berhasil disimpan!');
                window.location.href='tampilan.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');
                window.location.href='tampilan.php';
              </script>";
    }

} else {
    header("Location: tampilan.php");
    exit();
}
?>