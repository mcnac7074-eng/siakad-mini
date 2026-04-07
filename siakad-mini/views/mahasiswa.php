<div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 mb-8 overflow-hidden relative">
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>
    
    <div class="px-8 py-6 border-b border-slate-50 flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center"><i class="fas fa-user-plus"></i></div>
        <h3 class="font-bold text-slate-800 text-lg">Tambah Mahasiswa</h3>
    </div>
    <form action="index.php?p=mahasiswa" method="POST" class="p-8 grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
        <div>
            <label class="block text-sm font-semibold text-slate-600 mb-2">Nomor Induk (NIM)</label>
            <input type="text" name="nim" placeholder="Cth: 2025001" required class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-600 mb-2">Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Masukkan nama..." required class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
        </div>
        <button type="submit" name="add_mhs" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3.5 rounded-2xl hover:opacity-90 transition-opacity font-semibold text-sm shadow-lg shadow-indigo-200 w-full md:w-auto h-[54px] flex justify-center items-center gap-2">
            <i class="fas fa-save"></i> Simpan
        </button>
    </form>
</div>

<div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50/50 border-b border-slate-100 text-sm text-slate-500 font-semibold">
            <tr>
                <th class="px-8 py-5">NIM</th>
                <th class="px-8 py-5">Nama Mahasiswa</th>
                <th class="px-8 py-5 text-center">Status</th>
                <th class="px-8 py-5 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            <?php foreach($_SESSION['mahasiswa'] as $nim => $data): ?>
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-8 py-5">
                        <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-lg font-mono text-sm font-semibold"><?php echo $nim; ?></span>
                    </td>
                    <td class="px-8 py-5 font-semibold text-slate-700"><?php echo $data['nama']; ?></td>
                    <td class="px-8 py-5 text-center">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-gradient-to-r from-emerald-100 to-teal-100 text-emerald-700 border border-emerald-200/50">
                            Terdaftar
                        </span>
                    </td>
                    <td class="px-8 py-5 text-center">
                        <a href="index.php?p=mahasiswa&del_mhs=<?php echo $nim; ?>" onclick="return confirm('Hapus data <?php echo $data['nama']; ?>?')" class="w-10 h-10 inline-flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-white hover:bg-gradient-to-r hover:from-pink-500 hover:to-rose-500 hover:border-transparent transition-all shadow-sm">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if(empty($_SESSION['mahasiswa'])): ?>
                <tr><td colspan="4" class="text-center py-12 text-slate-400 text-sm font-medium">Belum ada data di dalam sistem</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>