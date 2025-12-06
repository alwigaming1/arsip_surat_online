<?php 
include 'config.php'; 
// cek_login(); // Pastikan ini sudah diaktifkan di config.php
?>

<?php
// --- AMBIL DATA STATISTIK DARI DATABASE ---

// 1. Total Surat (Masuk + Keluar)
$q_total_surat = mysqli_query($koneksi, "SELECT COUNT(id) as total FROM surat");
$total_surat = mysqli_fetch_assoc($q_total_surat)['total'] ?? 0;

// 2. Total Surat Masuk
$q_surat_masuk = mysqli_query($koneksi, "SELECT COUNT(id) as total FROM surat WHERE jenis='Masuk'");
$surat_masuk = mysqli_fetch_assoc($q_surat_masuk)['total'] ?? 0;

// 3. Total Surat Keluar
$q_surat_keluar = mysqli_query($koneksi, "SELECT COUNT(id) as total FROM surat WHERE jenis='Keluar'");
$surat_keluar = mysqli_fetch_assoc($q_surat_keluar)['total'] ?? 0;

// 4. Total Disposisi
$q_disposisi = mysqli_query($koneksi, "SELECT COUNT(id) as total FROM transaksi");
$total_disposisi = mysqli_fetch_assoc($q_disposisi)['total'] ?? 0;

// --- AMBIL 5 SURAT TERBARU ---
$q_latest_surat = mysqli_query($koneksi, "SELECT * FROM surat ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard - <?= $conf['app_name'] ?></title>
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
        
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
                <p class="text-gray-500 text-sm mt-1">Ringkasan aktivitas E-Arsip Digital Anda.</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden md:block">
                    <p class="text-sm font-bold"><?= $_SESSION['user_nama'] ?? 'Administrator' ?></p>
                    <p class="text-xs text-green-500">● Online</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-<?= $conf['color'] ?>-100 text-<?= $conf['color'] ?>-600 flex items-center justify-center font-bold border border-<?= $conf['color'] ?>-200">A</div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Total Arsip Surat</p>
                        <h3 class="text-3xl font-bold text-slate-800"><?= number_format($total_surat) ?></h3>
                    </div>
                    <div class="bg-<?= $conf['color'] ?>-50 p-3 rounded-xl text-<?= $conf['color'] ?>-500">
                        <i class="fa-solid fa-layer-group text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Surat Masuk</p>
                        <h3 class="text-3xl font-bold text-slate-800"><?= number_format($surat_masuk) ?></h3>
                    </div>
                    <div class="bg-green-50 p-3 rounded-xl text-green-500">
                        <i class="fa-solid fa-inbox text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Surat Keluar</p>
                        <h3 class="text-3xl font-bold text-slate-800"><?= number_format($surat_keluar) ?></h3>
                    </div>
                    <div class="bg-orange-50 p-3 rounded-xl text-orange-500">
                        <i class="fa-solid fa-paper-plane text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Total Disposisi</p>
                        <h3 class="text-3xl font-bold text-slate-800"><?= number_format($total_disposisi) ?></h3>
                    </div>
                    <div class="bg-red-50 p-3 rounded-xl text-red-500">
                        <i class="fa-solid fa-file-pen text-2xl"></i>
                    </div>
                </div>
            </div>

        </div>

        <h2 class="text-xl font-bold text-slate-700 mb-4">5 Arsip Surat Terbaru</h2>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[700px]">
                    <thead class="bg-gray-50 text-gray-700 text-xs uppercase font-bold">
                        <tr>
                            <th class="p-4">Jenis</th>
                            <th class="p-4">No. Surat</th>
                            <th class="p-4">Perihal</th>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4 text-center">Dokumen</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php 
                        if(mysqli_num_rows($q_latest_surat) > 0){
                            while($row = mysqli_fetch_array($q_latest_surat)){
                        ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-4">
                                <span class="px-2 py-1 rounded text-xs font-bold <?= $row['jenis'] == 'Masuk' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' ?>">
                                    <?= $row['jenis'] ?>
                                </span>
                            </td>
                            <td class="p-4 font-bold text-gray-700"><?= $row['no_surat'] ?></td>
                            <td class="p-4 text-gray-600"><?= $row['perihal'] ?></td>
                            <td class="p-4 text-gray-500"><?= date('d M Y', strtotime($row['tgl_surat'])) ?></td>
                            <td class="p-4 text-center">
                                <?php if($row['file_path']): ?>
                                <a href="files/<?= $row['file_path'] ?>" target="_blank" class="text-<?= $conf['color'] ?>-500 hover:text-<?= $conf['color'] ?>-700" title="Lihat Dokumen"><i class="fa-solid fa-file-pdf"></i></a>
                                <?php else: ?>
                                <i class="fa-solid fa-times-circle text-gray-300"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                        ?>
                        <tr class="border-b"><td colspan="5" class="p-6 text-center text-gray-400">Belum ada data surat di database.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            
        </div>

    </div>
</body>
</html>