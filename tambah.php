<?php
include_once("koneksi.php");

$error = "";

if (isset($_POST['submit'])) {
    $nama = trim($_POST['nama']);
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];

    $gambar = "";

    // Proses upload gambar
    if (isset($_FILES['file_gambar']) &&
        $_FILES['file_gambar']['error'] == 0) {

        $nama_file = basename($_FILES['file_gambar']['name']);
        $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        $ekstensi_diizinkan = ['jpg', 'jpeg', 'png'];

        if (!in_array($ekstensi, $ekstensi_diizinkan)) {
            $error = "Format gambar harus JPG, JPEG, atau PNG.";
        } elseif ($_FILES['file_gambar']['size'] > 2 * 1024 * 1024) {
            $error = "Ukuran gambar maksimal 2 MB.";
        } else {
            $nama_baru = uniqid() . "." . $ekstensi;
            $tujuan = "gambar/" . $nama_baru;

            if (move_uploaded_file(
                $_FILES['file_gambar']['tmp_name'],
                $tujuan
            )) {
                $gambar = $nama_baru;
            } else {
                $error = "Gagal mengupload gambar.";
            }
        }
    }

    if ($error == "") {
        $sql = "INSERT INTO data_barang
                (nama, kategori, harga_jual, harga_beli, stok, gambar)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssddis",
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            $gambar
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menambahkan data barang.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
</head>
<body>

<div class="container">
    <h1>Tambah Barang</h1>

    <?php if ($error != ""): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="post" action="tambah.php"
          enctype="multipart/form-data">

        <p>
            <label>Nama Barang</label><br>
            <input type="text" name="nama" required>
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="kategori" required>
                <option value="Komputer">Komputer</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Hand Phone">Hand Phone</option>
            </select>
        </p>

        <p>
            <label>Harga Jual</label><br>
            <input type="number" name="harga_jual"
                   min="0" required>
        </p>

        <p>
            <label>Harga Beli</label><br>
            <input type="number" name="harga_beli"
                   min="0" required>
        </p>

        <p>
            <label>Stok</label><br>
            <input type="number" name="stok"
                   min="0" required>
        </p>

        <p>
            <label>File Gambar</label><br>
            <input type="file" name="file_gambar"
                   accept=".jpg,.jpeg,.png">
        </p>

        <p>
            <button type="submit" name="submit">
                Simpan
            </button>
            <a href="index.php">Kembali</a>
        </p>

    </form>
</div>

</body>
</html>