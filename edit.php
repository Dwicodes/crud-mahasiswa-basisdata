<?php
include 'config/db.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id = $id");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h2>Edit Data Mahasiswa</h2>
    <form action="proses_edit.php" method="post">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">

        <label>NIM:</label><br>
        <input type="text" name="nim" value="<?= $data['nim'] ?>" required><br><br>

        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= $data['nama'] ?>" required><br><br>

        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" value="<?= $data['jurusan'] ?>" required><br><br>

        <button type="submit">Update</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>
