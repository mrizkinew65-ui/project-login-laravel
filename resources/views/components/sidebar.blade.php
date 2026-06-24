<aside class="w-64 bg-slate-900 border-r border-white/5 p-6 flex flex-col justify-between shrink-0">
    <div>
        <div class="flex items-center gap-3 px-2 mb-8">
            <span class="text-2xl">⚡</span>
            <span class="font-bold text-lg tracking-tight bg-gradient-to-r from-indigo-400 to-emerald-400 bg-clip-text text-transparent">
                ProjectLogin
            </span>
        </div>

        <nav class="space-y-1">
            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-3 px-4 py-3 font-medium rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-indigo-600/10 text-indigo-400 border border-indigo-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-slate-200' }}">
                <span>🏠</span> Dashboard
            </a>
            
            <a href="{{ route('profile') }}" 
               class="flex items-center gap-3 px-4 py-3 font-medium rounded-xl transition-all {{ request()->routeIs('profile') ? 'bg-indigo-600/10 text-indigo-400 border border-indigo-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-slate-200' }}">
                <span>👤</span> Profil
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-white/5 hover:text-slate-200 font-medium rounded-xl transition-all">
                <span>⚙️</span> Pengaturan
            </a>
        </nav>
    </div>

    <div class="pt-4 border-t border-white/5">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white font-medium rounded-xl border border-red-500/10 transition-all cursor-pointer">
                <span>🚪</span> Keluar Akun
            </button>
        </form>
    </div>
</aside>