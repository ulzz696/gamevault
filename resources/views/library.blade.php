<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Game - GameVault</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505 !important; color: #FFFFFF; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .card-bg { background-color: #12151C; border: 1px solid rgba(255, 255, 255, 0.05); }
        .hover-card:hover { border-color: rgba(124, 58, 237, 0.5); box-shadow: 0 0 20px rgba(124, 58, 237, 0.15); }
    </style>
</head>
<body class="flex flex-col h-screen overflow-hidden antialiased selection:bg-purple-500 selection:text-white">

    {{-- NAVBAR ATAS --}}
    <header class="h-20 bg-[#0A0C10]/95 backdrop-blur-md border-b border-[#1f1f1f] flex items-center justify-between px-6 lg:px-8 z-30 flex-shrink-0">
        <a href="/" class="text-2xl font-black tracking-widest uppercase flex items-center gap-2">
            <span class="text-[#7C3AED]">🎮</span> GameVault
        </a>
        <div class="flex items-center gap-4">
            <a href="/" class="text-xs font-bold text-gray-400 hover:text-white transition-colors uppercase tracking-widest border border-white/10 px-4 py-2 rounded-xl hover:bg-white/5">Kembali ke Store</a>
            <div class="flex items-center gap-3 bg-[#12151C] border border-[#1f1f1f] py-1.5 pl-1.5 pr-4 rounded-full">
                @if(Auth::user()->foto)
                    <img src="{{ asset('assets/profile/' . Auth::user()->foto) }}" class="w-8 h-8 rounded-full object-cover border border-purple-500/50">
                @else
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold text-white bg-gradient-to-br from-[#7C3AED] to-[#4C1D95]">{{ strtoupper(substr(Auth::user()->username ?? 'U', 0, 1)) }}</div>
                @endif
                <span class="text-sm font-bold text-white">{{ Auth::user()->username }}</span>
            </div>
        </div>
    </header>

    <div class="flex-1 flex overflow-hidden">
        {{-- SIDEBAR KIRI (Navigasi Akun ala referensi gambar) --}}
        <aside class="w-[240px] flex-shrink-0 border-r border-[#1f1f1f] hidden lg:flex flex-col bg-[#0A0C10] p-6 space-y-2">
            <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-2 pl-4">Akun Saya</p>
            <a href="/profil" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-[#12151C] hover:text-white transition-all text-sm font-medium">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><g><g><path d="M80,71.2V74c0,3.3-2.7,6-6,6H26c-3.3,0-6-2.7-6-6v-2.8c0-7.3,8.5-11.7,16.5-15.2c0.3-0.1,0.5-0.2,0.8-0.4 c0.6-0.3,1.3-0.3,1.9,0.1C42.4,57.8,46.1,59,50,59c3.9,0,7.6-1.2,10.8-3.2c0.6-0.4,1.3-0.4,1.9-0.1c0.3,0.1,0.5,0.2,0.8,0.4 C71.5,59.5,80,63.9,80,71.2z"/></g><g><ellipse cx="50" cy="36.5" rx="14.9" ry="16.5"/></g></g></svg> Profil & Keamanan
            </a>
            <a href="/library" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#7C3AED]/10 border border-[#7C3AED]/30 text-[#a78bfa] transition-all text-sm font-bold shadow-[0_0_15px_rgba(124,58,237,0.1)]">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 512.549 512.549" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-1)"><g><g><path d="M214.609,213.605h-21.333v-21.333c0-11.782-9.551-21.333-21.333-21.333c-11.782,0-21.333,9.551-21.333,21.333v21.333 h-21.333c-11.782,0-21.333,9.551-21.333,21.333c0,11.782,9.551,21.333,21.333,21.333h21.333v21.333 c0,11.782,9.551,21.333,21.333,21.333c11.782,0,21.333-9.551,21.333-21.333v-21.333h21.333c11.782,0,21.333-9.551,21.333-21.333 C235.943,223.156,226.391,213.605,214.609,213.605z"/><path d="M500.924,269.309c-12.915-49.866-33.027-100.133-53.035-141.855c-0.273-1.775-1.598-7.188-2.052-8.96 c-1.151-4.496-2.174-7.968-3.373-11.107c-3.242-8.489-6.404-13.576-15.335-16.973l-62.11-23.598 c-12.051-4.584-25.525-2.901-36.12,4.506l-2.105,1.472l-1.696,1.93c-1.745,1.985-4.607,5.115-7.619,8.168 c-0.822,0.829-0.822,0.829-1.629,1.624c-0.394,0.386-0.773,0.751-1.132,1.091H200.334c-1.075-1.142-1.075-1.142-1.908-2.056 c-2.723-3.006-5.302-6.099-6.856-8.047l-1.925-2.413l-2.53-1.768c-10.596-7.408-24.07-9.09-36.128-4.503L88.895,90.411 c-8.969,3.412-12.121,8.51-15.348,17.028c-1.184,3.126-2.188,6.564-3.337,11.078c-0.4,1.572-1.694,6.865-1.941,7.831 c-19.259,38.796-41.47,92.992-54.698,143.469C-7.884,351.686-3.78,412.893,40.752,442.363c13.705,9.031,31.564,7.364,43.661-3.43 l73.894-66.253c6.541-5.872,14.782-9.057,23.284-9.057h152.832c8.502,0,16.743,3.185,23.274,9.048l73.866,66.228 c12.24,10.921,30.427,12.721,44.123,3.176C518.544,411.991,522.09,351.038,500.924,269.309z M455.757,403.285l-69.566-62.373 c-14.316-12.852-32.697-19.956-51.767-19.956H181.592c-19.07,0-37.45,7.104-51.777,19.965l-69.758,62.544 c-19.658-18.052-21.296-61.46-5.213-122.832c12.346-47.111,33.478-98.672,51.546-134.307c1.399-2.752,2.112-5.086,3.217-9.411 c0.319-1.249,1.62-6.572,1.952-7.876c0.16-0.629,0.314-1.22,0.461-1.772l50.992-19.374c1.186,1.381,2.463,2.836,3.793,4.303 c1.113,1.222,1.113,1.222,2.273,2.457c9.927,10.492,13.691,13.62,24.204,13.62h128c10.147,0,13.785-2.861,24.417-13.27 c1.094-1.079,1.094-1.079,2.155-2.148c1.719-1.742,3.365-3.468,4.858-5.073l51.321,19.499c0.151,0.56,0.308,1.159,0.471,1.797 c0.382,1.493,1.69,6.836,1.931,7.787c1.066,4.206,1.73,6.435,2.992,9.058c18.908,39.428,38.104,87.404,50.193,134.082 C475.42,341.016,474.252,384.613,455.757,403.285z"/><path d="M342.609,192.271c11.776,0,21.333-9.557,21.333-21.333s-9.557-21.333-21.333-21.333 c-11.776,0-21.333,9.557-21.333,21.333S330.833,192.271,342.609,192.271z"/><path d="M342.609,234.938c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333c11.776,0,21.333-9.557,21.333-21.333 S354.385,234.938,342.609,234.938z"/><path d="M299.943,192.271c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333s21.333-9.557,21.333-21.333 S311.719,192.271,299.943,192.271z"/><path d="M385.276,192.271c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333s21.333-9.557,21.333-21.333 S397.052,192.271,385.276,192.271z"/></g></g></g></svg> Library Game
                <span class="ml-auto bg-[#7C3AED] text-white text-[10px] px-2 py-0.5 rounded-full">{{ $games->count() }}</span>
            </a>
            <a href="/orders" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-[#12151C] hover:text-white transition-all text-sm font-medium">
                <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="6" width="18" height="13" rx="2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M3 10H20.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M7 15H9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg> Riwayat Transaksi
            </a>
            <a href="/wishlist" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-[#12151C] hover:text-white transition-all text-sm font-medium">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M6.75 6L7.5 5.25H16.5L17.25 6V19.3162L12 16.2051L6.75 19.3162V6ZM8.25 6.75V16.6838L12 14.4615L15.75 16.6838V6.75H8.25Z"/></svg> Wishlist
            </a>
            <div class="mt-auto pt-6 border-t border-[#1f1f1f]">
                <a href="/logout" class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-500/10 transition-all text-sm font-medium">
                    <svg class="w-5 h-5 stroke-current" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 16.9998L21 11.9998M21 11.9998L16 6.99982M21 11.9998H9M12 16.9998C12 17.2954 12 17.4432 11.989 17.5712C11.8748 18.9018 10.8949 19.9967 9.58503 20.2571C9.45903 20.2821 9.31202 20.2985 9.01835 20.3311L7.99694 20.4446C6.46248 20.6151 5.69521 20.7003 5.08566 20.5053C4.27293 20.2452 3.60942 19.6513 3.26118 18.8723C3 18.288 3 17.5161 3 15.9721V8.02751C3 6.48358 3 5.71162 3.26118 5.12734C3.60942 4.3483 4.27293 3.75442 5.08566 3.49435C5.69521 3.29929 6.46246 3.38454 7.99694 3.55503L9.01835 3.66852C9.31212 3.70117 9.45901 3.71749 9.58503 3.74254C10.8949 4.00297 11.8748 5.09786 11.989 6.42843C12 6.55645 12 6.70424 12 6.99982" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg> Keluar Akun
                </a>
            </div>
        </aside>

        {{-- KONTEN UTAMA LIBRARY --}}
        <main class="flex-1 overflow-y-auto hide-scrollbar p-6 lg:p-10 bg-[#050505]">
            <div class="max-w-6xl mx-auto">
                
                {{-- Header Konten --}}
                <div class="mb-8">
                    <h1 class="text-3xl font-black text-white tracking-widest uppercase mb-1">Library Saya</h1>
                    <p class="text-gray-500 text-sm">Semua lisensi game yang sudah kamu beli tersimpan aman di sini.</p>
                </div>

                {{-- Baris Statistik Cepat --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-10">
                    <div class="bg-[#0d0d0d] border border-[#1f1f1f] p-5 rounded-2xl flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-2xl border border-purple-500/20"><svg class="w-6 h-6 fill-current" viewBox="0 0 512.549 512.549" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-1)"><g><g><path d="M214.609,213.605h-21.333v-21.333c0-11.782-9.551-21.333-21.333-21.333c-11.782,0-21.333,9.551-21.333,21.333v21.333 h-21.333c-11.782,0-21.333,9.551-21.333,21.333c0,11.782,9.551,21.333,21.333,21.333h21.333v21.333 c0,11.782,9.551,21.333,21.333,21.333c11.782,0,21.333-9.551,21.333-21.333v-21.333h21.333c11.782,0,21.333-9.551,21.333-21.333 C235.943,223.156,226.391,213.605,214.609,213.605z"/><path d="M500.924,269.309c-12.915-49.866-33.027-100.133-53.035-141.855c-0.273-1.775-1.598-7.188-2.052-8.96 c-1.151-4.496-2.174-7.968-3.373-11.107c-3.242-8.489-6.404-13.576-15.335-16.973l-62.11-23.598 c-12.051-4.584-25.525-2.901-36.12,4.506l-2.105,1.472l-1.696,1.93c-1.745,1.985-4.607,5.115-7.619,8.168 c-0.822,0.829-0.822,0.829-1.629,1.624c-0.394,0.386-0.773,0.751-1.132,1.091H200.334c-1.075-1.142-1.075-1.142-1.908-2.056 c-2.723-3.006-5.302-6.099-6.856-8.047l-1.925-2.413l-2.53-1.768c-10.596-7.408-24.07-9.09-36.128-4.503L88.895,90.411 c-8.969,3.412-12.121,8.51-15.348,17.028c-1.184,3.126-2.188,6.564-3.337,11.078c-0.4,1.572-1.694,6.865-1.941,7.831 c-19.259,38.796-41.47,92.992-54.698,143.469C-7.884,351.686-3.78,412.893,40.752,442.363c13.705,9.031,31.564,7.364,43.661-3.43 l73.894-66.253c6.541-5.872,14.782-9.057,23.284-9.057h152.832c8.502,0,16.743,3.185,23.274,9.048l73.866,66.228 c12.24,10.921,30.427,12.721,44.123,3.176C518.544,411.991,522.09,351.038,500.924,269.309z M455.757,403.285l-69.566-62.373 c-14.316-12.852-32.697-19.956-51.767-19.956H181.592c-19.07,0-37.45,7.104-51.777,19.965l-69.758,62.544 c-19.658-18.052-21.296-61.46-5.213-122.832c12.346-47.111,33.478-98.672,51.546-134.307c1.399-2.752,2.112-5.086,3.217-9.411 c0.319-1.249,1.62-6.572,1.952-7.876c0.16-0.629,0.314-1.22,0.461-1.772l50.992-19.374c1.186,1.381,2.463,2.836,3.793,4.303 c1.113,1.222,1.113,1.222,2.273,2.457c9.927,10.492,13.691,13.62,24.204,13.62h128c10.147,0,13.785-2.861,24.417-13.27 c1.094-1.079,1.094-1.079,2.155-2.148c1.719-1.742,3.365-3.468,4.858-5.073l51.321,19.499c0.151,0.56,0.308,1.159,0.471,1.797 c0.382,1.493,1.69,6.836,1.931,7.787c1.066,4.206,1.73,6.435,2.992,9.058c18.908,39.428,38.104,87.404,50.193,134.082 C475.42,341.016,474.252,384.613,455.757,403.285z"/><path d="M342.609,192.271c11.776,0,21.333-9.557,21.333-21.333s-9.557-21.333-21.333-21.333 c-11.776,0-21.333,9.557-21.333,21.333S330.833,192.271,342.609,192.271z"/><path d="M342.609,234.938c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333c11.776,0,21.333-9.557,21.333-21.333 S354.385,234.938,342.609,234.938z"/><path d="M299.943,192.271c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333s21.333-9.557,21.333-21.333 S311.719,192.271,299.943,192.271z"/><path d="M385.276,192.271c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333s21.333-9.557,21.333-21.333 S397.052,192.271,385.276,192.271z"/></g></g></g></svg></div>
                        <div>
                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest">Total Game</p>
                            <p class="text-2xl font-black text-white">{{ $games->count() }} <span class="text-xs font-normal text-gray-500">Lisensi</span></p>
                        </div>
                    </div>
                    <div class="bg-[#0d0d0d] border border-[#1f1f1f] p-5 rounded-2xl flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center border border-cyan-500/20"><svg class="w-6 h-6 fill-current" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M5.67326018,0 C6.0598595,0 6.37326018,0.31324366 6.37326018,0.699649298 L6.373,2.009 L13.89,2.009 L13.8901337,0.708141199 C13.8901337,0.321735562 14.2035343,0.00849190182 14.5901337,0.00849190182 C14.976733,0.00849190182 15.2901337,0.321735562 15.2901337,0.708141199 L15.29,2.009 L18,2.00901806 C19.1045695,2.00901806 20,2.90399995 20,4.00801605 L20,18.001002 C20,19.1050181 19.1045695,20 18,20 L2,20 C0.8954305,20 0,19.1050181 0,18.001002 L0,4.00801605 C0,2.90399995 0.8954305,2.00901806 2,2.00901806 L4.973,2.009 L4.97326018,0.699649298 C4.97326018,0.31324366 5.28666085,0 5.67326018,0 Z M1.4,7.742 L1.4,18.001002 C1.4,18.3322068 1.66862915,18.6007014 2,18.6007014 L18,18.6007014 C18.3313708,18.6007014 18.6,18.3322068 18.6,18.001002 L18.6,7.756 L1.4,7.742 Z M6.66666667,14.6186466 L6.66666667,16.284778 L5,16.284778 L5,14.6186466 L6.66666667,14.6186466 Z M10.8333333,14.6186466 L10.8333333,16.284778 L9.16666667,16.284778 L9.16666667,14.6186466 L10.8333333,14.6186466 Z M15,14.6186466 L15,16.284778 L13.3333333,16.284778 L13.3333333,14.6186466 L15,14.6186466 Z M6.66666667,10.6417617 L6.66666667,12.3078931 L5,12.3078931 L5,10.6417617 L6.66666667,10.6417617 Z M10.8333333,10.6417617 L10.8333333,12.3078931 L9.16666667,12.3078931 L9.16666667,10.6417617 L10.8333333,10.6417617 Z M15,10.6417617 L15,12.3078931 L13.3333333,12.3078931 L13.3333333,10.6417617 L15,10.6417617 Z M4.973,3.408 L2,3.40831666 C1.66862915,3.40831666 1.4,3.67681122 1.4,4.00801605 L1.4,6.343 L18.6,6.357 L18.6,4.00801605 C18.6,3.67681122 18.3313708,3.40831666 18,3.40831666 L15.29,3.408 L15.2901337,4.33697436 C15.2901337,4.72338 14.976733,5.03662366 14.5901337,5.03662366 C14.2035343,5.03662366 13.8901337,4.72338 13.8901337,4.33697436 L13.89,3.408 L6.373,3.408 L6.37326018,4.32848246 C6.37326018,4.7148881 6.0598595,5.02813176 5.67326018,5.02813176 C5.28666085,5.02813176 4.97326018,4.7148881 4.97326018,4.32848246 L4.973,3.408 Z"/></svg></div>
                        <div>
                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest">Terakhir Dibeli</p>
                            <p class="text-lg font-bold text-white">{{ $games->first() ? \Carbon\Carbon::parse($games->first()->tgl_beli)->format('d M Y') : '-' }}</p>
                        </div>
                    </div>
                    <div class="bg-[#0d0d0d] border border-[#1f1f1f] p-5 rounded-2xl flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-green-500/10 text-green-400 flex items-center justify-center border border-green-500/20"><svg class="w-6 h-6 fill-current" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M8 16L4.35009 13.3929C2.24773 11.8912 1 9.46667 1 6.88306V3L8 0L15 3V6.88306C15 9.46667 13.7523 11.8912 11.6499 13.3929L8 16ZM12.2071 5.70711L10.7929 4.29289L7 8.08579L5.20711 6.29289L3.79289 7.70711L7 10.9142L12.2071 5.70711Z"/></svg></div>
                        <div>
                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest">Status Keamanan</p>
                            <p class="text-lg font-bold text-green-400">Terenkripsi 100%</p>
                        </div>
                    </div>
                </div>

                {{-- Filter Bar ala referensi --}}
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6 pb-4 border-b border-[#1f1f1f]">
                    <div class="flex gap-6">
                        <button class="text-sm font-bold text-white border-b-2 border-[#7C3AED] pb-2">Semua Game</button>
                        <button class="text-sm font-medium text-gray-500 hover:text-white pb-2 transition-colors">Baru Dibeli</button>
                        <button class="text-sm font-medium text-gray-500 hover:text-white pb-2 transition-colors">Favorit</button>
                    </div>
                    <div class="relative w-full sm:w-64">
                        <input type="text" placeholder="Cari di library..." class="w-full bg-[#12151C] border border-[#1f1f1f] text-xs text-white px-4 py-2.5 rounded-lg focus:outline-none focus:border-[#7C3AED] transition-colors pl-9">
                        <svg class="w-3.5 h-3.5 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>

                {{-- Grid Koleksi Game --}}
                @if($games->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($games as $game)
                        <div class="bg-[#0d0d0d] rounded-2xl overflow-hidden hover-card cursor-pointer flex flex-col transition-all duration-300 group">
                            {{-- Cover Game --}}
                            <div class="relative aspect-[3/4] overflow-hidden bg-black border-b border-[#1f1f1f]">
                                {{-- Badge "Dimiliki" ala UI --}}
                                <div class="absolute top-3 right-3 z-10 bg-green-500/20 border border-green-500/50 text-green-400 text-[9px] font-bold px-2 py-1 rounded">DIBELI</div>
                                <img src="{{ asset('assets/' . $game->image) }}" onerror="this.src='/assets/no-image.jpg'" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500">
                            </div>
                            
                            {{-- Detail info game --}}
                            <div class="p-5 flex-1 flex flex-col">
                                <h3 class="font-bold text-white text-base leading-tight mb-1 line-clamp-1">{{ $game->name }}</h3>
                                <p class="text-[10px] text-gray-500 mb-4 mt-1">Dibeli pada: {{ \Carbon\Carbon::parse($game->tgl_beli)->format('d M Y') }}</p>
                                
                                {{-- Tombol Buka Lisensi (Action Realistis E-Commerce) --}}
                                <button onclick="bukaLisensi('{{ $game->name }}', '{{ strtoupper(substr(md5($game->id . auth()->user()->id . $game->tgl_beli), 0, 15)) }}')" class="mt-auto w-full text-center text-xs font-bold bg-[#1A1D24] text-white border border-white/10 hover:border-[#7C3AED] hover:bg-[#7C3AED]/20 py-3 rounded-xl transition-all tracking-wide">
                                    🔑 LIHAT LISENSI
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    {{-- Tampilan kalau kosong --}}
                    <div class="flex flex-col items-center justify-center py-20 text-center border border-dashed border-[#1f1f1f] rounded-2xl bg-[#0d0d0d]">
                        <span class="text-6xl mb-4 opacity-30">📦</span>
                        <h3 class="text-lg font-bold text-gray-300 mb-1">Library Kosong</h3>
                        <p class="text-gray-500 text-sm max-w-sm mb-6">Kamu belum melakukan pembelian game apapun.</p>
                        <a href="/" class="px-6 py-3 bg-[#7C3AED] hover:bg-[#6D28D9] text-white text-xs font-bold uppercase tracking-widest rounded-xl transition-all">Jelajahi Store</a>
                    </div>
                @endif

            </div>
        </main>
    </div>

    {{-- MODAL POPUP LISENSI KODE --}}
    <div id="lisensiModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm transition-opacity">
        <div class="bg-[#0d0d0d] p-8 rounded-2xl border border-white/10 shadow-[0_0_50px_rgba(124,58,237,0.2)] w-full max-w-md relative text-center">
            <button onclick="document.getElementById('lisensiModal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-500 hover:text-white">✕</button>
            <div class="text-4xl mb-4">🎁</div>
            <h2 class="text-xl font-bold text-white mb-1" id="lisensiGameName">Nama Game</h2>
            <p class="text-xs text-gray-400 mb-6">Gunakan kode lisensi ini untuk klaim game di platform terkait (Steam/Epic/Origin).</p>
            
            <div class="bg-[#050505] border border-[#1f1f1f] p-4 rounded-xl mb-6 relative group">
                <p id="lisensiCode" class="text-xl font-mono font-black text-[#a78bfa] tracking-widest">XXXXX-YYYYY-ZZZZZ</p>
            </div>
            
            <button onclick="salinKode()" class="w-full bg-[#7C3AED] hover:bg-[#6D28D9] text-white font-bold py-3 rounded-xl transition-all text-sm uppercase tracking-widest">
                📋 Salin Kode Lisensi
            </button>
        </div>
    </div>

    <script>
        // Logika sederhana untuk membuat kode unik tiruan berdasarkan ID
        function bukaLisensi(namaGame, kodeRaw) {
            // Format kode jadi XXXXX-XXXXX-XXXXX
            let formattedCode = kodeRaw.match(/.{1,5}/g).join('-');
            
            document.getElementById('lisensiGameName').innerText = namaGame;
            document.getElementById('lisensiCode').innerText = formattedCode;
            document.getElementById('lisensiModal').classList.remove('hidden');
        }

        function salinKode() {
            let kode = document.getElementById('lisensiCode').innerText;
            navigator.clipboard.writeText(kode);
            alert('Kode lisensi berhasil disalin: ' + kode);
        }
    </script>
</body>
</html>