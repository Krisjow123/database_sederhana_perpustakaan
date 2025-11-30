<?php
$conn = mysqli_connect("localhost", "root", "", "simbs");



// fungsi untuk menampilkan data dari database
function query($query){
    global $conn;


    $result = mysqli_query($conn, $query);
    $rows = [];
    while( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}


// fungsi untuk menambahkan data ke database
function tambah_data_buku($data){
    global $conn;


    $judul_buku = $data['judul_buku'];
    $penulis = $data['penulis'];
    $penerbit = $data['penerbit'];
    $tahun_terbit = $data['tahun_terbit'];
    $halaman_buku = $data['halaman_buku'];
    $id_kategori = $data['id_kategori'];


    // upload gambar
    $gambar = upload_gambar($judul_buku, $penulis);  // outputnya adalah nim_nama.eksentsi
    if( !$gambar ) {
        return false;
    }

    $query = "INSERT INTO buku (judul_buku, penulis, penerbit, tahun_terbit, halaman_buku, id_kategori, gambar, tanggal_input)
                  VALUES ('$judul_buku', '$penulis', '$penerbit', '$tahun_terbit', '$halaman_buku', '$id_kategori', '$gambar', CURDATE())
                 ";
    mysqli_query($conn, $query);


    return mysqli_affected_rows($conn);     
}

function tambah_data_kategori($data){
    global $conn;

    $kategori = $data['kategori'];


    $query = "INSERT INTO kategori (kategori, tanggal_input)
                  VALUES ('$kategori', CURDATE())
                 ";
    mysqli_query($conn, $query);


    return mysqli_affected_rows($conn);    
}


// fungsi untuk upload gambar
function upload_gambar($judul_buku, $penulis) {


    // setting gambar
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];


    // cek apakah tidak ada gambar yang diupload
    if( $error === 4 ) {
        echo "<script>
                alert('pilih gambar terlebih dahulu!');
              </script>";
        return false;
    }


    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if( !in_array($ekstensiGambar, $ekstensiGambarValid) ) {
        echo "<script>
                alert('yang anda upload bukan gambar!');
              </script>";
        return false;
    }


    // cek jika ukurannya terlalu besar
    // maks --> 5MB
    if( $ukuranFile > 5000000 ) {
        echo "<script>
                alert('ukuran gambar terlalu besar!');
              </script>";
        return false;
    }


    // lolos pengecekan, gambar siap diupload
    // generate nama gambar baru
    $namaFileBaru = $judul_buku . "_" . $penulis;
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;


    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);


    return $namaFileBaru;
}


// fungsi untuk menghapus data dari database
function hapus_data_buku($id){
    global $conn;


    $query = "DELETE FROM buku WHERE id_buku = $id";


    $result = mysqli_query($conn, $query);


    return mysqli_affected_rows($conn);    
}

function hapus_data_kategori($id){
    global $conn;


    $query = "DELETE FROM kategori WHERE id_kategori = $id";


    $result = mysqli_query($conn, $query);


    return mysqli_affected_rows($conn);    
}



// fungsi untuk mengubah data dari database
function ubah_data_buku($data){
    global $conn;


    $id = $data['id_buku'];
    $judul_buku = $data['judul_buku'];
    $penulis = $data['penulis'];
    $penerbit = $data['penerbit'];
    $tahun_terbit = $data['tahun_terbit'];
    $halaman_buku = $data['halaman_buku'];
    $gambar = $data['gambar'];
    $id_kategori = $data['id_kategori'];


    $query = "UPDATE buku SET
                judul_buku = '$judul_buku',
                penulis = '$penulis',
                penerbit = '$penerbit',
                tahun_terbit = '$tahun_terbit',
                halaman_buku = '$halaman_buku',
                gambar = '$gambar',
                id_kategori = '$id_kategori'
              WHERE id_buku = $id
             ";


     $result = mysqli_query($conn, $query);
     
     return mysqli_affected_rows($conn);
}

function ubah_data_kategori($data){
    global $conn;


    $id = $data['id_kategori'];
    $kategori = $data['kategori'];


    $query = "UPDATE kategori SET
                kategori = '$kategori'
              WHERE id_kategori = $id
             ";


     $result = mysqli_query($conn, $query);
     
     return mysqli_affected_rows($conn);
}


// fungsi untuk mencari data
function search_data_buku($keyword){
    global $conn;


    $query = "SELECT * FROM buku
              WHERE
              judul_buku LIKE '%$keyword%' OR
              penulis LIKE '%$keyword%' OR
              tahun_terbit LIKE '%$keyword%' OR
              penerbit LIKE '%$keyword%' OR
              kategori LIKE '%$keyword%'
            ";
    return query($query);
}
function search_data_kategori($keyword){
    global $conn;


    $query = "SELECT * FROM kategori
              WHERE
              id_kategori LIKE '%$keyword%' OR
              kategori LIKE '%$keyword%' OR
              tanggal_input LIKE '%$keyword%'
            ";
    return query($query);
}

// fungsi untuk register
function register($data){
    global $conn;


    $username = strtolower($data['username']);
    $email = $data['email'];
    $password = mysqli_real_escape_string($conn, $data['password']);


    // query untuk ngecek username yang diinputkan oleh user di database
    $query_username = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");
    $result_username = mysqli_fetch_assoc($query_username);

    $query_email = mysqli_query($conn, "SELECT email FROM user WHERE email = '$email'");
    $result_email = mysqli_fetch_assoc($query_email);


    if (strlen($password) < 8) {
        return "Password Harus Mengandung Minimal 8 Karakter";
    }

    if ($result_username) {
        return "Username sudah terdaftar!";
    }

    if ($result_email) {
            return "Email sudah terdaftar!";
    }


    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);


    // tambahkan userbaru ke database
    mysqli_query($conn, "INSERT INTO user (username, email, password) VALUES('$username', '$email', '$password')");


    return true;
}

// fungsi untuk login
function login($data){
    global $conn;


    $username = $data['username'];
    $password = $data['password'];


    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);


    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);


        if(password_verify($password, $row['password'])){
           $_SESSION['login'] = $row;
           $_SESSION['username'] = $row['username'];
            return true;
        } else {
           
            return "Password salah!";
        }


    }else{
        return "Username Salah!";
    }
}



?>
