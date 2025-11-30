<?php

    session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }

    require("function.php");

    $jumlahDataPerHalaman = 5;


    // ambil keyword pencarian
    $keyword = isset($_GET["keyword"]) ? $_GET["keyword"] : "";


    // hitung jumlah data
    if ($keyword != "") {
    $queryHitung = "
            SELECT * FROM kategori 
            WHERE 
                id_kategori LIKE '%$keyword%' OR
                DATE_FORMAT(tanggal_input, '%d-%m-%Y') LIKE '%$keyword%' OR
                kategori LIKE '%$keyword%'
        ";
    } else {
    $queryHitung = "SELECT * FROM kategori";
    }

    $jumlahData = count(query($queryHitung));
    $jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);

    $halamanAktif = isset($_GET["halaman"]) ? $_GET["halaman"] : 1;
    $awalData = ($halamanAktif - 1) * $jumlahDataPerHalaman;

    $keyword = isset($_POST['keyword']) ? $_POST['keyword'] : "";   
    

    if ($keyword != "") {
    $kategori = query("
            SELECT * FROM kategori 
            WHERE 
                id_kategori LIKE '%$keyword%' OR
                DATE_FORMAT(tanggal_input, '%d-%m-%Y') LIKE '%$keyword%' OR
                kategori LIKE '%$keyword%'
            ORDER BY kategori.tanggal_input DESC
            LIMIT $awalData, $jumlahDataPerHalaman
        ");
    } else {
    $kategori = query("
            SELECT * FROM kategori
            ORDER BY kategori.tanggal_input DESC
            LIMIT $awalData, $jumlahDataPerHalaman
        ");
    }
    
    
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Kategori</title>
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
            <a class="nav-link" aria-current="page" href="halaman_buku.php">Halaman Buku</a>
            </li>
            <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="halaman_kategori.php">Halaman Kategori</a>
            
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

            <h1 class="mt-2">Halaman Kategori</h1>

            <div class="d-flex justify-content-between align-items-center">
                <a href="tambah_data_kategori.php">
                    <button class="mb-4 mt-3 btn btn-dark">Tambah Kategori</button>
                </a>

                <nav aria-label="Page navigation example">
                    <ul class="pagination mt-2">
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

                <form class="mb-3" action="" method="POST">
                    <div class="input-group">
                        <input type="text" class="form-control" name="keyword" placeholder="Cari kategori..." autocomplete="off">
                        <button class="btn btn-dark" type="submit" name="tombol_search">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
           
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>ID Kategori</th>
                    <th>Kategori</th>
                    <th>Tanggal Input</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php $no = 1 ?>
                <?php foreach($kategori as $data): ?>
                    <tr>
                        <td> <?= $no ?> </td>
                        <td> <?= $data['id_kategori'] ?> </td>
                        <td> <?= $data['kategori'] ?> </td>
                        <td> <?= date('d-m-Y', strtotime($data["tanggal_input"])); ?> </td>

                        <td>
                        <a href="ubah_data_kategori.php?id=<?= $data['id_kategori'] ?>">
                            <button class="btn-sm btn-success">Edit</button>
                        </a>


                        <a href="hapus_data_kategori.php?id=<?= $data['id_kategori'] ?>">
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