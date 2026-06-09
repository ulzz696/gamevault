<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Belanja - GameVault</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS untuk Bintang Rating */
        .rating-css div {
            color: #444;
            font-size: 30px;
            font-family: sans-serif;
            font-weight: 800;
            text-align: center;
            text-transform: uppercase;
            padding: 10px 0;
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
        }
        .rating-css input { display: none; }
        .rating-css label { cursor: pointer; padding: 5px; color: #444; transition: 0.2s; }
        .rating-css input:checked ~ label,
        .rating-css label:hover,
        .rating-css label:hover ~ label { color: #facc15; }
    </style>
</head>

<body class="bg-black text-gray-200 font-sans min-h-screen p-0 m-0">

    <nav class="p-6 border-b border-white/10 flex justify-between items-center bg-[#0a0a0a]">
        <a href="/" class="text-2xl font-black text-white font-orbitron tracking-widest transition drop-shadow-[0_0_5px_rgba(255,255,255,0.5)] hover:text-white">
            GAME<span class="text-white font-black">VAULT</span>
        </a>
        <a href="/" class="px-4 py-2 border border-white/20 rounded-full transition font-bold text-sm text-white hover:!bg-white hover:!text-black hover:border-white">
            &larr; Kembali ke Home
        </a>
    </nav>

    <div class="max-w-4xl mx-auto p-6 md:p-10">
        <h1 class="text-3xl md:text-4xl font-black text-white mb-8 border-l-4 border-cyan-500 pl-4 font-orbitron">
            BARANG MILIKKU
        </h1>

        {{-- PESAN SUKSES --}}
        @if(session('msg'))
        <div class="mb-6 p-4 rounded-lg bg-green-500/10 text-green-400 border border-green-500/30 font-bold">
            ✅ {{ session('msg') }}
        </div>
        @endif

        @if($transaksi->count() > 0)
        <div class="space-y-8">
            @foreach($transaksi as $trx)
            <div class="bg-[#111] border border-white/10 rounded-2xl overflow-hidden hover:border-cyan-500/50 transition duration-300">
                
                {{-- HEADER TRANSAKSI --}}
                <div class="bg-[#1a1a1a] p-4 flex flex-wrap justify-between items-center border-b border-white/5 gap-4">
                    <div>
                        <span class="text-xs text-gray-500 font-bold uppercase tracking-wider">Order ID</span>
                        <p class="text-white font-bold font-mono"># {{ $trx->id }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 font-bold uppercase tracking-wider">Tanggal</span>
                        <p class="text-gray-300 text-sm">{{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 font-bold uppercase tracking-wider">Total</span>
                        <p class="text-cyan-400 font-bold">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</p>
                    </div>
                    
                    {{-- TOMBOL DOWNLOAD PDF DAN STATUS --}}
                    <div class="flex items-center gap-3">
                        <a href="/invoice/download/{{ $trx->id }}" target="_blank" class="flex items-center gap-2 px-3 py-1 bg-[#111] text-cyan-400 border border-[#333] hover:border-cyan-400 hover:bg-cyan-900/20 rounded text-xs font-bold uppercase transition-all shadow-sm">
                            📥 Struk PDF
                        </a>
                        <div class="px-3 py-1 bg-green-900/30 text-green-400 border border-green-500/30 rounded text-xs font-bold uppercase">
                            {{ $trx->status }}
                        </div>
                    </div>
                </div>

                {{-- DETAIL ITEM GAME --}}
                <div class="p-4 space-y-4">
                    @foreach($trx->details as $item)
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 border-b border-[#222] pb-4 last:border-0 last:pb-0">
                        <div class="w-20 h-20 rounded-lg overflow-hidden border border-white/10 shrink-0">
                            <img src="{{ asset($item->game->image) }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <h4 class="text-white font-bold text-lg">{{ $item->game->name }}</h4>
                            <p class="text-gray-500 text-sm mt-1 mb-3">
                                Activation Key:
                                <span class="font-mono text-cyan-300 bg-cyan-900/20 px-2 py-0.5 rounded ml-1">
                                    GV-{{ rand(1000, 9999) }}-XXXX
                                </span>
                            </p>
                            
                            <button onclick="openReviewModal({{ $item->game->id }}, '{{ addslashes($item->game->name) }}')" 
                                class="text-xs font-bold bg-[#222] text-cyan-400 border border-[#333] hover:border-cyan-400 px-4 py-2 rounded-lg transition-all shadow-sm">
                                🌟 Beri Ulasan
                            </button>

                        </div>
                        <div class="text-right hidden sm:block">
                            <span class="text-gray-400 text-sm">Harga Beli</span><br>
                            <span class="text-white font-medium">Rp {{ number_format($item->harga_saat_beli, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20 bg-[#111] rounded-3xl border border-dashed border-white/10">
            <h3 class="text-2xl font-bold text-white mb-2 font-orbitron">Belum Ada Koleksi</h3>
            <p class="text-gray-500 mb-6">Kamu belum membeli game apapun.</p>
            <a href="/" class="px-8 py-3 bg-white text-black font-bold rounded-full transition-all duration-300 transform hover:scale-110">
                Mulai Belanja
            </a>
        </div>
        @endif
    </div>

    {{-- MODAL ULASAN --}}
    <div id="reviewModal" class="fixed inset-0 z-[100] bg-black/90 hidden flex justify-center items-center p-4 backdrop-blur-sm">
        <div class="bg-[#111] border border-[#333] rounded-2xl p-6 w-full max-w-md shadow-[0_0_50px_rgba(0,0,0,0.8)] relative">
            <button type="button" onclick="closeReviewModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white text-xl">&times;</button>
            
            <h3 class="text-xl text-cyan-400 font-black mb-1 tracking-widest uppercase text-center">Tulis Ulasan</h3>
            <p id="review_game_name" class="text-center text-gray-400 text-sm font-bold mb-4 border-b border-[#222] pb-4"></p>
            
            <form action="/review/simpan" method="POST">
                @csrf
                <input type="hidden" name="game_id" id="review_game_id">
                
                <div class="rating-css">
                    <div class="star-icon">
                        <input type="radio" value="5" name="rating" checked id="rating5">
                        <label for="rating5" class="text-3xl">★</label>
                        <input type="radio" value="4" name="rating" id="rating4">
                        <label for="rating4" class="text-3xl">★</label>
                        <input type="radio" value="3" name="rating" id="rating3">
                        <label for="rating3" class="text-3xl">★</label>
                        <input type="radio" value="2" name="rating" id="rating2">
                        <label for="rating2" class="text-3xl">★</label>
                        <input type="radio" value="1" name="rating" id="rating1">
                        <label for="rating1" class="text-3xl">★</label>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Komentar (Opsional)</label>
                    <textarea name="komentar" rows="3" placeholder="Bagaimana pengalamanmu bermain game ini?" 
                        class="w-full bg-[#1a1a1a] text-white border border-[#444] rounded-lg px-4 py-3 outline-none focus:border-cyan-400 transition-all"></textarea>
                </div>
                
                <button type="submit" class="w-full mt-6 bg-cyan-500 text-black font-black tracking-widest uppercase rounded-lg px-4 py-3 hover:bg-white transition-all">
                    Kirim Ulasan
                </button>
            </form>
        </div>
    </div>

    <script>
        function openReviewModal(gameId, gameName) {
            document.getElementById('review_game_id').value = gameId;
            document.getElementById('review_game_name').innerText = gameName;
            document.getElementById('reviewModal').classList.remove('hidden');
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').classList.add('hidden');
        }
    </script>
</body>
</html>