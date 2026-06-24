<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Project Login</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex bg-slate-950 text-slate-100 font-sans">

    @include('components.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        
        <header class="h-16 border-b border-white/5 bg-slate-900/50 backdrop-blur-md px-8 flex items-center justify-between shrink-0">
            <div class="text-sm text-slate-400 font-medium">Ringkasan Sistem</div>
            
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-emerald-500 flex items-center justify-center font-bold text-sm text-white shadow-md">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <span class="text-sm font-semibold text-slate-200">{{ Auth::user()->name }}</span>
            </div>
        </header>

        <main class="p-8 flex-1 overflow-y-auto">
            <div class="p-8 rounded-2xl bg-gradient-to-br from-indigo-900/40 via-slate-900/80 to-emerald-950/20 border border-white/10 shadow-xl">
                <h1 class="text-3xl font-bold text-white tracking-tight">
                    Selamat Datang Kembali, {{ Auth::user()->name }}! 🚀
                </h1>
                <p class="text-slate-400 text-base mt-2 max-w-xl leading-relaxed">
                    Sistem autentikasi Anda yang dibuat dari nol (*custom code*) telah berjalan 100% menggunakan keindahan framework Tailwind CSS v4.
                </p>
            </div>
        </main>
        
    </div>

</body>
</html>