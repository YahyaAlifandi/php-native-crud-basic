<?php
$title = "Management User / Edit";
require '../../config.php';

$id = $_GET['id'] ?? '';
$user = getDataUserDetail($id); // function ambil data user by id

if (!$user) {
    echo "User tidak ditemukan!";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['submit'])) {
    $name = $_POST['name'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    updateDataUser($id, $name, $username, $password);
    header("location: /pages/user/index.php");
}
ob_start();
?>

<div class="rounded-md bg-white shadow-[0_12px_32px_-12px_rgba(124,58,237,0.20)] ring-1 ring-violet-500/10 w-full mx-auto">
    <div class="flex items-center justify-between border-b border-violet-100 px-5 py-4">
        <h2 class="text-lg font-semibold text-violet-700">Edit Data User</h2>
    </div>

    <form action="" method="POST" class="p-6 space-y-5">
        <div>
            <label for="name" class="block text-sm font-medium text-violet-700">Name</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required
                class="mt-1 w-full rounded-md border border-violet-200 px-3 py-2 text-sm focus:border-violet-500 focus:ring focus:ring-violet-200 transition duration-200 outline-none"/>
        </div>
        <div>
            <label for="username" class="block text-sm font-medium text-violet-700">Username</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required
                class="mt-1 w-full rounded-md border border-violet-200 px-3 py-2 text-sm focus:border-violet-500 focus:ring focus:ring-violet-200 transition duration-200 outline-none"/>
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-violet-700">Password <span class="text-xs text-gray-500">(Kosongkan jika tidak ingin diubah)</span></label>
            <input type="password" id="password" name="password"
                class="mt-1 w-full rounded-md border border-violet-200 px-3 py-2 text-sm focus:border-violet-500 focus:ring focus:ring-violet-200 transition duration-200 outline-none"/>
        </div>
        <div class="flex justify-end gap-2">
            <a href="../../pages/user/index.php"
                class="px-5 py-2 bg-rose-600 text-white text-sm font-medium rounded-md shadow hover:bg-rose-700 transition-colors duration-200">
                Batal
            </a>
            <button type="submit" name="submit"
                class="px-5 py-2 bg-violet-600 text-white text-sm font-medium rounded-md shadow hover:bg-violet-700 transition-colors duration-200">
                Simpan
            </button>
        </div>
    </form>
</div>

<?php 
$content = ob_get_clean();
include '../../includes/layout/master.php';
?>
