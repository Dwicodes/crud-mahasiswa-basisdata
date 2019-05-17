<?php
include 'config/db.php';

$id      = $_POST['id'];
$nim     = $_POST['nim'];
$nama    = $_POST['nama'];
$jurusan = $_POST['jurusan'];

$query = "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan' WHERE id=$id";
$result = mysqli_query($conn, $query);

if ($result) {
    header("Location: index.php?pesan=edit_berhasil");
} else {
    echo "Gagal mengedit data: " . mysqli_error($conn);
}
?>
