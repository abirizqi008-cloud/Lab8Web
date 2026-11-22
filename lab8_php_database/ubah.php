
<?php
// ==========================================
// KONEKSI DATABASE
// ==========================================

error_reporting(E_ALL);
include_once 'koneksi.php';

// ==========================================
// MENGAMBIL ID BARANG
// ==========================================

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID barang tidak valid.");
}

$id = (int) $_GET['id'];

// ==========================================
// PROSES UPDATE DATA
// ==========================================

if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];

    $gambar = null;

    // Proses upload gambar baru
    if (
        isset($_FILES['file_gambar']) &&
        $_FILES['file_gambar']['error'] == 0
    ) {

        $filename = basename($_FILES['file_gambar']['name']);
        $filename = str_replace(' ', '_', $filename);

        $destination = __DIR__ . '/gambar/' . $filename;

        if (move_uploaded_file(
            $_FILES['file_gambar']['tmp_name'],
            $destination
        )) {
            $gambar = $filename;
        } else {
            die("Gagal mengupload gambar.");
        }
    }

    // Query update data
    if ($gambar != null) {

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

    } else {

        $sql = "UPDATE data_barang SET
                nama = ?,
                kategori = ?,
                harga_jual = ?,
                harga_beli = ?,
                stok = ?
                WHERE id_barang = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssddii",
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            $id
        );
    }

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        die("Data gagal diubah: " . mysqli_error($conn));
    }
}

// ==========================================
// MENGAMBIL DATA BARANG BERDASARKAN ID
// ==========================================

$sql = "SELECT * FROM data_barang WHERE id_barang = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Data tidak tersedia.");
}

$data = mysqli_fetch_assoc($result);

// ==========================================
// FUNGSI MEMILIH KATEGORI
// ==========================================

function is_select($var, $val) {
    if ($var == $val) {
        return 'selected="selected"';
    }

    return '';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ubah Barang</title>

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

        img {
            width: 100px;
            height: 100px;
            object-fit: contain;
            display: block;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Ubah Barang</h1>

        <div class="main">

            <form method="post"
                  action="ubah.php?id=<?php echo $id; ?>"
                  enctype="multipart/form-data">

                <div class="input">
                    <label>Nama Barang</label>

                    <input type="text"
                           name="nama"
                           value="<?php echo htmlspecialchars($data['nama']); ?>"
                           required>
                </div>

                <div class="input">
                    <label>Kategori</label>

                    <select name="kategori">

                        <option value="Komputer"
                            <?php echo is_select('Komputer', $data['kategori']); ?>>
                            Komputer
                        </option>

                        <option value="Elektronik"
                            <?php echo is_select('Elektronik', $data['kategori']); ?>>
                            Elektronik
                        </option>

                        <option value="Hand Phone"
                            <?php echo is_select('Hand Phone', $data['kategori']); ?>>
                            Hand Phone
                        </option>

                    </select>
                </div>

                <div class="input">
                    <label>Harga Jual</label>

                    <input type="number"
                           name="harga_jual"
                           value="<?php echo htmlspecialchars($data['harga_jual']); ?>"
                           required>
                </div>

                <div class="input">
                    <label>Harga Beli</label>

                    <input type="number"
                           name="harga_beli"
                           value="<?php echo htmlspecialchars($data['harga_beli']); ?>"
                           required>
                </div>

                <div class="input">
                    <label>Stok</label>

                    <input type="number"
                           name="stok"
                           value="<?php echo htmlspecialchars($data['stok']); ?>"
                           required>
                </div>

                <div class="input">
                    <label>Gambar Saat Ini</label>

                    <?php if (!empty($data['gambar'])): ?>

                        <img src="gambar/<?php echo htmlspecialchars($data['gambar']); ?>"
                             alt="Gambar Barang">

                    <?php else: ?>

                        <p>Belum ada gambar.</p>

                    <?php endif; ?>
                </div>

                <div class="input">
                    <label>Ganti Gambar</label>

                    <input type="file"
                           name="file_gambar"
                           accept="image/*">
                </div>

                <div class="submit">

                    <input type="submit"
                           name="submit"
                           value="Simpan">

                </div>

            </form>

            <p>
                <a href="index.php">Kembali ke Data Barang</a>
            </p>

        </div>

    </div>

</body>
</html>