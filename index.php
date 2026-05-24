<?php 
// Menyertakan data database musik dari backend
require_once 'database.php'; 
include_once 'includes/header.php'; 
?>

<div class="flex flex-1 h-0 overflow-hidden relative">
    
    <?php include_once 'includes/sidebar.php'; ?>

    <main class="flex-1 flex flex-col h-full overflow-hidden relative">
        
        <header class="glass sticky top-0 z-40 flex items-center justify-between px-6 py-4 border-b border-dark-border/40">
            <div class="flex items-center space-x-4">
                <button class="w-8 h-8 rounded-full bg-dark-card flex items-center justify-center text-zinc-400 hover:text-white transition">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="w-8 h-8 rounded-full bg-dark-card flex items-center justify-center text-zinc-400 hover:text-white transition">
                    <i class="fas fa-chevron-right"></i>
                </button>
                <h2 id="header-title" class="text-lg font-bold text-white hidden sm:block">Beranda</h2>
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="toggleEqualizerModal()" class="px-3 py-1.5 rounded-full bg-dark-card hover:bg-dark-hover text-zinc-300 hover:text-cyan-400 text-xs font-semibold flex items-center space-x-2 border border-dark-border/40 transition">
                    <i class="fas fa-sliders-h"></i>
                    <span>EQ & Efek</span>
                </button>
                <button onclick="toggleSleepTimerModal()" class="px-3 py-1.5 rounded-full bg-dark-card hover:bg-dark-hover text-zinc-300 hover:text-cyan-400 text-xs font-semibold flex items-center space-x-2 border border-dark-border/40 transition">
                    <i class="fas fa-clock"></i>
                    <span id="sleep-timer-display">Waktu Tidur</span>
                </button>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto px-6 py-6 pb-24" id="view-viewport">
            
            <section id="view-home" class="view-content space-y-8">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-cyan-900/80 via-indigo-950/80 to-zinc-950/80 border border-cyan-500/20 p-8 sm:p-10 shadow-2xl">
                    <div class="relative z-10 max-w-lg space-y-4">
                        <span class="px-3 py-1 rounded-full bg-cyan-500/20 text-cyan-400 text-xs font-bold uppercase tracking-wider">Premium Eksklusif</span>
                        <h3 class="text-2xl sm:text-4xl font-extrabold text-white leading-tight">Rasakan Aliran Suara Murni Bersama Harmoni</h3>
                        <p class="text-zinc-400 text-sm sm:text-base">Mulai mendengarkan album orisinal eksklusif dengan efek visualizer modern.</p>
                        <div class="flex flex-wrap gap-3 pt-2">
                            <button onclick="playRandomTrack()" class="px-6 py-3 bg-gradient-to-r from-cyan-400 to-indigo-500 text-dark-base font-bold rounded-full shadow-lg flex items-center space-x-2">
                                <i class="fas fa-random"></i>
                                <span>Putar Acak</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="text-xl font-bold text-white tracking-tight">Rekomendasi Untukmu</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4" id="recommended-grid">
                        </div>
                </div>
            </section>

            <section id="view-search" class="view-content hidden space-y-6">
                <div class="relative w-full max-w-2xl mx-auto">
                    <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-zinc-400 text-lg"></i>
                    <input type="text" id="search-input" onkeyup="handleSearch(this.value)" placeholder="Cari lagu, artis, atau genre..." class="w-full bg-dark-card border border-dark-border/80 rounded-2xl pl-14 pr-12 py-4 text-white focus:outline-none focus:border-cyan-500">
                </div>
                <div class="space-y-2 max-w-4xl mx-auto" id="search-results-list"></div>
            </section>

            <section id="view-player" class="view-content hidden flex flex-col items-center justify-center min-h-[70vh] max-w-4xl mx-auto space-y-8 relative">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full items-center">
                    <div class="flex flex-col items-center justify-center space-y-6">
                        <div class="relative w-64 h-64 sm:w-80 sm:h-80 rounded-full border-4 border-zinc-800 shadow-2xl flex items-center justify-center overflow-hidden">
                            <img id="player-album-cover" src="https://placehold.co/400x400/0891b2/ffffff?text=Harmoni" class="absolute w-[60%] h-[60%] rounded-full object-cover animate-spin-slow">
                        </div>
                    </div>
                    <div class="w-full h-[320px] rounded-2xl bg-dark-card border border-dark-border/40 p-5 overflow-y-auto" id="lyrics-container">
                        <p class="text-zinc-500 text-center pt-12">Lirik berjalan muncul di sini.</p>
                    </div>
                </div>
            </section>

        </div>

        <section id="mini-player" class="glass border-t border-dark-border/40 fixed md:absolute bottom-16 md:bottom-0 left-0 right-0 h-20 px-4 flex items-center justify-between z-40">
            <div class="flex items-center space-x-3 max-w-[50%] overflow-hidden cursor-pointer" onclick="switchView('player')">
                <img id="mini-album-cover" src="https://placehold.co/50x50/18181b/ffffff?text=Harmoni" class="w-12 h-12 rounded-lg object-cover">
                <div>
                    <h4 id="mini-track-title" class="text-sm font-semibold text-white truncate">Pilih Lagu Anda</h4>
                    <p id="mini-track-artist" class="text-xs text-zinc-400 truncate">Sistem Musik Harmoni</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <button onclick="togglePlay()" id="mini-play-btn" class="w-10 h-10 rounded-full bg-cyan-500 text-dark-base flex items-center justify-center shadow">
                    <i class="fas fa-play"></i>
                </button>
            </div>
        </section>

    </main>
