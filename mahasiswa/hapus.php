<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
      $id = mysqli_real_escape_string($koneksi, $_GET['id']);

       $query = "DELETE FROM mahasiswa WHERE id='$id'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
                alert('Data mahasiswa berhasil dihapus!');
                window.location.href='tampilan.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');
                window.location.href='tampil.php';
              </script>";
    }
} else {
      header("Location: tampil.php");
    exit();
}
?>