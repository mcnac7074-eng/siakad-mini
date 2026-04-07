<div class="bg-white rounded-xl border border-gray-200 overflow-hidden max-w-3xl mx-auto mt-4">
    <div class="p-8 border-b border-gray-200 text-center bg-gray-50/50">
        <h3 class="font-black text-2xl text-black uppercase tracking-tight">Formulir Penilaian</h3>
        <p class="text-gray-500 text-sm mt-2">Masukan nilai akhir semester mahasiswa.</p>
    </div>
    
    <?php if(empty($_SESSION['mahasiswa']) || empty($_SESSION['matakuliah'])): ?>
        <div class="p-12 text-center">
            <div class="w-16 h-16 border-2 border-gray-200 rounded-full flex items-center justify-center text-gray-300 text-2xl mx-auto mb-4">
                <i class="fas fa-exclamation"></i>
            </div>
            <p class="text-gray-500 font-medium">Data Mahasiswa atau Mata Kuliah kosong.</p>
        </div>
    <?php else: ?>
    <form action="index.php?p=nilai" method="POST" class="p-8 space-y-6">
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Pilih Mahasiswa</label>
            <select name="nim" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:border-black focus:ring-1 focus:ring-black outline-none transition-all text-sm font-medium">
                <?php foreach($_SESSION['mahasiswa'] as $nim => $data): ?>
                    <option value="<?php echo $nim; ?>"><?php echo $nim . " - " . $data['nama']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Mata Kuliah</label>
                <select name="mk_id" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:border-black focus:ring-1 focus:ring-black outline-none transition-all text-sm font-medium">
                    <?php foreach($_SESSION['matakuliah'] as $id => $mk): ?>
                        <option value="<?php echo $id; ?>"><?php echo $mk['nama']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Skor Angka (0-100)</label>
                <input type="number" name="skor" min="0" max="100" required placeholder="Cth: 85" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:border-black focus:ring-1 focus:ring-black outline-none transition-all text-sm font-medium font-mono">
            </div>
        </div>
        <div class="pt-6">
            <button type="submit" name="add_nilai" class="w-full bg-black text-white py-4 rounded-lg hover:bg-gray-800 font-bold text-sm uppercase tracking-widest transition-all shadow-md">
                Posting Nilai
            </button>
        </div>
    </form>
    <?php endif; ?>
</div>