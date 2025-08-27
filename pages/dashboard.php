<?php
$title = "Dashboard";
require '/home/yahyaalifandi/SCHOOL/PHP/management-siswa/config.php';
ob_start();

// Ambil jumlah data
$totalKelas = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tbl_kelas"))['total'];
$totalSiswa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tbl_siswa"))['total'];
$totalUser  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users"))['total'];
?>

<div class="p-5 border border-gray-100 rounded-lg bg-white shadow-xl shadow-gray-100/50">
    <h1 class="text-2xl font-bold text-violet-700">Dashboard</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
        <!-- Card Kelas -->
        <div class="rounded-md bg-white shadow-md ring-1 ring-violet-500/10 p-5 flex flex-col items-center hover:shadow-lg shadow-gray-100/50 transition-shadow duration-300">
            <h2 class="text-sm font-medium text-violet-500">Jumlah Kelas</h2>
            <p class="text-3xl font-bold text-violet-700 mt-2"><?= $totalKelas ?></p>
        </div>

        <!-- Card Siswa -->
        <div class="rounded-md bg-white shadow-md ring-1 ring-violet-500/10 p-5 flex flex-col items-center hover:shadow-lg shadow-gray-100/50 transition-shadow duration-300">
            <h2 class="text-sm font-medium text-violet-500">Jumlah Siswa</h2>
            <p class="text-3xl font-bold text-violet-700 mt-2"><?= $totalSiswa ?></p>
        </div>

        <!-- Card User -->
        <div class="rounded-md bg-white shadow-md ring-1 ring-violet-500/10 p-5 flex flex-col items-center hover:shadow-lg shadow-gray-100/50 transition-shadow duration-300">
            <h2 class="text-sm font-medium text-violet-500">Jumlah User</h2>
            <p class="text-3xl font-bold text-violet-700 mt-2"><?= $totalUser ?></p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include '/home/yahyaalifandi/SCHOOL/PHP/management-siswa/includes/layout/master.php';
?>
