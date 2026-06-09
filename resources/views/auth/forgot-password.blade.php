<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - GameVault</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">
</head>
<body class="bg-black text-white min-h-screen flex items-center justify-center p-4">
    <div class="bg-[#111] border border-[#333] p-8 rounded-2xl shadow-2xl w-full max-w-md">
        <h2 class="text-2xl font-black text-cyan-400 font-orbitron mb-2 text-center uppercase tracking-widest">Lupa Password?</h2>
        <p class="text-gray-500 text-sm text-center mb-8">Masukkan email akunmu untuk menerima link pemulihan password.</p>

        @if(session('msg'))
            <div class="mb-4 p-3 rounded bg-green-500/10 text-green-500 border border-green-500/20 text-xs font-bold text-center">
                ✅ {{ session('msg') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-500/10 text-red-500 border border-red-500/20 text-xs font-bold text-center">
                @foreach ($errors->all() as $error)
                    <p>⚠️ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/forgot-password') }}" method="POST" class="space-y-5">
            @csrf
            <div class="space-y-1">
                <label class="text-xs font-bold text-gray-400 uppercase tracking-widest">Email Terdaftar</label>
                <input type="email" name="email" required class="w-full bg-[#1a1a1a] border border-[#333] rounded-lg px-4 py-3 outline-none focus:border-cyan-400 transition-all">
            </div>

            <button type="submit" class="w-full bg-cyan-600 text-white font-bold py-4 rounded-xl hover:bg-white hover:text-black transition-all shadow-lg tracking-widest uppercase text-sm mt-4">
                Kirim Link Reset
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <a href="{{ url('/login') }}" class="text-xs text-gray-500 hover:text-cyan-400 transition-colors">← Kembali ke Login</a>
        </div>
    </div>
</body>
</html>