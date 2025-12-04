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

// fungsi untuk menambahkan data buku
function tambah_buku($data){
    global $conn;

    $judul = $data['judul'];
    $penulis = $data['penulis'];
    $kategori_id = $data['kategori_id'];
    $tanggal_input = date('Y-m-d H:i:s');

    $query = "INSERT INTO buku
                VALUES
                ('', '$judul', '$penulis', '$kategori_id', '$tanggal_input')
            ";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// fungsi untuk menghapus data buku
function hapus_buku($id){
    global $conn;
    mysqli_query($conn, "DELETE FROM buku WHERE id = $id");
    return mysqli_affected_rows($conn);
}

// fungsi untuk mengubah data buku
function ubah_buku($data){
    global $conn;
    $id = $data['id'];
    $judul = $data['judul'];
    $penulis = $data['penulis'];
    $kategori_id = $data['kategori_id'];
    $query = "UPDATE buku SET
                judul = '$judul',
                penulis = '$penulis',
                kategori_id = '$kategori_id'
              WHERE id = $id
            ";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// fungsi untuk mencari data buku
function cari_buku($keyword){
    $query = "SELECT * FROM buku
                WHERE
              judul LIKE '%$keyword%' OR
              penulis LIKE '%$keyword%'
            ";
    return query($query);
}

// fungsi untuk menambahkan data kategori
function tambah_kategori($data){
    global $conn;

    $nama = $data['nama'];
    $tanggal_input = date('Y-m-d H:i:s');

    $query = "INSERT INTO kategori
                VALUES
                ('', '$nama', '$tanggal_input')
            ";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// fungsi untuk menghapus data kategori
function hapus_kategori($id){
    global $conn;
    mysqli_query($conn, "DELETE FROM kategori WHERE id = $id");
    return mysqli_affected_rows($conn);
}

// fungsi untuk mengubah data kategori
function ubah_kategori($data){
    global $conn;
    $id = $data['id'];
    $nama = $data['nama'];
    $query = "UPDATE kategori SET
                nama = '$nama'
              WHERE id = $id
            ";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// fungsi untuk mencari data kategori
function cari_kategori($keyword){
    $query = "SELECT * FROM kategori
                WHERE
              nama LIKE '%$keyword%'
            ";
    return query($query);
}

// fungsi untuk login
function login($data){
    global $conn;
    $username = $data['username'];
    $password = $data['password'];

    $result = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");

    if( mysqli_num_rows($result) === 1 ) {
        $row = mysqli_fetch_assoc($result);
        if( password_verify($password, $row["password"]) ) {
            $_SESSION["login"] = true;
            $_SESSION["username"] = $row["username"];
            return true;
        } else {
            return "password salah";
        }
    } else {
        return "username salah";
    }
}

// fungsi untuk registrasi user
function registrasi($data){
    global $conn;
    $username = strtolower(stripslashes($data['username']));
    $email = strtolower(stripslashes($data['email']));
    $password = mysqli_real_escape_string($conn, $data['password']);
    $password2 = mysqli_real_escape_string($conn, $data['password2']);

    // cek username sudah ada atau belum
    $result = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");
    if( mysqli_fetch_assoc($result) ) {
        return "username atau email sudah terdaftar, gunakan yang lain";
    }

    // cek email sudah ada atau belum
    $result = mysqli_query($conn, "SELECT email FROM user WHERE email = '$email'");
    if( mysqli_fetch_assoc($result) ) {
        return "username atau email sudah terdaftar, gunakan yang lain";
    }

    // cek panjang password
    if( strlen($password) < 8 ) {
        return "password harus mengandung minimal 8 karakter";
    }

    // cek konfirmasi password
    if( $password !== $password2 ) {
        return "konfirmasi password tidak sesuai";
    }

    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    // tambahkan user baru ke database
    mysqli_query($conn, "INSERT INTO user VALUES('', '$username', '$email', '$password')");

    return mysqli_affected_rows($conn);
}
?>