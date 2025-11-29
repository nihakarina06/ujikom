<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

require 'function.php';

// ambil kategori
$kategori = query("SELECT * FROM kategori");

if (isset($_POST["submit"])) {
    if (tambah_buku($_POST) > 0) {
        echo "<script>
            alert('Data buku berhasil ditambahkan!');
            document.location.href='index.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menambahkan data!');
        </script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Tambah Data Buku</h2>

<form action="" method="POST" enctype="multipart/form-data">

    <label>Kode Buku:</label>
    <input type="text" name="kode_buku" class="form-control" required>

    <label>Judul:</label>
    <input type="text" name="judul" class="form-control" required>

    <label>Deskripsi:</label>
    <textarea name="deskripsi" class="form-control" required></textarea>

    <label>Penulis:</label>
    <input type="text" name="penulis" class="form-control" required>

    <label>Tahun Terbit:</label>
    <input type="number" name="tahun_terbit" class="form-control" required>

    <label>Kategori:</label>
    <select name="id_kategori" class="form-control" required>
        <option value="">-- Pilih Kategori --</option>
        <?php foreach ($kategori as $k) : ?>
            <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
        <?php endforeach; ?>
    </select>

    <label>Gambar Buku:</label>
    <input type="file" name="gambar" class="form-control" required>

    <button type="submit" name="submit" class="btn btn-primary mt-3">Simpan</button>

</form>

</body>
</html>
