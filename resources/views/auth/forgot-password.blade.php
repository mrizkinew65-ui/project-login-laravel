<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Project Login</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 to-indigo-950 px-4">

    <div class="w-full max-w-md bg-white/5 backdrop-blur-xl border border-white/10 p-8 rounded-2xl shadow-2xl">
        
        <div class="text-center mb-6">
            <h2 class="text-3xl font-bold text-white tracking-tight">Lupa Password</h2>
            <p class="text-slate-400 text-sm mt-2 leading-relaxed">
                Masukkan email Anda untuk mendapatkan link verifikasi reset password ke email asli Anda.
            </p>
        </div>
        
        @if(session('status'))
            <div class="mb-5 p-3 bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 rounded-lg text-sm text-center">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 p-3 bg-red-500/10 border border-red-500/20 text-red-300 rounded-lg text-sm text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Email Anda</label>
                <input type="email" name="email" placeholder="nama@email.com" required 
                       class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all">
            </div>

            <button type="submit" 
                    class="w-full py-3 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-xl transform active:scale-[0.98] transition-all shadow-lg shadow-blue-600/30">
                Kirim Link Reset
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-sm text-slate-400 hover:text-white transition-colors">
                ← Kembali ke Login
            </a>
        </div>
    </div>

</body>
</html>