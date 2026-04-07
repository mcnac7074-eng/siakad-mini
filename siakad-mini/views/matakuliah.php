<div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 mb-8 overflow-hidden relative">
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-purple-500 to-pink-500"></div>
    <div class="px-8 py-6 border-b border-slate-50 flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center"><i class="fas fa-book"></i></div>
        <h3 class="font-bold text-slate-800 text-lg">Registrasi Mata Kuliah</h3>
    </div>
    <form action="index.php?p=matakuliah" method="POST" class="p-8 grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
        <div>
            <label class="block text-sm font-semibold text-slate-600 mb-2">Kode MK</label>
            <input type="text" name="mk_id" placeholder="Cth: MK04" required class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:border-purple-400 focus:ring-4 focus:ring-purple-100 outline-none transition-all">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-600 mb-2">Nama Mata Kuliah</label>
            <input type="text" name="mk_nama" placeholder="Cth: Desain UI/UX" required class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:border-purple-400 focus:ring-4 focus:ring-purple-100 outline-none transition-all">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-600 mb-2">Beban SKS</label>
            <select name="mk_sks" class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:border-purple-400 focus:ring-4 focus:ring-purple-100 outline-none transition-all">
                <option value="1">1 SKS</option>
                <option value="2">2 SKS</option>
                <option value="3" selected>3 SKS</option>
                <option value="4">4 SKS</option>
            </select>
        </div>
        <div class="md:col-span-4 flex justify-end">
            <button type="submit" name="add_mk" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-8 py-3.5 rounded-2xl hover:opacity-90 transition-opacity font-semibold shadow-lg shadow-purple-200">
                Simpan Mata Kuliah
            </button>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach($_SESSION['matakuliah'] as $id => $mk): ?>
        <div class="bg-white p-[2px] rounded-3xl hover:shadow-[0_10px_40px_rgba(168,85,247,0.15)] transition-all group">
            <div class="bg-white p-6 rounded-[22px] h-full relative overflow-hidden flex flex-col justify-between">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-bl-full -z-0"></div>
                
                <div class="relative z-10">
                    <a href="index.php?p=matakuliah&del_mk=<?php echo $id; ?>" onclick="return confirm('Hapus Mata Kuliah ini?')" class="absolute top-0 right-0 w-8 h-8 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:bg-rose-100 hover:text-rose-500 transition-colors opacity-0 group-hover:opacity-100">
                        <i class="fas fa-times"></i>
                    </a>
                    
                    <span class="inline-block px-3 py-1 bg-gradient-to-r from-purple-50 to-pink-50 border border-purple-100 text-purple-600 text-xs font-bold rounded-lg mb-4 font-mono"><?php echo $id; ?></span>
                    <h4 class="text-xl font-bold text-slate-800 mb-6 leading-snug"><?php echo $mk['nama']; ?></h4>
                </div>
                
                <div class="relative z-10 flex items-center justify-between pt-4 border-t border-slate-50">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 text-sm">
                            <i class="far fa-clock"></i>
                        </div>
                        <span class="text-slate-600 font-semibold text-sm"><?php echo $mk['sks']; ?> SKS</span>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>