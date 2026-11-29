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
    die("Data barang tidak tersedia.");
}

$error = "";

if (isset($_POST['submit'])) {
    $nama = trim($_POST['nama']);
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];

    // Gunakan gambar lama jika tidak upload gambar baru
    $gambar = $data['gambar'];

    if (isset($_FILES['file_gambar']) &&
        $_FILES['file_gambar']['error'] != 4) {

        if ($_FILES['file_gambar']['error'] == 0) {
            $nama_file = basename($_FILES['file_gambar']['name']);
            $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

            if (!in_array($ekstensi, ['jpg', 'jpeg', 'png'])) {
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
        } else {
            $error = "Terjadi kesalahan saat upload gambar.";
        }
    }

    if ($error == "") {
        $sql = "UPDATE data_barang SET
                nama = ?,
                kategori = ?,
                harga_jual = ?,
                harga_beli = ?,
                stok = ?,
                gambar = ?
                WHERE id_barang = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssddisi",
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            $gambar,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal mengubah data barang.";
        }
    }

    // Perbarui tampilan form
    $data['nama'] = $nama;
    $data['kategori'] = $kategori;
    $data['harga_jual'] = $harga_jual;
    $data['harga_beli'] = $harga_beli;
    $data['stok'] = $stok;
    $data['gambar'] = $gambar;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Barang</title>
</head>
<body>

<div class="container">
    <h1>Ubah Barang</h1>

    <?php if ($error != ""): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="post"
          action="ubah.php?id=<?= $id; ?>"
          enctype="multipart/form-data">

        <div class="input">
            <label>Nama Barang</label><br>
            <input type="text" name="nama"
                value="<?= htmlspecialchars($data['nama']); ?>"
                required>
        </div>

        <br>

        <div class="input">
            <label>Kategori</label><br>
            <select name="kategori">
                <?php
                $kategori_list = [
                    "Komputer",
                    "Elektronik",
                    "Hand Phone"
                ];

                foreach ($kategori_list as $kategori):
                ?>
                    <option value="<?= $kategori; ?>"
                        <?= ($data['kategori'] == $kategori)
                            ? 'selected' : ''; ?>>
                        <?= $kategori; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <br>

        <div class="input">
            <label>Harga Jual</label><br>
            <input type="number" name="harga_jual"
                value="<?= htmlspecialchars($data['harga_jual']); ?>"
                min="0" required>
        </div>

        <br>

        <div class="input">
            <label>Harga Beli</label><br>
            <input type="number" name="harga_beli"
                value="<?= htmlspecialchars($data['harga_beli']); ?>"
                min="0" required>
        </div>

        <br>

        <div class="input">
            <label>Stok</label><br>
            <input type="number" name="stok"
                value="<?= htmlspecialchars($data['stok']); ?>"
                min="0" required>
        </div>

        <br>

        <div class="input">
            <label>File Gambar</label><br>
            <input type="file" name="file_gambar"
                accept=".jpg,.jpeg,.png">
        </div>

        <br>

        <div class="submit">
            <button type="submit" name="submit">
                Simpan
            </button>

            <a href="index.php">Kembali</a>
        </div>

    </form>
</div>

</body>
</html>