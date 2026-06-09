<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - GameVault</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;800;900&display=swap" rel="stylesheet">
    <style>
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#0A0C10] text-white flex items-center justify-center min-h-screen p-4 py-10" style="font-family: 'Inter', sans-serif;">
    
    <div class="bg-[#12151C] p-8 rounded-2xl border border-white/10 w-full max-w-md shadow-2xl relative my-auto">
        
        {{-- Logo Glow --}}
        <div class="flex justify-center mb-5">
            <div class="w-10 h-10 bg-purple-600 rounded-xl flex items-center justify-center rotate-45 shadow-[0_0_20px_rgba(124,58,237,0.5)]">
                <span class="font-black text-white -rotate-45 text-lg">G</span>
            </div>
        </div>
        
        <h2 class="text-2xl font-black text-center mb-1 tracking-wider uppercase text-white">BUAT AKUN BARU</h2>
        <p class="text-gray-400 text-center text-xs mb-6">Bergabunglah dan amankan lisensi game kamu</p>

        {{-- Penampil Pesan Error (Misal username/email sudah dipakai, atau password tidak cocok) --}}
        @if ($errors->any() || (session('msg') && session('status') == 'error'))
            <div class="mb-5 p-3 bg-red-500/10 border border-red-500/30 rounded-xl text-red-400 text-xs text-center font-bold">
                @if(session('msg'))
                    <p>⚠️ {{ session('msg') }}</p>
                @endif
                @foreach ($errors->all() as $error)
                    <p>⚠️ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Form Pendaftaran --}}
        <form action="{{ url('/register') }}" method="POST" class="space-y-4">
            @csrf
            
            {{-- Username --}}
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Username</label>
                <input type="text" name="username" required placeholder="Pilih username unik" value="{{ old('username') }}" 
                       class="w-full bg-[#0A0C10] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/50 transition-all">
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Alamat Email</label>
                <input type="email" name="email" required placeholder="contoh@email.com" value="{{ old('email') }}" 
                       class="w-full bg-[#0A0C10] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/50 transition-all">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Password --}}
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Password</label>
                    <input type="password" id="passwordInput" name="password" required minlength="8" placeholder="••••••••" 
                           class="w-full bg-[#0A0C10] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/50 transition-all">
                    
                    {{-- Password Strength Indicator --}}
                    <div class="mt-2 space-y-1.5">
                        <div class="flex gap-1">
                            <div id="bar1" class="h-1 flex-1 rounded-full bg-white/10 transition-all duration-300"></div>
                            <div id="bar2" class="h-1 flex-1 rounded-full bg-white/10 transition-all duration-300"></div>
                            <div id="bar3" class="h-1 flex-1 rounded-full bg-white/10 transition-all duration-300"></div>
                            <div id="bar4" class="h-1 flex-1 rounded-full bg-white/10 transition-all duration-300"></div>
                        </div>
                        <p id="strengthText" class="text-[10px] font-bold tracking-wider uppercase text-gray-500"></p>
                    </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Ulangi Password</label>
                    <input type="password" name="confirm_password" required minlength="8" placeholder="••••••••" 
                           class="w-full bg-[#0A0C10] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/50 transition-all">
                </div>
            </div>

            {{-- Tombol Submit --}}
            <div class="pt-4">
                <button type="submit" class="w-full py-3.5 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl transition-all tracking-widest uppercase text-xs shadow-[0_0_15px_rgba(124,58,237,0.3)] hover:shadow-[0_0_25px_rgba(124,58,237,0.5)]">
                    DAFTAR SEKARANG
                </button>
            </div>
        </form>

        {{-- Footer Link --}}
        <div class="mt-6 text-center border-t border-white/5 pt-5">
            <p class="text-xs text-gray-500">
                Sudah punya lisensi akun? 
                <a href="{{ url('/login') }}" class="text-purple-400 hover:text-white font-bold transition-colors">Masuk di sini</a>
            </p>
        </div>
        
    </div>

    {{-- Password Strength Checker Script --}}
    <script>
        const passwordInput = document.getElementById('passwordInput');
        const bar1 = document.getElementById('bar1');
        const bar2 = document.getElementById('bar2');
        const bar3 = document.getElementById('bar3');
        const bar4 = document.getElementById('bar4');
        const strengthText = document.getElementById('strengthText');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;

            // Reset bars
            [bar1, bar2, bar3, bar4].forEach(bar => {
                bar.className = 'h-1 flex-1 rounded-full bg-white/10 transition-all duration-300';
            });

            if (password.length === 0) {
                strengthText.textContent = '';
                return;
            }

            // Check criteria
            if (password.length >= 8) strength++;
            if (password.length >= 12) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/\d/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;

            // Update UI based on strength
            if (strength <= 2) {
                // Weak
                bar1.classList.add('bg-red-500', 'shadow-[0_0_8px_rgba(239,68,68,0.5)]');
                strengthText.textContent = '⚠️ Lemah';
                strengthText.className = 'text-[10px] font-bold tracking-wider uppercase text-red-400';
            } else if (strength <= 3) {
                // Medium
                bar1.classList.add('bg-yellow-500', 'shadow-[0_0_8px_rgba(234,179,8,0.5)]');
                bar2.classList.add('bg-yellow-500', 'shadow-[0_0_8px_rgba(234,179,8,0.5)]');
                strengthText.textContent = '⚡ Sedang';
                strengthText.className = 'text-[10px] font-bold tracking-wider uppercase text-yellow-400';
            } else if (strength === 4) {
                // Strong
                bar1.classList.add('bg-green-500', 'shadow-[0_0_8px_rgba(34,197,94,0.5)]');
                bar2.classList.add('bg-green-500', 'shadow-[0_0_8px_rgba(34,197,94,0.5)]');
                bar3.classList.add('bg-green-500', 'shadow-[0_0_8px_rgba(34,197,94,0.5)]');
                strengthText.textContent = '✅ Kuat';
                strengthText.className = 'text-[10px] font-bold tracking-wider uppercase text-green-400';
            } else {
                // Very Strong
                bar1.classList.add('bg-purple-500', 'shadow-[0_0_10px_rgba(168,85,247,0.6)]');
                bar2.classList.add('bg-purple-500', 'shadow-[0_0_10px_rgba(168,85,247,0.6)]');
                bar3.classList.add('bg-purple-500', 'shadow-[0_0_10px_rgba(168,85,247,0.6)]');
                bar4.classList.add('bg-purple-500', 'shadow-[0_0_10px_rgba(168,85,247,0.6)]');
                strengthText.textContent = '🔒 Sangat Kuat';
                strengthText.className = 'text-[10px] font-bold tracking-wider uppercase text-purple-400';
            }
        });
    </script>
</body>
</html>
