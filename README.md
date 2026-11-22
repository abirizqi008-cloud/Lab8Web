# Lab8Web

# LAPORAN PRAKTIKUM PEMROGRAMAN WEB
## MODUL 8 – PHP DAN DATABASE MYSQL

## Identitas
- **Nama** : Muhammad Agusti Abi Rizqi
- **NIM / Kelas** : 312510042 / I253A
- **Prodi. / Semester** : Teknik Informatika / 3
- **Mata Kuliah** : Pemrograman Web
- **Dosen Pengampu** : Agung Nugroho, S.Kom., M.Kom.

## 1. Tujuan Praktikum

Adapun tujuan dari praktikum ini adalah:

1. Mahasiswa mampu memahami konsep dasar Database.
2. Mahasiswa mampu memahami konsep dasar CRUD menggunakan PHP.
3. Mahasiswa mampu membuat program CRUD sederhana menggunakan PHP.

## 2. Perangkat yang Digunakan

    Perangkat lunak dan teknologi yang digunakan dalam praktikum ini adalah:
    1. **XAMPP** – Digunakan sebagai server lokal untuk menjalankan Apache dan MySQL.
    2. **Visual Studio Code** – Digunakan untuk menulis dan mengedit kode program PHP.
    3. **PHP** – Digunakan sebagai bahasa pemrograman untuk membuat aplikasi CRUD.
    4. **MySQL** – Digunakan untuk menyimpan dan mengelola data.
    5. **phpMyAdmin** – Digunakan untuk mengelola database MySQL melalui browser.
    6. **Google Chrome** – Digunakan untuk menjalankan dan menguji aplikasi web.

## 3. Langkah-Langkah Praktikum

### 3.1 Menjalankan XAMPP

Langkah pertama adalah membuka aplikasi XAMPP Control Panel, kemudian menjalankan Apache dan MySQL dengan menekan tombol Start.

Apache digunakan sebagai web server untuk menjalankan program PHP, sedangkan MySQL digunakan sebagai database untuk menyimpan data barang.

Setelah keduanya berjalan, aplikasi dapat diakses melalui browser menggunakan localhost.

**Dokumentasi:**

![XAMPP Control Panel](images/Gambar1.jpg)

### 3.2 Membuka phpMyAdmin

Setelah Apache dan MySQL aktif, langkah selanjutnya adalah membuka phpMyAdmin melalui browser dengan alamat:

`http://localhost/phpmyadmin/`

phpMyAdmin digunakan untuk membuat database, membuat tabel, serta mengelola data yang akan digunakan dalam aplikasi.

**Dokumentasi:**

![Halaman phpMyAdmin](images/Gambar2.jpg)

### 3.3 Membuat Database

Pada tahap ini dilakukan pembuatan database dengan nama `latihan1`.

Pembuatan database dilakukan melalui menu SQL di phpMyAdmin menggunakan perintah:

```sql
CREATE DATABASE latihan1;
```

Database ini digunakan untuk menyimpan data barang yang akan dikelola melalui aplikasi PHP.

**Dokumentasi:**

![Membuat Database](images/Gambar3.jpg)
![Membuat Database](images/Gambar4.jpg)

### 3.4 Membuat Tabel Data Barang

Setelah database berhasil dibuat, langkah selanjutnya adalah membuat tabel dengan nama `data_barang`.

Tabel tersebut digunakan untuk menyimpan informasi barang dengan struktur sebagai berikut:

- `id_barang` – ID barang sebagai primary key dan auto increment.
- `kategori` – Kategori barang.
- `nama` – Nama barang.
- `gambar` – Nama file gambar barang.
- `harga_beli` – Harga pembelian barang.
- `harga_jual` – Harga penjualan barang.
- `stok` – Jumlah persediaan barang.

Pembuatan tabel dilakukan menggunakan perintah SQL:

```sql
CREATE TABLE data_barang (
    id_barang int(10) auto_increment PRIMARY KEY,
    kategori varchar(30),
    nama varchar(30),
    gambar varchar(100),
    harga_beli decimal(10,0),
    harga_jual decimal(10,0),
    stok int(4)
);
```

**Dokumentasi:**

![Perintah Membuat Tabel](images/Gambar5.jpg)

### 3.5 Hasil Pembuatan Tabel

Setelah perintah SQL dijalankan, tabel `data_barang` berhasil dibuat di dalam database `latihan1`.

Tabel tersebut menjadi tempat penyimpanan seluruh informasi barang yang nantinya ditampilkan dan dikelola melalui aplikasi PHP.

**Dokumentasi:**

![Hasil Pembuatan Tabel](images/Gambar6.jpg)

#### 3.7 Membuat Koneksi Database

Langkah selanjutnya adalah membuat file `koneksi.php`.

File ini berfungsi untuk menghubungkan aplikasi PHP dengan database MySQL menggunakan fungsi `mysqli_connect()`.

Koneksi menggunakan pengaturan berikut:

- Host: localhost
- Username: root
- Password: kosong
- Database: latihan1

Dengan adanya file koneksi, program PHP dapat menjalankan perintah SQL untuk mengakses dan mengelola data barang.

**Dokumentasi:**

![Hasil Pembuatan Tabel](images/Gambar10.jpg)
![Hasil Pembuatan Tabel](images/Gambar34.jpg)

### 3.8 Menampilkan Data Barang (READ)

Pada tahap ini dibuat file `index.php` untuk menampilkan seluruh data barang yang tersimpan di database.

Proses pengambilan data menggunakan perintah SQL `SELECT` dan fungsi `mysqli_query()`.

