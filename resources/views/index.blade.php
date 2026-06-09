<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ url('/') }}">
    <meta name="asset-url" content="{{ asset('assets') }}">
    <title>GameVault - Premium Storefront</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ time() }}">
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="Mid-client-VaITMgxuHPGC2OLy"></script>
    <style>
        body,
        html,
        main,
        section,
        div {
            background-image: none !important;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #0A0C10 !important;
            color: #FFFFFF;
            position: relative;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .card-bg {
            background-color: #12151C;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }

        .hover-card:hover {
            border-color: rgba(124, 58, 237, 0.5);
            box-shadow: 0 0 20px rgba(124, 58, 237, 0.15);
            transform: translateY(-2px);
        }

        .text-purple {
            color: #8B5CF6;
        }

        .bg-purple-primary {
            background-color: #7C3AED;
        }

        .bg-purple-primary:hover {
            background-color: #6D28D9;
        }

        /* Gaming Particle Background */
        #particles-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            opacity: 0.4;
        }

        /* Glow Animation */
        @keyframes glow-pulse {
            0%, 100% { 
                box-shadow: 0 0 15px rgba(124, 58, 237, 0.3);
            }
            50% { 
                box-shadow: 0 0 25px rgba(124, 58, 237, 0.5);
            }
        }

        .glow-effect {
            animation: glow-pulse 3s ease-in-out infinite;
        }

        /* Shimmer Effect untuk badge */
        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }

        .shimmer {
            background: linear-gradient(90deg, 
                transparent 0%, 
                rgba(255,255,255,0.1) 50%, 
                transparent 100%);
            background-size: 200% 100%;
            animation: shimmer 3s infinite;
        }

        /* Floating animation untuk icon */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .float-anim {
            animation: float 3s ease-in-out infinite;
        }

        /* Smooth fade in untuk elemen */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        /* Scale pada hover untuk card game */
        .game-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .game-card:hover {
            transform: translateY(-8px) scale(1.02);
        }

        /* Gradient text animation */
        @keyframes gradient-shift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .gradient-text-animated {
            background: linear-gradient(90deg, #FDE047, #F59E0B, #FDE047);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradient-shift 4s ease infinite;
        }
    </style>
</head>

<body class="flex h-screen overflow-hidden antialiased selection:bg-purple-500 selection:text-white">

    {{-- Particle Canvas Background --}}
    <canvas id="particles-canvas"></canvas>

    <div class="flex-1 flex flex-col h-full overflow-hidden relative" style="z-index: 1;">

        <header class="h-20 bg-[#0A0C10]/95 backdrop-blur-md border-b border-white/5 flex items-center px-6 lg:px-8 z-30 flex-shrink-0 relative">
            <div class="flex-1 flex justify-start">
                <div class="w-full max-w-md relative hidden md:block z-50" id="searchContainer">
                    {{-- Search Bar dengan Icon & Styling Lebih Bagus --}}
                    <div class="relative group">
                        <input type="text" 
                               id="searchInput" 
                               autocomplete="off" 
                               placeholder="Cari game favorit kamu..." 
                               class="w-full bg-[#12151C] border border-white/10 text-sm text-white px-4 py-2.5 rounded-lg focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/30 transition-all placeholder-gray-500 pl-10 pr-16 group-hover:border-white/20 cursor-text">
                        
                        {{-- Icon Search --}}
                        <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 group-focus-within:text-purple-400 transition-colors pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        
                        {{-- Shortcut Hint --}}
                        <div class="absolute right-2.5 top-1/2 -translate-y-1/2 hidden lg:flex items-center gap-0.5 text-[9px] text-gray-500 bg-white/5 px-1.5 py-0.5 rounded border border-white/10 pointer-events-none">
                            <span>Ctrl</span>
                            <span>+</span>
                            <span>K</span>
                        </div>
                    </div>

                    {{-- Kotak Dropdown Live Search (Lebih Rapi) --}}
                    <div id="searchResults" class="absolute top-full left-0 right-0 mt-2 bg-[#1A1D24] border border-white/10 rounded-xl shadow-[0_15px_60px_rgba(0,0,0,0.9)] overflow-hidden z-[100] hidden flex-col max-h-[350px] overflow-y-auto backdrop-blur-xl">
                    </div>
                </div>
            </div>
            <nav class="flex-1 hidden lg:flex justify-center items-center gap-8 xl:gap-10 text-sm font-medium">
                <a href="#" id="nav-beranda" class="text-purple-400 border-b-2 border-purple-500 pb-7 pt-7 transition-all">Beranda</a>
                <a href="/kategori" class="text-gray-400 hover:text-white border-b-2 border-transparent pb-7 pt-7 transition-all">Kategori</a>
                <a href="/bantuan" class="text-gray-400 hover:text-white border-b-2 border-transparent pb-7 pt-7 transition-all relative">Bantuan</a>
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
                    <svg class="w-6 h-6" fill="none" stroke="none" viewBox="3 3 18 18" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M6.75 6L7.5 5.25H16.5L17.25 6V19.3162L12 16.2051L6.75 19.3162V6ZM8.25 6.75V16.6838L12 14.4615L15.75 16.6838V6.75H8.25Z"></path>
                    </svg>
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
                        <svg class="w-4 h-4 text-gray-500 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                    <div id="settingsDropdown" class="absolute right-0 mt-3 w-56 bg-[#12151C] border border-white/10 rounded-xl shadow-2xl opacity-0 invisible transform -translate-y-2 transition-all duration-200 z-50">
                        <div class="px-4 py-3 border-b border-white/5">
                            <p class="text-[10px] text-gray-500 uppercase font-bold">Logged in as</p>
                            <p class="text-white font-bold truncate">{{ Auth::user()->username }}</p>
                            @if(Auth::user()->role === 'admin')
                            <a href="/admin/dashboard" class="text-xs text-purple-400 hover:underline mt-1 flex items-center gap-1.5"><svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                                    <g>
                                        <path d="M1.836,23.001c-1.042,0.891-1.672,2.188-1.728,3.559c-0.056,1.37,0.467,2.714,1.435,3.687 c0.935,0.939,2.179,1.457,3.504,1.457c1.424,0,2.778-0.613,3.716-1.681l6.626-7.474l7.739,7.739 c0.916,0.916,2.134,1.421,3.429,1.421c1.296,0,2.514-0.505,3.43-1.421s1.421-2.134,1.421-3.43c0-1.295-0.505-2.513-1.421-3.429 l-8.152-8.152l2.042-2.303c0.604,0.172,1.225,0.259,1.848,0.259c1.903,0,3.659-0.817,4.818-2.242c1.601-1.967,1.8-4.746,0.507-7.08 c-0.291-0.524-1.166-0.503-1.443,0.031l-1.473,2.837c-0.354,0.683-1.248,0.967-1.937,0.612l-1.502-0.782 c-0.341-0.176-0.592-0.475-0.707-0.84c-0.116-0.365-0.082-0.754,0.094-1.094l1.66-3.188c0.133-0.256,0.124-0.556-0.025-0.804 c-0.146-0.242-0.401-0.39-0.75-0.392c-1.903,0-3.66,0.816-4.819,2.241c-1.285,1.579-1.679,3.691-1.079,5.712l-5.612,4.806 L5.739,5.334C6.204,4.658,6.346,3.819,6.08,3.012C5.768,2.065,5.002,1.38,4.033,1.177L1.97,0.744 C1.544,0.653,1.1,0.787,0.793,1.095c-0.309,0.309-0.44,0.749-0.351,1.177l0.433,2.063c0.265,1.266,1.396,2.186,2.69,2.186 c0.537,0,1.038-0.166,1.476-0.47l7.653,7.653L1.836,23.001z M3.565,5.538c-0.706,0-1.521-0.46-1.712-1.373L1.421,2.136 C1.401,2.04,1.431,2.01,1.5,1.941C1.55,1.891,1.615,2,1.73,2c0.011,0,0.022,0,0.034,0l2.063,0.295 C4.444,2.424,4.931,2.724,5.13,3.327C5.319,3.9,5.197,4.507,4.811,4.943L4.643,5.116C4.339,5.386,3.966,5.538,3.565,5.538z M29.279,24.137c0.728,0.727,1.128,1.693,1.128,2.722c0,1.029-0.4,1.996-1.128,2.723c-1.452,1.455-3.99,1.455-5.444,0l-7.782-7.782 l5.117-5.772L29.279,24.137z M20.118,8.242c-0.63-1.786-0.329-3.685,0.805-5.078C21.83,2.05,23.18,1.38,24.712,1.3l-1.518,2.914 c-0.299,0.578-0.356,1.237-0.16,1.857s0.623,1.127,1.2,1.426l1.502,0.782c0.347,0.179,0.733,0.273,1.121,0.273 c0.913,0,1.742-0.503,2.163-1.312l1.315-2.533c0.913,1.905,0.703,4.091-0.568,5.653c-1.347,1.654-3.753,2.286-5.891,1.567 c-0.19-0.063-0.399-0.008-0.534,0.142L8.013,29.36c-0.749,0.854-1.83,1.343-2.966,1.343c-1.057,0-2.05-0.413-2.795-1.162 c-0.783-0.787-1.189-1.832-1.145-2.941s0.534-2.117,1.379-2.839L19.972,8.788C20.129,8.653,20.187,8.437,20.118,8.242z" />
                                        <path d="M19.877,21.033l6.026,6.026c0.098,0.098,0.226,0.146,0.354,0.146s0.256-0.049,0.354-0.146 c0.195-0.195,0.195-0.512,0-0.707l-6.026-6.026c-0.195-0.195-0.512-0.195-0.707,0S19.682,20.838,19.877,21.033z" />
                                        <path d="M5.065,24.769c-1.103,0-2,0.897-2,2s0.897,2,2,2s2-0.897,2-2S6.168,24.769,5.065,24.769z M5.065,27.769 c-0.552,0-1-0.448-1-1s0.448-1,1-1s1,0.448,1,1S5.617,27.769,5.065,27.769z" />
                                    </g>
                                </svg> Buka Admin Panel</a>
                            @endif
                        </div>
                        <div class="p-2">
                            <a href="/profil" class="flex items-center gap-2.5 px-3 py-2 text-sm text-gray-400 hover:text-white hover:bg-white/5 rounded-lg"><svg class="w-4 h-4 fill-current" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M80,71.2V74c0,3.3-2.7,6-6,6H26c-3.3,0-6-2.7-6-6v-2.8c0-7.3,8.5-11.7,16.5-15.2c0.3-0.1,0.5-0.2,0.8-0.4 c0.6-0.3,1.3-0.3,1.9,0.1C42.4,57.8,46.1,59,50,59c3.9,0,7.6-1.2,10.8-3.2c0.6-0.4,1.3-0.4,1.9-0.1c0.3,0.1,0.5,0.2,0.8,0.4 C71.5,59.5,80,63.9,80,71.2z" />
                                    <ellipse cx="50" cy="36.5" rx="14.9" ry="16.5" />
                                </svg> Profil</a>
                            <a href="/orders" class="flex items-center gap-2.5 px-3 py-2 text-sm text-gray-400 hover:text-white hover:bg-white/5 rounded-lg"><svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="3" y="6" width="18" height="13" rx="2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M3 10H20.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M7 15H9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg> Riwayat Pembelian</a>
                            <a href="/logout" class="flex items-center gap-2.5 px-3 py-2 text-sm text-red-400 hover:text-white hover:bg-red-500/20 rounded-lg mt-1 border-t border-white/5 pt-2"><svg class="w-4 h-4 stroke-current" fill="none" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16 16.9998L21 11.9998M21 11.9998L16 6.99982M21 11.9998H9M12 16.9998C12 17.2954 12 17.4432 11.989 17.5712C11.8748 18.9018 10.8949 19.9967 9.58503 20.2571C9.45903 20.2821 9.31202 20.2985 9.01835 20.3311L7.99694 20.4446C6.46248 20.6151 5.69521 20.7003 5.08566 20.5053C4.27293 20.2452 3.60942 19.6513 3.26118 18.8723C3 18.288 3 17.5161 3 15.9721V8.02751C3 6.48358 3 5.71162 3.26118 5.12734C3.60942 4.3483 4.27293 3.75442 5.08566 3.49435C5.69521 3.29929 6.46246 3.38454 7.99694 3.55503L9.01835 3.66852C9.31212 3.70117 9.45901 3.71749 9.58503 3.74254C10.8949 4.00297 11.8748 5.09786 11.989 6.42843C12 6.55645 12 6.70424 12 6.99982" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg> Keluar</a>
                        </div>
                    </div>
                </div>
                @else
                <a href="/login" class="px-6 py-2.5 bg-white text-black text-sm font-bold rounded-full hover:bg-gray-200 transition-colors inline-block">LOGIN</a>
                @endauth
            </div>
        </header>

        <div class="flex-1 overflow-y-auto hide-scrollbar flex">
            <aside class="w-[320px] p-6 lg:p-8 flex-shrink-0 border-r border-white/5 hidden xl:flex flex-col gap-8 bg-[#0A0C10]">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-bold text-white">Paling Populer</h2>
                        <a href="#" class="text-xs text-purple-400 hover:text-purple-300">Lihat semua</a>
                    </div>
                    <div class="space-y-4">
                        @php $rank = 1; @endphp
                        @foreach($rekomendasi_games->take(5) as $rg)
                        @php $avg_rating = $rg->reviews->count() > 0 ? round($rg->reviews->avg('rating'), 1) : '0'; @endphp
                        <div class="flex items-center gap-3 group cursor-pointer" onclick="window.location.href='/game/{{ $rg->id }}'">
                            <span class="text-xs font-bold text-gray-500 w-3">{{ $rank++ }}</span>
                            <img src="{{ asset('assets/' . $rg->image) }}" class="w-14 h-14 rounded-lg object-cover border border-white/5 group-hover:border-purple-500/50 transition-colors">
                            <div class="flex-1">
                                <h4 class="text-sm font-bold text-white leading-tight line-clamp-1 group-hover:text-purple-400 transition-colors">{{ $rg->name }}</h4>
                                <p class="text-[10px] text-gray-500 mb-1 line-clamp-1">{{ $rg->genre }}</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1"><span class="text-yellow-500 text-[10px]">★</span><span class="text-[11px] font-bold text-white">{{ $avg_rating }}</span></div>
                                    <span class="text-xs font-bold text-white">{{ $rg->price == 0 ? "Gratis" : "Rp " . number_format($rg->price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </aside>

            {{-- KONTEN UTAMA --}}
            <main class="flex-1 pt-6 pb-6 pl-6 pr-14 lg:pt-8 lg:pb-8 lg:pl-8 lg:pr-20 flex flex-col gap-10">

                {{-- ═══════════════════════════════════════════ --}}
                {{-- SECTION 0: ANNOUNCEMENT BAR --}}
                {{-- ═══════════════════════════════════════════ --}}
                <div class="bg-gradient-to-r from-purple-900/40 via-purple-800/30 to-purple-900/40 border border-purple-500/20 rounded-xl px-5 py-3 flex items-center justify-between gap-4 -mt-2">
                    <div class="flex items-center gap-3">
                        <span class="animate-pulse w-2 h-2 bg-green-400 rounded-full"></span>
                        <p class="text-sm text-gray-300 font-medium">🎮 <span class="text-white font-bold">Weekend Sale</span> — Temukan game favorit kamu sekarang!</p>
                    </div>
                    <div class="hidden sm:flex items-center gap-4 text-xs text-gray-400">
                        <span>✅ Pembayaran Aman</span>
                        <span>⚡ Aktivasi Instan</span>
                        <span>📧 Invoice ke Email</span>
                    </div>
                </div>

                {{-- ═══════════════════════════════════════════ --}}
                {{-- SECTION 1: HERO CAROUSEL AUTO-PLAY (STEAM/EPIC STYLE) --}}
                {{-- ═══════════════════════════════════════════ --}}
                @if($carousel_games && $carousel_games->count() > 0)
                <section class="relative w-full h-[450px] md:h-[550px] rounded-2xl overflow-hidden shadow-2xl">
                    {{-- Carousel Container --}}
                    <div id="heroCarousel" class="relative w-full h-full">
                        @foreach($carousel_games as $index => $game)
                        @php $rating = $game->reviews->count() > 0 ? round($game->reviews->avg('rating'),1) : 0; @endphp
                        <div class="carousel-slide absolute inset-0 transition-opacity duration-700 {{ $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}" data-slide="{{ $index }}">
                            {{-- Background Image with Parallax --}}
                            <div class="absolute inset-0 overflow-hidden">
                                <img src="{{ asset('assets/' . $game->image) }}" 
                                     onerror="this.src='/assets/no-image.jpg'" 
                                     class="w-full h-full object-cover object-center transform scale-110 transition-transform duration-[3000ms]"
                                     data-parallax>
                            </div>
                            
                            {{-- Gradients --}}
                            <div class="absolute inset-0 bg-gradient-to-r from-[#0A0C10]/95 via-[#0A0C10]/70 to-transparent"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0A0C10] via-transparent to-transparent"></div>

                            {{-- Content --}}
                            <div class="absolute inset-0 p-8 md:p-12 flex flex-col justify-center w-full md:w-2/3 z-20">
                                {{-- Badges --}}
                                <div class="flex gap-2 mb-4">
                                    @if($index === 0)
                                    <span class="bg-purple-600 text-white text-[10px] font-bold px-3 py-1.5 rounded-lg uppercase tracking-widest shadow-lg shadow-purple-500/40 backdrop-blur-sm">
                                        🔥 Featured
                                    </span>
                                    @endif
                                    @if($rating >= 4.5)
                                    <span class="bg-yellow-500 text-black text-[10px] font-bold px-3 py-1.5 rounded-lg uppercase tracking-widest shadow-lg">
                                        ⭐ Highly Rated
                                    </span>
                                    @endif
                                    @if($game->price == 0)
                                    <span class="bg-green-500 text-white text-[10px] font-bold px-3 py-1.5 rounded-lg uppercase tracking-widest shadow-lg">
                                        🎁 Free
                                    </span>
                                    @endif
                                </div>

                                {{-- Meta Info --}}
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="text-xs text-gray-300 bg-black/50 px-3 py-1 rounded-full border border-white/10 backdrop-blur-sm">
                                        {{ $game->platform }}
                                    </span>
                                    <span class="text-xs text-purple-300 bg-purple-500/20 px-3 py-1 rounded-full border border-purple-500/30 backdrop-blur-sm">
                                        {{ $game->genre }}
                                    </span>
                                </div>

                                {{-- Title --}}
                                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white uppercase leading-tight mb-4 drop-shadow-2xl animate-fade-in-up" 
                                    style="text-shadow: 0 0 30px rgba(0,0,0,0.8);">
                                    {{ $game->name }}
                                </h1>

                                {{-- Rating --}}
                                @if($rating > 0)
                                <div class="flex items-center gap-2 mb-4">
                                    @for($i=1;$i<=5;$i++)
                                    <span class="{{ $i <= $rating ? 'text-yellow-400' : 'text-gray-600' }} text-lg drop-shadow-lg">★</span>
                                    @endfor
                                    <span class="text-white font-bold text-sm ml-1">{{ $rating }}</span>
                                    <span class="text-gray-400 text-xs">({{ $game->reviews->count() }} reviews)</span>
                                </div>
                                @endif

                                {{-- Description --}}
                                <p class="text-gray-200 mb-6 max-w-xl text-sm md:text-base leading-relaxed line-clamp-2 drop-shadow-lg">
                                    {{ $game->synopsis ?: 'Discover endless adventures and claim your victory in this epic gaming experience.' }}
                                </p>

                                {{-- Price --}}
                                <div class="mb-6">
                                    @if($game->price == 0)
                                    <span class="text-3xl font-black text-green-400 drop-shadow-lg">FREE</span>
                                    @else
                                    <span class="text-3xl font-black text-white drop-shadow-lg">Rp {{ number_format($game->price, 0, ',', '.') }}</span>
                                    @endif
                                </div>

                                {{-- Actions --}}
                                <div class="flex items-center gap-3">
                                    <button onclick="window.location.href='/game/{{ $game->id }}'" 
                                            class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3.5 rounded-xl font-bold transition-all shadow-lg hover:shadow-purple-500/50 hover:scale-105 active:scale-95">
                                        View Details
                                    </button>
                                    <button onclick="event.stopPropagation(); window.tambahKeranjangCerdas('{{ $game->id }}', false, this)" 
                                            class="w-12 h-12 flex items-center justify-center bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl hover:bg-white/20 transition-all hover:scale-110 active:scale-95">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    </button>
                                    <button onclick="event.stopPropagation();" 
                                            class="w-12 h-12 flex items-center justify-center bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl hover:bg-white/20 transition-all hover:scale-110 active:scale-95">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Navigation Arrows --}}
                    <button onclick="prevSlide()" 
                            class="absolute left-4 top-1/2 -translate-y-1/2 z-30 w-12 h-12 bg-black/50 backdrop-blur-md border border-white/20 rounded-full flex items-center justify-center hover:bg-black/70 hover:scale-110 transition-all group">
                        <svg class="w-6 h-6 text-white group-hover:scale-125 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <button onclick="nextSlide()" 
                            class="absolute right-4 top-1/2 -translate-y-1/2 z-30 w-12 h-12 bg-black/50 backdrop-blur-md border border-white/20 rounded-full flex items-center justify-center hover:bg-black/70 hover:scale-110 transition-all group">
                        <svg class="w-6 h-6 text-white group-hover:scale-125 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>

                    {{-- Progress Dots --}}
                    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-30 flex gap-2">
                        @foreach($carousel_games as $index => $game)
                        <button onclick="goToSlide({{ $index }})" 
                                class="carousel-dot relative w-16 h-1 rounded-full bg-white/30 overflow-hidden transition-all {{ $index === 0 ? 'active' : '' }}">
                            <div class="absolute inset-0 bg-white rounded-full transition-transform origin-left {{ $index === 0 ? 'progress-bar' : '' }}"></div>
                        </button>
                        @endforeach
                    </div>

                    {{-- Pause/Play Button --}}
                    <button id="playPauseBtn" onclick="toggleAutoPlay()" 
                            class="absolute bottom-6 right-6 z-30 w-10 h-10 bg-black/50 backdrop-blur-md border border-white/20 rounded-full flex items-center justify-center hover:bg-black/70 transition-all">
                        <svg id="pauseIcon" class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <svg id="playIcon" class="w-5 h-5 text-white hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </button>
                </section>
                @endif

                {{-- ═══════════════════════════════════════════ --}}
                {{-- SECTION 2: STATISTIK ANIMASI --}}
                {{-- ═══════════════════════════════════════════ --}}
                <section class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @php
                        $stat_items = [
                            ['icon'=>'🎮','value'=> $stats['total_games'],'label'=>'Game Tersedia','color'=>'purple'],
                            ['icon'=>'⭐','value'=> $stats['total_reviews'],'label'=>'Ulasan Pengguna','color'=>'yellow'],
                            ['icon'=>'🔒','value'=>'100%','label'=>'Transaksi Aman','color'=>'green'],
                            ['icon'=>'⚡','value'=>'Instan','label'=>'Aktivasi Key','color'=>'blue'],
                        ];
                    @endphp
                    @foreach($stat_items as $stat)
                    <div class="bg-[#12151C] border border-white/5 rounded-2xl p-5 flex items-center gap-4 hover:border-{{ $stat['color'] }}-500/30 transition-all group">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl bg-{{ $stat['color'] }}-500/10 border border-{{ $stat['color'] }}-500/20 group-hover:scale-110 transition-transform">{{ $stat['icon'] }}</div>
                        <div>
                            <p class="text-xl font-black text-white counter" data-target="{{ is_numeric($stat['value']) ? $stat['value'] : 0 }}">{{ $stat['value'] }}</p>
                            <p class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">{{ $stat['label'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </section>

                {{-- ═══════════════════════════════════════════ --}}
                {{-- SECTION 3: TRENDING MINGGU INI (Scroll Horizontal) --}}
                {{-- ═══════════════════════════════════════════ --}}
                <section>
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-1 h-6 bg-red-500 rounded-full shadow-[0_0_10px_rgba(239,68,68,0.8)]"></div>
                            <h2 class="text-xl font-bold text-white">🔥 Trending Sekarang</h2>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="flex gap-2">
                                <button onclick="scrollSection('trendingScroll',-320)" class="p-2 rounded-lg bg-[#12151C] border border-white/5 text-gray-400 hover:text-white hover:border-purple-500/50 hover:bg-purple-500/10 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                </button>
                                <button onclick="scrollSection('trendingScroll',320)" class="p-2 rounded-lg bg-[#12151C] border border-white/5 text-gray-400 hover:text-white hover:border-purple-500/50 hover:bg-purple-500/10 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </button>
                            </div>
                            <a href="/search" class="text-sm text-purple-400 hover:text-purple-300 font-medium hidden sm:block">Lihat semua →</a>
                        </div>
                    </div>
                    <div id="trendingScroll" class="flex gap-3 overflow-x-auto hide-scrollbar pb-2 scroll-smooth">
                        @foreach($trending_games as $idx => $game)
                        @php $avg = $game->reviews->count() > 0 ? round($game->reviews->avg('rating'),1) : 0; @endphp
                        <div class="min-w-[145px] max-w-[145px] group relative card-bg rounded-lg overflow-hidden hover-card cursor-pointer flex flex-col flex-shrink-0" onclick="window.location.href='/game/{{ $game->id }}'">
                            {{-- Ranking badge --}}
                            <div class="absolute top-1.5 left-1.5 z-10 w-6 h-6 rounded-md flex items-center justify-center text-[10px] font-black {{ $idx < 3 ? 'bg-yellow-500 text-black shadow-lg' : 'bg-black/70 text-white border border-white/20' }}">
                                {{ $idx + 1 }}
                            </div>
                            {{-- Badge HOT untuk top 3 --}}
                            @if($idx < 3)
                            <div class="absolute top-1.5 right-1.5 z-10 bg-red-500 text-white text-[8px] font-black px-1.5 py-0.5 rounded shadow-lg animate-pulse">HOT</div>
                            @endif
                            <div class="aspect-[3/4] overflow-hidden bg-black">
                                <img src="{{ asset('assets/' . $game->image) }}" onerror="this.src='/assets/no-image.jpg'" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all duration-500">
                            </div>
                            <div class="p-2.5 flex-1 flex flex-col">
                                <h3 class="font-bold text-white text-[11px] leading-tight mb-1 line-clamp-2 group-hover:text-purple-400 transition-colors">{{ $game->name }}</h3>
                                <div class="flex items-center gap-1 mt-auto">
                                    <span class="text-yellow-400 text-[9px]">★</span>
                                    <span class="text-[9px] font-bold text-white">{{ $avg ?: 'Baru' }}</span>
                                </div>
                                <p class="text-[10px] font-bold text-white mt-1">{{ $game->price == 0 ? '<span class="text-green-400">Gratis</span>' : "Rp " . number_format($game->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>

                {{-- ═══════════════════════════════════════════ --}}
                {{-- SECTION 4: NEW RELEASES (Scroll Horizontal) --}}
                {{-- ═══════════════════════════════════════════ --}}
                <section>
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-1 h-6 bg-green-400 rounded-full shadow-[0_0_10px_rgba(74,222,128,0.8)]"></div>
                            <h2 class="text-xl font-bold text-white">✨ Baru Ditambahkan</h2>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="scrollSection('newRelScroll',-320)" class="p-2 rounded-lg bg-[#12151C] border border-white/5 text-gray-400 hover:text-white hover:border-green-500/50 hover:bg-green-500/10 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            </button>
                            <button onclick="scrollSection('newRelScroll',320)" class="p-2 rounded-lg bg-[#12151C] border border-white/5 text-gray-400 hover:text-white hover:border-green-500/50 hover:bg-green-500/10 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </div>
                    </div>
                    <div id="newRelScroll" class="flex gap-3 overflow-x-auto hide-scrollbar pb-2 scroll-smooth">
                        @foreach($new_releases as $game)
                        @php $avg = $game->reviews->count() > 0 ? round($game->reviews->avg('rating'),1) : 0; @endphp
                        <div class="min-w-[145px] max-w-[145px] group card-bg rounded-lg overflow-hidden hover-card cursor-pointer flex flex-col flex-shrink-0 relative" onclick="window.location.href='/game/{{ $game->id }}'">
                            <span class="absolute top-1.5 right-1.5 z-10 bg-green-500 text-white text-[8px] font-black px-1.5 py-0.5 rounded shadow-lg">NEW</span>
                            <div class="aspect-[3/4] overflow-hidden bg-black">
                                <img src="{{ asset('assets/' . $game->image) }}" onerror="this.src='/assets/no-image.jpg'" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all duration-500">
                            </div>
                            <div class="p-2.5 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-bold text-white text-[11px] leading-tight mb-1.5 line-clamp-2 group-hover:text-purple-400 transition-colors">{{ $game->name }}</h3>
                                    <span class="text-[8px] text-purple-400 bg-purple-500/10 px-1.5 py-0.5 rounded-full border border-purple-500/20">{{ $game->genre }}</span>
                                </div>
                                <div class="flex items-center justify-between mt-2 pt-1.5 border-t border-white/5">
                                    <div class="flex items-center gap-0.5">
                                        <span class="text-yellow-400 text-[9px]">★</span>
                                        <span class="text-[9px] font-bold text-white">{{ $avg ?: 'New' }}</span>
                                    </div>
                                    <p class="text-[10px] font-bold {{ $game->price == 0 ? 'text-green-400' : 'text-white' }}">{{ $game->price == 0 ? 'Free' : "Rp " . number_format($game->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>

                {{-- ═══════════════════════════════════════════ --}}
                {{-- SECTION 5: GENRE GRID VISUAL --}}
                {{-- ═══════════════════════════════════════════ --}}
                <section>
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-1 h-6 bg-blue-400 rounded-full shadow-[0_0_10px_rgba(96,165,250,0.8)]"></div>
                        <h2 class="text-xl font-bold text-white">🎯 Jelajahi Genre</h2>
                    </div>
                    @php
                        $genre_colors = [
                            'Action'     => ['from'=>'#ef4444','to'=>'#b91c1c','icon'=>'⚔️'],
                            'RPG'        => ['from'=>'#8b5cf6','to'=>'#5b21b6','icon'=>'🧙'],
                            'FPS'        => ['from'=>'#10b981','to'=>'#065f46','icon'=>'🔫'],
                            'Strategy'   => ['from'=>'#3b82f6','to'=>'#1d4ed8','icon'=>'♟️'],
                            'Racing'     => ['from'=>'#f59e0b','to'=>'#b45309','icon'=>'🏎️'],
                            'Open World' => ['from'=>'#06b6d4','to'=>'#0e7490','icon'=>'🗺️'],
                            'Sports'     => ['from'=>'#84cc16','to'=>'#3f6212','icon'=>'⚽'],
                            'Horror'     => ['from'=>'#6b7280','to'=>'#111827','icon'=>'👻'],
                            'Adventure'  => ['from'=>'#f97316','to'=>'#c2410c','icon'=>'🏔️'],
                            'Simulation' => ['from'=>'#14b8a6','to'=>'#0f766e','icon'=>'🎲'],
                        ];
                        $default_color = ['from'=>'#7c3aed','to'=>'#4c1d95','icon'=>'🎮'];
                    @endphp
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-3">
                        @foreach($genres->take(8) as $genre)
                        @php
                            $found_key = null;
                            foreach($genre_colors as $key => $val) {
                                if(stripos($genre, $key) !== false) { $found_key = $key; break; }
                            }
                            $gc = $found_key ? $genre_colors[$found_key] : $default_color;
                        @endphp
                        <a href="/search?genre={{ urlencode($genre) }}"
                           class="relative overflow-hidden rounded-xl p-5 flex items-center gap-3 hover:scale-[1.02] transition-all duration-300 group cursor-pointer border border-white/5 hover:border-white/20"
                           style="background: linear-gradient(135deg, {{ $gc['from'] }}33, {{ $gc['to'] }}66);">
                            <div class="absolute inset-0 opacity-0 group-hover:opacity-20 transition-opacity"
                                 style="background: linear-gradient(135deg, {{ $gc['from'] }}, {{ $gc['to'] }});"></div>
                            <span class="text-3xl z-10">{{ $gc['icon'] }}</span>
                            <div class="z-10">
                                <p class="font-bold text-white text-sm">{{ $genre }}</p>
                                <p class="text-[10px] text-gray-400">{{ \App\Models\Game::where('genre','like',"%$genre%")->count() }} game</p>
                            </div>
                            <svg class="w-4 h-4 text-white/40 ml-auto z-10 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                        @endforeach
                    </div>
                </section>

                {{-- ═══════════════════════════════════════════ --}}
                {{-- SECTION 6: BANNER PROMO / CTA --}}
                {{-- ═══════════════════════════════════════════ --}}
                <section class="relative overflow-hidden rounded-2xl p-8 md:p-10 border border-purple-500/20"
                         style="background: linear-gradient(135deg, #1e1035 0%, #0f0b20 50%, #130d28 100%);">
                    <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 20% 50%, #7c3aed44 0%, transparent 50%), radial-gradient(circle at 80% 20%, #a855f744 0%, transparent 50%);"></div>
                    <div class="absolute top-0 right-0 w-64 h-64 opacity-10" style="background: radial-gradient(circle, #7c3aed, transparent);"></div>

                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                        <div>
                            <span class="text-xs font-bold text-purple-400 uppercase tracking-widest bg-purple-500/10 border border-purple-500/20 px-3 py-1 rounded-full mb-4 inline-block">🎁 Penawaran Spesial</span>
                            <h2 class="text-3xl md:text-4xl font-black text-white mb-3 leading-tight">Koleksi Game <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">Premium</span> Kamu Disini</h2>
                            <p class="text-gray-400 text-sm max-w-md">Temukan ratusan game dari berbagai genre. Beli sekali, mainkan selamanya.</p>
                        </div>
                        <div class="flex flex-col items-center gap-4 flex-shrink-0">
                            <div class="flex gap-6 text-center">
                                <div>
                                    <p class="text-4xl font-black text-white">{{ $stats['total_games'] }}+</p>
                                    <p class="text-xs text-gray-400 uppercase tracking-widest">Game</p>
                                </div>
                                <div class="w-px bg-white/10"></div>
                                <div>
                                    <p class="text-4xl font-black text-white">{{ $stats['total_reviews'] }}+</p>
                                    <p class="text-xs text-gray-400 uppercase tracking-widest">Ulasan</p>
                                </div>
                            </div>
                            <a href="/search" class="px-8 py-3.5 bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-500 hover:to-purple-600 text-white font-bold rounded-xl transition-all shadow-[0_0_25px_rgba(124,58,237,0.4)] hover:shadow-[0_0_35px_rgba(124,58,237,0.6)] text-sm uppercase tracking-widest">
                                Jelajahi Semua Game →
                            </a>
                        </div>
                    </div>
                </section>

                {{-- ═══════════════════════════════════════════ --}}
                {{-- SECTION 7: GAME GRATIS --}}
                {{-- ═══════════════════════════════════════════ --}}
                @if($free_games->count() > 0)
                <section>
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-1 h-6 bg-green-400 rounded-full shadow-[0_0_10px_rgba(74,222,128,0.8)]"></div>
                            <h2 class="text-xl font-bold text-white">🆓 Game Gratis</h2>
                        </div>
                        <a href="/search?price=free" class="text-sm text-purple-400 hover:text-purple-300 font-medium">Lihat semua →</a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                        @foreach($free_games as $game)
                        <div class="group card-bg rounded-xl overflow-hidden hover-card cursor-pointer flex flex-col relative" onclick="window.location.href='/game/{{ $game->id }}'">
                            <span class="absolute top-2 left-2 z-10 bg-green-500 text-white text-[9px] font-black px-2 py-0.5 rounded-full uppercase">FREE</span>
                            <div class="aspect-[3/4] overflow-hidden bg-black">
                                <img src="{{ asset('assets/' . $game->image) }}" onerror="this.src='/assets/no-image.jpg'" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all duration-500">
                            </div>
                            <div class="p-3 flex-1">
                                <h3 class="font-bold text-white text-xs line-clamp-2 mb-1 group-hover:text-green-400 transition-colors">{{ $game->name }}</h3>
                                <p class="text-green-400 text-xs font-black">GRATIS</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- ═══════════════════════════════════════════ --}}
                {{-- SECTION 8: GAME POPULER --}}
                {{-- ═══════════════════════════════════════════ --}}
                <section>
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-1 h-6 bg-yellow-400 rounded-full shadow-[0_0_10px_rgba(250,204,21,0.8)]"></div>
                            <h2 class="text-xl font-bold text-white">⭐ Game Populer</h2>
                        </div>
                        <a href="/search" class="text-sm text-purple-400 hover:text-purple-300 font-medium">Lihat semua →</a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 2xl:grid-cols-5 gap-5">
                        @foreach($populer_games as $game)
                        @php
                        $avg_rating = $game->reviews->count() > 0 ? round($game->reviews->avg('rating'), 1) : 0;
                        $total_reviews = $game->reviews->count();
                        @endphp
                        <div class="card-bg rounded-xl overflow-hidden hover-card cursor-pointer flex flex-col relative group" onclick="window.location.href='/game/{{ $game->id }}'">
                            {{-- Badge berdasarkan kondisi --}}
                            @if($avg_rating >= 4.5)
                            <div class="absolute top-2 right-2 z-10 bg-yellow-500 text-black text-[9px] font-black px-1.5 py-0.5 rounded">TOP</div>
                            @elseif($game->price == 0)
                            <div class="absolute top-2 right-2 z-10 bg-green-500 text-white text-[9px] font-black px-1.5 py-0.5 rounded">FREE</div>
                            @elseif($game->created_at && $game->created_at->diffInDays(now()) < 30)
                            <div class="absolute top-2 right-2 z-10 bg-blue-500 text-white text-[9px] font-black px-1.5 py-0.5 rounded">NEW</div>
                            @endif
                            <div class="relative aspect-[3/4] overflow-hidden bg-black">
                                <img src="{{ asset('assets/' . $game->image) }}" onerror="this.src='/assets/no-image.jpg'" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all duration-500">
                                {{-- Hover overlay dengan tombol --}}
                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-3">
                                    <button onclick="event.stopPropagation(); window.tambahKeranjangCerdas('{{ $game->id }}', false, this)" class="w-full py-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold rounded-lg transition-colors">
                                        + Keranjang
                                    </button>
                                </div>
                            </div>
                            <div class="p-4 flex-1 flex flex-col">
                                <h3 class="font-bold text-white text-sm leading-tight mb-1 line-clamp-2 group-hover:text-purple-400 transition-colors">{{ $game->name }}</h3>
                                <p class="text-xs text-gray-500 mb-2">{{ $game->genre }}</p>
                                @if($avg_rating > 0)
                                <div class="flex items-center gap-1 mb-2">
                                    <span class="text-yellow-500 text-xs">★</span>
                                    <span class="text-xs font-bold text-white">{{ $avg_rating }}</span>
                                    <span class="text-[10px] text-gray-500">({{ $total_reviews }})</span>
                                </div>
                                @endif
                                <p class="mt-auto font-bold text-sm {{ $game->price == 0 ? 'text-green-400' : 'text-white' }}">{{ $game->price == 0 ? "Gratis" : "Rp " . number_format($game->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>

                {{-- ═══════════════════════════════════════════ --}}
                {{-- SECTION 9: KATALOG LENGKAP --}}
                {{-- ═══════════════════════════════════════════ --}}
                <section id="katalog">
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-1 h-6 bg-white rounded-full shadow-[0_0_10px_rgba(255,255,255,0.5)]"></div>
                            <h2 class="text-xl font-bold text-white">🎮 Semua Game</h2>
                        </div>
                        <span class="text-xs text-gray-500 bg-[#12151C] px-3 py-1.5 rounded-lg border border-white/5">{{ $games->total() }} game tersedia</span>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 2xl:grid-cols-5 gap-5">
                        @foreach($games as $game)
                        @php
                        $avg_rating = $game->reviews->count() > 0 ? round($game->reviews->avg('rating'), 1) : 0;
                        $total_reviews = $game->reviews->count();
                        @endphp
                        <div class="card-bg rounded-xl overflow-hidden hover-card cursor-pointer flex flex-col relative group" onclick="window.location.href='/game/{{ $game->id }}'">
                            @if($game->price == 0)
                            <div class="absolute top-2 right-2 z-10 bg-green-500 text-white text-[9px] font-black px-1.5 py-0.5 rounded">FREE</div>
                            @elseif($avg_rating >= 4.5)
                            <div class="absolute top-2 right-2 z-10 bg-yellow-500 text-black text-[9px] font-black px-1.5 py-0.5 rounded">TOP</div>
                            @endif
                            <div class="relative aspect-[4/3] overflow-hidden bg-black">
                                <img src="{{ asset('assets/' . $game->image) }}" onerror="this.src='/assets/no-image.jpg'" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500">
                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-3">
                                    <button onclick="event.stopPropagation(); window.tambahKeranjangCerdas('{{ $game->id }}', false, this)" class="w-full py-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold rounded-lg transition-colors">+ Keranjang</button>
                                </div>
                            </div>
                            <div class="p-4 flex-1 flex flex-col">
                                <h3 class="font-bold text-white text-sm leading-tight mb-1 line-clamp-1 group-hover:text-purple-400 transition-colors">{{ $game->name }}</h3>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-[10px] text-purple-400 bg-purple-500/10 px-1.5 py-0.5 rounded">{{ $game->genre }}</span>
                                    <span class="text-[10px] text-gray-500 bg-white/5 px-1.5 py-0.5 rounded">{{ explode(',', $game->platform)[0] }}</span>
                                </div>
                                @if($avg_rating > 0)
                                <div class="flex items-center gap-1 mb-2">
                                    @for($s=1;$s<=5;$s++)<span class="{{ $s<=$avg_rating ? 'text-yellow-400' : 'text-gray-700' }} text-[10px]">★</span>@endfor
                                    <span class="text-[10px] text-gray-500 ml-1">({{ $total_reviews }})</span>
                                </div>
                                @endif
                                <p class="mt-auto font-bold text-sm {{ $game->price == 0 ? 'text-green-400' : 'text-white' }}">{{ $game->price == 0 ? "Gratis" : "Rp " . number_format($game->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-8 flex justify-center">
                        <div class="bg-[#12151C] p-2 rounded-xl border border-white/5 shadow-lg w-full max-w-2xl overflow-x-auto hide-scrollbar">{{ $games->links() }}</div>
                    </div>
                </section>

                {{-- FOOTER --}}
                <footer class="mt-6 pt-8 border-t border-white/5 pb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <span class="text-2xl">🎮</span>
                                <h3 class="font-black text-white text-lg tracking-widest">GAMEVAULT</h3>
                            </div>
                            <p class="text-sm text-gray-500 leading-relaxed">Platform jual beli game digital terpercaya. Koleksi game premium dengan harga terjangkau.</p>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-sm uppercase tracking-widest mb-3">Navigasi</h4>
                            <div class="space-y-2">
                                <a href="/" class="block text-sm text-gray-500 hover:text-white transition-colors">Beranda</a>
                                <a href="/kategori" class="block text-sm text-gray-500 hover:text-white transition-colors">Kategori Game</a>
                                <a href="/bantuan" class="block text-sm text-gray-500 hover:text-white transition-colors">Bantuan & FAQ</a>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-sm uppercase tracking-widest mb-3">Akun</h4>
                            <div class="space-y-2">
                                @auth
                                <a href="/profil" class="block text-sm text-gray-500 hover:text-white transition-colors">Profil Saya</a>
                                <a href="/library" class="block text-sm text-gray-500 hover:text-white transition-colors">Library Game</a>
                                <a href="/orders" class="block text-sm text-gray-500 hover:text-white transition-colors">Riwayat Pembelian</a>
                                @else
                                <a href="/login" class="block text-sm text-gray-500 hover:text-white transition-colors">Login</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row items-center justify-between gap-4 pt-6 border-t border-white/5">
                        <p class="text-xs text-gray-600">&copy; 2026 GameVault. Semua hak dilindungi.</p>
                        <div class="flex items-center gap-4 text-xs text-gray-600">
                            <span>🔒 Pembayaran Aman</span>
                            <span>⚡ Aktivasi Instan</span>
                            <span>📧 Support 24/7</span>
                        </div>
                    </div>
                </footer>

            </main>
        </div>
    </div>

    {{-- PREMIUM CART SIDEBAR (DYNAMIC REAL-TIME) --}}
    <div id="premiumCartSidebar" class="fixed inset-y-0 right-0 w-full sm:w-[400px] border-l border-white/10 z-[200] transform translate-x-full transition-transform duration-300 flex flex-col" style="background-color: #0F111A !important; box-shadow: -10px 0 50px rgba(0,0,0,0.8);">
        <div class="h-20 flex items-center justify-between px-6 border-b border-white/10" style="background-color: #0A0C10 !important;">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6" style="color: #8B5CF6;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2 3H4.5L6.5 17H17M17 17C15.8954 17 15 17.8954 15 19C15 20.1046 15.8954 21 17 21C18.1046 21 19 20.1046 19 19C19 17.8954 18.1046 17 17 17ZM6.07142 14H18L21 5H4.78571M11 19C11 20.1046 10.1046 21 9 21C7.89543 21 7 20.1046 7 19C7 17.8954 7.89543 17 9 17C10.1046 17 11 17.8954 11 19Z"></path>
                </svg>
                <h2 class="text-lg font-black text-white uppercase tracking-widest">Keranjang Saya</h2>
            </div>
            <button onclick="closeCart()" class="text-gray-500 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div id="premiumCartContent" class="flex-1 overflow-y-auto p-6 space-y-4 hide-scrollbar" style="background-color: #0A0C10 !important;">
            <div class="flex flex-col items-center justify-center h-full text-gray-500"><span class="animate-pulse">Memuat data keranjang...</span></div>
        </div>

        <div class="p-6 border-t border-white/10" style="background-color: #0F111A !important;">
            <div class="flex justify-between items-center mb-6">
                <span class="text-gray-400 font-medium">Total Pembayaran</span>
                <span id="premiumCartTotal" class="text-2xl font-black" style="color: #FDE047 !important;">Rp 0</span>
            </div>

            {{-- FIX CHECKOUT MENGGUNAKAN FORM POST --}}
            <form action="{{ url('/checkout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="block w-full text-center text-white font-bold py-4 rounded-xl transition-all uppercase tracking-widest shadow-lg hover:brightness-110" style="background-color: #7C3AED !important; box-shadow: 0 0 20px rgba(124,58,237,0.3);">
                    CHECKOUT SEKARANG
                </button>
            </form>
        </div>
    </div>
    <div id="cartOverlay" onclick="closeCart()" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-[190] hidden opacity-0 transition-opacity duration-300"></div>

    {{-- LOGIN MODAL --}}
    <div id="loginModal" class="hidden fixed inset-0 z-[250] flex items-center justify-center bg-black/90 backdrop-blur-md transition-opacity duration-300">
        <div class="bg-[#12151C] p-8 rounded-2xl border border-white/10 shadow-[0_0_50px_rgba(124,58,237,0.1)] w-full max-w-md relative">
            <button onclick="document.getElementById('loginModal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-white transition-colors">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <h2 class="text-2xl font-black text-white text-center mb-2 tracking-wide uppercase">AKSES DITOLAK</h2>
            <p class="text-gray-400 text-center text-sm mb-6">Kamu harus login terlebih dahulu.</p>
            <a href="{{ url('/login') }}" class="block w-full text-center text-white font-bold py-3 rounded-xl transition-all" style="background-color: #7C3AED !important;">LOGIN SEKARANG</a>
        </div>
    </div>

    {{-- CUSTOM TOAST NOTIFICATION --}}
    <div id="customToast" class="fixed top-6 right-6 z-[300] transform transition-all duration-300 translate-x-[120%] opacity-0 flex items-center gap-4 bg-[#12151C] border border-[#7C3AED]/30 text-white px-5 py-4 rounded-xl shadow-[0_0_30px_rgba(124,58,237,0.2)]">
        <div class="w-10 h-10 bg-green-500/20 text-green-400 rounded-full flex items-center justify-center flex-shrink-0 border border-green-500/30">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <div>
            <h4 class="text-sm font-black text-white tracking-widest uppercase mb-0.5">Berhasil</h4>
            <p class="text-xs text-gray-400" id="toastMessage">Item ditambahkan ke keranjang.</p>
        </div>
        <button onclick="hideToast()" class="ml-2 text-gray-500 hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <script>
        // Mengembalikan fungsi klik profil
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

        // --- FUNGSI MENGATUR TOAST NOTIFIKASI ---
        let toastTimeout;

        function showToast(message) {
            const toast = document.getElementById('customToast');
            document.getElementById('toastMessage').innerText = message;
            toast.classList.remove('translate-x-[120%]', 'opacity-0');
            toast.classList.add('translate-x-0', 'opacity-100');
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                hideToast();
            }, 3500);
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
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        game_id: gameId
                    })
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
            if (!isLoggedIn) return;

            fetch('/cart/get', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    let items = Array.isArray(data) ? data : (data.data || data.cart || []);
                    let badge = document.getElementById('globalCartBadge');
                    if (badge) {
                        badge.innerText = items.length;
                        if (items.length > 0) badge.classList.remove('hidden');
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

            // Debug: Cek apakah elemen ditemukan
            console.log('Search Input:', searchInput);
            console.log('Search Results:', searchResults);

            if (searchInput && searchResults) {
                // Test klik
                searchInput.addEventListener('click', function() {
                    console.log('Search input clicked!');
                });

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

    {{-- SCRIPT: Counter animasi & scroll helper --}}
    <script>
    // Scroll horizontal helper
    function scrollSection(id, amount) {
        const el = document.getElementById(id);
        if (el) el.scrollBy({ left: amount, behavior: 'smooth' });
    }

    // Counter animasi angka naik
    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('.counter[data-target]');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.getAttribute('data-target'));
                    if (!target || target === 0) return;
                    let current = 0;
                    const increment = Math.ceil(target / 60);
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            el.textContent = target.toLocaleString('id-ID');
                            clearInterval(timer);
                        } else {
                            el.textContent = current.toLocaleString('id-ID');
                        }
                    }, 20);
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.3 });
        counters.forEach(c => observer.observe(c));

        // Gaming Particle Animation
        const canvas = document.getElementById('particles-canvas');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;

            let particles = [];
            const particleCount = 50;
            const colors = ['#7C3AED', '#8B5CF6', '#A78BFA', '#C4B5FD'];

            class Particle {
                constructor() {
                    this.x = Math.random() * canvas.width;
                    this.y = Math.random() * canvas.height;
                    this.size = Math.random() * 2 + 1;
                    this.speedX = (Math.random() - 0.5) * 0.5;
                    this.speedY = (Math.random() - 0.5) * 0.5;
                    this.color = colors[Math.floor(Math.random() * colors.length)];
                    this.opacity = Math.random() * 0.5 + 0.2;
                }

                update() {
                    this.x += this.speedX;
                    this.y += this.speedY;

                    if (this.x > canvas.width) this.x = 0;
                    if (this.x < 0) this.x = canvas.width;
                    if (this.y > canvas.height) this.y = 0;
                    if (this.y < 0) this.y = canvas.height;
                }

                draw() {
                    ctx.fillStyle = this.color;
                    ctx.globalAlpha = this.opacity;
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.globalAlpha = 1;
                }
            }

            function init() {
                particles = [];
                for (let i = 0; i < particleCount; i++) {
                    particles.push(new Particle());
                }
            }

            function animate() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                particles.forEach(particle => {
                    particle.update();
                    particle.draw();
                });

                // Draw connections
                particles.forEach((a, i) => {
                    particles.slice(i + 1).forEach(b => {
                        const dx = a.x - b.x;
                        const dy = a.y - b.y;
                        const distance = Math.sqrt(dx * dx + dy * dy);

                        if (distance < 150) {
                            ctx.strokeStyle = '#7C3AED';
                            ctx.globalAlpha = (1 - distance / 150) * 0.1;
                            ctx.lineWidth = 0.5;
                            ctx.beginPath();
                            ctx.moveTo(a.x, a.y);
                            ctx.lineTo(b.x, b.y);
                            ctx.stroke();
                            ctx.globalAlpha = 1;
                        }
                    });
                });

                requestAnimationFrame(animate);
            }

            init();
            animate();

            window.addEventListener('resize', () => {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
                init();
            });
        }
    });
    </script>

    {{-- 🎮 GAMING ANIMATIONS SCRIPT --}}
    <script>
    // ========================================
    // [0] HERO CAROUSEL AUTO-PLAY (STEAM/EPIC STYLE)
    // ========================================
    (function() {
        const slides = document.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.carousel-dot');
        const playPauseBtn = document.getElementById('playPauseBtn');
        const pauseIcon = document.getElementById('pauseIcon');
        const playIcon = document.getElementById('playIcon');
        
        let currentSlide = 0;
        let autoPlayInterval;
        let isPlaying = true;
        const slideDelay = 5000; // 5 detik per slide

        // Function untuk ganti slide
        window.goToSlide = function(index) {
            // Reset semua slides
            slides.forEach(slide => {
                slide.classList.remove('opacity-100', 'z-10');
                slide.classList.add('opacity-0', 'z-0');
            });

            // Reset progress bars
            dots.forEach(dot => {
                dot.classList.remove('active');
                const progressBar = dot.querySelector('div');
                if (progressBar) {
                    progressBar.style.transform = 'scaleX(0)';
                }
            });

            // Aktifkan slide baru
            slides[index].classList.remove('opacity-0', 'z-0');
            slides[index].classList.add('opacity-100', 'z-10');

            // Aktifkan dot baru
            dots[index].classList.add('active');
            const progressBar = dots[index].querySelector('div');
            if (progressBar) {
                progressBar.style.transition = `transform ${slideDelay}ms linear`;
                progressBar.style.transform = 'scaleX(1)';
            }

            currentSlide = index;
        };

        // Function next slide
        window.nextSlide = function() {
            const next = (currentSlide + 1) % slides.length;
            goToSlide(next);
            resetAutoPlay();
        };

        // Function prev slide
        window.prevSlide = function() {
            const prev = (currentSlide - 1 + slides.length) % slides.length;
            goToSlide(prev);
            resetAutoPlay();
        };

        // Function toggle auto-play
        window.toggleAutoPlay = function() {
            if (isPlaying) {
                clearInterval(autoPlayInterval);
                pauseIcon.classList.add('hidden');
                playIcon.classList.remove('hidden');
                isPlaying = false;
            } else {
                startAutoPlay();
                pauseIcon.classList.remove('hidden');
                playIcon.classList.add('hidden');
                isPlaying = true;
            }
        };

        // Function start auto-play
        function startAutoPlay() {
            autoPlayInterval = setInterval(() => {
                nextSlide();
            }, slideDelay);
        }

        // Function reset auto-play
        function resetAutoPlay() {
            if (isPlaying) {
                clearInterval(autoPlayInterval);
                startAutoPlay();
            }
        }

        // Initialize
        if (slides.length > 0) {
            goToSlide(0);
            startAutoPlay();

            // Pause on hover
            const carousel = document.getElementById('heroCarousel');
            if (carousel) {
                carousel.addEventListener('mouseenter', () => {
                    if (isPlaying) {
                        clearInterval(autoPlayInterval);
                    }
                });

                carousel.addEventListener('mouseleave', () => {
                    if (isPlaying) {
                        startAutoPlay();
                    }
                });
            }
        }
    })();

    // ========================================
    // [1] PARTICLE CANVAS ANIMATION (Subtle Gaming Effect)
    // ========================================
    (function() {
        const canvas = document.getElementById('particles-canvas');
        if (!canvas) return;
        
        const ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        const particles = [];
        const particleCount = 50; // Reduced for better performance
        
        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 2 + 1;
                this.speedX = Math.random() * 0.5 - 0.25;
                this.speedY = Math.random() * 0.5 - 0.25;
                this.opacity = Math.random() * 0.5 + 0.2;
            }
            
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                
                if (this.x > canvas.width) this.x = 0;
                if (this.x < 0) this.x = canvas.width;
                if (this.y > canvas.height) this.y = 0;
                if (this.y < 0) this.y = canvas.height;
            }
            
            draw() {
                ctx.fillStyle = `rgba(124, 58, 237, ${this.opacity})`;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        // Initialize particles
        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }

        // Animation loop
        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(particle => {
                particle.update();
                particle.draw();
            });
            requestAnimationFrame(animate);
        }
        
        animate();

        // Resize handler
        window.addEventListener('resize', () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        });
    })();

    // ========================================
    // [2] SMOOTH SCROLL REVEAL ANIMATIONS
    // ========================================
    document.addEventListener('DOMContentLoaded', function() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const fadeObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Apply fade-in animation to sections
        const sections = document.querySelectorAll('main > section');
        sections.forEach((section, index) => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            section.style.transition = `all 0.6s ease-out ${index * 0.1}s`;
            fadeObserver.observe(section);
        });

        // Animate cards on scroll
        const cards = document.querySelectorAll('.gaming-card, .card-bg, .hover-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = `all 0.5s ease-out ${(index % 6) * 0.05}s`;
            fadeObserver.observe(card);
        });
    });

    // ========================================
    // [3] BADGE PULSE ANIMATION
    // ========================================
    document.addEventListener('DOMContentLoaded', function() {
        const badges = document.querySelectorAll('[class*="badge"], [class*="HOT"], [class*="NEW"]');
        badges.forEach(badge => {
            badge.classList.add('badge-animate');
        });
    });

    // ========================================
    // [4] SMOOTH PARALLAX FOR HERO BANNER
    // ========================================
    document.addEventListener('mousemove', function(e) {
        const hero = document.querySelector('section img[class*="group-hover:scale"]');
        if (!hero) return;
        
        const xAxis = (window.innerWidth / 2 - e.pageX) / 50;
        const yAxis = (window.innerHeight / 2 - e.pageY) / 50;
        
        hero.style.transform = `translateX(${xAxis}px) translateY(${yAxis}px) scale(1.05)`;
    });

    // ========================================
    // [5] DYNAMIC GLOW EFFECT ON CARDS
    // ========================================
    document.addEventListener('DOMContentLoaded', function() {
        const gameCards = document.querySelectorAll('.gaming-card, .hover-card');
        
        gameCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.3s ease';
                this.style.boxShadow = '0 0 30px rgba(124, 58, 237, 0.4), 0 10px 40px rgba(0, 0, 0, 0.3)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.boxShadow = '';
            });
        });
    });

    // ========================================
    // [6] STAT COUNTER ANIMATION
    // ========================================
    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('.counter[data-target]');
        
        const animateCounter = (counter) => {
            const target = parseInt(counter.getAttribute('data-target'));
            if (!target) return;
            
            const duration = 2000; // 2 seconds
            const step = target / (duration / 16); // 60fps
            let current = 0;
            
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    counter.textContent = target;
                    clearInterval(timer);
                } else {
                    counter.textContent = Math.floor(current);
                }
            }, 16);
        };

        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => {
            counterObserver.observe(counter);
        });
    });

    // ========================================
    // [7] SMOOTH BUTTON RIPPLE EFFECT
    // ========================================
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('button[class*="bg-purple"], button[class*="rounded"]');
        
        buttons.forEach(button => {
            button.classList.add('btn-ripple');
            
            button.addEventListener('click', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const ripple = document.createElement('span');
                ripple.style.cssText = `
                    position: absolute;
                    left: ${x}px;
                    top: ${y}px;
                    width: 0;
                    height: 0;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.5);
                    transform: translate(-50%, -50%);
                    animation: ripple-effect 0.6s ease-out;
                    pointer-events: none;
                `;
                
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        });
        
        // Add ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple-effect {
                to {
                    width: 200px;
                    height: 200px;
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    });

    // ========================================
    // [8] SMOOTH SCROLL BEHAVIOR
    // ========================================
    document.documentElement.style.scrollBehavior = 'smooth';

    // ========================================
    // [9] ADD HOVER GLOW TO STAT CARDS
    // ========================================
    document.addEventListener('DOMContentLoaded', function() {
        const statCards = document.querySelectorAll('section.grid > div');
        statCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                const icon = this.querySelector('div[class*="w-12"]');
                if (icon) {
                    icon.style.transform = 'scale(1.15) rotate(5deg)';
                    icon.style.transition = 'all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                const icon = this.querySelector('div[class*="w-12"]');
                if (icon) {
                    icon.style.transform = 'scale(1) rotate(0deg)';
                }
            });
        });
    });

    // ========================================
    // [10] PERFORMANCE OPTIMIZATION
    // ========================================
    // Reduce animations on low-end devices
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('*').forEach(el => {
            el.style.animation = 'none';
            el.style.transition = 'none';
        });
    }

    // ========================================
    // [11] KEYBOARD SHORTCUT: CTRL+K for Search
    // ========================================
    document.addEventListener('keydown', function(e) {
        // Ctrl+K or Cmd+K untuk focus search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.focus();
                searchInput.select();
            }
        }
        
        // ESC untuk close search results
        if (e.key === 'Escape') {
            const searchResults = document.getElementById('searchResults');
            if (searchResults) {
                searchResults.classList.add('hidden');
            }
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.blur();
            }
        }
    });
    </script>
</body>

</html>