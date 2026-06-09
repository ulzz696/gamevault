<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ url('/') }}">
    <meta name="asset-url" content="{{ asset('assets') }}">
    {{-- TRIK ANTI ERROR PATH URL --}}
    <meta name="base-url" content="{{ url('/') }}">
    <meta name="asset-url" content="{{ asset('assets') }}">
    
    <title>{{ $game->name }} - GameVault</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ time() }}">
    
    <style>
        body, html, main, section, div, aside, header { background-image: none !important; }
        body { font-family: 'Inter', sans-serif; background-color: #0A0C10 !important; color: #FFFFFF !important; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .progress-bar-bg { background-color: #1A1D24 !important; border-radius: 999px; overflow: hidden; height: 8px; }
        .progress-bar-fill { background-color: #7C3AED !important; height: 100%; border-radius: 999px; }
    </style>
</head>

<body class="flex h-screen overflow-hidden antialiased selection:bg-purple-500 selection:text-white" style="background-color: #0A0C10 !important;">

    <div class="flex-1 flex flex-col h-full overflow-hidden relative">
        <header class="h-20 border-b border-white/5 flex items-center px-6 lg:px-8 z-30 flex-shrink-0" style="background-color: rgba(10,12,16,0.95) !important; backdrop-filter: blur(10px);">
            <div class="flex-1 flex justify-start">
                <div class="w-full max-w-md relative hidden md:block" id="searchContainer">
                    <input type="text" id="searchInput" autocomplete="off" placeholder="Cari game, genre, atau developer..." class="w-full bg-[#12151C] border border-white/10 text-sm text-white px-5 py-2.5 rounded-full focus:outline-none focus:border-[#7C3AED] transition-all placeholder-gray-500 pl-11">
                    <svg class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    
                    <div id="searchResults" class="absolute top-full left-0 right-0 mt-2 bg-[#1A1D24] border border-white/10 rounded-xl shadow-[0_10px_40px_rgba(0,0,0,0.8)] overflow-hidden z-[100] hidden flex-col max-h-[350px] overflow-y-auto">
                    </div>
                </div>
            <nav class="flex-1 hidden lg:flex justify-center items-center gap-8 text-sm font-medium">
                <a href="{{ url('/') }}" class="text-gray-400 hover:text-white transition-colors">Beranda</a>
                <a href="/kategori" class="text-gray-400 hover:text-white transition-colors">Kategori</a>
                <a href="/bantuan" class="text-gray-400 hover:text-white transition-colors">Bantuan</a>
            </nav>
            <div class="flex-1 flex items-center justify-end gap-4 sm:gap-5">
                <a href="/cart" class="relative text-gray-400 hover:text-white transition-colors">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2 3H4.5L6.5 17H17M17 17C15.8954 17 15 17.8954 15 19C15 20.1046 15.8954 21 17 21C18.1046 21 19 20.1046 19 19C19 17.8954 18.1046 17 17 17ZM6.07142 14H18L21 5H4.78571M11 19C11 20.1046 10.1046 21 9 21C7.89543 21 7 20.1046 7 19C7 17.8954 7.89543 17 9 17C10.1046 17 11 17.8954 11 19Z"></path>
    </svg>
    {{-- ← TAMBAHKAN BARIS INI --}}
    <span id="globalCartBadge" class="absolute -top-1.5 -right-1.5 w-4 h-4 text-white text-[9px] font-bold flex items-center justify-center rounded-full hidden" style="background-color: #7C3AED !important;">0</span>
</a>
                
                <a href="/wishlist" class="relative text-gray-400 transition-colors hidden sm:block hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="none" viewBox="3 3 18 18" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M6.75 6L7.5 5.25H16.5L17.25 6V19.3162L12 16.2051L6.75 19.3162V6ZM8.25 6.75V16.6838L12 14.4615L15.75 16.6838V6.75H8.25Z"></path></svg>
                </a>
                <div class="h-6 w-px bg-white/10 mx-1 hidden sm:block"></div>
                
                @auth
                <div class="relative cursor-pointer" onclick="toggleSettings()" id="settingsBtn">
                    <div class="flex items-center gap-3 border border-white/5 py-1.5 pl-1.5 pr-4 rounded-full" style="background-color: #12151C !important;">
                        @if(Auth::user()->foto)
                            <img src="{{ asset('assets/profile/' . Auth::user()->foto) }}" class="w-8 h-8 rounded-full object-cover border border-purple-500/50">
                        @else
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold !text-white" style="background: linear-gradient(135deg, #7C3AED 0%, #4C1D95 100%);">{{ strtoupper(substr(Auth::user()->username ?? 'U', 0, 1)) }}</div>
                        @endif
                        <span class="text-sm font-semibold !text-white hidden sm:block">{{ Auth::user()->username }}</span>
                        <svg class="w-4 h-4 text-gray-500 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                    <div id="settingsDropdown" class="absolute right-0 mt-3 w-56 bg-[#12151C] border border-white/10 rounded-xl shadow-2xl opacity-0 invisible transform -translate-y-2 transition-all duration-200 z-50">
                        <div class="px-4 py-3 border-b border-white/5">
                            <p class="text-[10px] text-gray-500 uppercase font-bold">Logged in as</p>
                            <p class="text-white font-bold truncate">{{ Auth::user()->username }}</p>
                            @if(Auth::user()->role === 'admin')
                            <a href="/admin/dashboard" class="text-xs text-purple-400 hover:underline mt-1 flex items-center gap-1.5"><svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><g><path d="M1.836,23.001c-1.042,0.891-1.672,2.188-1.728,3.559c-0.056,1.37,0.467,2.714,1.435,3.687 c0.935,0.939,2.179,1.457,3.504,1.457c1.424,0,2.778-0.613,3.716-1.681l6.626-7.474l7.739,7.739 c0.916,0.916,2.134,1.421,3.429,1.421c1.296,0,2.514-0.505,3.43-1.421s1.421-2.134,1.421-3.43c0-1.295-0.505-2.513-1.421-3.429 l-8.152-8.152l2.042-2.303c0.604,0.172,1.225,0.259,1.848,0.259c1.903,0,3.659-0.817,4.818-2.242c1.601-1.967,1.8-4.746,0.507-7.08 c-0.291-0.524-1.166-0.503-1.443,0.031l-1.473,2.837c-0.354,0.683-1.248,0.967-1.937,0.612l-1.502-0.782 c-0.341-0.176-0.592-0.475-0.707-0.84c-0.116-0.365-0.082-0.754,0.094-1.094l1.66-3.188c0.133-0.256,0.124-0.556-0.025-0.804 c-0.146-0.242-0.401-0.39-0.75-0.392c-1.903,0-3.66,0.816-4.819,2.241c-1.285,1.579-1.679,3.691-1.079,5.712l-5.612,4.806 L5.739,5.334C6.204,4.658,6.346,3.819,6.08,3.012C5.768,2.065,5.002,1.38,4.033,1.177L1.97,0.744 C1.544,0.653,1.1,0.787,0.793,1.095c-0.309,0.309-0.44,0.749-0.351,1.177l0.433,2.063c0.265,1.266,1.396,2.186,2.69,2.186 c0.537,0,1.038-0.166,1.476-0.47l7.653,7.653L1.836,23.001z M3.565,5.538c-0.706,0-1.521-0.46-1.712-1.373L1.421,2.136 C1.401,2.04,1.431,2.01,1.5,1.941C1.55,1.891,1.615,2,1.73,2c0.011,0,0.022,0,0.034,0l2.063,0.295 C4.444,2.424,4.931,2.724,5.13,3.327C5.319,3.9,5.197,4.507,4.811,4.943L4.643,5.116C4.339,5.386,3.966,5.538,3.565,5.538z M29.279,24.137c0.728,0.727,1.128,1.693,1.128,2.722c0,1.029-0.4,1.996-1.128,2.723c-1.452,1.455-3.99,1.455-5.444,0l-7.782-7.782 l5.117-5.772L29.279,24.137z M20.118,8.242c-0.63-1.786-0.329-3.685,0.805-5.078C21.83,2.05,23.18,1.38,24.712,1.3l-1.518,2.914 c-0.299,0.578-0.356,1.237-0.16,1.857s0.623,1.127,1.2,1.426l1.502,0.782c0.347,0.179,0.733,0.273,1.121,0.273 c0.913,0,1.742-0.503,2.163-1.312l1.315-2.533c0.913,1.905,0.703,4.091-0.568,5.653c-1.347,1.654-3.753,2.286-5.891,1.567 c-0.19-0.063-0.399-0.008-0.534,0.142L8.013,29.36c-0.749,0.854-1.83,1.343-2.966,1.343c-1.057,0-2.05-0.413-2.795-1.162 c-0.783-0.787-1.189-1.832-1.145-2.941s0.534-2.117,1.379-2.839L19.972,8.788C20.129,8.653,20.187,8.437,20.118,8.242z"/><path d="M19.877,21.033l6.026,6.026c0.098,0.098,0.226,0.146,0.354,0.146s0.256-0.049,0.354-0.146 c0.195-0.195,0.195-0.512,0-0.707l-6.026-6.026c-0.195-0.195-0.512-0.195-0.707,0S19.682,20.838,19.877,21.033z"/><path d="M5.065,24.769c-1.103,0-2,0.897-2,2s0.897,2,2,2s2-0.897,2-2S6.168,24.769,5.065,24.769z M5.065,27.769 c-0.552,0-1-0.448-1-1s0.448-1,1-1s1,0.448,1,1S5.617,27.769,5.065,27.769z"/></g></svg> Buka Admin Panel</a>
                            @endif
                        </div>
                        <div class="p-2">
                            <a href="/profil" class="flex items-center gap-2.5 px-3 py-2 text-sm text-gray-400 hover:text-white hover:bg-white/5 rounded-lg"><svg class="w-4 h-4 fill-current" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><path d="M80,71.2V74c0,3.3-2.7,6-6,6H26c-3.3,0-6-2.7-6-6v-2.8c0-7.3,8.5-11.7,16.5-15.2c0.3-0.1,0.5-0.2,0.8-0.4 c0.6-0.3,1.3-0.3,1.9,0.1C42.4,57.8,46.1,59,50,59c3.9,0,7.6-1.2,10.8-3.2c0.6-0.4,1.3-0.4,1.9-0.1c0.3,0.1,0.5,0.2,0.8,0.4 C71.5,59.5,80,63.9,80,71.2z"/><ellipse cx="50" cy="36.5" rx="14.9" ry="16.5"/></svg> Profil</a>
                            <a href="/orders" class="flex items-center gap-2.5 px-3 py-2 text-sm text-gray-400 hover:text-white hover:bg-white/5 rounded-lg"><svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="6" width="18" height="13" rx="2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M3 10H20.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M7 15H9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg> Riwayat Pembelian</a>
                            <a href="/logout" class="flex items-center gap-2.5 px-3 py-2 text-sm text-red-400 hover:text-white hover:bg-red-500/20 rounded-lg mt-1 border-t border-white/5 pt-2"><svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M16 16.9998L21 11.9998M21 11.9998L16 6.99982M21 11.9998H9M12 16.9998C12 17.2954 12 17.4432 11.989 17.5712C11.8748 18.9018 10.8949 19.9967 9.58503 20.2571C9.45903 20.2821 9.31202 20.2985 9.01835 20.3311L7.99694 20.4446C6.46248 20.6151 5.69521 20.7003 5.08566 20.5053C4.27293 20.2452 3.60942 19.6513 3.26118 18.8723C3 18.288 3 17.5161 3 15.9721V8.02751C3 6.48358 3 5.71162 3.26118 5.12734C3.60942 4.3483 4.27293 3.75442 5.08566 3.49435C5.69521 3.29929 6.46246 3.38454 7.99694 3.55503L9.01835 3.66852C9.31212 3.70117 9.45901 3.71749 9.58503 3.74254C10.8949 4.00297 11.8748 5.09786 11.989 6.42843C12 6.55645 12 6.70424 12 6.99982" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg> Keluar</a>
                        </div>
                    </div>
                </div>
                @else
                <a href="/login" class="px-6 py-2.5 bg-white text-black text-sm font-bold rounded-full hover:bg-gray-200 transition-colors inline-block">LOGIN</a>
                @endauth
            </div>
        </header>

        <main class="flex-1 overflow-y-auto hide-scrollbar p-6 lg:p-10" style="background-color: #0A0C10 !important;">
            @php
                $avg_rating = $game->reviews->count() > 0 ? round($game->reviews->avg('rating'), 1) : '0';
                $total_reviews = $game->reviews->count();
                $review_k = $total_reviews > 1000 ? round($total_reviews/1000, 1) . 'K' : $total_reviews;
                
                $b5 = $total_reviews > 0 ? round(($game->reviews->where('rating', 5)->count() / $total_reviews) * 100) : 0;
                $b4 = $total_reviews > 0 ? round(($game->reviews->where('rating', 4)->count() / $total_reviews) * 100) : 0;
                $b3 = $total_reviews > 0 ? round(($game->reviews->where('rating', 3)->count() / $total_reviews) * 100) : 0;
                $b2 = $total_reviews > 0 ? round(($game->reviews->where('rating', 2)->count() / $total_reviews) * 100) : 0;
                $b1 = $total_reviews > 0 ? round(($game->reviews->where('rating', 1)->count() / $total_reviews) * 100) : 0;
            @endphp

            <div class="max-w-7xl mx-auto">
                <a href="javascript:history.back()" class="text-gray-500 hover:text-white transition-colors text-sm flex items-center gap-2 mb-6 w-fit">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Kembali
                </a>

                <div class="relative w-full rounded-2xl overflow-hidden mb-8 border border-white/5" style="background-color: #000000 !important; box-shadow: 0 10px 40px rgba(0,0,0,0.8);">
                    <div class="absolute inset-0 z-0 pointer-events-none">
                        <img id="heroBackgroundImage" src="{{ asset('assets/' . $game->image) }}" onerror="this.src='/assets/no-image.jpg'" class="w-full h-full object-cover opacity-30 transform scale-105" style="transition: src 0.3s ease;">
                    </div>
                    <div class="absolute inset-0 z-0 pointer-events-none" style="background: linear-gradient(to right, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.6) 60%, transparent 100%) !important;"></div>
                    <div class="absolute inset-0 z-0 pointer-events-none" style="background: linear-gradient(to top, rgba(0,0,0,1) 0%, transparent 100%) !important;"></div>
                    
                    <div class="relative z-10 p-8 md:p-10 flex flex-col md:flex-row gap-8 lg:gap-12 items-center md:items-stretch">
                        <div class="flex-shrink-0 w-64 md:w-72 rounded-xl overflow-hidden border border-white/10 relative" style="box-shadow: 0 0 30px rgba(0,0,0,0.9);">
                            <img id="mainCoverImage" src="{{ asset('assets/' . $game->image) }}" onerror="this.src='/assets/no-image.jpg'" class="w-full aspect-[3/4] object-cover" style="transition: src 0.3s ease;">
                        </div>
                        
                        <div class="flex-1 flex flex-col justify-center w-full">
                            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black !text-white mb-4" style="font-family: serif; text-shadow: 2px 2px 10px rgba(0,0,0,0.9);">{{ $game->name }}</h1>
                            <div class="flex flex-wrap items-center gap-3 mb-5">
                                @foreach(explode(',', $game->genre) as $tag)
                                    <span class="text-gray-300 text-xs font-medium px-3 py-1.5 rounded-lg border border-white/10" style="background-color: #1A1D24 !important;">{{ trim($tag) }}</span>
                                @endforeach
                                <span class="text-gray-300 text-xs font-medium px-3 py-1.5 rounded-lg border border-white/10" style="background-color: #1A1D24 !important;">{{ $game->platform ?? 'PC' }}</span>
                            </div>

                            <div class="flex items-center gap-4 mb-6">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-yellow-500 text-lg">★</span>
                                    <span class="text-lg font-bold !text-white">{{ $avg_rating }}</span>
                                </div>
                                <div class="w-px h-5 bg-white/20"></div>
                                <p class="text-sm text-gray-400">{{ $review_k }} ulasan</p>
                            </div>

                            <p class="text-gray-300 text-sm md:text-base leading-relaxed mb-8 max-w-3xl" style="text-shadow: 1px 1px 5px rgba(0,0,0,0.9);">
                                {{ $game->synopsis ?: 'Jelajahi dunia tanpa batas dan raih kemenanganmu. Mainkan sekarang juga dan temukan rahasia yang tersembunyi.' }}
                            </p>

                            <div class="flex flex-wrap items-center gap-4 mt-auto">
                                <p class="text-4xl font-black w-full md:w-auto mb-4 md:mb-0" style="color: #FDE047 !important; text-shadow: 0 0 15px rgba(253, 224, 71, 0.2);">
                                    {{ $game->price == 0 ? "Gratis" : "Rp " . number_format($game->price, 0, ',', '.') }}
                                </p>
                                
                                <button onclick="tambahKeranjangCerdas('{{ $game->id }}', true, this)" class="flex-1 md:flex-none text-center text-white px-8 py-4 rounded-xl font-bold transition-all shadow-lg" style="background-color: #7C3AED !important; box-shadow: 0 0 20px rgba(124,58,237,0.4);">
                                    Beli Sekarang
                                </button>

                                <button onclick="tambahKeranjangCerdas('{{ $game->id }}', false, this)" class="flex items-center justify-center w-14 h-14 bg-[#1A1D24] border border-white/20 hover:border-[#7C3AED] hover:text-[#8B5CF6] text-white rounded-xl transition-all group" title="Tambah ke Keranjang">
                                    <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2 3H4.5L6.5 17H17M17 17C15.8954 17 15 17.8954 15 19C15 20.1046 15.8954 21 17 21C18.1046 21 19 20.1046 19 19C19 17.8954 18.1046 17 17 17ZM6.07142 14H18L21 5H4.78571M11 19C11 20.1046 10.1046 21 9 21C7.89543 21 7 20.1046 7 19C7 17.8954 7.89543 17 9 17C10.1046 17 11 17.8954 11 19Z"></path></svg>
                                </button>

                                <button onclick="addToWishlist('{{ $game->id }}')" class="flex items-center justify-center w-14 h-14 bg-[#1A1D24] border border-white/20 hover:border-[#7C3AED] hover:text-[#8B5CF6] text-white rounded-xl transition-all group" title="Tambah ke Wishlist">
                                    <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" stroke="none" viewBox="3 3 18 18" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M6.75 6L7.5 5.25H16.5L17.25 6V19.3162L12 16.2051L6.75 19.3162V6ZM8.25 6.75V16.6838L12 14.4615L15.75 16.6838V6.75H8.25Z"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                @if($game->galleries && $game->galleries->where('type', 'image')->count() > 0)
                <div class="relative mb-10 group">
                    <button onclick="scrollGallery('left')" class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-black/70 hover:bg-[#7C3AED] text-white rounded-full flex items-center justify-center z-10 opacity-80 hover:opacity-100 transition-all duration-300 shadow-[0_0_15px_rgba(0,0,0,0.8)] border border-white/20" style="transform: translateY(-70%);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                    </button>

                    <div id="galleryContainer" class="flex gap-4 overflow-x-auto hide-scrollbar snap-x pb-4 scroll-smooth">
                        @foreach($game->galleries->where('type', 'image') as $img)
                        <div onclick="openLightbox('{{ asset("assets/galleries/" . $img->path) }}')" class="gallery-thumb snap-start flex-shrink-0 relative rounded-xl overflow-hidden cursor-pointer border border-white/10 transition-all hover:scale-105 hover:border-white/30 hover:opacity-100 shadow-md">
                            <img src="{{ asset('assets/galleries/' . $img->path) }}" class="h-36 md:h-48 w-auto object-cover opacity-80 hover:opacity-100 transition-opacity">
                        </div>
                        @endforeach
                    </div>

                    <button onclick="scrollGallery('right')" class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-black/70 hover:bg-[#7C3AED] text-white rounded-full flex items-center justify-center z-10 opacity-80 hover:opacity-100 transition-all duration-300 shadow-[0_0_15px_rgba(0,0,0,0.8)] border border-white/20" style="transform: translateY(-70%);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
                @endif

                <div class="border-b border-white/10 mb-8 flex gap-8 overflow-x-auto hide-scrollbar">
                    <button class="pb-4 font-bold whitespace-nowrap px-2 border-b-2" style="color: #8B5CF6 !important; border-color: #8B5CF6 !important;">Informasi</button>
                    <button class="text-gray-400 hover:text-white pb-4 font-medium whitespace-nowrap px-2 transition-colors">Ulasan ({{ $total_reviews }})</button>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
                    <div class="lg:col-span-2 space-y-8">
                        <div class="border border-white/5 p-8 rounded-2xl" style="background-color: #12151C !important;">
                            <h2 class="text-xl font-bold !text-white mb-6">Tentang Game</h2>
                            <div class="text-gray-300 text-sm leading-relaxed whitespace-pre-line">
                                {{ $game->description ?? 'Tidak ada deskripsi rinci untuk game ini.' }}
                            </div>
                        </div>

                        @php
                            $videoTrailer = $game->galleries ? $game->galleries->where('type', 'video')->first() : null;
                        @endphp
                        @if($videoTrailer)
                            @php
                                preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $videoTrailer->path, $match);
                                $youtubeId = $match[1] ?? '';
                            @endphp
                            @if($youtubeId)
                            <div class="border border-white/5 p-8 rounded-2xl" style="background-color: #12151C !important;">
                                <h2 class="text-xl font-bold !text-white mb-6">Video Trailer</h2>
                                <div class="relative w-full rounded-xl overflow-hidden" style="padding-top: 56.25%;">
                                    <iframe class="absolute top-0 left-0 w-full h-full" src="https://www.youtube.com/embed/{{ $youtubeId }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                </div>
                            </div>
                            @endif
                        @endif

                        <div class="border border-white/5 p-8 rounded-2xl" style="background-color: #12151C !important;">
                            <h2 class="text-xl font-bold !text-white mb-6">Ulasan Pengguna</h2>
                            <div class="flex flex-col md:flex-row gap-8 mb-8 border-b border-white/5 pb-8">
                                <div class="flex flex-col justify-center items-center md:items-start text-center md:text-left min-w-[120px]">
                                    <h3 class="text-6xl font-black !text-white mb-2">{{ $avg_rating }}</h3>
                                    <div class="flex text-lg mb-2">
                                        @for($i=1; $i<=5; $i++)
                                            @if($i <= round($avg_rating)) <span class="text-yellow-500">★</span>
                                            @else <span class="text-gray-600">★</span> @endif
                                        @endfor
                                    </div>
                                    <p class="text-xs text-gray-500">Berdasarkan {{ $review_k }} ulasan</p>
                                </div>
                                <div class="flex-1 space-y-2.5">
                                    <div class="flex items-center gap-3"><span class="text-xs text-gray-400 w-4">5★</span><div class="flex-1 progress-bar-bg"><div class="progress-bar-fill" style="width: {{ $b5 }}%"></div></div><span class="text-xs text-gray-500 w-8 text-right">{{ $b5 }}%</span></div>
                                    <div class="flex items-center gap-3"><span class="text-xs text-gray-400 w-4">4★</span><div class="flex-1 progress-bar-bg"><div class="progress-bar-fill" style="width: {{ $b4 }}%"></div></div><span class="text-xs text-gray-500 w-8 text-right">{{ $b4 }}%</span></div>
                                    <div class="flex items-center gap-3"><span class="text-xs text-gray-400 w-4">3★</span><div class="flex-1 progress-bar-bg"><div class="progress-bar-fill" style="width: {{ $b3 }}%"></div></div><span class="text-xs text-gray-500 w-8 text-right">{{ $b3 }}%</span></div>
                                    <div class="flex items-center gap-3"><span class="text-xs text-gray-400 w-4">2★</span><div class="flex-1 progress-bar-bg"><div class="progress-bar-fill" style="width: {{ $b2 }}%"></div></div><span class="text-xs text-gray-500 w-8 text-right">{{ $b2 }}%</span></div>
                                    <div class="flex items-center gap-3"><span class="text-xs text-gray-400 w-4">1★</span><div class="flex-1 progress-bar-bg"><div class="progress-bar-fill" style="width: {{ $b1 }}%"></div></div><span class="text-xs text-gray-500 w-8 text-right">{{ $b1 }}%</span></div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                @if($game->reviews->count() > 0)
                                    @foreach($game->reviews as $rev)
                                    <div class="p-5 rounded-xl border border-white/5" style="background-color: #1A1D24 !important;">
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold text-white" style="background-color: #4C1D95 !important;">{{ strtoupper(substr($rev->user->username ?? 'U', 0, 1)) }}</div>
                                                <div>
                                                    <p class="text-sm font-bold !text-white">{{ $rev->user->username ?? 'Anonim' }}</p>
                                                    <p class="text-[10px] text-gray-500">{{ $rev->created_at ? $rev->created_at->format('d M Y') : 'Baru saja' }}</p>
                                                </div>
                                            </div>
                                            <div class="text-sm flex">
                                                @for($i=0; $i<$rev->rating; $i++) <span class="text-yellow-500">★</span> @endfor
                                                @for($i=$rev->rating; $i<5; $i++) <span class="text-gray-600">★</span> @endfor
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-300 leading-relaxed mb-4">{{ $rev->komentar }}</p>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="p-6 rounded-xl border border-white/5 text-center" style="background-color: #1A1D24 !important;">
                                        <span class="text-4xl mb-3 opacity-30 block">💬</span>
                                        <p class="text-gray-400 text-sm font-medium mb-1">Belum ada ulasan untuk game ini.</p>
                                        <p class="text-gray-500 text-xs">Jadilah yang pertama memberikan rating dan ulasan setelah membelinya!</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <div class="border border-white/5 p-6 rounded-2xl text-sm" style="background-color: #12151C !important;">
                            <div class="space-y-4">
                                <div class="grid grid-cols-3 gap-2 border-b border-white/5 pb-3">
                                    <span class="text-gray-500 col-span-1">Developer</span>
                                    <span class="!text-white font-medium col-span-2 text-right">GameVault Studio</span>
                                </div>
                                <div class="grid grid-cols-3 gap-2 border-b border-white/5 pb-3">
                                    <span class="text-gray-500 col-span-1">Publisher</span>
                                    <span class="!text-white font-medium col-span-2 text-right">GameVault Inc.</span>
                                </div>
                                <div class="grid grid-cols-3 gap-2 border-b border-white/5 pb-3">
                                    <span class="text-gray-500 col-span-1">Rilis</span>
                                    <span class="!text-white font-medium col-span-2 text-right">{{ $game->created_at ? $game->created_at->format('d F Y') : 'Segera' }}</span>
                                </div>
                                <div class="grid grid-cols-3 gap-2 border-b border-white/5 pb-3">
                                    <span class="text-gray-500 col-span-1">Genre</span>
                                    <span class="!text-white font-medium col-span-2 text-right">{{ $game->genre }}</span>
                                </div>
                                <div class="grid grid-cols-3 gap-2 border-b border-white/5 pb-3">
                                    <span class="text-gray-500 col-span-1">Platform</span>
                                    <span class="!text-white font-medium col-span-2 text-right">{{ $game->platform }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="border border-white/5 p-6 rounded-2xl text-sm border-t-2" style="background-color: #12151C !important; border-top-color: #7C3AED !important;">
                            <h3 class="font-bold !text-white mb-5 text-base">Persyaratan Sistem</h3>
                            <div class="mb-6">
                                <p class="font-bold mb-3 text-xs uppercase tracking-widest" style="color: #8B5CF6 !important;">Minimum</p>
                                <div class="text-gray-300 text-xs leading-relaxed space-y-2 whitespace-pre-line border-l-2 border-white/10 pl-3">
                                    {{ $game->sys_req_min ?? "OS: Windows 10 64-bit\nProcessor: Intel Core i5\nMemory: 8 GB RAM\nGraphics: GTX 1060" }}
                                </div>
                            </div>
                            <div>
                                <p class="font-bold mb-3 text-xs uppercase tracking-widest" style="color: #8B5CF6 !important;">Recommended</p>
                                <div class="text-gray-300 text-xs leading-relaxed space-y-2 whitespace-pre-line border-l-2 border-white/10 pl-3">
                                    {{ $game->sys_req_rec ?? "OS: Windows 11 64-bit\nProcessor: Intel Core i7\nMemory: 16 GB RAM\nGraphics: RTX 3060" }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <footer class="pt-8 border-t border-white/5 text-gray-500 text-sm pb-8 flex flex-col md:flex-row justify-between items-center gap-4">
                    <p>&copy; 2026 GameVault. Semua hak dilindungi.</p>
                </footer>
            </div>
        </main>
    </div>
    
    {{-- FIX: GANTI closeCart JADI tutupKeranjangBaru() --}}
    <div id="cartOverlay" onclick="tutupKeranjangBaru()" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-[190] hidden opacity-0 transition-opacity duration-300"></div>

    {{-- MODAL LOGIN --}}
    <div id="loginModal" class="hidden fixed inset-0 z-[250] flex items-center justify-center bg-black/90 backdrop-blur-md transition-opacity duration-300">
        <div class="bg-[#12151C] p-8 rounded-2xl border border-white/10 shadow-[0_0_50px_rgba(124,58,237,0.1)] w-full max-w-md relative">
            <button onclick="document.getElementById('loginModal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-white transition-colors">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
            <h2 class="text-2xl font-black text-white text-center mb-2 tracking-wide uppercase">AKSES DITOLAK</h2>
            <p class="text-gray-400 text-center text-sm mb-6">Kamu harus login terlebih dahulu.</p>
            <a href="{{ url('/login') }}" class="block w-full text-center text-white font-bold py-3 rounded-xl transition-all hover:brightness-110 shadow-[0_0_20px_rgba(124,58,237,0.3)]" style="background-color: #7C3AED !important;">LOGIN SEKARANG</a>
        </div>
    </div>

    {{-- MODAL LIGHTBOX GALLERY --}}
    <div id="lightboxModal" class="hidden fixed inset-0 z-[300] flex items-center justify-center bg-black/95 backdrop-blur-sm transition-opacity duration-300" onclick="closeLightbox()">
        <button class="absolute top-6 right-6 text-white/50 hover:text-white bg-white/10 hover:bg-red-500 rounded-full p-2 transition-colors z-50">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        <img id="lightboxImage" src="" class="max-w-[95vw] max-h-[90vh] object-contain rounded-lg shadow-[0_0_50px_rgba(0,0,0,0.8)]" onclick="event.stopPropagation()">
    </div>

    {{-- CUSTOM TOAST NOTIFICATION --}}
    <div id="customToast" class="fixed top-6 right-6 z-[300] transform transition-all duration-300 translate-x-[120%] opacity-0 flex items-center gap-4 bg-[#12151C] border border-[#7C3AED]/30 text-white px-5 py-4 rounded-xl shadow-[0_0_30px_rgba(124,58,237,0.2)]">
        <div class="w-10 h-10 bg-green-500/20 text-green-400 rounded-full flex items-center justify-center flex-shrink-0 border border-green-500/30">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <div>
            <h4 class="text-sm font-black text-white tracking-widest uppercase mb-0.5">Berhasil</h4>
            <p class="text-xs text-gray-400" id="toastMessage">Item ditambahkan ke keranjang.</p>
        </div>
        <button onclick="hideToast()" class="ml-2 text-gray-500 hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <script>
        function toggleSettings() {
            const dropdown = document.getElementById('settingsDropdown');
            if (dropdown && dropdown.classList.contains('opacity-0')) {
                dropdown.classList.remove('opacity-0', 'invisible', '-translate-y-2');
                dropdown.classList.add('opacity-100', 'visible', 'translate-y-0');
            } else if (dropdown) {
                dropdown.classList.remove('opacity-100', 'visible', 'translate-y-0');
                dropdown.classList.add('opacity-0', 'invisible', '-translate-y-2');
            }
        }
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('settingsDropdown');
            const settingsBtn = document.getElementById('settingsBtn');
            if (dropdown && settingsBtn && !settingsBtn.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.remove('opacity-100', 'visible', 'translate-y-0');
                dropdown.classList.add('opacity-0', 'invisible', '-translate-y-2');
            }
        });

        function openLightbox(src) {
            document.getElementById('lightboxImage').src = src;
            document.getElementById('lightboxModal').classList.remove('hidden');
        }

        function closeLightbox() {
            document.getElementById('lightboxModal').classList.add('hidden');
            document.getElementById('lightboxImage').src = '';
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                closeLightbox();
            }
        });

        function scrollGallery(direction) {
            const container = document.getElementById('galleryContainer');
            if (container) {
                const scrollAmount = 350; // Jarak scroll
                if (direction === 'left') {
                    container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
                } else {
                    container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                }
            }
        }

        function addToWishlist(gameId) {
            let isLoggedIn = @json(Auth::check());
            if (!isLoggedIn) {
                document.getElementById('loginModal').classList.remove('hidden');
                return;
            }
            let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
            if (!wishlist.includes(gameId)) {
                wishlist.push(gameId);
                localStorage.setItem('wishlist', JSON.stringify(wishlist));
                
                // MENGGUNAKAN TOAST NOTIFIKASI KEREN SEBAGAI PENGGANTI ALERT
                showToast('Berhasil ditambahkan ke Wishlist! ❤️');
            } else {
                // MENGGUNAKAN TOAST NOTIFIKASI KEREN SEBAGAI PENGGANTI ALERT
                showToast('Game sudah ada di Wishlist kamu.');
            }
        }

        // --- FUNGSI MENGATUR TOAST NOTIFIKASI ---
        let toastTimeout;
        function showToast(message) {
            const toast = document.getElementById('customToast');
            document.getElementById('toastMessage').innerText = message;
            toast.classList.remove('translate-x-[120%]', 'opacity-0');
            toast.classList.add('translate-x-0', 'opacity-100');
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => { hideToast(); }, 3500);
        }

        function hideToast() {
            const toast = document.getElementById('customToast');
            toast.classList.remove('translate-x-0', 'opacity-100');
            toast.classList.add('translate-x-[120%]', 'opacity-0');
        }

        // --- FUNGSI TAMBAH KERANJANG (DENGAN SPINNER) ---
        window.tambahKeranjangCerdas = function(gameId, isBuyNow, btnElement) {
            let isLoggedIn = @json(Auth::check());
            if (!isLoggedIn) {
                document.getElementById('loginModal').classList.remove('hidden');
                return;
            }

            const originalContent = btnElement.innerHTML;
            
            // Ubah tombol jadi Spinner Loading Bawaan Tailwind
            btnElement.innerHTML = `<svg class="animate-spin h-5 w-5 text-white mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;
            btnElement.disabled = true;

            fetch('/cart_process', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' },
                body: JSON.stringify({ game_id: gameId })
            })
            .then(res => res.json())
            .then(() => {
                if (isBuyNow) {
                    window.location.href = '/cart'; 
                } else {
                    btnElement.innerHTML = originalContent; // Kembalikan teks asli
                    btnElement.disabled = false;
                    showToast('Game berhasil masuk ke keranjangmu!'); // PANGGIL TOAST
                    if (typeof updateGlobalCartBadge === 'function') updateGlobalCartBadge(); 
                }
            })
            .catch(() => {
                if (isBuyNow) window.location.href = '/cart'; 
                else { 
                    btnElement.innerHTML = originalContent; 
                    btnElement.disabled = false;
                    showToast('Game berhasil masuk ke keranjangmu!'); 
                }
            });
        };
    </script>
<script>
        // FUNGSI MEMUNCULKAN ANGKA COUNT KERANJANG OTOMATIS
        function updateGlobalCartBadge() {
            let isLoggedIn = @json(Auth::check());
            if(!isLoggedIn) return;
            
            fetch('/cart/get', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                let items = Array.isArray(data) ? data : (data.data || data.cart || []);
                let badge = document.getElementById('globalCartBadge');
                if(badge) {
                    badge.innerText = items.length;
                    if(items.length > 0) badge.classList.remove('hidden');
                }
            }).catch(e => console.log(e));
        }
        document.addEventListener('DOMContentLoaded', updateGlobalCartBadge);
    </script>
    <script>
        // MESIN LIVE SEARCH / AUTOCOMPLETE ALA STEAM
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchResults = document.getElementById('searchResults');
            let timeout = null;

            if (searchInput && searchResults) {
                searchInput.addEventListener('input', function() {
                    // Bersihkan timer (Debounce) agar server tidak ngelag saat ngetik cepat
                    clearTimeout(timeout);
                    const query = this.value.trim();

                    // Sembunyikan kalau ketikan kurang dari 2 huruf
                    if (query.length < 2) {
                        searchResults.classList.add('hidden');
                        searchResults.classList.remove('flex');
                        return;
                    }

                    // Tunda pencarian 300ms setelah berhenti mengetik
                    timeout = setTimeout(() => {
                        // Menampilkan tulisan loading sementara
                        searchResults.innerHTML = '<div class="p-4 text-center text-sm text-gray-500 animate-pulse">Mencari game...</div>';
                        searchResults.classList.remove('hidden');
                        searchResults.classList.add('flex');

                        // Panggil rute Laravel
                        fetch(`/search/autocomplete?query=${encodeURIComponent(query)}`)
                            .then(response => response.json())
                            .then(data => {
                                searchResults.innerHTML = ''; // Kosongkan loading
                                
                                if (data.length > 0) {
                                    // Looping data game dari database
                                    data.forEach(game => {
                                        // Cek Harga
                                        const priceText = game.price == 0 ? 'Gratis' : 'Rp ' + new Intl.NumberFormat('id-ID').format(game.price);
                                        
                                        // Desain HTML Item ala Steam
                                        const item = document.createElement('a');
                                        item.href = `/game/${game.id}`;
                                        item.className = 'flex items-center gap-3 p-3 hover:bg-[#2A2E37] border-b border-white/5 transition-colors cursor-pointer';
                                        
                                        item.innerHTML = `
                                            <img src="/assets/${game.image}" onerror="this.src='/assets/no-image.jpg'" class="w-[80px] h-[45px] object-cover rounded border border-white/10 shadow-sm flex-shrink-0">
                                            <div class="flex-1 min-w-0 flex flex-col justify-center">
                                                <h4 class="text-white text-sm font-bold truncate mb-0.5">${game.name}</h4>
                                                <p class="text-[#a78bfa] text-xs font-bold">${priceText}</p>
                                            </div>
                                        `;
                                        searchResults.appendChild(item);
                                    });
                                } else {
                                    // Jika game tidak ditemukan
                                    searchResults.innerHTML = '<div class="p-4 text-center text-sm text-gray-500">Game tidak ditemukan</div>';
                                }
                            })
                            .catch(error => {
                                console.error('Error fetching search results:', error);
                                searchResults.innerHTML = '<div class="p-4 text-center text-sm text-red-500">Gagal mengambil data.</div>';
                            });
                    }, 300); 
                });

                // Trik: Sembunyikan hasil kalau user klik di luar kotak pencarian
                document.addEventListener('click', function(event) {
                    if (!searchInput.contains(event.target) && !searchResults.contains(event.target)) {
                        searchResults.classList.add('hidden');
                        searchResults.classList.remove('flex');
                    }
                });
                
                // Tambahkan event listener untuk Enter
                searchInput.addEventListener('keydown', function(event) {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        const query = this.value.trim();
                        if (query.length > 0) {
                            window.location.href = `/search?q=${encodeURIComponent(query)}`;
                        }
                    }
                });
                
                // Munculkan lagi kalau diklik inputannya dan isinya ada
                searchInput.addEventListener('click', function() {
                    if (this.value.trim().length >= 2 && searchResults.innerHTML !== '') {
                        searchResults.classList.remove('hidden');
                        searchResults.classList.add('flex');
                    }
                });
            }
        });
    </script>
</body>
</html>