<?php
include 'config/db.php';

$id = $_GET['id'];
$query = "DELETE FROM mahasiswa WHERE id = $id";
$result = mysqli_query($conn, $query);

if ($result) {
    header("Location: index.php?pesan=hapus_berhasil");
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>
