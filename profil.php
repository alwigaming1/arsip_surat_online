<?php 
include 'config.php'; cek_login(); 

$user_id = $_SESSION['user_id'] ?? 1; // Asumsi user_id ada di session
$data_user = [];

// --- LOGIC AMBIL DATA USER ---
$q_user = mysqli_query($koneksi, "SELECT * FROM users WHERE id='$user_id'");
if(mysqli_num_rows($q_user) > 0){
    $data_user = mysqli_fetch_assoc($q_user);
}

// Inisialisasi variabel untuk pesan
$msg_pass = $msg_type = '';

// --- PROSES GANTI PASSWORD (SIMULASI) ---
if(isset($_POST['ganti_pass'])){
    $pass_baru = $_POST['pass_baru'];
    $pass_konf = $_POST['pass_konf'];
    
    if ($pass_baru !== $pass_konf) {
        $msg_pass = "Konfirmasi password tidak cocok!";
        $msg_type = "error";
    } else {
        $pass_hash = md5($pass_baru);
        // mysqli_query($koneksi, "UPDATE users SET password='$pass_hash' WHERE id='$user_id'");
        $msg_pass = "Simulasi: Password berhasil diubah!";
        $msg_type = "success";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Profil & Password - <?= $conf['app_name'] ?></title>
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
                <h1 class="text-2xl font-bold text-slate-800">Profil Pengguna</h1>
                <p class="text-gray-500 text-sm">Kelola informasi dan keamanan akun Anda.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100 h-full">
                <h3 class="font-bold text-xl text-slate-800 mb-6 border-b pb-3">Detail Akun</h3>
                
                <div class="mb-5">
                    <label class="block text-gray-600 text-sm font-semibold mb-2">Nama Lengkap</label>
                    <p class="w-full px-4 py-3 bg-gray-50 font-medium border border-gray-200 rounded-xl"><?= $data_user['nama_lengkap'] ?? 'Nama Administrator' ?></p>
                </div>
                
                <div class="mb-5">
                    <label class="block text-gray-600 text-sm font-semibold mb-2">Username</label>
                    <p class="w-full px-4 py-3 bg-gray-50 font-medium border border-gray-200 rounded-xl"><?= $data_user['username'] ?? 'admin' ?></p>
                </div>

                <div class="mb-5">
                    <label class="block text-gray-600 text-sm font-semibold mb-2">Hak Akses (Role)</label>
                    <p class="w-full px-4 py-3 bg-<?= $conf['color'] ?>-50 text-<?= $conf['color'] ?>-700 font-bold border border-<?= $conf['color'] ?>-200 rounded-xl uppercase"><?= $data_user['role'] ?? 'admin' ?></p>
                </div>
            </div>


            <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100 h-full">
                <h3 class="font-bold text-xl text-slate-800 mb-6 border-b pb-3">Ganti Password</h3>

                <?php if ($msg_pass): ?>
                    <div class="bg-<?= $msg_type == 'success' ? 'green' : 'red' ?>-100 text-<?= $msg_type == 'success' ? 'green' : 'red' ?>-700 p-4 rounded-xl mb-4 font-medium">
                        <?= $msg_pass ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    
                    <div class="mb-5">
                        <label for="pass_baru" class="block text-gray-600 text-sm font-semibold mb-2">Password Baru</label>
                        <input type="password" name="pass_baru" id="pass_baru" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 transition" required>
                    </div>
                    
                    <div class="mb-6">
                        <label for="pass_konf" class="block text-gray-600 text-sm font-semibold mb-2">Konfirmasi Password</label>
                        <input type="password" name="pass_konf" id="pass_konf" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 transition" required>
                    </div>
                    
                    <button type="submit" name="ganti_pass" class="w-full bg-red-600 text-white font-bold py-3 rounded-xl hover:bg-red-700 transition shadow-lg shadow-red-200">
                        <i class="fa-solid fa-lock mr-2"></i> Ganti Password
                    </button>
                </form>
            </div>
            
        </div>

    </div>

</body>
</html>