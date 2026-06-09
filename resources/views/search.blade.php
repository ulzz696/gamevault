<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian - GameVault</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0A0C10 !important; color: #FFFFFF; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .card-bg { background-color: #12151C; border: 1px solid rgba(255, 255, 255, 0.05); }
        .hover-card:hover { border-color: rgba(124, 58, 237, 0.5); box-shadow: 0 0 20px rgba(124, 58, 237, 0.15); transform: translateY(-4px); }
    </style>
</head>
<body class="flex flex-col min-h-screen antialiased selection:bg-purple-500 selection:text-white">

    {{-- NAVBAR PREMIUM (Sama seperti Beranda) --}}
    <header class="h-20 bg-[#0A0C10]/95 backdrop-blur-md border-b border-white/5 flex items-center px-6 lg:px-8 z-30 sticky top-0">
        <a href="/" class="text-2xl font-black tracking-widest uppercase flex items-center gap-2 mr-8">
            <img src="{{ asset('assets/Logo Game Vault 1.png') }}" alt="GameVault" class="w-8 h-8 drop-shadow-[0_0_15px_rgba(124,58,237,0.8)]"> GameVault
        </a>
        
        {{-- Form Pencarian Navbar --}}
        <div class="flex-1 max-w-2xl relative hidden md:block">
            <form action="/search" method="GET" class="w-full relative">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari game, genre, atau developer..." class="w-full bg-[#12151C] border border-white/10 text-sm text-white px-5 py-2.5 rounded-full focus:outline-none focus:border-[#7C3AED] transition-all placeholder-gray-500 pl-11">
                <svg class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <button type="submit" class="hidden"></button>
            </form>
        </div>

        <div class="ml-auto flex items-center gap-4">
            <a href="/" class="text-xs font-bold text-gray-400 hover:text-white transition-colors uppercase tracking-widest border border-white/10 px-4 py-2 rounded-xl hover:bg-white/5">Kembali ke Store</a>
        </div>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="flex-1 p-6 lg:p-10 max-w-7xl mx-auto w-full">
        
        {{-- Header Hasil Pencarian --}}
        <div class="mb-10 border-b border-white/5 pb-6 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <h1 class="text-3xl font-black text-white tracking-widest uppercase mb-2">Hasil Pencarian</h1>
                <p class="text-gray-400 text-sm">Menampilkan hasil untuk kata kunci: <span class="text-white font-bold text-base">"{{ request('q') }}"</span></p>
            </div>
            <div class="bg-[#12151C] border border-white/10 px-4 py-2 rounded-xl flex items-center gap-2 shadow-lg">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                <span class="text-sm font-bold text-gray-300">Ditemukan <span class="text-[#a78bfa]">{{ count($games) }}</span> Game</span>
            </div>
        </div>

        {{-- Grid Game --}}
        @if(count($games) > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                @foreach($games as $game)
                <div class="card-bg rounded-2xl overflow-hidden hover-card cursor-pointer flex flex-col transition-all duration-300 group" onclick="window.location.href='/game/{{ $game->id }}'">
                    
                    {{-- Cover Gambar & Harga --}}
                    <div class="relative aspect-[4/3] overflow-hidden bg-black border-b border-white/5">
                        {{-- Harga di Pojok Kanan Atas --}}
                        <div class="absolute top-3 right-3 z-10 bg-black/80 backdrop-blur-sm border border-white/10 text-white text-[10px] font-black tracking-widest px-2.5 py-1.5 rounded-lg shadow-lg">
                            {{ $game->price == 0 ? 'GRATIS' : 'Rp ' . number_format($game->price, 0, ',', '.') }}
                        </div>
                        <img src="{{ asset('assets/' . $game->image) }}" onerror="this.src='{{ asset('assets/no-image.jpg') }}'" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500">
                    </div>
                    
                    {{-- Detail Info Game --}}
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-bold text-white text-base leading-tight mb-4 line-clamp-2 group-hover:text-[#a78bfa] transition-colors">{{ $game->name }}</h3>
                        
                        <div class="flex flex-wrap items-center gap-2 mt-auto">
                            {{-- Badge Platform (Hitam) --}}
                            <span class="text-[9px] font-bold text-gray-400 border border-white/10 px-2 py-1 rounded bg-[#0A0C10] uppercase tracking-wider">
                                {{ $game->platform ?? 'PC' }}
                            </span>
                            
                            {{-- Badge Genre (Ungu) --}}
                            @if($game->genre)
                            <span class="text-[9px] font-bold text-[#a78bfa] border border-[#7C3AED]/30 px-2 py-1 rounded bg-[#7C3AED]/10 uppercase tracking-wider line-clamp-1">
                                {{ explode(',', $game->genre)[0] }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            {{-- Paginasi (Jika ada) --}}
            @if(method_exists($games, 'links'))
            <div class="mt-12 flex justify-center">
                <div class="bg-[#12151C] p-2 rounded-xl border border-white/5 shadow-lg w-full max-w-2xl overflow-x-auto hide-scrollbar">
                    {{ $games->links() }}
                </div>
            </div>
            @endif

        @else
            {{-- Tampilan Jika Game Tidak Ditemukan --}}
            <div class="flex flex-col items-center justify-center py-24 text-center border border-dashed border-white/10 rounded-2xl bg-[#12151C]">
                <span class="text-6xl mb-4 opacity-30">🔍</span>
                <h3 class="text-xl font-bold text-gray-300 mb-1">Game Tidak Ditemukan</h3>
                <p class="text-gray-500 text-sm max-w-sm mb-6">Kami tidak menemukan game yang cocok dengan kata kunci <span class="text-white font-bold">"{{ request('q') }}"</span>. Coba gunakan kata kunci lain.</p>
                <a href="/" class="px-6 py-3 bg-[#7C3AED] hover:bg-[#6D28D9] text-white text-xs font-bold uppercase tracking-widest rounded-xl transition-all shadow-[0_0_20px_rgba(124,58,237,0.2)]">
                    Kembali ke Beranda
                </a>
            </div>
        @endif

    </main>

    {{-- FOOTER --}}
    <footer class="h-16 border-t border-white/5 flex items-center justify-center text-xs text-gray-600 bg-[#0A0C10]">
        &copy; 2026 GameVault. Semua hak dilindungi.
    </footer>

</body>
</html>
