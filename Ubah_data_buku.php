<?php

    session_start();
        if( !isset($_SESSION["login"]) ) {
            header("Location: login.php");
            exit;
        }

    require("function.php");


    $id = $_GET['id'];
        
    $data_kategori = mysqli_query($conn, "SELECT * FROM kategori");

    $query = query("SELECT * FROM buku WHERE id_buku = $id")[0];
    $buku = $query;


    // ketika tombol submit nya di klik
    if(isset($_POST['tombol_submit'])){
       
        if(ubah_data_buku($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil diubah di database!');
                    document.location.href = 'halaman_buku.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data gagal diubah di database!');
                    document.location.href = 'halaman_buku.php';
                </script>
            ";
        }


    }


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data</title>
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
   
    <div class="p-4 container">
        <div class="row">
            <h1 class="mb-2 text-center">Ubah Data Buku</h1>
            <div class="col-md-6 mx-auto">
                <!-- <form action="" method="POST" enctype="multipart/form-data"> -->
                <form action="" method="POST">
                    <!-- input text bayangan -->
                    <input type="hidden" class="form-control" name="id_buku" id="id_buku" value="<?= $buku['id_buku'] ?>" autocomplete="off">
                   
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Buku</label>
                        <input type="text" class="form-control" name="judul_buku" id="judul_buku" value="<?= $buku['judul_buku'] ?>" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Penulis</label>
                        <input type="text" class="form-control" name="penulis" id="penulis" value="<?= $buku['penulis'] ?>" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Penerbit</label>
                        <input type="text" class="form-control" name="penerbit" id="penerbit" value="<?= $buku['penerbit'] ?>" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tahun Terbit</label>
                        <input type="text" class="form-control" name="tahun_terbit" id="tahun_terbit" value="<?= $buku['tahun_terbit'] ?>" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Halaman Buku</label>
                        <input type="text" class="form-control" name="penerbit" id="penerbit" value="<?= $buku['penerbit'] ?>" autocomplete="off">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Kategori Buku</label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            
                            <?php foreach($data_kategori as $kategori): ?> 
                                <option value="<?= $kategori['id_kategori'] ?>">
                                    <?= $kategori['kategori'] ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Gambar</label>
                        <input type="text" class="form-control" name="gambar" id="gambar" value="<?= $buku['gambar'] ?>" autocomplete="off">
                    </div>
                    
                    </div>
                    <div class="mt-2 mb-5 d-flex justify-content-center gap-3">
                        <button type="submit" name="tombol_submit" class="btn-sm btn-dark">Submit</button>
                        <a href="halaman_buku.php" class="btn btn-sm btn-dark">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>