<?php
include 'koneksi.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: tampilan.php");
    exit();
}

$id_edit = mysqli_real_escape_string($koneksi, $_GET['id']);
$query_ambil = "SELECT * FROM mahasiswa WHERE id='$id_edit'";
$result_ambil = mysqli_query($koneksi, $query_ambil);

if (mysqli_num_rows($result_ambil) == 0) {
    die("<script>alert('Data tidak ditemukan!'); window.location.href='tampil.php';</script>");
}

$data_lama = mysqli_fetch_assoc($result_ambil);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
       $nama_baru = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nim_baru = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $jurusan_baru = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    $query_update = "UPDATE mahasiswa SET 
                    nama='$nama_baru',
                    nim='$nim_baru',
                    jurusan='$jurusan_baru'
                    WHERE id='$id_edit'";
    
    $result_update = mysqli_query($koneksi, $query_update);

    if ($result_update) {
        echo "<script>
                alert('Data mahasiswa berhasil diupdate!');
                window.location.href='tampilan.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');
                window.location.href='tampilan.php';
              </script>";
    }
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>EDIT DATA MAHASISWA</h2>
    <form method="POST" action="edit.php?id=<?php echo $data_lama['id']; ?>">
        
        <label>NIM:</label><br>
        <input type="text" name="nim" value="<?php echo $data_lama['nim']; ?>"><br><br>
        
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?php echo $data_lama['nama']; ?>"><br><br>
        
        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" value="<?php echo $data_lama['jurusan']; ?>"><br><br>
        
        <button type="submit">Simpan Perubahan</button>
        <a href="tampilan.php">Batal</a>
    </form>
</body>
</html>