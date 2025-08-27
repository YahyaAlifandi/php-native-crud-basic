<?php
require '../includes/db.php';
global $koneksi;

mysqli_query($koneksi, "DROP TABLE IF EXISTS tbl_siswa");
mysqli_query($koneksi, "DROP TABLE IF EXISTS tbl_kelas");

$sqlKelas = "CREATE TABLE tbl_kelas(id BIGINT AUTO_INCREMENT PRIMARY KEY, nama_kelas VARCHAR(255) NOT NULL)";
$sqlSiswa = "CREATE TABLE tbl_siswa(id BIGINT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR (255), kelas BIGINT, jurusan VARCHAR(255), FOREIGN KEY (kelas) REFERENCES tbl_kelas(id) ON DELETE CASCADE)";

if (mysqli_query($koneksi, $sqlKelas)) {
    echo "BERHASIL MEMBUAT TABLE KELAS" . PHP_EOL;
} else {
    echo "GAGAL MEMBUAT DATA KELAS" . PHP_EOL;
}
if (mysqli_query($koneksi, $sqlSiswa)) {
    echo "BERHASIL MEMBUAT TABLE SISWA";
} else {
    echo "GAGAL MEMBUAT DATA SISWA";
}

$dataKelas = [
    ["nama_kelas" => "XII RPL 2"],
];

foreach ($dataKelas as $item) {
    $nama_kelas = $item['nama_kelas'];

    $query = "INSERT INTO tbl_kelas (nama_kelas) VALUES('$nama_kelas')";
    if (mysqli_query($koneksi, $query)) {
        echo "BERHASIL MENAMBAHKAN DATA" . PHP_EOL;
    } else {
        echo "ERROR : " . mysqli_error($koneksi) . PHP_EOL;
    }
}

$dataSiswa = [
    ["nama" => "Yahya Alifandi", "kelas" => "XII RPL 2", "jurusan" => "RPL"],
    ["nama" => "Yahya Alifandi 01", "kelas" => "XII RPL 2", "jurusan" => "RPL"],
    ["nama" => "Yahya Alifandi 02", "kelas" => "XII RPL 2", "jurusan" => "RPL"],
];

function getKelas($nama_kelas)
{
    global $koneksi;
    $result = mysqli_query($koneksi, "SELECT id FROM tbl_kelas WHERE nama_kelas = '$nama_kelas'");
    $row = mysqli_fetch_assoc($result);
    return $row ? $row['id'] : null;
}

foreach ($dataSiswa as $item) {
    $nama = $item['nama'];
    $kelas = $item['kelas'];
    $jurusan = $item['jurusan'];

    $getKelasId = getKelas($kelas);

    $query = "INSERT INTO tbl_siswa (nama, kelas, jurusan) VALUES('$nama', '$getKelasId', '$jurusan')";
    if (mysqli_query($koneksi, $query)) {
        echo "BERHASIL MENAMBAHKAN DATA SISWA DENGAN NAMA : " . $nama . PHP_EOL;
    } else {
        echo "ERROR : " . mysqli_error($koneksi) . PHP_EOL;
    }
}