Data ditampilkan dalam bentuk tabel yang berisi gambar, nama barang, kategori, harga jual, harga beli, stok, dan aksi.

Selain itu, gambar barang ditampilkan menggunakan tag HTML `<img>` dengan mengambil nama file gambar dari database.

**Dokumentasi:**
![Hasil Pembuatan Tabel](images/Gambar8.jpg)

### 3.9 Menambahkan Data Barang (CREATE)

Selanjutnya dibuat file `tambah.php` untuk menambahkan barang baru ke dalam database.

Form tambah barang berisi beberapa input, yaitu nama barang, kategori, harga jual, harga beli, stok, dan gambar.

Ketika formulir dikirim, program PHP memproses data menggunakan metode POST dan menyimpannya ke database menggunakan perintah SQL `INSERT`.

Fitur upload gambar juga digunakan agar setiap barang dapat memiliki gambar yang ditampilkan pada halaman utama.

**Dokumentasi:**
![Hasil Pembuatan Tabel](images/Gambar7.jpg)

![Hasil Pembuatan Tabel](images/Gambar9.jpg)

#### 3.10 Mengubah Data Barang (UPDATE)

Pada tahap ini dibuat file `ubah.php` untuk mengedit data barang yang sudah tersimpan di database.

Data barang diambil berdasarkan `id_barang` menggunakan perintah SQL `SELECT`.

Formulir perubahan menampilkan data sebelumnya sehingga pengguna dapat mengubah nama barang, kategori, harga jual, harga beli, stok, dan gambar.

Proses penyimpanan perubahan menggunakan perintah SQL `UPDATE`.

Pada proses pengujian, sempat ditemukan kesalahan ketika kategori berubah menjadi angka 0 setelah data disimpan. Kesalahan tersebut diperbaiki dengan menyesuaikan tipe parameter pada fungsi `mysqli_stmt_bind_param()` agar kategori diproses sebagai string.

Setelah diperbaiki, perubahan harga dan kategori dapat disimpan dengan benar. Gambar lama juga tetap digunakan apabila pengguna tidak mengunggah gambar baru.

**Dokumentasi:**
![Hasil Pembuatan Tabel](images/Gambar26.jpg)

![Hasil Pembuatan Tabel](images/Gambar27.jpg)

#### 3.11 Menghapus Data Barang (DELETE)

Tahap berikutnya adalah membuat file `hapus.php` untuk menghapus data barang berdasarkan `id_barang`.

Proses penghapusan menggunakan perintah SQL `DELETE`.

Pada halaman utama, ditambahkan link Hapus pada setiap baris data barang. Ketika link tersebut diklik, muncul pesan konfirmasi sebelum data benar-benar dihapus.

Setelah penghapusan berhasil, halaman kembali ke `index.php` dan data yang dihapus tidak lagi ditampilkan.

**Dokumentasi:**
![Hasil Pembuatan Tabel](images/Gambar31.jpg)

![Hasil Pembuatan Tabel](images/Gambar32.jpg)

![Hasil Pembuatan Tabel](images/Gambar33.jpg)

### 4. Struktur Folder Proyek

Struktur folder proyek yang digunakan dalam praktikum ini adalah:

```text
lab8_php_database/
│
├── gambar/
│   ├── hp_samsung.jpg
│   ├── hp_xiaomi.jpg
│   └── hp_oppo.jpg
│
├── screenshots/
│   ├── 01-xampp.jpg
│   ├── 02-phpmyadmin.jpg
│   ├── 03-sql-database.jpg
│   ├── 04-database-error.jpg
│   ├── 05-sql-tabel.jpg
│   └── 06-tabel-berhasil.jpg
│
├── koneksi.php
├── index.php
├── tambah.php
├── ubah.php
├── hapus.php
└── README.md
```

### 5. Cara Menjalankan Program

Berikut langkah-langkah untuk menjalankan aplikasi:

1. Pastikan XAMPP sudah terinstal.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Pastikan database `latihan1` sudah dibuat.
4. Pastikan tabel `data_barang` sudah tersedia.
5. Simpan folder proyek `lab8_php_database` di dalam folder `htdocs`.
6. Buka browser Google Chrome.
7. Masukkan alamat berikut:

   `http://localhost/lab8_php_database/`

8. Halaman Data Barang akan muncul dan aplikasi siap digunakan.

### 6. Hasil Praktikum

Berdasarkan praktikum yang telah dilakukan, aplikasi pengelolaan data barang berhasil dibuat menggunakan PHP dan MySQL.

Aplikasi memiliki beberapa fitur utama, yaitu:

1. **Create:** Menambahkan data barang baru ke database.
2. **Read:** Menampilkan seluruh data barang dari database.
3. **Update:** Mengubah informasi barang yang sudah tersimpan.
4. **Delete:** Menghapus data barang berdasarkan ID.

Aplikasi juga dilengkapi dengan fitur upload gambar sehingga setiap barang dapat ditampilkan bersama gambar produknya.

### 7. Kesimpulan

Berdasarkan kegiatan Praktikum Modul 8, dapat disimpulkan bahwa PHP dapat digunakan untuk mengelola database MySQL melalui operasi CRUD.

Melalui praktikum ini, saya dapat memahami proses pembuatan database, tabel, koneksi PHP dengan MySQL, serta penerapan fungsi tambah, tampil, ubah, dan hapus data.

Selain itu, saya juga memperoleh pemahaman mengenai penggunaan phpMyAdmin, pengelolaan file gambar, dan proses pengujian aplikasi web melalui server lokal XAMPP.