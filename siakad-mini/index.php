<?php
session_start();

// 1. Load Semua Class
require_once 'classes/CetakLaporan.php';
require_once 'classes/User.php';
require_once 'classes/Mahasiswa.php';
require_once 'classes/Dosen.php';

// 2. Inisialisasi Database (Session)
if (!isset($_SESSION['mahasiswa'])) {
    $_SESSION['mahasiswa'] = [];
}
if (!isset($_SESSION['matakuliah'])) {
    $_SESSION['matakuliah'] = [
        'MK01' => ['nama' => 'PBO', 'sks' => 3],
        'MK02' => ['nama' => 'Web Programming', 'sks' => 4],
        'MK03' => ['nama' => 'Basis Data', 'sks' => 3]
    ];
}

$message = "";

// 3. Handle Logika Form Submit (CRUD)
if (isset($_POST['add_mhs'])) {
    $id = $_POST['nim'];
    $nama = $_POST['nama'];
    $_SESSION['mahasiswa'][$id] = ['nama' => $nama, 'nilai' => []];
    $message = "Mahasiswa $nama berhasil ditambahkan!";
}

if (isset($_POST['add_mk'])) {
    $id = strtoupper($_POST['mk_id']);
    $nama = $_POST['mk_nama'];
    $sks = (int)$_POST['mk_sks'];
    $_SESSION['matakuliah'][$id] = ['nama' => $nama, 'sks' => $sks];
    $message = "Mata Kuliah $nama berhasil ditambahkan!";
}

if (isset($_GET['del_mk'])) {
    $id = $_GET['del_mk'];
    unset($_SESSION['matakuliah'][$id]);
    $message = "Mata Kuliah berhasil dihapus!";
}

if (isset($_GET['del_mhs'])) {
    $id = $_GET['del_mhs'];
    if(isset($_SESSION['mahasiswa'][$id])) {
        unset($_SESSION['mahasiswa'][$id]);
        $message = "Data mahasiswa berhasil dihapus!";
    }
}

if (isset($_POST['add_nilai'])) {
    $nim = $_POST['nim'];
    $mkId = $_POST['mk_id'];
    $skor = $_POST['skor'];
    if (isset($_SESSION['mahasiswa'][$nim])) {
        $_SESSION['mahasiswa'][$nim]['nilai'][$mkId] = $skor;
        $message = "Nilai berhasil diupdate!";
    }
}

// 4. Sistem Routing
$page = isset($_GET['p']) ? $_GET['p'] : 'dashboard';
$allowed_pages = ['dashboard', 'mahasiswa', 'matakuliah', 'nilai', 'khs'];
if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD MINI - Elegant Gradient</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
        /* Kustom scrollbar elegan */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #818cf8; }
    </style>