</div>

<audio id="audio-engine" crossorigin="anonymous" class="hidden"></audio>

<?php include_once 'includes/modals.php'; ?>

<script>
    // Jembatan krusial: Memasukkan Array PHP langsung ke variabel JavaScript
    const MUSIC_DATABASE = <?php echo json_encode($music_database); ?>;
    
    let currentTrackIndex = 0;
    const audioEngine = document.getElementById('audio-engine');

    function switchView(viewName) {
        document.querySelectorAll('.view-content').forEach(view => view.classList.add('hidden'));
        const activeView = document.getElementById(`view-${viewName}`);
        if(activeView) activeView.classList.remove('hidden');
        document.getElementById('header-title').innerText = viewName.toUpperCase();
    }

    function renderRecommendations() {
        const grid = document.getElementById('recommended-grid');
        if (!grid) return;
        grid.innerHTML = MUSIC_DATABASE.map((track, index) => `
            <div onclick="playTrack(${index})" class="bg-dark-card p-4 rounded-2xl hover:bg-dark-hover transition cursor-pointer group border border-dark-border/30">
                <img src="${track.cover}" class="w-full aspect-square object-cover rounded-xl mb-3 group-hover:scale-105 transition duration-300">
                <h5 class="font-bold text-sm text-white truncate">${track.title}</h5>
                <p class="text-xs text-zinc-400 truncate">${track.artist}</p>
            </div>
        `).join('');
    }

    function playTrack(index) {
        currentTrackIndex = index;
        const track = MUSIC_DATABASE[index];
        audioEngine.src = track.audioSrc;
        
        document.getElementById('mini-track-title').innerText = track.title;
        document.getElementById('mini-track-artist').innerText = track.artist;
        document.getElementById('mini-album-cover').src = track.cover;
        document.getElementById('player-album-cover').src = track.cover;

        audioEngine.play();
        document.getElementById('mini-play-btn').innerHTML = '<i class="fas fa-pause"></i>';
        showToast(`Memutar: ${track.title}`);
    }

    function togglePlay() {
        if (audioEngine.paused) {
            audioEngine.play();
            document.getElementById('mini-play-btn').innerHTML = '<i class="fas fa-pause"></i>';
        } else {
            audioEngine.pause();
            document.getElementById('mini-play-btn').innerHTML = '<i class="fas fa-play"></i>';
        }
    }

    function playRandomTrack() {
        const randomIndex = Math.floor(Math.random() * MUSIC_DATABASE.length);
        playTrack(randomIndex);
    }

    function toggleEqualizerModal() { document.getElementById('equalizer-modal').classList.toggle('hidden'); }
    function toggleSleepTimerModal() { document.getElementById('sleep-timer-modal').classList.toggle('hidden'); }

    function showToast(message) {
        const toast = document.getElementById('toast');
        document.getElementById('toast-text').innerText = message;
        toast.classList.remove('opacity-0', '-translate-y-10', 'pointer-events-none');
        toast.classList.add('opacity-100', 'translate-y-0');
        setTimeout(() => {
            toast.classList.add('opacity-0', '-translate-y-10', 'pointer-events-none');
            toast.classList.remove('opacity-100', 'translate-y-0');
        }, 3000);
    }

    // Inisialisasi saat web dimuat
    window.onload = () => {
        renderRecommendations();
    };
</script>
</body>
</html>