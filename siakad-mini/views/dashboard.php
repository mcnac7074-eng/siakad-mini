<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-indigo-500 to-purple-500 opacity-5 rounded-bl-full transition-transform group-hover:scale-110"></div>
        <div class="flex justify-between items-center relative z-10">
            <div>
                <p class="text-sm font-semibold text-slate-400 mb-1">Total Mahasiswa</p>
                <h3 class="text-4xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-purple-600"><?php echo count($_SESSION['mahasiswa']); ?></h3>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-600 text-white flex items-center justify-center text-2xl shadow-lg shadow-indigo-200">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-purple-500 to-pink-500 opacity-5 rounded-bl-full transition-transform group-hover:scale-110"></div>
        <div class="flex justify-between items-center relative z-10">
            <div>
                <p class="text-sm font-semibold text-slate-400 mb-1">Mata Kuliah</p>
                <h3 class="text-4xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-purple-600 to-pink-600"><?php echo count($_SESSION['matakuliah']); ?></h3>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-purple-600 text-white flex items-center justify-center text-2xl shadow-lg shadow-purple-200">
                <i class="fas fa-book-open"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-emerald-400 to-teal-500 opacity-5 rounded-bl-full transition-transform group-hover:scale-110"></div>
        <div class="flex justify-between items-center relative z-10">
            <div>
                <p class="text-sm font-semibold text-slate-400 mb-1">Status Sistem</p>
                <h3 class="text-3xl font-bold text-emerald-500 mt-1 flex items-center gap-2">
                    <span class="w-3 h-3 bg-emerald-400 rounded-full animate-pulse shadow-[0_0_10px_rgba(52,211,153,0.8)]"></span> Aktif
                </h3>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white flex items-center justify-center text-2xl shadow-lg shadow-teal-200">
                <i class="fas fa-server"></i>
            </div>
        </div>
    </div>
</div>

<div class="mt-8 rounded-[2rem] p-[2px] bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 shadow-2xl shadow-purple-200/50">
    <div class="bg-slate-900 rounded-[30px] p-8 md:p-12 flex flex-col md:flex-row items-center gap-8 relative overflow-hidden h-full">
        <div class="absolute top-0 right-0 w-64 h-64 bg-purple-500/30 rounded-full blur-[80px]"></div>
        <div class="absolute bottom-0 left-10 w-40 h-40 bg-indigo-500/30 rounded-full blur-[60px]"></div>
        
        <div class="flex-1 relative z-10">
            <span class="px-4 py-1.5 bg-white/10 backdrop-blur-md border border-white/10 rounded-full text-xs font-semibold text-purple-200 tracking-wide uppercase mb-4 inline-block">Architecture</span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 leading-tight">Implementasi OOP <br>Super Elegan</h2>
            <p class="text-slate-300 mb-8 max-w-2xl text-sm md:text-base leading-relaxed font-light">
                Mempraktikkan konsep <span class="text-white font-medium">Abstract Class</span>, <span class="text-white font-medium">Interface</span>, <span class="text-white font-medium">Inheritance</span>, dan <span class="text-white font-medium">Polymorphism</span> dengan antarmuka yang modern, bersih, dan menawan.
            </p>
            <div class="flex gap-3">
                <span class="px-5 py-2.5 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl text-white text-sm font-semibold shadow-lg shadow-indigo-500/30">Encapsulation</span>
                <span class="px-5 py-2.5 bg-white/5 border border-white/10 backdrop-blur-md rounded-xl text-white text-sm font-semibold">Abstraction</span>
            </div>
        </div>
        
        <div class="relative z-10 hidden md:block">
            <div class="w-40 h-40 rounded-full bg-gradient-to-tr from-indigo-500 to-pink-500 flex items-center justify-center shadow-[0_0_40px_rgba(168,85,247,0.4)]">
                <i class="fas fa-code text-6xl text-white"></i>
            </div>
        </div>
    </div>
</div>