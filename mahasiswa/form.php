<!DOCTYPE html>
<html>
<head>
    <title>Input Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Form Input Data Mahasiswa</h2>

<form action="prosesinput.php" method="POST">
    Nama: <br>
    <input type="text" name="nama" required><br><br>

    NIM: <br>
    <input type="text" name="nim" required><br><br>

    Jurusan: <br>
    <input type="text" name="jurusan" required><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>
