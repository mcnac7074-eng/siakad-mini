<?php
// Tangkap NIM yang dipilih dari URL (jika ada)
$selected_nim = isset($_GET['nim']) ? $_GET['nim'] : '';
?>

<div class="space-y-8">
    
    <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 p-8 print:hidden relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>
        
        <form action="index.php" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
            <input type="hidden" name="p" value="khs">
            
            <div class="flex-1 w-full">
                <label class="block text-sm font-semibold text-slate-600 mb-2">Pilih Mahasiswa untuk Dicetak</label>
                <div class="relative">
                    <select name="nim" class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 outline-none transition-all cursor-pointer appearance-none">
                        <option value="">-- Silakan Pilih Mahasiswa --</option>
                        <?php foreach($_SESSION['mahasiswa'] as $nim => $data): ?>
                            <option value="<?php echo $nim; ?>" <?php echo ($selected_nim == $nim) ? 'selected' : ''; ?>>
                                <?php echo $nim . " - " . $data['nama']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="absolute inset-y-0 right-5 flex items-center pointer-events-none text-slate-400">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-3.5 rounded-2xl hover:opacity-90 transition-opacity font-semibold shadow-lg shadow-indigo-200 w-full md:w-auto h-[54px] flex justify-center items-center gap-2">
                <i class="fas fa-search"></i> Tampilkan KHS
            </button>
        </form>
    </div>

    <?php if(empty($_SESSION['mahasiswa'])): ?>
        <div class="text-center py-20 bg-white border border-slate-100 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] print:hidden">
            <div class="w-20 h-20 mx-auto bg-gradient-to-br from-indigo-50 to-purple-50 rounded-full flex items-center justify-center text-indigo-300 text-3xl mb-4">
                <i class="fas fa-folder-open"></i>
            </div>
            <p class="text-slate-500 font-medium">Belum ada data mahasiswa di dalam sistem.</p>
        </div>

    <?php elseif($selected_nim == ''): ?>
        <div class="text-center py-20 bg-white border border-slate-100 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] print:hidden">
            <div class="w-20 h-20 mx-auto bg-gradient-to-br from-indigo-50 to-purple-50 rounded-full flex items-center justify-center text-indigo-300 text-3xl mb-4">
                <i class="fas fa-hand-pointer"></i>
            </div>
            <p class="text-slate-500 font-medium">Silakan pilih mahasiswa pada menu di atas untuk melihat KHS.</p>
        </div>

    <?php elseif(isset($_SESSION['mahasiswa'][$selected_nim])): ?>
        <?php 
            $nim = $selected_nim;
            $data = $_SESSION['mahasiswa'][$nim];
            
            // Instansiasi Class
            $mhs = new Mahasiswa($data['nama'], $nim);
            foreach($data['nilai'] as $mk => $skor) {
                $mhs->tambahNilai($mk, $skor);
            }
            $ipk = $mhs->hitungIPK($_SESSION['matakuliah']);
        ?>
        
        <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden p-8 md:p-12 print:shadow-none print:border-none relative">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center pb-8 mb-8 border-b border-slate-100 relative">
                <div class="relative z-10">
                    <span class="inline-block px-3 py-1 bg-gradient-to-r from-indigo-50 to-purple-50 text-indigo-600 rounded-lg text-xs font-bold uppercase tracking-widest mb-3 border border-indigo-100/50 print:border-none">Kartu Hasil Studi</span>
                    <h3 class="text-3xl md:text-4xl font-black text-slate-800 tracking-tight mb-2"><?php echo $mhs->getNama(); ?></h3>
                    <div class="flex items-center gap-3 text-slate-500 text-sm">
                        <span class="font-mono bg-slate-50 px-2 py-1 rounded font-semibold text-slate-600 print:border print:border-slate-300">NIM: <?php echo $mhs->getId(); ?></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300 print:hidden"></span>
                        <span class="print:hidden">Program Studi Bisnis Digital</span>
                    </div>
                </div>
                <div class="mt-6 md:mt-0 relative z-10 text-right">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Index Prestasi</p>
                    <span class="text-5xl font-black bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 print:text-black">
                        <?php echo number_format($ipk, 2); ?>
                    </span>
                </div>
                
                <div class="absolute right-1/2 top-0 w-32 h-32 bg-gradient-to-br from-indigo-400/10 to-pink-400/10 rounded-full blur-2xl print:hidden"></div>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 mb-8 border border-slate-100 flex items-start gap-3 print:hidden">
                <i class="fas fa-info-circle text-indigo-400 mt-0.5"></i>
                <p class="text-xs text-slate-500 font-mono leading-relaxed">System Action: <?php echo $mhs->cetak(); ?></p>
            </div>

            <div class="border border-slate-100 rounded-2xl overflow-hidden mb-8 print:border-slate-300">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/50 border-b border-slate-100 print:bg-slate-100 print:border-slate-300">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest print:text-black">Kode</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest print:text-black">Mata Kuliah</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-center print:text-black">SKS</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-center print:text-black">Angka</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-center print:text-black">Grade</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 print:divide-slate-200 text-slate-700">
                        <?php if(empty($mhs->getNilai())): ?>
                            <tr><td colspan="5" class="py-12 text-center text-slate-400 text-sm">Belum ada transkrip nilai yang terdaftar.</td></tr>
                        <?php else: ?>
                            <?php foreach($mhs->getNilai() as $mkId => $skor): 
                                $mkData = isset($_SESSION['matakuliah'][$mkId]) ? $_SESSION['matakuliah'][$mkId] : ['nama' => 'Tidak Diketahui', 'sks' => 0];
                                $huruf = 'E';
                                
                                $gradeColor = 'from-red-400 to-rose-500 print:text-red-600 print:bg-transparent';
                                if($skor >= 85) { $huruf = 'A'; $gradeColor = 'from-emerald-400 to-teal-500 print:text-emerald-600 print:bg-transparent'; }
                                elseif($skor >= 75) { $huruf = 'B'; $gradeColor = 'from-blue-400 to-indigo-500 print:text-blue-600 print:bg-transparent'; }
                                elseif($skor >= 65) { $huruf = 'C'; $gradeColor = 'from-amber-400 to-orange-500 print:text-amber-600 print:bg-transparent'; }
                                elseif($skor >= 50) { $huruf = 'D'; $gradeColor = 'from-rose-400 to-red-500 print:text-rose-600 print:bg-transparent'; }
                            ?>
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-5 font-mono text-sm text-slate-500 print:text-black"><?php echo $mkId; ?></td>
                                    <td class="px-6 py-5 font-bold text-slate-800 print:text-black"><?php echo $mkData['nama']; ?></td>
                                    <td class="px-6 py-5 text-center font-semibold text-slate-600 print:text-black"><?php echo $mkData['sks']; ?></td>
                                    <td class="px-6 py-5 text-center font-mono font-bold text-slate-700 print:text-black"><?php echo $skor; ?></td>
                                    <td class="px-6 py-5 text-center">
                                        <span class="inline-flex w-10 h-10 items-center justify-center bg-gradient-to-br <?php echo $gradeColor; ?> text-white rounded-xl font-black shadow-sm print:shadow-none print:w-auto print:h-auto">
                                            <?php echo $huruf; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="flex justify-end gap-4 print:hidden">
                <button onclick="window.print()" class="bg-white text-slate-600 px-6 py-3 rounded-2xl hover:bg-slate-50 transition text-sm font-bold border border-slate-200 shadow-sm flex items-center gap-2">
                    <i class="fas fa-print"></i> Cetak Dokumen
                </button>
            </div>
        </div>

    <?php endif; ?>
</div>