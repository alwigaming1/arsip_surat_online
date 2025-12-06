<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Surat - <?= $conf['app_name'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-[#F3F4F6] text-slate-800">
    
    <?php include 'sidebar.php'; ?>

    <div class="ml-64 p-8 min-h-screen">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Data Surat</h1>
            <a href="#" class="bg-<?= $conf['color'] ?>-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-<?= $conf['color'] ?>-700 transition">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Surat
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-<?= $conf['color'] ?>-50 text-<?= $conf['color'] ?>-700 text-xs uppercase font-bold">
                    <tr>
                        <th class="p-4">No. Surat</th>
                        <th class="p-4">Pengirim / Tujuan</th>
                        <th class="p-4">Perihal</th>
                        <th class="p-4">Jenis</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <?php 
                    $sql = mysqli_query($koneksi, "SELECT * FROM surat");
                    while($row = mysqli_fetch_array($sql)){
                    ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4 font-bold"><?= $row['no_surat'] ?></td>
                        <td class="p-4"><?= $row['pengirim'] ?></td>
                        <td class="p-4"><?= $row['perihal'] ?></td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded text-xs font-bold <?= $row['jenis'] == 'Masuk' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' ?>">
                                <?= $row['jenis'] ?>
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <a href="#" class="text-blue-500"><i class="fa-solid fa-edit"></i></a>
                            <a href="#" class="text-red-500 ml-2"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>