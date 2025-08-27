<?php
$koneksi = mysqli_connect('localhost', 'root', 'yahyaalifandi911', 'db_siswa');

// untuk ngecek apakah koneksi ke database berhasil atau tidak
if ( !$koneksi ) {
    die("Koneksi ke database gagal : " . mysqli_connect_error());
};