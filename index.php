<?php

session_start();
// Cek apakah user sudah login
if( !isset($_SESSION['login']) ){
    header("Location: login.php");
    exit;
}

// Pastikan function.php sudah berada di direktori yang sama
require("function.php");

// --- LOGIKA PAGINATION ---
$jumlahDataPerHalaman = 5;
$jumlahData = count(query("SELECT id_buku FROM buku")); // Ambil jumlah total data
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
// Memastikan halaman aktif adalah integer yang valid
$halamanAktif = ( isset($_GET["halaman"]) ) ? (int)$_GET["halaman"] : 1;
// Hitung data awal
$awalData = ( $jumlahDataPerHalaman * $halamanAktif ) - $jumlahDataPerHalaman;

// --- QUERY DATA BUKU DENGAN PAGINATION ---
// KOREKSI UTAMA: Mengganti 'kategori.id' dengan 'kategori.id_kategori'
$query_buku = "
    SELECT
        buku.*,
        kategori.nama_kategori
    FROM buku
    INNER JOIN kategori ON buku.id_kategori = kategori.id_kategori 
    ORDER BY buku.tahun_terbit DESC
    LIMIT $awalData, $jumlahDataPerHalaman
";

$buku = query($query_buku);

// --- LOGIKA SEARCH ---
if(isset($_POST['tombol_search'])){
    $buku = cari_buku($_POST['keyword']);
    // Jika mencari, pagination tidak relevan lagi, atur jumlah halaman menjadi 1
    $jumlahHalaman = 1; 
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMBS - Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body{
            /* Ganti atau hapus jika 'wall.jpg' tidak ada */
            background-image: url(wall.jpg); 
            background-attachment: fixed;
        }
        .container {
            background-color: rgba(255, 255, 255, 0.9); /* Tambahkan background agar konten terbaca */
            padding: 20px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand text-white" href="#">SIMBS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link text-white active" aria-current="page" href="index.php">Data Buku</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white active" aria-current="page" href="kategori.php">Data Kategori</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<section class="p-3">
    <div class="container">

        <h1>Halo, Selamat Datang <?= htmlspecialchars($_SESSION['username'])?> 🤗</h1>

        <div class="d-flex justify-content-between align-items-center">
            <a href="tambah_data_buku.php">
                <button class="mb-2 btn-sm btn-primary">Tambah Data</button>
            </a>
            
            <nav aria-label="Page navigation example">
                <ul class="pagination">
                    <?php if ($halamanAktif > 1) : ?>
                        <li class="page-item">
                            <a class="page-link" href="?halaman=<?= $halamanAktif - 1; ?>">&laquo;</a>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                        <li class="page-item <?= ($i == $halamanAktif) ? 'active' : ''; ?>">
                            <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($halamanAktif < $jumlahHalaman) : ?>
                        <li class="page-item">
                            <a class="page-link" href="?halaman=<?= $halamanAktif + 1; ?>">&raquo;</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <form class="mb-2" action="" method="POST">
                <div class="input-group">
                    <input type="text" class="form-control" name="keyword" placeholder="[judul][penulis][kategori]" autocomplete="off">
                    <button class="btn btn-primary" type="submit" name="tombol_search">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </form>
            </div>
        
        <table class="table table-striped table-hover bg-white">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Penulis</th>
                    <th>Tahun Terbit</th>
                    <th>Kategori</th>
                    <th>Tanggal_input</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = $awalData + 1; ?> 
                
                <?php if (empty($buku)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-danger fw-bold">Data Buku tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach($buku as $data): ?>
                <tr>
                    <td> <?= $no ?> </td>
                    <td> <?= htmlspecialchars($data['kode_buku']) ?> </td>
                    <td> <?= htmlspecialchars($data['Judul']) ?> </td>
                    <td> <?= htmlspecialchars($data['Deskripsi']) ?> </td>
                    <td> <?= htmlspecialchars($data['penulis']) ?> </td>
                    <td> <?= $data['tahun_terbit'] ?> </td>
                    <td> <?= htmlspecialchars($data['nama_kategori']) ?> </td>
                    <td> <?= $data['tanggal_input'] ?> </td>
                    <td>
                        <td><img src="img/<?= $buku['gambar']; ?>" width="50"></td>
                    </td>
                    <td>
                        <a href="ubah_data_buku.php?id=<?= $data['id_buku'] ?? $data['id'] ?>">
                            <button class="btn-sm btn-success">Edit</button>
                        </a>
                        
                        <a href="hapus_data_buku.php?id=<?= $data['id_buku'] ?? $data['id'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">
                            <button class="btn-sm btn-danger">Hapus</button>
                        </a>
                    </td>
                </tr>
                <?php $no++; ?>
                <?php endforeach; ?>
            </tbody>
        </table>


    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>