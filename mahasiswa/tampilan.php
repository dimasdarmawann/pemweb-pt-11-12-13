<?php
include 'koneksi.php';

$search_keyword = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

$allowed_columns = ['nim', 'nama', 'jurusan'];
$sort_column = 'id'; 
$sort_order = 'ASC'; 

if (isset($_GET['sort']) && in_array($_GET['sort'], $allowed_columns)) {
    $sort_column = $_GET['sort'];
}

if (isset($_GET['order']) && in_array(strtoupper($_GET['order']), ['ASC', 'DESC'])) {
    $sort_order = strtoupper($_GET['order']);
}

$query = "SELECT * FROM mahasiswa";
$conditions = [];

if (!empty($search_keyword)) {
    $conditions[] = "nim LIKE '%$search_keyword%' OR nama LIKE '%$search_keyword%' OR jurusan LIKE '%$search_keyword%'";
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " ORDER BY $sort_column $sort_order";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa (Search & Sort)</title>
    <style>
        .sort-link { text-decoration: none; color: inherit; }
    </style>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>DATA MAHASISWA</h2>
    <a href="form.php">Tambah Data Baru</a>
    <br><br>

    <form method="GET" action="tampilan.php" style="margin-bottom: 20px;">
        <input type="text" name="search" placeholder="Cari Nama/NIM/Jurusan..." value="<?php echo htmlspecialchars($search_keyword); ?>">
        <button type="submit">Cari</button>
        <a href="tampilan.php">Reset</a>
    </form>

    <table border="1">
        <tr>
            <th>No.</th>
            
            <th>
                <a class="sort-link" href="?sort=nim&order=<?php echo ($sort_column == 'nim' && $sort_order == 'ASC') ? 'DESC' : 'ASC'; ?>&search=<?php echo htmlspecialchars($search_keyword); ?>">
                    NIM <?php if ($sort_column == 'nim') echo ($sort_order == 'ASC' ? '▲' : '▼'); ?>
                </a>
            </th>
            
            <th>
                <a class="sort-link" href="?sort=nama&order=<?php echo ($sort_column == 'nama' && $sort_order == 'ASC') ? 'DESC' : 'ASC'; ?>&search=<?php echo htmlspecialchars($search_keyword); ?>">
                    Nama <?php if ($sort_column == 'nama') echo ($sort_order == 'ASC' ? '▲' : '▼'); ?>
                </a>
            </th>
            
            <th>
                <a class="sort-link" href="?sort=jurusan&order=<?php echo ($sort_column == 'jurusan' && $sort_order == 'ASC') ? 'DESC' : 'ASC'; ?>&search=<?php echo htmlspecialchars($search_keyword); ?>">
                    Jurusan <?php if ($sort_column == 'jurusan') echo ($sort_order == 'ASC' ? '▲' : '▼'); ?>
                </a>
            </th>
            
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        
        if (mysqli_num_rows($result) > 0) {
            while ($data = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($data['nim']); ?></td>
                    <td><?php echo htmlspecialchars($data['nama']); ?></td>
                    <td><?php echo htmlspecialchars($data['jurusan']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $data['id']; ?>">EDIT</a> |
                        <a href="hapus.php?id=<?php echo $data['id']; ?>" 
                           onclick="return confirm('Yakin ingin menghapus data ini?')">HAPUS</a>
                    </td>
                </tr>
            <?php
            }
        } else {
            echo "<tr><td colspan='5'>Data tidak ditemukan.</td></tr>";
        }
        ?>
    </table>
</body>
</html>