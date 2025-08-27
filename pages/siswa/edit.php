<?php
$title = "Management Siswa / Edit";
require '../../config.php';

$data_kelas = getDataKelas();

// ambil id dari URL
$id = $_GET['id'] ?? null;
if (!$id) {
    header("location: /pages/siswa/index.php");
    exit;
}

// ambil data siswa berdasarkan id
$siswa = getDataSiswaDetail($id);
if (!$siswa) {
    header("location: /pages/siswa/index.php");
    exit;
}

// jika submit update
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['submit'])) {
    $nama = $_POST['nama'] ?? '';
    $kelas = $_POST['kelas'] ?? '';
    $jurusan = $_POST['jurusan'] ?? '';

    updateDataSiswa($id, $nama, $kelas, $jurusan);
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
            <label for="nama" class="block text-sm font-medium text-violet-700">Nama</label>
            <input type="text" id="nama" name="nama" required
                value="<?= htmlspecialchars($siswa['nama']) ?>"
                class="mt-1 w-full rounded-md border border-violet-200 px-3 py-2 text-sm focus:border-violet-500 focus:ring focus:ring-violet-200 transition duration-200 outline-none"/>
        </div>
        <div>
            <label for="kelas" class="block text-sm font-medium text-violet-700">Kelas</label>
            <select id="kelas" name="kelas" required
                class="mt-1 w-full rounded-md border border-violet-200 px-3 py-2 text-sm focus:border-violet-500 focus:ring focus:ring-violet-200 transition duration-200 outline-none">
                <option value="">-- Pilih Kelas --</option>
                <?php foreach($data_kelas as $kelas): ?>
                    <option value="<?= $kelas['id'] ?>" 
                        <?= $kelas['id'] == $siswa['kelas'] ? 'selected' : '' ?>>
                        <?= $kelas['nama_kelas'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="jurusan" class="block text-sm font-medium text-violet-700">Jurusan</label>
            <input type="text" id="jurusan" name="jurusan" required
                value="<?= htmlspecialchars($siswa['jurusan']) ?>"
                class="mt-1 w-full rounded-md border border-violet-200 px-3 py-2 text-sm focus:border-violet-500 focus:ring focus:ring-violet-200 transition duration-200 outline-none"/>
        </div>
        <div class="flex justify-end gap-2">
            <a href="../../pages/siswa/index.php"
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
