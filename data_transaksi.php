<?php 
include 'config.php'; 
cek_login(); 

// --- LOGIC HAPUS DISPOSISI ---
if(isset($_GET['hapus'])){
    $id_hapus = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    
    // Asumsi tabel transaksi memiliki kolom id
    $q_hapus = "DELETE FROM transaksi WHERE id='$id_hapus'";
    
    if(mysqli_query($koneksi, $q_hapus)){
        echo "<script>alert('Data Disposisi Berhasil Dihapus!'); window.location='data_transaksi.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: ".mysqli_error($koneksi)."');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Riwayat Disposisi - <?= $conf['app_name'] ?></title>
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
        
        <h1 class="text-2xl font-bold text-slate-800 mb-6 border-b pb-3">Riwayat Transaksi (Disposisi)</h1>
        <p class="text-sm text-gray-500 mb-6">List semua disposisi dan tindakan yang telah dilakukan pada surat.</p>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[700px]">
                    <thead class="bg-<?= $conf['color'] ?>-50 text-<?= $conf['color'] ?>-700 text-xs uppercase font-bold">
                        <tr>
                            <th class="p-4">No. Surat</th>
                            <th class="p-4">Tanggal Transaksi</th>
                            <th class="p-4">Unit Tujuan</th>
                            <th class="p-4">Catatan</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php 
                        // Ambil data disposisi (transaksi) dan gabungkan dengan nomor suratnya
                        $sql = mysqli_query($koneksi, "SELECT t.*, s.no_surat FROM transaksi t JOIN surat s ON t.surat_id = s.id ORDER BY t.id DESC");
                        
                        if(mysqli_num_rows($sql) > 0){
                            while($row = mysqli_fetch_array($sql)){
                        ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-4 font-bold text-gray-700"><?= $row['no_surat'] ?></td>
                            <td class="p-4 text-gray-600"><?= date('d M Y H:i', strtotime($row['tgl_transaksi'])) ?></td>
                            <td class="p-4 text-orange-600 font-medium"><?= $row['unit_tujuan'] ?></td>
                            <td class="p-4 text-gray-500 max-w-xs truncate"><?= $row['catatan'] ?></td>
                            <td class="p-4 text-center">
                                <a href="data_transaksi.php?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus Disposisi ini? Tindakan ini tidak dapat dibatalkan.')" class="text-red-500 hover:text-red-700 mx-1" title="Hapus Disposisi">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else { 
                        ?>
                        <tr class="border-b">
                            <td colspan="5" class="p-6 text-center text-gray-400 font-medium">Belum ada riwayat disposisi yang tercatat.</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t flex justify-end">
                <div class="flex gap-1">
                    <button class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-100 text-sm text-gray-600">Prev</button>
                    <button class="px-3 py-1 bg-<?= $conf['color'] ?>-600 text-white rounded-lg text-sm font-bold">1</button>
                    <button class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-100 text-sm text-gray-600">2</button>
                    <button class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-100 text-sm text-gray-600">Next</button>
                </div>
            </div>

        </div>

    </div>
</body>
</html>