</head>
<body class="bg-slate-50/50 min-h-screen flex text-slate-800">

    <aside class="w-[280px] bg-white border-r border-slate-100 hidden md:flex flex-col shadow-[4px_0_24px_rgba(0,0,0,0.02)] z-20">
        <div class="h-24 flex items-center px-8 border-b border-slate-50">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white mr-3 shadow-lg shadow-indigo-200">
                <i class="fas fa-layer-group"></i>
            </div>
            <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-700 to-purple-700 tracking-tight">Siakad<span class="font-light text-slate-300">Pro</span></span>
        </div>
        
        <nav class="flex-1 px-5 py-8 space-y-2">
            <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">Menu Utama</p>
            
            <a href="?p=dashboard" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-medium transition-all duration-300 relative group overflow-hidden <?php echo $page == 'dashboard' ? 'text-indigo-700 bg-indigo-50/50 shadow-sm' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50'; ?>">
                <?php if($page == 'dashboard'): ?><div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-indigo-500 to-purple-500 rounded-r-md"></div><?php endif; ?>
                <i class="fas fa-home w-5 text-lg <?php echo $page == 'dashboard' ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500'; ?>"></i> Dashboard
            </a>
            
            <a href="?p=mahasiswa" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-medium transition-all duration-300 relative group overflow-hidden <?php echo $page == 'mahasiswa' ? 'text-indigo-700 bg-indigo-50/50 shadow-sm' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50'; ?>">
                <?php if($page == 'mahasiswa'): ?><div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-indigo-500 to-purple-500 rounded-r-md"></div><?php endif; ?>
                <i class="fas fa-user-graduate w-5 text-lg <?php echo $page == 'mahasiswa' ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500'; ?>"></i> Mahasiswa
            </a>
            
            <a href="?p=matakuliah" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-medium transition-all duration-300 relative group overflow-hidden <?php echo $page == 'matakuliah' ? 'text-indigo-700 bg-indigo-50/50 shadow-sm' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50'; ?>">
                <?php if($page == 'matakuliah'): ?><div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-indigo-500 to-purple-500 rounded-r-md"></div><?php endif; ?>
                <i class="fas fa-book-open w-5 text-lg <?php echo $page == 'matakuliah' ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500'; ?>"></i> Mata Kuliah
            </a>
            
            <a href="?p=nilai" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-medium transition-all duration-300 relative group overflow-hidden <?php echo $page == 'nilai' ? 'text-indigo-700 bg-indigo-50/50 shadow-sm' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50'; ?>">
                <?php if($page == 'nilai'): ?><div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-indigo-500 to-purple-500 rounded-r-md"></div><?php endif; ?>
                <i class="fas fa-star text-lg w-5 <?php echo $page == 'nilai' ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500'; ?>"></i> Input Nilai
            </a>
            
            <a href="?p=khs" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-medium transition-all duration-300 relative group overflow-hidden <?php echo $page == 'khs' ? 'text-indigo-700 bg-indigo-50/50 shadow-sm' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50'; ?>">
                <?php if($page == 'khs'): ?><div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-indigo-500 to-purple-500 rounded-r-md"></div><?php endif; ?>
                <i class="fas fa-file-invoice w-5 text-lg <?php echo $page == 'khs' ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500'; ?>"></i> Cetak KHS
            </a>
        </nav>
        
        <div class="p-6">
            <div class="p-4 rounded-2xl bg-gradient-to-br from-slate-50 to-indigo-50/50 border border-indigo-100/50 flex items-center gap-3">
                <img src="https://ui-avatars.com/api/?name=Admin&background=6366f1&color=fff" class="w-10 h-10 rounded-full shadow-md">
                <div>
                    <p class="text-sm font-bold text-slate-700">Admin Utama</p>
                    <p class="text-xs text-indigo-500 font-medium">Sistem Pusat</p>
                </div>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-purple-300/20 rounded-full blur-[100px] pointer-events-none -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-indigo-300/20 rounded-full blur-[100px] pointer-events-none translate-y-1/3 -translate-x-1/3"></div>

        <header class="h-24 px-8 md:px-10 flex items-center justify-between z-10 relative">
            <div>
                <h1 class="text-3xl font-bold capitalize tracking-tight text-slate-800"><?php echo str_replace('_', ' ', $page); ?></h1>
                <p class="text-sm text-slate-500 mt-1">Sistem Manajemen Akademik Terpadu</p>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto px-8 md:px-10 pb-10 z-10">
            
            <?php if ($message): ?>
                <div class="mb-8 p-[2px] rounded-2xl bg-gradient-to-r from-emerald-400 to-teal-400 shadow-lg shadow-emerald-200/50">
                    <div class="bg-white px-6 py-4 rounded-[14px] flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-500">
                                <i class="fas fa-check"></i>
                            </div>
                            <span class="font-semibold text-slate-700 text-sm"><?php echo $message; ?></span>
                        </div>
                        <button onclick="this.parentElement.parentElement.remove()" class="text-slate-400 hover:text-emerald-500 transition"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            <?php endif; ?>

            <?php include "views/{$page}.php"; ?>
            
        </div>
    </main>

</body>
</html>