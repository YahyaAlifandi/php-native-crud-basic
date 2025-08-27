<?php
$title = "Management Siswa / Edit";
require '../../config.php';

$data_kelas = getDataKelas();

// ambil id dari URL
$id = $_GET['id'] ?? null;
if (!$id) {
    header("location: /pages/kelas/index.php");
    exit;
}

// ambil data siswa berdasarkan id
$kelas = getDataKelasDetail($id);
if (!$kelas) {
    header("location: /pages/kelas/index.php");
    exit;
}

// jika submit update
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['submit'])) {
    $nama_kelas = $_POST['nama_kelas'] ?? '';

    updateDataKelas($id, $nama_kelas);
    header("location: /pages/siswa/index.php");
    exit;
}

ob_start();
?>

<div class="rounded-md bg-white shadow-[0_12px_32px_-12px_rgba(124,58,237,0.20)] ring-1 ring-violet-500/10 w-full mx-auto">
    <div class="flex items-center justify-between border-b border-violet-100 px-5 py-4">
        <h2 class="text-lg font-semibold text-violet-700">Edit Data Siswa</h2>
    </div>

    <form action="" method="POST" class="p-6 space-y-5">
        <div>
            <label for="nama" class="block text-sm font-medium text-violet-700">Nama Kelas</label>
            <input type="text" id="nama" name="nama_kelas" required
                value="<?= htmlspecialchars($kelas['nama_kelas']) ?>"
                class="mt-1 w-full rounded-md border border-violet-200 px-3 py-2 text-sm focus:border-violet-500 focus:ring focus:ring-violet-200 transition duration-200 outline-none"/>
        </div>
        <div class="flex justify-end gap-2">
            <a href="../../pages/kelas/index.php"
                class="px-5 py-2 bg-rose-600 text-white text-sm font-medium rounded-md shadow hover:bg-rose-700 transition-colors duration-200">
                Batal
            </a>
            <button type="submit" name="submit"
                class="px-5 py-2 bg-violet-600 text-white text-sm font-medium rounded-md shadow hover:bg-violet-700 transition-colors duration-200">
                Update
            </button>
        </div>
    </form>
</div>

<?php 
$content = ob_get_clean();
include '../../includes/layout/master.php';
?>
