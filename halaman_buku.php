<?php

    session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }

    require("function.php");

    $jumlahDataPerHalaman = 5;

    $keyword = isset($_GET["keyword"]) ? $_GET["keyword"] : "";

    if ($keyword != "") {
    $queryHitung = "
            SELECT buku.id_buku 
            FROM buku
            JOIN kategori ON buku.id_kategori = kategori.id_kategori
            WHERE 
                buku.id_buku LIKE '%$keyword%' OR
                buku.nama_buku LIKE '%$keyword%' OR
                buku.deskripsi LIKE '%$keyword%' OR
                kategori.kategori LIKE '%$keyword%'
        ";
    } else {
    $queryHitung = "SELECT * FROM buku";
    }

    $jumlahData = count(query($queryHitung));
    $jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);

    $halamanAktif = isset($_GET["halaman"]) ? $_GET["halaman"] : 1;
    $awalData = ($halamanAktif - 1) * $jumlahDataPerHalaman;


    if ($keyword != "") {

    $buku = query("
            SELECT buku.*, kategori.kategori AS kategori
            FROM buku
            JOIN kategori ON buku.id_kategori = kategori.id_kategori
            WHERE 
                buku.id_buku LIKE '%$keyword%' OR
                buku.nama_buku LIKE '%$keyword%' OR
                buku.deskripsi LIKE '%$keyword%' OR
                kategori.kategori LIKE '%$keyword%'
            ORDER BY buku.tanggal_input DESC
            LIMIT $awalData, $jumlahDataPerHalaman
        ");
    } else {

    $buku = query("
            SELECT buku.*, kategori.kategori 
            FROM buku
            JOIN kategori ON buku.id_kategori = kategori.id_kategori
            ORDER BY buku.tanggal_input DESC
            LIMIT $awalData, $jumlahDataPerHalaman
        ");
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>

    <!-- NAVBAR SECTION START  -->
    <nav class="navbar navbar-expand-lg navbar-light white bg-warning">
    <div class="container-fluid ms-5">
        <a class="navbar-brand" href="#">SIMBS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="halaman_buku.php">Halaman Buku</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" aria-current="page" href="halaman_kategori.php">Halaman Kategori</a>
            
        </ul>
            <span class="navbar-text text white list-unstyled me-5">
                </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Halo, <?= $_SESSION['username']; ?>
                        </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </li>
            </span>

        </div>
    </div>
    </nav>
    <!-- NAVBAR SECTION END  -->
   
    <!-- CONTENT SECTION START -->
    <section class="p-3">
        <div class="container">

            <h1 class="mt-2">Halaman Buku</h1>

            <div class="d-flex justify-content-between align-items-center">
                <a href="tambah_data_buku.php">
                    <button class="mb-4 mt-3 btn btn-dark">Tambah Buku</button>
                </a>

                <nav aria-label="Page navigation example">
                    <ul class="pagination">
                            <!-- Tombol Previous -->
                        <?php if ($halamanAktif > 1) : ?>
                            <li class="page-item">
                                <a class="page-link" href="?halaman=<?= $halamanAktif - 1; ?>">&laquo;</a>
                            </li>
                        <?php endif; ?>


                        <!-- Daftar halaman -->
                        <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                            <?php if ($i == $halamanAktif) : ?>
                                <li class="page-item active">
                                    <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                                </li>
                            <?php else : ?>
                                <li class="page-item">
                                    <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                                </li>
                            <?php endif; ?>
                        <?php endfor; ?>


                        <!-- Tombol Next -->
                        <?php if ($halamanAktif < $jumlahHalaman) : ?>
                            <li class="page-item">
                                <a class="page-link" href="?halaman=<?= $halamanAktif + 1; ?>">&raquo;</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                            
            </div>
           
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>ID Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                    <th>Halaman Buku</th>
                    <th>Kategori</th>
                    <th>Gambar</th>
                    <th>Tanggal Input</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                    <?php $no=1 ?>
                    <?php foreach($buku as $data): ?>
                    <tr>
                        <td> <?= $no ?> </td>
                        <td> <?= $data['id_buku'] ?> </td>
                        <td> <?= $data['judul_buku'] ?> </td>
                        <td> <?= $data['penulis'] ?> </td>
                        <td> <?= $data['penerbit'] ?> </td>
                        <td> <?= $data['tahun_terbit'] ?> </td>
                        <td> <?= $data['halaman_buku'] ?> </td>
                        <td> <?= $data['kategori'] ?> </td>

                        <td>
                            <img src="img/<?= $data['gambar'] ?> " height="70" width="70" alt="">
                        </td>
                         
                        <td> <?= date('d-m-Y', strtotime($data["tanggal_input"])); ?> </td>

                        <td>
                            <a href="ubah_data_buku.php?id=<?= $data['id_buku'] ?>">
                                <button class="btn-sm btn-success">Edit</button>
                            </a>


                            <a href="hapus_data_buku.php?id=<?= $data['id_buku'] ?>">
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
    <!-- CONTENT SECTION END -->




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>