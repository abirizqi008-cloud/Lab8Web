<?php
include_once("koneksi.php");

if (!isset($_GET['id'])) {
    die("ID barang tidak ditemukan.");
}

$id = (int) $_GET['id'];

// Mengambil data barang
$sql = "SELECT * FROM data_barang WHERE id_barang = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data barang tidak ditemukan.");
}

// Proses hapus data
if (isset($_POST['hapus'])) {
    $sql = "DELETE FROM data_barang WHERE id_barang = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        die("Gagal menghapus data barang.");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hapus Barang</title>
</head>
<body>

    <h1>Hapus Barang</h1>

    <p>Apakah kamu yakin ingin menghapus barang berikut?</p>

    <p>
        Nama Barang:
        <strong>
            <?= htmlspecialchars($data['nama']); ?>
        </strong>
    </p>

    <form method="post">
        <button type="submit" name="hapus">
            Ya, Hapus
        </button>

        <a href="index.php">Batal</a>
    </form>

</body>
</html>