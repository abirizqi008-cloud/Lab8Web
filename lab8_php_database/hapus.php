<?php
include_once 'koneksi.php';

// Mengambil ID barang
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID barang tidak valid.");
}

$id = (int) $_GET['id'];

// Query untuk menghapus data
$sql = "DELETE FROM data_barang WHERE id_barang = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

// Menjalankan query
if (mysqli_stmt_execute($stmt)) {
    header('location: index.php');
    exit;
} else {
    echo "Data gagal dihapus.";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>