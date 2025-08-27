<?php
require 'includes/db.php';
global $koneksi;

function getDataSiswa() {
    global $koneksi;
    $result = mysqli_query($koneksi, "SELECT tbl_siswa.id as id_siswa, tbl_siswa.nama, tbl_siswa.jurusan, tbl_kelas.nama_kelas FROM tbl_siswa JOIN tbl_kelas ON tbl_siswa.kelas = tbl_kelas.id");
    $rows = [];
    while ( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}

function getDataSiswaDetail($id) {
    global $koneksi;
    $result = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE id=$id");
    return mysqli_fetch_assoc($result);
}

function createDataSiswa($nama, $kelas, $jurusan) {
    global $koneksi;
    $query = "INSERT INTO tbl_siswa (nama, kelas, jurusan) VALUES('$nama', '$kelas', '$jurusan')";
    return mysqli_query($koneksi, $query);
}

function updateDataSiswa($id, $nama, $kelas, $jurusan) {
    global $koneksi;
    $query = "UPDATE tbl_siswa SET nama='$nama', kelas='$kelas', jurusan='$jurusan' WHERE id=$id";
    return mysqli_query($koneksi, $query);
}

function deleteDataSiswa($id) {
    global $koneksi;
    return mysqli_query($koneksi, "DELETE FROM tbl_siswa WHERE id=$id");
}

function getDataKelas() {
    global $koneksi;
    $result = mysqli_query($koneksi, "SELECT * FROM tbl_kelas");
    $rows = [];
    while ( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}

function getDataKelasDetail($id) {
    global $koneksi;
    $result = mysqli_query($koneksi, "SELECT * FROM tbl_kelas WHERE id=$id");
    return mysqli_fetch_assoc($result);
}

function createDataKelas($nama_kelas) {
    global $koneksi;
    $query = "INSERT INTO tbl_kelas (nama_kelas) VALUES('$nama_kelas')";
    return mysqli_query($koneksi, $query);
}

function updateDataKelas($id, $nama_kelas) {
    global $koneksi;
    $query = "UPDATE tbl_kelas SET nama_kelas='$nama_kelas' WHERE id=$id";
    return mysqli_query($koneksi, $query);
}

function deleteDataKelas($id) {
    global $koneksi;
    return mysqli_query($koneksi, "DELETE FROM tbl_kelas WHERE id=$id");
}

function getDataUser() {
    global $koneksi;
    $result = mysqli_query($koneksi, "SELECT * FROM users");
    $rows = [];
    while ( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}

function getDataUserDetail($id) {
    global $koneksi;
    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE id=$id");
    return mysqli_fetch_assoc($result);
}

function createDataUser($name, $username, $password) {
    global $koneksi;
    $hashingPass = password_hash($password, PASSWORD_BCRYPT);
    $query = "INSERT INTO users (name, username, password) VALUES('$name', '$username', '$hashingPass')";
    return mysqli_query($koneksi, $query);
}

function updateDataUser($id, $name, $username, $password) {
    global $koneksi;
    $query = "UPDATE users SET name='$name', username='$username', password='$password' WHERE id=$id";
    return mysqli_query($koneksi, $query);
}

function deleteDataUser($id) {
    global $koneksi;
    return mysqli_query($koneksi, "DELETE FROM users WHERE id=$id");
}