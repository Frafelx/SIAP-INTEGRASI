<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAP INTEGRASI - Rutan Rembang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>
</head>
<body class="antialiased text-slate-800">
    <div class="min-h-screen flex">
        <aside class="w-72 bg-[#0a2d5a] text-white shrink-0 hidden lg:flex flex-col shadow-2xl">
            <div class="p-8 flex-1">
                <div class="mb-12 border-l-4 border-yellow-400 pl-4 py-1">
                    <h2 class="text-2xl font-black tracking-tighter leading-none uppercase italic">
                        Siap
                    </h2>
                    <div class="flex items-center gap-2">
                        <span class="text-[11px] font-bold text-yellow-400 tracking-[0.3em] uppercase">Integrasi</span>
                    </div>
                </div>

                <nav class="space-y-3">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('dashboard') ? 'bg-white/10 text-yellow-400 font-bold shadow-inner border border-white/5' : 'text-blue-100 hover:bg-white/5' }}">
        <i class="fas fa-th-large w-5 text-center"></i>
        <span class="text-sm tracking-wide">Dashboard</span>
    </a>
    <a href="{{ route('layanan') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('layanan') ? 'bg-white/10 text-yellow-400 font-bold shadow-inner border border-white/5' : 'text-blue-100 hover:bg-white/5' }}">
        <i class="fas fa-file-invoice w-5 text-center"></i>
        <span class="text-sm tracking-wide">Data Layanan</span>
    </a>
    <a href="{{ route('wbp.index') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('wbp.index') ? 'bg-white/10 text-yellow-400 font-bold shadow-inner border border-white/5' : 'text-blue-100 hover:bg-white/5' }}">
        <i class="fas fa-user-shield w-5 text-center"></i>
        <span class="text-sm tracking-wide">Data WBP</span>
    </a>
    <a href="{{ route('penjamin.index') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('penjamin.index') ? 'bg-white/10 text-yellow-400 font-bold shadow-inner border border-white/5' : 'text-blue-100 hover:bg-white/5' }}">
        <i class="fas fa-users-cog w-5 text-center"></i>
        <span class="text-sm tracking-wide">Data Penjamin</span>
    </a>
    
    <a href="{{ route('setting.wa') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('setting.wa') ? 'bg-white/10 text-yellow-400 font-bold shadow-inner border border-white/5' : 'text-blue-100 hover:bg-white/5' }}">
        <i class="fas fa-comment-dots w-5 text-center"></i>
        <span class="text-sm tracking-wide">Setting Pesan</span>
    </a>
    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="bg-red-50 text-red-600 px-4 py-2 rounded-xl text-xs font-black hover:bg-red-500 hover:text-white transition-all flex items-center gap-2 tracking-widest uppercase cursor-pointer">
    <i class="fas fa-sign-out-alt"></i> Keluar
</a>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
    @csrf
</form>
</nav>
            </div>
            
            <div class="p-8 border-t border-white/5 bg-black/10">
                <a href="{{ route('profile') }}" class="flex items-center gap-4 p-2 -ml-2 rounded-2xl hover:bg-white/10 transition-all cursor-pointer group block">
    <div class="w-10 h-10 rounded-2xl bg-yellow-400 flex items-center justify-center text-[#0a2d5a] font-black shadow-lg group-hover:scale-105 transition-transform">
        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
    </div>
    <div class="overflow-hidden text-ellipsis">
        <p class="text-xs font-black uppercase truncate tracking-tight group-hover:text-yellow-400 transition-colors">{{ Auth::user()->name }}</p>
        <p class="text-[9px] text-blue-300 font-bold uppercase tracking-widest">RUTAN REMBANG</p>
    </div>
</a>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-screen overflow-hidden">
            <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-10 shrink-0">
                <div class="flex items-center gap-4">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest bg-gray-50 px-4 py-1.5 rounded-full border border-gray-100">
                        Rutan Kelas IIB Rembang
                    </span>
                </div>
                
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2 text-gray-500">
                        <i class="far fa-calendar-check"></i>
                        <span class="text-[11px] font-bold uppercase tracking-tight">{{ now()->translatedFormat('d F Y') }}</span>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-10 custom-scrollbar">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>