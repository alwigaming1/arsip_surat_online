<?php 
include 'config.php'; cek_login(); 

// Inisialisasi Variabel (Kode PHP tetap sama)
$id=""; $no_surat=""; $perihal=""; $pengirim=""; $tujuan=""; $tgl_surat=date('Y-m-d');
$jenis="Masuk"; $file_lama=""; $keterangan=""; $tombol="Arsipkan";

// LOGIC UNTUK EDIT (Mengambil data lama)
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $q = mysqli_query($koneksi, "SELECT * FROM surat WHERE id='$id'");
    if(mysqli_num_rows($q) > 0){
        $d = mysqli_fetch_array($q);
        $no_surat=$d['no_surat']; $perihal=$d['perihal']; $pengirim=$d['pengirim'];
        $tujuan=$d['tujuan']; $tgl_surat=$d['tgl_surat']; $jenis=$d['jenis'];
        $file_lama=$d['file_path']; $keterangan=$d['keterangan'];
        $tombol="Update";
    }
}

// LOGIC SIMPAN / UPDATE SURAT (Kode PHP tetap sama)
if(isset($_POST['simpan'])){
    // ... (Logika Simpan/Update Anda di sini) ...
    $no = mysqli_real_escape_string($koneksi, $_POST['no_surat']);
    $ph = mysqli_real_escape_string($koneksi, $_POST['perihal']);
    $pg = mysqli_real_escape_string($koneksi, $_POST['pengirim']);
    $tj = mysqli_real_escape_string($koneksi, $_POST['tujuan']);
    $tg = $_POST['tgl_surat'];
    $jn = $_POST['jenis'];
    $kt = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    
    $file_path = $_POST['file_lama'] ?? null; 
    $dir = 'files/'; 
    
    if(!empty($_FILES['dokumen']['name'])){
        $ext = pathinfo($_FILES['dokumen']['name'], PATHINFO_EXTENSION);
        $nama_file = $no.'_'.time().'.'.$ext;
        
        if(move_uploaded_file($_FILES['dokumen']['tmp_name'], $dir.$nama_file)){
            $file_path = $nama_file;
        } else {
            echo "<script>alert('Gagal upload file! Cek izin folder /files/ (harus 777).');</script>";
        }
    }

    if($id!=""){
        $q = "UPDATE surat SET no_surat='$no', perihal='$ph', pengirim='$pg', tujuan='$tj', tgl_surat='$tg', jenis='$jn', file_path='$file_path', keterangan='$kt' WHERE id='$id'";
    } else {
        $q = "INSERT INTO surat (no_surat, perihal, pengirim, tujuan, tgl_surat, jenis, file_path, keterangan) VALUES ('$no', '$ph', '$pg', '$tj', '$tg', '$jn', '$file_path', '$kt')";
    }

    if(mysqli_query($koneksi, $q)){
        echo "<script>alert('Data Berhasil di".$tombol."!'); window.location='data_surat.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan! SQL Error: ".mysqli_error($koneksi)."');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title><?= $tombol ?> Surat - <?= $conf['app_name'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-[#F3FF6] text-slate-800"
      x-data="{ isSidebarOpen: window.innerWidth >= 1024 }"
      x-init="() => {
          if (window.innerWidth >= 1024) { isSidebarOpen = true; }
          window.addEventListener('resize', () => { if (window.innerWidth >= 1024) { isSidebarOpen = true; } });
      }">
    <?php include 'sidebar.php'; ?>
    
    <div class="lg:ml-64 p-4 md:p-8 pt-20 lg:pt-8 min-h-screen">
        <h1 class="text-2xl font-bold text-slate-800 mb-6 border-b pb-3"><?= $tombol ?> Arsip Surat</h1>
        
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 max-w-4xl">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $id ?>">
                <input type="hidden" name="file_lama" value="<?= $file_lama ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                    <div>
                        <label class="block text-sm font-bold mb-1">Nomor Surat</label>
                        <input type="text" name="no_surat" value="<?= $no_surat ?>" class="w-full border p-2.5 rounded-lg focus:ring-2 focus:ring-<?= $conf['color'] ?>-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Tanggal Surat</label>
                        <input type="date" name="tgl_surat" value="<?= $tgl_surat ?>" class="w-full border p-2.5 rounded-lg focus:ring-2 focus:ring-<?= $conf['color'] ?>-500 outline-none" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-bold mb-1">Perihal / Judul</label>
                    <input type="text" name="perihal" value="<?= $perihal ?>" class="w-full border p-2.5 rounded-lg focus:ring-2 focus:ring-<?= $conf['color'] ?>-500 outline-none" required>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                    <div>
                        <label class="block text-sm font-bold mb-1">Pengirim (Jika Surat Masuk)</label>
                        <input type="text" name="pengirim" value="<?= $pengirim ?>" class="w-full border p-2.5 rounded-lg focus:ring-2 focus:ring-<?= $conf['color'] ?>-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Tujuan (Jika Surat Keluar)</label>
                        <input type="text" name="tujuan" value="<?= $tujuan ?>" class="w-full border p-2.5 rounded-lg focus:ring-2 focus:ring-<?= $conf['color'] ?>-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                    <div>
                        <label class="block text-sm font-bold mb-1">Jenis Surat</label>
                        <select name="jenis" class="w-full border p-2.5 rounded-lg focus:ring-2 focus:ring-<?= $conf['color'] ?>-500 outline-none" required>
                            <option value="Masuk" <?= $jenis == 'Masuk' ? 'selected' : '' ?>>Masuk</option>
                            <option value="Keluar" <?= $jenis == 'Keluar' ? 'selected' : '' ?>>Keluar</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Upload Dokumen (PDF/JPG)</label>
                        <input type="file" name="dokumen" class="w-full text-sm mt-1 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-gray-200 hover:file:bg-gray-300">
                        <?php if($file_lama): ?>
                            <small class="text-xs text-green-600 block mt-1">File saat ini: **<?= $file_lama ?>**</small>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-bold mb-1">Keterangan / Ringkasan</label>
                    <textarea name="keterangan" rows="3" class="w-full border p-2.5 rounded-lg focus:ring-2 focus:ring-<?= $conf['color'] ?>-500 outline-none"><?= $keterangan ?></textarea>
                </div>

                <div class="pt-4 border-t flex justify-end gap-3">
                    <a href="data_surat.php" class="btn bg-gray-200 text-gray-700 px-6 py-2.5 rounded-lg font-bold hover:bg-gray-300">Batal</a>
                    <button type="submit" name="simpan" class="btn bg-<?= $conf['color'] ?>-600 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-<?= $conf['color'] ?>-700">
                        <i class="fa-solid fa-save mr-2"></i> <?= $tombol ?> Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>