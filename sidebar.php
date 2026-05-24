<aside class="hidden md:flex flex-col w-64 bg-dark-base border-r border-dark-border p-5 justify-between">
    <div class="space-y-6">
        <div class="flex items-center space-x-3 px-2">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-400 to-indigo-600 flex items-center justify-center shadow-lg shadow-cyan-500/20">
                <i class="fas fa-wave-square text-white text-xl animate-pulse"></i>
            </div>
            <div>
                <h1 class="font-extrabold text-xl tracking-tight bg-gradient-to-r from-cyan-400 to-indigo-400 bg-clip-text text-transparent">HARMONI</h1>
                <span class="text-[10px] text-zinc-500 font-semibold tracking-widest uppercase">Music App</span>
            </div>
        </div>

        <nav class="space-y-1">
            <button onclick="switchView('home')" id="nav-home" class="nav-btn w-full flex items-center space-x-4 px-4 py-3 rounded-xl transition duration-200 text-cyan-400 bg-dark-card font-medium">
                <i class="fas fa-home text-lg"></i>
                <span>Beranda</span>
            </button>
            <button onclick="switchView('search')" id="nav-search" class="nav-btn w-full flex items-center space-x-4 px-4 py-3 rounded-xl transition duration-200 text-zinc-400 hover:text-white hover:bg-dark-hover">
                <i class="fas fa-search text-lg"></i>
                <span>Cari</span>
            </button>
            <button onclick="switchView('library')" id="nav-library" class="nav-btn w-full flex items-center space-x-4 px-4 py-3 rounded-xl transition duration-200 text-zinc-400 hover:text-white hover:bg-dark-hover">
                <i class="fas fa-book-open text-lg"></i>
                <span>Koleksi Saya</span>
            </button>
            <button onclick="switchView('player')" id="nav-player" class="nav-btn w-full flex items-center space-x-4 px-4 py-3 rounded-xl transition duration-200 text-zinc-400 hover:text-white hover:bg-dark-hover">
                <i class="fas fa-headphones text-lg"></i>
                <span>Pemutar Musik</span>
            </button>
        </nav>
    </div>

    <div class="space-y-4">
        <div class="p-4 rounded-xl bg-dark-card border border-dark-border/40">
            <div class="flex items-center space-x-3 mb-2">
                <div class="relative">
                    <img src="https://placehold.co/40x40/0891b2/ffffff?text=U" class="w-8 h-8 rounded-full border border-cyan-500" alt="User Avatar">
                    <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-500 border-2 border-dark-base rounded-full"></span>
                </div>
                <div>
                    <p class="text-sm font-semibold text-zinc-200">Pendengar Setia</p>
                    <span class="text-[10px] text-cyan-400">Harmoni Premium</span>
                </div>
            </div>
            <div class="flex items-end justify-between h-8 px-1 pt-2">
                <div class="v-bar w-1 bg-cyan-500 rounded-t h-1/4 animate-pulse"></div>
                <div class="v-bar w-1 bg-cyan-400 rounded-t h-2/4 animate-pulse"></div>
                <div class="v-bar w-1 bg-indigo-500 rounded-t h-3/4 animate-pulse"></div>
                <div class="v-bar w-1 bg-cyan-500 rounded-t h-1/2 animate-pulse"></div>
                <div class="v-bar w-1 bg-indigo-400 rounded-t h-full animate-pulse"></div>
                <div class="v-bar w-1 bg-cyan-400 rounded-t h-2/3 animate-pulse"></div>
            </div>
        </div>
    </div>
</aside>