<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $game ? 'Edit Game' : 'Tambah Game Baru' }} - Admin GameVault</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <style>
        body { background: #0A0C10; color: white; font-family: 'Inter', sans-serif; }
        input[type="file"]::-webkit-file-upload-button {
            background: #1a1a1a; color: #9ca3af; border: 1px solid #333;
            padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: 12px;
        }
        input[type="file"]::-webkit-file-upload-button:hover { background: #222; color: white; }
    </style>
</head>
<body class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-[#0A0C10] border-r border-white/5 flex flex-col fixed top-0 left-0 h-full z-20">
        <div class="p-6 border-b border-white/5">
            <a href="/admin/dashboard" class="flex items-center gap-3">
                <svg class="w-7 h-7 fill-current" viewBox="0 0 512.549 512.549" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-1)"><g><g><path d="M214.609,213.605h-21.333v-21.333c0-11.782-9.551-21.333-21.333-21.333c-11.782,0-21.333,9.551-21.333,21.333v21.333 h-21.333c-11.782,0-21.333,9.551-21.333,21.333c0,11.782,9.551,21.333,21.333,21.333h21.333v21.333 c0,11.782,9.551,21.333,21.333,21.333c11.782,0,21.333-9.551,21.333-21.333v-21.333h21.333c11.782,0,21.333-9.551,21.333-21.333 C235.943,223.156,226.391,213.605,214.609,213.605z"/><path d="M500.924,269.309c-12.915-49.866-33.027-100.133-53.035-141.855c-0.273-1.775-1.598-7.188-2.052-8.96 c-1.151-4.496-2.174-7.968-3.373-11.107c-3.242-8.489-6.404-13.576-15.335-16.973l-62.11-23.598 c-12.051-4.584-25.525-2.901-36.12,4.506l-2.105,1.472l-1.696,1.93c-1.745,1.985-4.607,5.115-7.619,8.168 c-0.822,0.829-0.822,0.829-1.629,1.624c-0.394,0.386-0.773,0.751-1.132,1.091H200.334c-1.075-1.142-1.075-1.142-1.908-2.056 c-2.723-3.006-5.302-6.099-6.856-8.047l-1.925-2.413l-2.53-1.768c-10.596-7.408-24.07-9.09-36.128-4.503L88.895,90.411 c-8.969,3.412-12.121,8.51-15.348,17.028c-1.184,3.126-2.188,6.564-3.337,11.078c-0.4,1.572-1.694,6.865-1.941,7.831 c-19.259,38.796-41.47,92.992-54.698,143.469C-7.884,351.686-3.78,412.893,40.752,442.363c13.705,9.031,31.564,7.364,43.661-3.43 l73.894-66.253c6.541-5.872,14.782-9.057,23.284-9.057h152.832c8.502,0,16.743,3.185,23.274,9.048l73.866,66.228 c12.24,10.921,30.427,12.721,44.123,3.176C518.544,411.991,522.09,351.038,500.924,269.309z M455.757,403.285l-69.566-62.373 c-14.316-12.852-32.697-19.956-51.767-19.956H181.592c-19.07,0-37.45,7.104-51.777,19.965l-69.758,62.544 c-19.658-18.052-21.296-61.46-5.213-122.832c12.346-47.111,33.478-98.672,51.546-134.307c1.399-2.752,2.112-5.086,3.217-9.411 c0.319-1.249,1.62-6.572,1.952-7.876c0.16-0.629,0.314-1.22,0.461-1.772l50.992-19.374c1.186,1.381,2.463,2.836,3.793,4.303 c1.113,1.222,1.113,1.222,2.273,2.457c9.927,10.492,13.691,13.62,24.204,13.62h128c10.147,0,13.785-2.861,24.417-13.27 c1.094-1.079,1.094-1.079,2.155-2.148c1.719-1.742,3.365-3.468,4.858-5.073l51.321,19.499c0.151,0.56,0.308,1.159,0.471,1.797 c0.382,1.493,1.69,6.836,1.931,7.787c1.066,4.206,1.73,6.435,2.992,9.058c18.908,39.428,38.104,87.404,50.193,134.082 C475.42,341.016,474.252,384.613,455.757,403.285z"/><path d="M342.609,192.271c11.776,0,21.333-9.557,21.333-21.333s-9.557-21.333-21.333-21.333 c-11.776,0-21.333,9.557-21.333,21.333S330.833,192.271,342.609,192.271z"/><path d="M342.609,234.938c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333c11.776,0,21.333-9.557,21.333-21.333 S354.385,234.938,342.609,234.938z"/><path d="M299.943,192.271c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333s21.333-9.557,21.333-21.333 S311.719,192.271,299.943,192.271z"/><path d="M385.276,192.271c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333s21.333-9.557,21.333-21.333 S397.052,192.271,385.276,192.271z"/></g></g></g></svg>
                <div>
                    <p class="text-white font-black tracking-widest text-sm uppercase">GameVault</p>
                    <p class="text-purple-500 text-xs font-bold uppercase tracking-widest">Admin Panel</p>
                </div>
            </a>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-white transition-all text-sm font-medium">
                <svg class="w-5 h-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none"><path stroke="currentColor" stroke-width="2" d="M4 5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5ZM14 5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1V5ZM4 16a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3ZM14 13a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1v-6Z"/></svg> Dashboard
            </a>
            <a href="/admin/games" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-purple-500/10 text-purple-400 border border-purple-500/20 text-sm font-bold">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 512.549 512.549" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-1)"><g><g><path d="M214.609,213.605h-21.333v-21.333c0-11.782-9.551-21.333-21.333-21.333c-11.782,0-21.333,9.551-21.333,21.333v21.333 h-21.333c-11.782,0-21.333,9.551-21.333,21.333c0,11.782,9.551,21.333,21.333,21.333h21.333v21.333 c0,11.782,9.551,21.333,21.333,21.333c11.782,0,21.333-9.551,21.333-21.333v-21.333h21.333c11.782,0,21.333-9.551,21.333-21.333 C235.943,223.156,226.391,213.605,214.609,213.605z"/><path d="M500.924,269.309c-12.915-49.866-33.027-100.133-53.035-141.855c-0.273-1.775-1.598-7.188-2.052-8.96 c-1.151-4.496-2.174-7.968-3.373-11.107c-3.242-8.489-6.404-13.576-15.335-16.973l-62.11-23.598 c-12.051-4.584-25.525-2.901-36.12,4.506l-2.105,1.472l-1.696,1.93c-1.745,1.985-4.607,5.115-7.619,8.168 c-0.822,0.829-0.822,0.829-1.629,1.624c-0.394,0.386-0.773,0.751-1.132,1.091H200.334c-1.075-1.142-1.075-1.142-1.908-2.056 c-2.723-3.006-5.302-6.099-6.856-8.047l-1.925-2.413l-2.53-1.768c-10.596-7.408-24.07-9.09-36.128-4.503L88.895,90.411 c-8.969,3.412-12.121,8.51-15.348,17.028c-1.184,3.126-2.188,6.564-3.337,11.078c-0.4,1.572-1.694,6.865-1.941,7.831 c-19.259,38.796-41.47,92.992-54.698,143.469C-7.884,351.686-3.78,412.893,40.752,442.363c13.705,9.031,31.564,7.364,43.661-3.43 l73.894-66.253c6.541-5.872,14.782-9.057,23.284-9.057h152.832c8.502,0,16.743,3.185,23.274,9.048l73.866,66.228 c12.24,10.921,30.427,12.721,44.123,3.176C518.544,411.991,522.09,351.038,500.924,269.309z M455.757,403.285l-69.566-62.373 c-14.316-12.852-32.697-19.956-51.767-19.956H181.592c-19.07,0-37.45,7.104-51.777,19.965l-69.758,62.544 c-19.658-18.052-21.296-61.46-5.213-122.832c12.346-47.111,33.478-98.672,51.546-134.307c1.399-2.752,2.112-5.086,3.217-9.411 c0.319-1.249,1.62-6.572,1.952-7.876c0.16-0.629,0.314-1.22,0.461-1.772l50.992-19.374c1.186,1.381,2.463,2.836,3.793,4.303 c1.113,1.222,1.113,1.222,2.273,2.457c9.927,10.492,13.691,13.62,24.204,13.62h128c10.147,0,13.785-2.861,24.417-13.27 c1.094-1.079,1.094-1.079,2.155-2.148c1.719-1.742,3.365-3.468,4.858-5.073l51.321,19.499c0.151,0.56,0.308,1.159,0.471,1.797 c0.382,1.493,1.69,6.836,1.931,7.787c1.066,4.206,1.73,6.435,2.992,9.058c18.908,39.428,38.104,87.404,50.193,134.082 C475.42,341.016,474.252,384.613,455.757,403.285z"/><path d="M342.609,192.271c11.776,0,21.333-9.557,21.333-21.333s-9.557-21.333-21.333-21.333 c-11.776,0-21.333,9.557-21.333,21.333S330.833,192.271,342.609,192.271z"/><path d="M342.609,234.938c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333c11.776,0,21.333-9.557,21.333-21.333 S354.385,234.938,342.609,234.938z"/><path d="M299.943,192.271c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333s21.333-9.557,21.333-21.333 S311.719,192.271,299.943,192.271z"/><path d="M385.276,192.271c-11.776,0-21.333,9.557-21.333,21.333s9.557,21.333,21.333,21.333s21.333-9.557,21.333-21.333 S397.052,192.271,385.276,192.271z"/></g></g></g></svg> Kelola Game
            </a>
            <a href="/admin/transaksi" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-white transition-all text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg> Transaksi
            </a>
        </nav>
        <div class="p-4 border-t border-white/5">
            <a href="/" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-500 hover:text-white hover:bg-white/5 transition-all text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Kembali ke Store
            </a>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="ml-64 flex-1 p-8 lg:p-10">

        {{-- Header --}}
        <div class="mb-8 border-b border-white/5 pb-6">
            <div class="flex items-center gap-2 text-gray-500 text-sm mb-3">
                <a href="/admin/games" class="hover:text-purple-400 transition-colors">Kelola Game</a>
                <span>/</span>
                <span class="text-gray-300">{{ $game ? 'Edit Game' : 'Tambah Game Baru' }}</span>
            </div>
            <h1 class="text-3xl font-black text-white tracking-widest uppercase mb-1">
                {{ $game ? 'Edit Data Game' : 'Tambah Game Baru' }}
            </h1>
            <p class="text-gray-500 text-sm">
                {{ $game ? 'Perbarui informasi game yang sudah ada di katalog.' : 'Isi detail game baru untuk ditambahkan ke katalog GameVault.' }}
            </p>
        </div>

        {{-- Form --}}
        <form action="{{ $game ? '/admin/games/update/'.$game->id : '/admin/games/simpan' }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Kolom Kiri: Info Utama --}}
                <div class="lg:col-span-2 space-y-5">
                    <div class="bg-[#12151C] border border-white/5 rounded-2xl p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-1.5 h-6 bg-purple-500 rounded-full"></div>
                            <h2 class="text-white font-bold uppercase tracking-widest text-sm">Informasi Utama</h2>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Nama Game <span class="text-red-500">*</span></label>
                                <input type="text" name="name" value="{{ $game->name ?? '' }}" required
                                       placeholder="Contoh: Cyberpunk 2077"
                                       class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/30 transition-colors text-sm">
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Platform <span class="text-red-500">*</span></label>
                                    <input type="text" name="platform" value="{{ $game->platform ?? '' }}" required
                                           placeholder="PC, PlayStation, Xbox"
                                           class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/30 transition-colors text-sm">
                                    <p class="text-gray-600 text-xs mt-1">Pisahkan dengan koma jika lebih dari satu</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Genre <span class="text-red-500">*</span></label>
                                    <input type="text" name="genre" value="{{ $game->genre ?? '' }}" required
                                           placeholder="Action, RPG, Strategy..."
                                           class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/30 transition-colors text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Harga (Rp) <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm font-bold">Rp</span>
                                    <input type="number" name="price" value="{{ $game->price ?? '0' }}" required min="0"
                                           class="w-full pl-10 pr-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/30 transition-colors text-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#12151C] border border-white/5 rounded-2xl p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-1.5 h-6 bg-purple-500 rounded-full"></div>
                            <h2 class="text-white font-bold uppercase tracking-widest text-sm">Deskripsi & Spesifikasi</h2>
                        </div>
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Sinopsis Singkat</label>
                                <textarea name="synopsis" rows="2"
                                          placeholder="Ringkasan singkat tentang game ini..."
                                          class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/30 transition-colors text-sm resize-none">{{ $game->synopsis ?? '' }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Deskripsi Lengkap</label>
                                <textarea name="description" rows="5"
                                          placeholder="Deskripsi lengkap tentang gameplay, fitur, dan cerita game..."
                                          class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/30 transition-colors text-sm resize-none">{{ $game->description ?? '' }}</textarea>
                            </div>
                            
                            <div class="pt-4 border-t border-white/5">
                                <p class="text-xs font-bold text-purple-400 uppercase tracking-widest mb-3">System Requirements (Khusus Game PC)</p>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Spesifikasi Minimum</label>
                                        <textarea name="sys_req_min" rows="5"
                                                  placeholder="OS: Windows 10 64-bit&#10;CPU: Intel Core i3 / Ryzen 3&#10;RAM: 8 GB&#10;GPU: GTX 1050 / RX 560&#10;Storage: 50 GB"
                                                  class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-gray-300 placeholder-gray-600 focus:outline-none focus:border-purple-500 transition-colors text-sm resize-none leading-relaxed">{{ $game->sys_req_min ?? '' }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Spesifikasi Recommended</label>
                                        <textarea name="sys_req_rec" rows="5"
                                                  placeholder="OS: Windows 11 64-bit&#10;CPU: Intel Core i5 / Ryzen 5&#10;RAM: 16 GB&#10;GPU: RTX 3060 / RX 6600&#10;Storage: 50 GB SSD"
                                                  class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-gray-300 placeholder-gray-600 focus:outline-none focus:border-purple-500 transition-colors text-sm resize-none leading-relaxed">{{ $game->sys_req_rec ?? '' }}</textarea>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-xs mt-2">*Kosongkan jika game eksklusif konsol.</p>
                            </div>
                        </div>
                    </div>

                    {{-- Kotak Galeri Media (Sekarang ada DI DALAM kolom kiri) --}}
                    <div class="bg-[#12151C] border border-white/5 rounded-2xl p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-1.5 h-6 bg-pink-500 rounded-full"></div>
                            <h2 class="text-white font-bold uppercase tracking-widest text-sm">Media Galeri Tambahan</h2>
                        </div>
                        <div class="space-y-5">
                            @if($game && $game->galleries && $game->galleries->where('type', 'image')->count() > 0)
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Gambar Galeri Saat Ini</label>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    @foreach($game->galleries->where('type', 'image') as $img)
                                    <div id="gallery-item-{{ $img->id }}" class="relative group aspect-[16/9] rounded-xl overflow-hidden border border-white/10 bg-black transition-all duration-300">
                                        <img id="preview_gal_{{ $img->id }}" src="{{ asset('assets/galleries/' . $img->path) }}" class="w-full h-full object-cover transition-all group-hover:opacity-40">
                                        
                                        {{-- Overlay Tombol Aksi --}}
                                        <div class="absolute top-2 right-2 flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                            {{-- Tombol Ubah --}}
                                            <button type="button" onclick="document.getElementById('replace_gal_{{ $img->id }}').click()" title="Ganti Gambar" class="w-7 h-7 bg-blue-500/90 hover:bg-blue-600 text-white rounded-lg flex items-center justify-center shadow-md backdrop-blur-sm transition-colors">
                                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="m3.99 16.854-1.314 3.504a.75.75 0 0 0 .966.965l3.503-1.314a3 3 0 0 0 1.068-.687L18.36 9.175s-.354-1.061-1.414-2.122c-1.06-1.06-2.122-1.414-2.122-1.414L4.677 15.786a3 3 0 0 0-.687 1.068zm12.249-12.63 1.383-1.383c.248-.248.579-.406.925-.348.487.08 1.232.322 1.934 1.025.703.703.945 1.447 1.025 1.934.058.346-.1.677-.348.925L19.774 7.76s-.353-1.06-1.414-2.12c-1.06-1.062-2.121-1.415-2.121-1.415z"/></svg>
                                            </button>
                                            
                                            {{-- Tombol Hapus --}}
                                            <button type="button" onclick="confirmDeleteGallery('{{ $img->id }}')" title="Hapus Gambar" class="w-7 h-7 bg-red-500/90 hover:bg-red-600 text-white rounded-lg flex items-center justify-center shadow-md backdrop-blur-sm transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                        
                                        {{-- Hidden Input untuk Edit --}}
                                        <input type="file" name="replace_gallery[{{ $img->id }}]" id="replace_gal_{{ $img->id }}" accept="image/*" class="hidden" onchange="previewGalleryImage(this, 'preview_gal_{{ $img->id }}')">
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Tambahkan Gambar Galeri Baru (Opsional)</label>
                                <input type="file" id="new-gallery-input" name="gallery_images[]" multiple accept="image/*"
                                       class="w-full text-sm text-gray-400 bg-white/5 border border-white/10 rounded-xl px-3 py-2 cursor-pointer focus:outline-none focus:border-pink-500 transition-colors">
                                <p class="text-gray-600 text-xs mt-2">Bisa pilih/blok maksimal 10 gambar sekaligus. Format: JPG, PNG, WEBP.</p>
                                
                                {{-- Preview Container untuk Upload Baru --}}
                                <div id="new-gallery-preview" class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4 hidden">
                                    {{-- JS akan memasukkan preview gambar di sini --}}
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Link Video Trailer YouTube (Opsional)</label>
                                @php
                                    $videoUrl = '';
                                    if ($game && $game->galleries) {
                                        $video = $game->galleries->where('type', 'video')->first();
                                        if ($video) $videoUrl = $video->path;
                                    }
                                @endphp
                                <input type="url" name="gallery_video" value="{{ $videoUrl }}" placeholder="Contoh: https://www.youtube.com/watch?v=..."
                                       class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500/30 transition-colors text-sm">
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Kolom Kanan: Cover & Aksi --}}
                <div class="space-y-5">
                    <div class="bg-[#12151C] border border-white/5 rounded-2xl p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-1.5 h-6 bg-yellow-500 rounded-full"></div>
                            <h2 class="text-white font-bold uppercase tracking-widest text-sm">Cover Game</h2>
                        </div>

                        @if($game && $game->image)
                            <div class="mb-4">
                                <p class="text-xs text-gray-500 mb-2 uppercase tracking-widest font-bold">Cover Saat Ini <span class="text-purple-400 lowercase font-normal ml-1">(akan berubah saat file baru dipilih)</span></p>
                                <img id="image-preview" src="{{ asset('assets/' . $game->image) }}"
                                     class="w-full aspect-[3/4] object-cover rounded-xl border border-white/10"
                                     alt="{{ $game->name }}">
                            </div>
                        @else
                            <div id="preview-container" class="mb-4 hidden">
                                <p class="text-xs text-gray-500 mb-2 uppercase tracking-widest font-bold">Preview</p>
                                <img id="image-preview" src="" class="w-full aspect-[3/4] object-cover rounded-xl border border-white/10" alt="Preview">
                            </div>
                            <div id="placeholder" class="mb-4 w-full aspect-[3/4] bg-white/5 border-2 border-dashed border-white/10 rounded-xl flex flex-col items-center justify-center text-gray-600">
                                <svg class="w-10 h-10 mb-2 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="m3.99 16.854-1.314 3.504a.75.75 0 0 0 .966.965l3.503-1.314a3 3 0 0 0 1.068-.687L18.36 9.175s-.354-1.061-1.414-2.122c-1.06-1.06-2.122-1.414-2.122-1.414L4.677 15.786a3 3 0 0 0-.687 1.068zm12.249-12.63 1.383-1.383c.248-.248.579-.406.925-.348.487.08 1.232.322 1.934 1.025.703.703.945 1.447 1.025 1.934.058.346-.1.677-.348.925L19.774 7.76s-.353-1.06-1.414-2.12c-1.06-1.062-2.121-1.415-2.121-1.415z"/></svg>
                                <p class="text-xs">Preview cover</p>
                            </div>
                        @endif

                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">
                            {{ $game ? 'Ganti Cover (Opsional)' : 'Upload Cover' }} {{ !$game ? '*' : '' }}
                        </label>
                        <input type="file" name="image" accept="image/*" id="image-input"
                               {{ $game ? '' : 'required' }}
                               class="w-full text-sm text-gray-400 bg-white/5 border border-white/10 rounded-xl px-3 py-2 cursor-pointer focus:outline-none focus:border-purple-500 transition-colors">
                        <p class="text-gray-600 text-xs mt-2">Format: JPG, PNG, WEBP. Rasio 3:4 direkomendasikan.</p>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="bg-[#12151C] border border-white/5 rounded-2xl p-6 space-y-3">
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 px-5 py-3.5 bg-[#7C3AED] text-white font-black rounded-xl hover:brightness-110 hover:-translate-y-0.5 transition-all text-sm shadow-lg shadow-purple-500/20">
                            @if($game)
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="m3.99 16.854-1.314 3.504a.75.75 0 0 0 .966.965l3.503-1.314a3 3 0 0 0 1.068-.687L18.36 9.175s-.354-1.061-1.414-2.122c-1.06-1.06-2.122-1.414-2.122-1.414L4.677 15.786a3 3 0 0 0-.687 1.068zm12.249-12.63 1.383-1.383c.248-.248.579-.406.925-.348.487.08 1.232.322 1.934 1.025.703.703.945 1.447 1.025 1.934.058.346-.1.677-.348.925L19.774 7.76s-.353-1.06-1.414-2.12c-1.06-1.062-2.121-1.415-2.121-1.415z"/></svg> Simpan Perubahan
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg> Tambahkan Game
                            @endif
                        </button>
                        <a href="/admin/games"
                           class="w-full flex items-center justify-center gap-2 px-5 py-3 bg-transparent border border-white/10 text-gray-400 font-bold rounded-xl hover:border-red-500 hover:text-red-500 active:border-red-600 active:text-red-600 transition-all text-sm">
                toast.classList.remove('hidden');
                
                // Trigger reflow
                void toast.offsetWidth;
                
                toast.classList.remove('translate-y-20', 'opacity-0');
                
                setTimeout(() => {
                    toast.classList.add('translate-y-20', 'opacity-0');
                    setTimeout(() => toast.classList.add('hidden'), 300);
                }, 3000);
            }
        }

        // Preview gambar galeri yang di-edit secara spesifik
        function previewGalleryImage(input, previewId) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById(previewId);
                    if (preview) {
                        preview.src = e.target.result;
                    }
                }
                reader.readAsDataURL(file);
            }
        }

        // Preview upload gambar galeri baru (Multiple)
        const newGalleryInput = document.getElementById('new-gallery-input');
        if (newGalleryInput) {
            newGalleryInput.addEventListener('change', function(e) {
                const previewContainer = document.getElementById('new-gallery-preview');
                previewContainer.innerHTML = ''; // Hapus preview lama
                
                if (this.files.length > 0) {
                    previewContainer.classList.remove('hidden');
                    
                    Array.from(this.files).forEach((file) => {
                        if (!file.type.match('image.*')) return;
                        
                        const reader = new FileReader();
                        reader.onload = function(ev) {
                            const div = document.createElement('div');
                            div.className = 'relative aspect-[16/9] rounded-xl overflow-hidden border border-pink-500/50 bg-black animate-[pulse_0.5s_ease-out_1]';
                            div.innerHTML = `
                                <img src="${ev.target.result}" class="w-full h-full object-cover">
                                <div class="absolute top-2 right-2 bg-pink-500 text-white text-[10px] font-bold px-2 py-1 rounded-md shadow-lg tracking-widest uppercase">Baru</div>
                            `;
                            previewContainer.appendChild(div);
                        };
                        reader.readAsDataURL(file);
                    });
                } else {
                    previewContainer.classList.add('hidden');
                }
            });
        }

        // Preview cover utama sebelum upload (Dengan Cropper.js)
        let cropper;
        const input = document.getElementById('image-input');
        const cropperModal = document.getElementById('cropperModal');
        const imageToCrop = document.getElementById('imageToCrop');
        const btnCrop = document.getElementById('btnCrop');
        const btnCancelCrop = document.getElementById('btnCancelCrop');

        if (input) {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (!file) return;
                
                const reader = new FileReader();
                reader.onload = function(ev) {
                    imageToCrop.src = ev.target.result;
                    cropperModal.classList.remove('hidden');
                    
                    if (cropper) { cropper.destroy(); }
                    
                    cropper = new Cropper(imageToCrop, {
                        aspectRatio: 3 / 4,
                        viewMode: 1,
                        background: false,
                        modal: true,
                        autoCropArea: 1,
                    });
                };
                reader.readAsDataURL(file);
            });
            
            btnCancelCrop.addEventListener('click', () => {
                cropperModal.classList.add('hidden');
                if (cropper) cropper.destroy();
                input.value = ''; // Reset input
            });

            btnCrop.addEventListener('click', () => {
                if (!cropper) return;
                
                const canvas = cropper.getCroppedCanvas({
                    width: 600,
                    height: 800
                });
                
                canvas.toBlob((blob) => {
                    const file = new File([blob], 'cover_cropped.jpg', { type: 'image/jpeg' });
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    input.files = dataTransfer.files; // Replace file in input
                    
                    // Update preview
                    const preview = document.getElementById('image-preview');
                    const container = document.getElementById('preview-container');
                    const placeholder = document.getElementById('placeholder');
                    if (preview) {
                        preview.src = canvas.toDataURL('image/jpeg');
                        if (container) container.classList.remove('hidden');
                        if (placeholder) placeholder.classList.add('hidden');
                    }
                    
                    cropperModal.classList.add('hidden');
                    cropper.destroy();
                }, 'image/jpeg', 0.9);
            });
        }
    </script>

</body>
</html>
