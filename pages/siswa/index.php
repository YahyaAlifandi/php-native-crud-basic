<?php
$title = "Management Siswa";    
ob_start();
require '../../config.php';
$data_siswa = getDataSiswa();

if($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['delete'])) {
    $id_siswa = $_POST['id'];
    deleteDataSiswa($id_siswa);
    header('location: /pages/siswa/index.php');
}
?>

<div class="rounded-md bg-white shadow-[0_12px_32px_-12px_rgba(124,58,237,0.20)] ring-1 ring-violet-500/10">
    <!-- Header -->
    <div class="flex items-center justify-between border-b border-violet-100 px-5 py-4">
        <h2 class="text-lg font-semibold text-violet-700">Daftar Siswa</h2>
        <a href="/pages/siswa/create.php" class="px-4 py-2 text-sm font-medium rounded-md bg-violet-600 text-white hover:bg-violet-700 transition-colors duration-300 ease-in-out">
            + Tambah Siswa
        </a>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-violet-50 text-violet-700 text-xs uppercase font-medium">
                <tr>
                    <th class="px-5 py-3">#</th>
                    <th class="px-5 py-3">Nama</th>
                    <th class="px-5 py-3">Kelas</th>
                    <th class="px-5 py-3">Jurusan</th>
                    <th class="px-5 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-violet-100">
                <?php $no = 1; ?>
                <?php foreach($data_siswa as $item ): ?>
                <tr class="hover:bg-violet-50 transition-colors duration-200">
                    <td class="px-5 py-3"><?= $no++ ?></td>
                    <td class="px-5 py-3"><?= $item['nama'] ?></td>
                    <td class="px-5 py-3"><?= $item['nama_kelas'] ?></td>
                    <td class="px-5 py-3"><?= $item['jurusan'] ?></td>
                    <td class="px-5 py-3 flex justify-center gap-2">
                        <a href="edit.php?id=<?= $item['id_siswa'] ?>" class="px-3 py-1 text-xs rounded-md bg-violet-100 text-violet-700 hover:bg-violet-200 transition-colors duration-200">Edit</a>
                        <form action="" method="post">
                            <input type="hidden" name="id" value="<?= $item['id_siswa'] ?>">
                            <button type="submit" name="delete" class="px-3 py-1 text-xs rounded-md bg-red-100 text-red-600 hover:bg-red-200 transition-colors duration-200">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
include '../../includes/layout/master.php';
?>