<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP Email - GameVault</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505 !important; color: #FFFFFF; }
    </style>
</head>
<body class="flex flex-col min-h-screen antialiased">
    <main class="flex-1 flex items-center justify-center p-6">
        <div class="w-full max-w-md bg-[#12151C] rounded-2xl border border-white/10 p-8 shadow-2xl">
            <div class="text-center mb-6">
                <span class="text-4xl">🔐</span>
                <h1 class="text-xl font-black text-white uppercase tracking-widest mt-3">VERIFIKASI KODE OTP</h1>
                <p class="text-xs text-gray-500 mt-1">Kami telah mengirimkan 6-digit kode OTP ke email baru kamu (<span class="text-purple-400 font-bold">{{ session('pending_email') }}</span>).</p>
            </div>

            @if(session('msg'))
                <div class="p-4 mb-4 rounded-xl {{ session('status') == 'error' ? 'bg-red-500/10 border border-red-500/20 text-red-400' : 'bg-green-500/10 border border-green-500/20 text-green-400' }} text-xs font-medium">
                    {{ session('status') == 'error' ? '❌' : '✅' }} {{ session('msg') }}
                </div>
            @endif

            <form action="/profil/ganti-email/proses" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 text-center">Masukkan 6 Digit Kode OTP</label>
                    <input type="text" name="otp_input" maxlength="6" required placeholder="000000" class="w-full text-center px-4 py-4 bg-[#0A0C10] border border-white/10 rounded-xl text-white placeholder-gray-700 focus:outline-none focus:border-yellow-500 text-2xl font-mono tracking-[10px] font-black">
                </div>

                <div class="flex flex-col gap-2 pt-4">
                    <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-black text-xs font-black uppercase tracking-widest py-4 rounded-xl transition-all shadow-lg shadow-yellow-500/10">
                        ✅ Verifikasi & Update Email
                    </button>
                    <a href="/profil" class="w-full text-center text-xs font-bold text-gray-500 hover:text-white py-3 transition-colors uppercase tracking-widest">
                        Batalkan Pengajuan
                    </a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
