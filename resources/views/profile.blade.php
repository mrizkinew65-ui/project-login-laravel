<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Project Login</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex bg-slate-950 text-slate-100 font-sans">

    @include('components.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        
        <header class="h-16 border-b border-white/5 bg-slate-900/50 backdrop-blur-md px-8 flex items-center justify-between shrink-0">
            <div class="text-sm text-slate-400 font-medium">Manajemen Akun</div>
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-emerald-500 flex items-center justify-center font-bold text-sm text-white shadow-md">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <span class="text-sm font-semibold text-slate-200">{{ Auth::user()->name }}</span>
            </div>
        </header>

        <main class="p-8 flex-1 overflow-y-auto max-w-4xl w-full mx-auto">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(empty(Auth::user()->phone) || empty(Auth::user()->gender) || empty(Auth::user()->address))
                <div class="p-6 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-300 mb-8 text-sm">
                    ⚠️ <strong>Identitas Wajib Diisi:</strong> Sebelum dapat melihat halaman profil, Anda wajib melengkapi data identitas diri Anda di bawah ini terlebih dahulu.
                </div>

                <div class="p-8 rounded-2xl bg-slate-900 border border-white/5 shadow-xl">
                    <h2 class="text-xl font-bold text-white mb-6">Lengkapi Biodata Diri</h2>
                    
                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Nama Akun</label>
                            <input type="text" value="{{ Auth::user()->name }}" disabled class="w-full px-4 py-3 bg-white/5 border border-white/5 rounded-xl text-slate-400 cursor-not-allowed">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nomor Telepon/HP</label>
                            <input type="text" name="phone" placeholder="Contoh: 0812345678" required class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all">
                            @error('phone') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Jenis Kelamin</label>
                            <select name="gender" required class="w-full px-4 py-3 bg-slate-800 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-all">
                                <option value="" disabled selected>Pilih jenis kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Alamat Lengkap</label>
                            <textarea name="address" rows="3" placeholder="Tuliskan alamat rumah Anda..." required class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"></textarea>
                        </div>

                        <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl transition-all shadow-lg shadow-indigo-600/30">
                            Simpan & Tampilkan Profil
                        </button>
                    </form>
                </div>

            @else
                <div class="p-8 rounded-2xl bg-gradient-to-br from-slate-900 to-indigo-950 border border-white/10 shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-8 text-7xl opacity-10 font-bold select-none">PROFILE</div>
                    
                    <div class="flex items-center gap-6 mb-8 pb-6 border-b border-white/5">
                        <div class="w-20 h-20 rounded-2xl bg-gradient-to-tr from-indigo-500 to-emerald-500 flex items-center justify-center font-bold text-3xl text-white shadow-xl">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white tracking-tight">{{ Auth::user()->name }}</h2>
                            <p class="text-indigo-400 text-sm mt-0.5">{{ Auth::user()->email }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-4 bg-white/5 rounded-xl border border-white/5">
                            <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Nomor Telepon</span>
                            <span class="text-white font-medium text-base">{{ Auth::user()->phone }}</span>
                        </div>
                        <div class="p-4 bg-white/5 rounded-xl border border-white/5">
                            <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Jenis Kelamin</span>
                            <span class="text-white font-medium text-base">{{ Auth::user()->gender }}</span>
                        </div>
                        <div class="p-4 bg-white/5 rounded-xl border border-white/5 md:col-span-2">
                            <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Alamat Tempat Tinggal</span>
                            <span class="text-white font-medium text-base leading-relaxed">{{ Auth::user()->address }}</span>
                        </div>
                    </div>
                </div>
            @endif

        </main>
    </div>

</body>
</html>