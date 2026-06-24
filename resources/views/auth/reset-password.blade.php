<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Baru - Project Login</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 to-indigo-950 px-4">

    <div class="w-full max-w-md bg-white/5 backdrop-blur-xl border border-white/10 p-8 rounded-2xl shadow-2xl">
        
        <div class="text-center mb-6">
            <h2 class="text-3xl font-bold text-white tracking-tight">Password Baru</h2>
            <p class="text-slate-400 text-sm mt-2 leading-relaxed">
                Silakan buat password baru yang kuat untuk akun Anda.
            </p>
        </div>

        @if($errors->any())
            <div class="mb-5 p-3 bg-red-500/10 border border-red-500/20 text-red-300 rounded-lg text-sm text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Password Baru</label>
                <input type="password" name="password" placeholder="••••••••" required 
                       class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" placeholder="••••••••" required 
                       class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all">
            </div>

            <button type="submit" 
                    class="w-full py-3 bg-rose-600 hover:bg-rose-500 text-white font-semibold rounded-xl transform active:scale-[0.98] transition-all shadow-lg shadow-rose-600/30">
                Perbarui Password
            </button>
        </form>
    </div>

</body>
</html>