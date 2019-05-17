<?php
include 'config/db.php';

$nim     = $_POST['nim'];
$nama    = $_POST['nama'];
$jurusan = $_POST['jurusan'];

$query = "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES ('$nim', '$nama', '$jurusan')";
$result = mysqli_query($conn, $query);

if ($result) {
    header("Location: index.php?pesan=tambah_berhasil");
} else {
    echo "Gagal menambahkan data: " . mysqli_error($conn);
}
?>
