</div> <footer class="bg-slate-900 text-white mt-20 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 py-12">
            <div class="flex flex-col md:flex-row justify-between items-center space-y-8 md:space-y-0">
                
                <div class="text-center md:text-left">
                    <div class="flex items-center justify-center md:justify-start space-x-2 mb-3">
                        <div class="w-7 h-7 bg-indigo-500 rounded-lg flex items-center justify-center shadow-lg shadow-indigo-500/20">
                            <span class="text-white font-bold text-xs">DJ</span>
                        </div>
                        <span class="font-bold text-xl text-white tracking-tight">
                            DummyJSON <span class="text-indigo-400">Project</span>
                        </span>
                    </div>
                    <p class="text-slate-400 text-sm">
                        &copy; <?= date('Y') ?> — 
                        <span class="font-medium text-slate-300">Sistem Terdistribusi</span>
                    </p>
                </div>

                <div class="bg-slate-800/50 backdrop-blur-sm px-6 py-4 rounded-2xl border border-slate-700 flex items-center space-x-4 shadow-xl">
                    <div class="text-right">
                        <p class="text-[10px] text-slate-500 uppercase tracking-[0.2em] font-bold">Dikembangkan Oleh</p>
                        <p class="text-sm font-bold text-white tracking-wide">Muhammad Hasan Fikri</p>
                        <p class="text-xs text-indigo-400 mt-0.5 font-mono">NPM: 22670046</p>
                    </div>
                    <!-- mengambil satu huruf paling depan (0), dan jumlahnya satu huruf (1) -->
                    <div class="h-12 w-12 bg-gradient-to-br from-indigo-600 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg border-2 border-slate-700">
                        <?= substr("Muhammad Hasan Fikri", 0, 1); ?>
                    </div>
                </div>

            </div>
        </div>
    </footer>
</body>
</html>