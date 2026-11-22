
<?php
// ==========================================
// KONEKSI DATABASE
// ==========================================

$host = "localhost";
$user = "root";
$pass = "";
$db   = "latihan1";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// ==========================================
// QUERY MENAMPILKAN DATA BARANG
// ==========================================

$sql = "SELECT * FROM data_barang";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
</head>

<body>

    <h1>Data Barang</h1>

    <a href="tambah.php">Tambah Barang</a>

    <table border="1">
        <tr>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <th>ID Barang</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                <tr>
                    <td>
                        <img
                            src="gambar/<?php echo htmlspecialchars($row['gambar']); ?>"
                            alt="<?php echo htmlspecialchars($row['nama']); ?>"
                            width="100"
                        >
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['nama']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['kategori']); ?>
                    </td>

                    <td>
                        <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?>
                    </td>

                    <td>
                        <?php echo number_format($row['harga_beli'], 0, ',', '.'); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['stok']); ?>
                    </td>

                    <td>
                        <a href="ubah.php?id=<?php echo $row['id_barang']; ?>">
                            Ubah
                        </a>

                        |

                        <a href="hapus.php?id=<?php echo $row['id_barang']; ?>"
                           onclick="return confirm('Yakin ingin menghapus data ini?');">
                            Hapus
                        </a>
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">Belum ada data</td>
            </tr>

        <?php endif; ?>

    </table>

</body>
</html>

<?php
// ==========================================
// MENUTUP KONEKSI DATABASE
// ==========================================

mysqli_close($conn);
?>