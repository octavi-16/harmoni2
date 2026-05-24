<div id="equalizer-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
    <div class="w-full max-w-md bg-dark-card border border-dark-border p-6 rounded-3xl space-y-6">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <i class="fas fa-sliders-h text-cyan-400 text-xl"></i>
                <h4 class="text-lg font-bold text-white">Equalizer & Audio FX</h4>
            </div>
            <button onclick="toggleEqualizerModal()" class="text-zinc-400 hover:text-white"><i class="fas fa-times"></i></button>
        </div>
        <div class="space-y-2">
            <label class="text-xs text-zinc-400 font-semibold">Prasetel EQ</label>
            <div class="grid grid-cols-2 gap-2">
                <button onclick="applyEQPreset('normal')" class="eq-preset-btn px-3 py-2 text-xs font-semibold rounded-xl bg-cyan-500 text-dark-base border border-cyan-400/20 transition">Flat (Normal)</button>
                <button onclick="applyEQPreset('bass')" class="eq-preset-btn px-3 py-2 text-xs font-semibold rounded-xl bg-dark-base text-zinc-300 border border-dark-border transition">Bass Booster</button>
                <button onclick="applyEQPreset('vocal')" class="eq-preset-btn px-3 py-2 text-xs font-semibold rounded-xl bg-dark-base text-zinc-300 border border-dark-border transition">Vokal Jernih</button>
                <button onclick="applyEQPreset('chill')" class="eq-preset-btn px-3 py-2 text-xs font-semibold rounded-xl bg-dark-base text-zinc-300 border border-dark-border transition">Chill & Lo-fi</button>
            </div>
        </div>
        <div class="space-y-4">
            <div class="flex justify-between items-center text-xs">
                <span class="text-zinc-400">Efek Reverb</span>
                <span id="reverb-val" class="text-cyan-400 font-mono">Mati</span>
            </div>
            <input type="range" oninput="adjustReverb(this.value)" min="0" max="1" step="0.1" value="0" class="w-full accent-cyan-500 bg-dark-base rounded-lg h-1.5 cursor-pointer">
        </div>
    </div>
</div>

<div id="sleep-timer-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
    <div class="w-full max-w-sm bg-dark-card border border-dark-border p-6 rounded-3xl space-y-6">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <i class="fas fa-clock text-cyan-400 text-xl"></i>
                <h4 class="text-lg font-bold text-white">Timer Mati Otomatis</h4>
            </div>
            <button onclick="toggleSleepTimerModal()" class="text-zinc-400 hover:text-white"><i class="fas fa-times"></i></button>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <button onclick="setSleepTimer(0)" class="px-4 py-3 text-xs font-semibold rounded-xl bg-cyan-500 text-dark-base transition">Nonaktifkan</button>
            <button onclick="setSleepTimer(5)" class="px-4 py-3 text-xs font-semibold rounded-xl bg-dark-base text-zinc-300 border border-dark-border">5 Menit</button>
            <button onclick="setSleepTimer(15)" class="px-4 py-3 text-xs font-semibold rounded-xl bg-dark-base text-zinc-300 border border-dark-border">15 Menit</button>
            <button onclick="setSleepTimer(30)" class="px-4 py-3 text-xs font-semibold rounded-xl bg-dark-base text-zinc-300 border border-dark-border">30 Menit</button>
        </div>
    </div>
</div>

<div id="toast" class="fixed top-5 left-1/2 -translate-x-1/2 z-[100] transform -translate-y-10 opacity-0 pointer-events-none transition-all duration-300 bg-cyan-500 text-dark-base px-6 py-3 rounded-full text-xs font-bold shadow-2xl flex items-center space-x-2">
    <i class="fas fa-info-circle"></i>
    <span id="toast-text">Notifikasi</span>
</div>