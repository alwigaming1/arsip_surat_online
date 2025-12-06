<?php 
include 'config.php'; cek_login(); 
$username_login = $_SESSION['user_nama'] ?? 'Administrator'; // Ganti dengan unit tujuan yang sesuai
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Surat Masuk - <?= $conf['app_name'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-[#F3F4F6] text-slate-800"
      x-data="{ isSidebarOpen: window.innerWidth >= 1024 }"
      x-init="() => {
          if (window.innerWidth >= 1024) { isSidebarOpen = true; }
          window.addEventListener('resize', () => { if (window.innerWidth >= 1024) { isSidebarOpen = true; } });
      }">
    
    <?php include 'sidebar.php'; ?>

    <div class="lg:ml-64 p-4 md:p-8 pt-20 lg:pt-8 min-h-screen">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Surat Masuk Saya</h1>
                <p class="text-gray-500 text-sm">Surat masuk yang ditujukan kepada Anda.</p>
            </div>
            </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead class="bg-green-50 text-green-700 text-xs uppercase font-bold">
                        <tr>
                            <th class="p-4">No. Surat</th>
                            <th class="p-4">Perihal</th>
                            <th class="p-4">Pengirim</th>
                            <th class="p-4">Tanggal Masuk</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php 
                        // --- FOKUS PADA SURAT MASUK YANG RELEVAN ---
                        // Dalam kasus nyata, ganti 'Pengguna_A' dengan unit_tujuan yang sesuai dengan role user
                        $sql = mysqli_query($koneksi, "SELECT * FROM surat WHERE jenis='Masuk' AND tujuan='{$username_login}' ORDER BY id DESC");
                        
                        if(mysqli_num_rows($sql) > 0){
                            while($row = mysqli_fetch_array($sql)){
                        ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-4 font-bold text-gray-700"><?= $row['no_surat'] ?></td>
                            <td class="p-4 text-gray-500"><?= $row['perihal'] ?></td>
                            <td class="p-4 font-medium"><?= $row['pengirim'] ?></td>
                            <td class="p-4 text-gray-600"><?= date('d M Y', strtotime($row['tgl_surat'])) ?></td>
                            <td class="p-4 text-center">
                                <a href="form_surat.php?id=<?= $row['id'] ?>" class="text-blue-500 hover:text-blue-700 mx-1" title="Edit Data"><i class="fa-solid fa-edit"></i></a>
                                
                                <?php if($row['file_path']): ?>
                                <a href="files/<?= $row['file_path'] ?>" target="_blank" class="text-green-500 hover:text-green-700 mx-1" title="Lihat Dokumen"><i class="fa-solid fa-file-pdf"></i></a>
                                <?php endif; ?>

                                <a href="hapus_surat.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus permanen?')" class="text-red-500 hover:text-red-700 mx-1" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                        ?>
                        <tr class="border-b"><td colspan="5" class="p-6 text-center text-gray-400">Tidak ada Surat Masuk yang ditujukan kepada Anda.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>