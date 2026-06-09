<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Wishlist Saya - GameVault</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ time() }}">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0A0C10 !important; color: #FFFFFF !important; background-image: none !important; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .gv-checkbox {
            appearance: none; background-color: rgba(0,0,0,0.5); margin: 0; width: 1.15em; height: 1.15em; border: 1px solid rgba(255,255,255,0.3); border-radius: 0.25em; display: grid; place-content: center; cursor: pointer; transition: all 0.2s ease-in-out;
        }
        .gv-checkbox::before {
            content: ""; width: 0.65em; height: 0.65em; transform: scale(0); transition: 120ms transform ease-in-out;
            box-shadow: inset 1em 1em white; background-color: white; transform-origin: center;
            clip-path: polygon(14% 44%, 0 65%, 50% 100%, 100% 16%, 80% 0%, 43% 62%);
        }
        .gv-checkbox:checked { background-color: #7C3AED; border-color: #7C3AED; }
        .gv-checkbox:checked::before { transform: scale(1); }
    </style>
</head>

<body class="flex h-screen overflow-hidden antialiased selection:bg-purple-500 selection:text-white" style="background-color: #0A0C10 !important;">

    <aside class="w-64 border-r border-white/5 flex flex-col h-full flex-shrink-0 z-20 hidden md:flex" style="background-color: #0F111A !important;">
        <div class="h-20 flex items-center px-6">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center rotate-45 mr-3 shadow-[0_0_15px_rgba(124,58,237,0.5)]" style="background-color: #7C3AED !important;">
                <span class="font-black text-white -rotate-45 text-sm">G</span>
            </div>
            <h1 class="text-xl font-black tracking-widest uppercase text-white">GAMEVAULT</h1>
        </div>

        <div class="flex-1 overflow-y-auto px-4 py-4 space-y-8 hide-scrollbar">
            <nav class="space-y-1">
                <a href="{{ url('/') }}" class="flex items-center gap-3 px-4 py-2.5 text-gray-400 hover:text-white hover:bg-white/5 rounded-xl font-medium transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Beranda
                </a>
                <a href="{{ url('/#katalog') }}" class="flex items-center gap-3 px-4 py-2.5 text-gray-400 hover:text-white hover:bg-white/5 rounded-xl font-medium transition-all">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 512.549 512.549" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-1)"><g><g><path d="M214.609,213.605h-21.333v-21.333c0-11.782-9.551-21.333-21.333-21.333c-11.782,0-21.333,9.551-21.333,21.333v21.333 h-21.333c-11.782,0-21.333,9.551-21.333,21.333c0,11.782,9.551,21.333,21.333,21.333h21.333v21.333 c0,11.782,9.551,21.333,21.333,21.333c11.782,0,21.333-9.551,21.333-21.333v-21.333h21.333c11.782,0,21.333-9.551,21.333-21.333 C235.943,223.156,226.391,213.605,214.609,213.605z"/><path d="M500.924,269.309c-12.915-49.866-33.027-100.133-53.035-141.855c-0.273-1.775-1.598-7.188-2.052-8.96 c-1.151-4.496-2.174-7.968-3.373-11.107c-3.242-8.489-6.404-13.576-15.335-16.973l-62.11-23.598 c-12.051-4.584-25.525-2.901-36.12,4.506l-2.105,1.472l-1.696,1.93c-1.745,1.985-4.607,5.115-7.619,8.168 c-0.822,0.829-0.822,0.829-1.629,1.624c-0.394,0.386-0.773,0.751-1.132,1.091H200.334c-1.075-1.142-1.075-1.142-1.908-2.056 c-2.723-3.006-5.302-6.099-6.856-8.047l-1.925-2.413l-2.53-1.768c-10.596-7.408-24.07-9.09-36.128-4.503L88.895,90.411 c-8.969,3.412-12.121,8.51-15.348,17.028c-1.184,3.126-2.188,6.564-3.337,11.078c-0.4,1.572-1.694,6.865-1.941,7.831 c-19.259,38.796-41.47,92.992-54.698,143.469C-7.884,351.686-3.78,412.893,40.752,442.363c13.705,9.031,31.564,7.364,43.661-3.43 l73.894-66.253c6.541-5.872,14.782-9.057,23.284-9.057h152.832c8.502,0,16.743,3.185,23.274,9.048l73.866,66.228 c12.24,10.921,30.427,12.721,44.123,3.176C518.544,411.991,522.09,351.038,500.924,269.309z M455.757,403.285l-69.566-62.373 c-14.316-12.852-32.697-19.956-51.767-19.956H181.592c-19.07,0-37.45,7.104-51.777,19.965l-69.758,62.544 c-19.658-18.052-21.296-61.46-5.213-122.832c12.346-47.111,33.478-98.672,51.546-134.307c1.399-2.752,2.112-5.086,3.217-9.411 c0.319-1.249,1.62-6.572,1.952-7.876c0.16-0.629,0.314-1.22,0.461-1.772l50.992-19.374c1.186,1.381,2.463,2.836,3.793,4.303 c1.113,1.222,1.113,1.222,2.273,2.457c9.927,10.492,13.691,13.62,24.204,13.62h128c10.147,0,13.785-2.861,24.417-13.27 c1.094-1.079,1.094-1.079,2.155-2.148c1.719-1.742,3.365-3.468,4.858-5.073l51.321,19.499c0.151,0.56,0.308,1.159,0.471,1.797 c0.382,1.493,1.69,6.836,1.931,7.787c1.066,4.206,1.73,6.435,2.992,9.058c18.908,39.428,38.104,87.404,50.193,134.082 C475.42,341.016,474.252,384.613,455.757,403.285z"/><path d="M342.609,192.271c11.776,0,21.333-9.557,21.333-21.333s-9.557-21.333-21.333-21.333 c-11.776,0-21.333,9.557-21.333,21.333S330.833,192.271,342.609,192.271z"/><path d="M342.609,234.938c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333c11.776,0,21.333-9.557,21.333-21.333 S354.385,234.938,342.609,234.938z"/><path d="M299.943,192.271c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333s21.333-9.557,21.333-21.333 S311.719,192.271,299.943,192.271z"/><path d="M385.276,192.271c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333s21.333-9.557,21.333-21.333 S397.052,192.271,385.276,192.271z"/></g></g></g></svg>
                    Game
                </a>
                <a href="{{ url('/wishlist') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold transition-all" style="background-color: rgba(124,58,237,0.1) !important; color: #8B5CF6 !important;">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M6.75 6L7.5 5.25H16.5L17.25 6V19.3162L12 16.2051L6.75 19.3162V6ZM8.25 6.75V16.6838L12 14.4615L15.75 16.6838V6.75H8.25Z"/></svg>
                    Wishlist
                </a>
            </nav>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-full overflow-hidden relative">
        <header class="h-20 border-b border-white/5 flex items-center px-6 lg:px-8 z-30 flex-shrink-0" style="background-color: rgba(10,12,16,0.95) !important; backdrop-filter: blur(10px);">
            <div class="flex-1 flex justify-start">
                <div class="w-full max-w-md relative hidden md:block">
                    <input type="text" placeholder="Cari di wishlist..." class="w-full border border-white/10 text-sm !text-white px-5 py-2.5 rounded-full focus:outline-none focus:border-[#7C3AED] transition-all placeholder-gray-500 pl-11" style="background-color: #12151C !important;">
                </div>
            </div>
            <div class="flex-1 flex items-center justify-end gap-4 sm:gap-5">
                <a href="/cart" class="relative text-gray-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2 3H4.5L6.5 17H17M17 17C15.8954 17 15 17.8954 15 19C15 20.1046 15.8954 21 17 21C18.1046 21 19 20.1046 19 19C19 17.8954 18.1046 17 17 17ZM6.07142 14H18L21 5H4.78571M11 19C11 20.1046 10.1046 21 9 21C7.89543 21 7 20.1046 7 19C7 17.8954 7.89543 17 9 17C10.1046 17 11 17.8954 11 19Z"></path></svg>
                    <span id="globalCartBadge" class="absolute -top-1.5 -right-1.5 w-4 h-4 text-white text-[9px] font-bold flex items-center justify-center rounded-full hidden" style="background-color: #7C3AED !important;">0</span>
                </a>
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
                @endauth
            </div>
        </header>

        <div class="flex-1 overflow-y-auto hide-scrollbar flex flex-col xl:flex-row" style="background-color: #0A0C10 !important;">
            <main class="flex-1 p-6 lg:p-8 flex flex-col gap-6">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-white/5 pb-4">
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl font-bold text-white">Wishlist Saya</h1>
                        <span id="headerCount" class="text-xs font-bold px-2.5 py-1 rounded-md border border-purple-500/30" style="background-color: rgba(124,58,237,0.2) !important; color: #8B5CF6 !important;">0 Game</span>
                    </div>
                    
                    <div class="flex flex-wrap items-center gap-3 text-sm">
                        <label class="flex items-center gap-2 text-gray-400 cursor-pointer hover:text-white transition-colors">
                            <input type="checkbox" id="selectAll" class="gv-checkbox"> Pilih Semua
                        </label>
                        <div class="w-px h-4 bg-white/10 mx-1"></div>
                        <button onclick="removeSelectedWishlist()" class="flex items-center gap-1.5 text-gray-400 hover:text-red-400 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Hapus Terpilih
                        </button>
                    </div>
                </div>
                
                <div id="wishlistPageGrid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 2xl:grid-cols-5 gap-5"></div>
            </main>

            <aside class="w-full xl:w-[320px] p-6 lg:p-8 flex-shrink-0 border-l border-white/5 flex flex-col gap-8 border-t xl:border-t-0" style="background-color: #0A0C10 !important;">
                <div class="p-5 rounded-2xl" style="background-color: #12151C !important; border: 1px solid rgba(255,255,255,0.05);">
                    <h2 class="font-bold text-white text-lg mb-5 border-b border-white/5 pb-3">Ringkasan Wishlist</h2>
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-center text-sm"><span class="text-gray-400">Total Game</span><span class="text-white font-bold" id="summaryCount">0</span></div>
                        <div class="flex justify-between items-center text-sm"><span class="text-gray-400">Total Harga</span><span class="text-white font-bold" id="summaryTotal">Rp 0</span></div>
                    </div>
                    <button onclick="beliTerpilih(this)" class="w-full font-bold py-3 rounded-xl transition-all flex items-center justify-center gap-2 group border" style="background-color: rgba(124,58,237,0.1) !important; color: #8B5CF6 !important; border-color: rgba(124,58,237,0.3) !important;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2 3H4.5L6.5 17H17M17 17C15.8954 17 15 17.8954 15 19C15 20.1046 15.8954 21 17 21C18.1046 21 19 20.1046 19 19C19 17.8954 18.1046 17 17 17ZM6.07142 14H18L21 5H4.78571M11 19C11 20.1046 10.1046 21 9 21C7.89543 21 7 20.1046 7 19C7 17.8954 7.89543 17 9 17C10.1046 17 11 17.8954 11 19Z"></path></svg> Beli Terpilih
                    </button>
                </div>
            </aside>
        </div>
    </div>


    {{-- LOGIN MODAL --}}
    <div id="loginModal" class="hidden fixed inset-0 z-[250] flex items-center justify-center bg-black/90 backdrop-blur-md transition-opacity duration-300">
        <div class="bg-[#12151C] p-8 rounded-2xl border border-white/10 shadow-[0_0_50px_rgba(124,58,237,0.1)] w-full max-w-md relative">
            <button onclick="document.getElementById('loginModal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-white transition-colors">✕</button>
            <h2 class="text-2xl font-black text-white text-center mb-2 tracking-wide uppercase">AKSES DITOLAK</h2>
            <p class="text-gray-400 text-center text-sm mb-6">Kamu harus login terlebih dahulu.</p>
            <a href="{{ url('/login') }}" class="block w-full text-center text-white font-bold py-3 rounded-xl transition-all" style="background-color: #7C3AED !important;">LOGIN SEKARANG</a>
        </div>
    </div>

    {{-- SCRIPT KERANJANG REAL-TIME UNTUK WISHLIST --}}
    <script>
        const gameDatabase = {!! isset($games) ? (method_exists($games, 'items') ? json_encode($games->items()) : json_encode($games)) : '[]' !!};
        
        window.removeFromWishlist = function(gameId) {
            let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
            wishlist = wishlist.filter(id => id != gameId && id !== String(gameId));
            localStorage.setItem('wishlist', JSON.stringify(wishlist));
        };

        function renderWishlistPage() {
            const grid = document.getElementById('wishlistPageGrid');
            let wishlistIds = JSON.parse(localStorage.getItem('wishlist')) || [];
            if(wishlistIds.length === 0) {
                grid.innerHTML = `<div class="col-span-full flex flex-col items-center justify-center py-20 text-gray-500"><p class="text-lg font-medium text-white mb-1">Wishlist Kosong</p></div>`;
                document.getElementById('headerCount').innerText = '0 Game'; document.getElementById('summaryCount').innerText = '0'; document.getElementById('summaryTotal').innerText = 'Rp 0';
                return;
            }

            let html = '';
            gameDatabase.forEach(game => {
                if (wishlistIds.includes(game.id) || wishlistIds.includes(game.id.toString())) {
                    let avg_rating = game.reviews && game.reviews.length > 0 ? (game.reviews.reduce((a,b) => a + parseInt(b.rating), 0) / game.reviews.length).toFixed(1) : '0';
                    let priceStr = game.price == 0 ? 'Gratis' : 'Rp ' + parseInt(game.price).toLocaleString('id-ID');
                    let imagePath = game.image ? ('/assets/' + game.image) : '/assets/no-image.jpg';
                    html += `
                    <div class="rounded-xl overflow-hidden hover-card flex flex-col relative group" style="background-color: #12151C !important; border: 1px solid rgba(255,255,255,0.05);">
                        <input type="checkbox" class="wishlist-item-checkbox gv-checkbox absolute top-3 left-3 z-10 shadow-lg" data-price="${game.price}" data-id="${game.id}">
                        <button onclick="removeFromWishlist(${game.id}); setTimeout(renderWishlistPage, 100);" class="absolute top-3 right-3 z-10 w-8 h-8 bg-black/50 backdrop-blur-sm rounded-full flex items-center justify-center transition-all shadow-lg border border-white/10" style="color: #8B5CF6 !important;">✕</button>
                        <div class="relative aspect-[3/4] overflow-hidden bg-black cursor-pointer" onclick="window.location.href='/game/${game.id}'">
                            <img src="${imagePath}" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 transition-transform duration-500 group-hover:scale-105">
                        </div>
                        <div class="p-4 flex-1 flex flex-col relative" style="background-color: #12151C !important;">
                            <h3 class="font-bold text-white text-base leading-tight mb-1 line-clamp-1">${game.name}</h3>
                            <p class="mt-auto font-bold text-white">${priceStr}</p>
                            <div class="flex items-center gap-2 mt-4 pt-4 border-t border-white/5">
                                <button onclick="tambahSatuKeKeranjang(${game.id}, this)" class="flex-1 bg-white/5 hover:bg-white/10 text-white font-medium py-2 rounded-lg flex justify-center items-center gap-2 transition-colors text-sm">Masuk Keranjang</button>
                            </div>
                        </div>
                    </div>`;
                }
            });
            grid.innerHTML = html; document.getElementById('headerCount').innerText = wishlistIds.length + ' Game'; attachCheckboxListeners();
        }

        function attachCheckboxListeners() {
            const selectAll = document.getElementById('selectAll');
            const itemCheckboxes = document.querySelectorAll('.wishlist-item-checkbox');
            const summaryCount = document.getElementById('summaryCount');
            const summaryTotal = document.getElementById('summaryTotal');

            function updateSummary() {
                let count = 0; let total = 0;
                itemCheckboxes.forEach(cb => { if (cb.checked) { count++; total += parseInt(cb.getAttribute('data-price')) || 0; } });
                summaryCount.innerText = count; summaryTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
                if (selectAll && itemCheckboxes.length > 0) selectAll.checked = (count === itemCheckboxes.length);
            }
            if (selectAll) { selectAll.addEventListener('change', function(e) { itemCheckboxes.forEach(cb => cb.checked = e.target.checked); updateSummary(); }); }
            itemCheckboxes.forEach(cb => cb.addEventListener('change', updateSummary));
        }

        window.removeSelectedWishlist = function() {
            const checkboxes = document.querySelectorAll('.wishlist-item-checkbox:checked');
            if(checkboxes.length === 0) { alert("Pilih minimal satu game."); return; }
            if(confirm("Yakin ingin menghapus game yang dipilih?")) { checkboxes.forEach(cb => window.removeFromWishlist(cb.getAttribute('data-id'))); setTimeout(renderWishlistPage, 100); }
        };

        // FUNGSI KERANJANG REAL-TIME
        window.openCart = function() {
            document.getElementById('cartOverlay').classList.remove('hidden');
            setTimeout(() => document.getElementById('cartOverlay').classList.remove('opacity-0'), 10);
            document.getElementById('premiumCartSidebar').classList.remove('translate-x-full');
            
            fetch('/cart/get', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => renderPremiumCart(data))
            .catch(err => { document.getElementById('premiumCartContent').innerHTML = '<p class="text-center text-red-500 mt-10">Gagal memuat keranjang.</p>'; });
        }

        window.closeCart = function() {
            document.getElementById('premiumCartSidebar').classList.add('translate-x-full');
            document.getElementById('cartOverlay').classList.add('opacity-0');
            setTimeout(() => document.getElementById('cartOverlay').classList.add('hidden'), 300);
        }

        function renderPremiumCart(data) {
            let content = ''; let total = 0; let count = 0;
            let items = Array.isArray(data) ? data : (data.data || data.cart || []);
            
            if (items.length === 0) {
                content = `<div class="flex flex-col items-center justify-center h-full text-gray-500 mt-20"><p>Keranjang kosong.</p></div>`;
            } else {
                items.forEach(item => {
                    let name = item.name || 'Game Title'; 
                    let price = parseInt(item.price) || 0;
                    
                    // GAMBAR MENGAMBIL LANGSUNG DARI CONTROLLER YANG SUDAH DIPERBAIKI
                    let imagePath = item.image; 
                    let cartId = item.cart_id; // ID ASLI DARI DATABASE
                    
                    total += price; count++;
                    
                    content += `<div class="flex gap-4 p-4 border border-white/5 rounded-xl relative group" style="background-color: #12151C !important;">
                        <img src="${imagePath}" onerror="this.src='/assets/no-image.jpg'" class="w-16 h-20 object-cover rounded-lg shadow-md">
                        <div class="flex-1 flex flex-col justify-center pr-6">
                            <h3 class="font-bold text-white text-sm line-clamp-1">${name}</h3>
                            <p class="font-bold text-sm mt-1" style="color: #FDE047 !important;">Rp ${price.toLocaleString('id-ID')}</p>
                        </div>
                        <button onclick="hapusDariKeranjang(${cartId})" class="absolute top-2 right-2 text-gray-500 hover:text-red-500 p-1" title="Hapus">✕</button>
                    </div>`;
                });
            }
            document.getElementById('premiumCartContent').innerHTML = content;
            document.getElementById('premiumCartTotal').innerText = 'Rp ' + total.toLocaleString('id-ID');
            let badge = document.getElementById('globalCartBadge');
            if(badge) { badge.innerText = count; if(count > 0) badge.classList.remove('hidden'); else badge.classList.add('hidden'); }
        }

        window.hapusDariKeranjang = function(cartId) {
            document.getElementById('premiumCartContent').innerHTML = '<p class="text-center text-gray-500 mt-10 animate-pulse">Menghapus item...</p>';
            fetch('/cart/remove', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' },
                body: JSON.stringify({ cart_id: cartId }) // PASTIKAN MENGIRIM CART ID
            }).then(() => {
                if(typeof updateGlobalCartBadge === 'function') updateGlobalCartBadge();
                if(typeof openCart === 'function') openCart();
            }).catch(() => {
                if(typeof openCart === 'function') openCart();
            });
        }

        window.hapusDariKeranjang = function(cartId) {
            document.getElementById('premiumCartContent').innerHTML = '<p class="text-center text-gray-500 mt-10 animate-pulse">Menghapus item...</p>';
            fetch('/cart/remove', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' },
                body: JSON.stringify({ cart_id: cartId, id: cartId })
            }).then(() => openCart()).catch(() => openCart());
        }

        window.beliTerpilih = function(btnElement) {
            let isLoggedIn = @json(Auth::check());
            if (!isLoggedIn) { document.getElementById('loginModal').classList.remove('hidden'); return; }

            const checkboxes = document.querySelectorAll('.wishlist-item-checkbox:checked');
            if(checkboxes.length === 0) { alert("Pilih minimal satu game."); return; }

            const originalContent = btnElement.innerHTML; btnElement.innerHTML = '<span class="animate-pulse">Memproses...</span>';
            const promises = Array.from(checkboxes).map(cb => {
                return fetch('/cart_process', {
                    method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' },
                    body: JSON.stringify({ game_id: cb.getAttribute('data-id'), action: 'add' })
                });
            });
            Promise.all(promises).then(() => { btnElement.innerHTML = originalContent; openCart(); }).catch(() => { btnElement.innerHTML = originalContent; openCart(); });
        };

        window.tambahSatuKeKeranjang = function(gameId, btnElement) {
            let isLoggedIn = @json(Auth::check());
            if (!isLoggedIn) { document.getElementById('loginModal').classList.remove('hidden'); return; }
            const originalContent = btnElement.innerHTML; btnElement.innerHTML = '<span class="animate-pulse text-xs">...</span>';
            fetch('/cart_process', {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' },
                body: JSON.stringify({ game_id: gameId, action: 'add' })
            }).then(() => { btnElement.innerHTML = originalContent; openCart(); }).catch(() => { btnElement.innerHTML = originalContent; openCart(); });
        };

        document.addEventListener('DOMContentLoaded', renderWishlistPage);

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
</body>
</html>