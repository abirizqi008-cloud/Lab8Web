<?php
error_reporting(E_ALL);
include_once 'koneksi.php';

$pesan = "";

if (isset($_POST['submit'])) {

    // Mengambil data dari form
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];

    // Mengambil file gambar
    $file_gambar = $_FILES['file_gambar'];
    $gambar = "";

    // Proses upload gambar
    if ($file_gambar['error'] == 0) {

        $filename = basename($file_gambar['name']);
        $filename = str_replace(' ', '_', $filename);

        $destination = __DIR__ . '/gambar/' . $filename;

        if (move_uploaded_file($file_gambar['tmp_name'], $destination)) {
            $gambar = $filename;
        } else {
            $pesan = "Gagal mengupload gambar.";
        }
    }

    // Menambahkan data ke database
    if ($pesan == "") {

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
            $pesan = "Data gagal ditambahkan.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        h1 {
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        .input {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input, select {
            width: 100%;
            padding: 9px;
            box-sizing: border-box;
        }

        .submit input {
            background-color: blue;
            color: white;
            border: none;
            cursor: pointer;
        }

        .pesan {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Tambah Barang</h1>

    <?php if ($pesan != ""): ?>
        <p class="pesan">
            <?php echo htmlspecialchars($pesan); ?>
        </p>
    <?php endif; ?>

    <div class="main">

        <form method="post" action="tambah.php"
              enctype="multipart/form-data">

            <div class="input">
                <label>Nama Barang</label>
                <input type="text" name="nama" required>
            </div>

            <div class="input">
                <label>Kategori</label>
                <select name="kategori">
                    <option value="Komputer">Komputer</option>
                    <option value="Elektronik">Elektronik</option>
                    <option value="Hand Phone">Hand Phone</option>
                </select>
            </div>

            <div class="input">
                <label>Harga Jual</label>
                <input type="number" name="harga_jual" required>
            </div>

            <div class="input">
                <label>Harga Beli</label>
                <input type="number" name="harga_beli" required>
            </div>

            <div class="input">
                <label>Stok</label>
                <input type="number" name="stok" required>
            </div>

            <div class="input">
                <label>File Gambar</label>
                <input type="file" name="file_gambar"
                       accept="image/*">
            </div>

            <div class="submit">
                <input type="submit" name="submit" value="Simpan">
            </div>

        </form>

        <p>
            <a href="index.php">Kembali ke Data Barang</a>
        </p>

    </div>
</div>

</body>
</html>
