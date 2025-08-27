<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? "PHP NATIVE" ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="">
    <!-- Container flex -->
    <div class="flex flex-col md:flex-row gap-5">
        
        <!-- Sidebar (hidden di mobile, muncul di md ke atas) -->
        <aside class="hidden md:block w-64 flex-shrink-0">
            <?php include '/home/yahyaalifandi/SCHOOL/PHP/management-siswa/includes/components/Sidebar.php' ?>
        </aside>

        <!-- Content -->
        <main class="flex-1 m-5">
            <?php if (isset($content)) echo $content; ?>
        </main>

    </div>

    <!-- Script Drawer (buat mobile sidebar toggle, optional) -->
    <script>
        const btn = document.getElementById('btn-sidebar');
        const drawer = document.getElementById('drawer');
        const overlay = document.getElementById('overlay');

        const openDrawer = () => {
            drawer.classList.remove('hidden');
            overlay.classList.remove('hidden');
        };
        const closeDrawer = () => {
            drawer.classList.add('hidden');
            overlay.classList.add('hidden');
        };

        btn?.addEventListener('click', openDrawer);
        overlay?.addEventListener('click', closeDrawer);
    </script>
</body>
</html>
