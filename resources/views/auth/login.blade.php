<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAP INTEGRASI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>
<body class="h-screen flex items-center justify-center p-4 bg-cover bg-center bg-no-repeat relative" style="background-image: url('{{ asset('storage/bg.jpeg') }}');">

    <div class="absolute inset-0 bg-[#0a2d5a]/70 backdrop-blur-[2px]"></div>

    <div class="relative z-10 bg-white rounded-[2rem] shadow-[0_20px_50px_rgba(0,0,0,0.5)] overflow-hidden w-full max-w-4xl flex flex-col md:flex-row">
        
        <div class="bg-[#0a2d5a] p-12 text-white flex flex-col justify-center items-start md:w-1/2 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-48 h-48 bg-white/5 rounded-full blur-xl"></div>
            <div class="absolute -bottom-10 -left-10 w-48 h-48 bg-[#f6c505]/10 rounded-full blur-xl"></div>
            
            <div class="relative z-10 w-full">
                <div class="w-28 h-28 bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl flex items-center justify-center mb-8 shadow-2xl group overflow-hidden hover:border-[#f6c505]/50 transition-all duration-500">
                    <img src="{{ asset('images/siap-integrasi.png') }}" alt="Logo SIAP INTEGRASI" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>

                <h1 class="text-4xl font-black tracking-tight mb-3 uppercase text-transparent bg-clip-text bg-gradient-to-r from-white to-blue-200">
                    SIAP INTEGRASI
                </h1>
                
                <div class="w-12 h-1 bg-[#f6c505] rounded-full mb-4"></div>
                
                <p class="text-blue-100/90 text-sm leading-relaxed font-medium">
                    Sistem Informasi Pengurusan Penjamin Integrasi. Silakan masuk untuk mengelola data Integrasi WBP.
                </p>
            </div>
        </div>

        <div class="p-12 md:w-1/2 bg-white flex flex-col justify-center relative">
            <h2 class="text-2xl font-black text-[#0a2d5a] mb-8 uppercase tracking-wide">Login Akses</h2>

            @if($errors->any())
                <div class="bg-red-50 text-red-500 p-4 rounded-xl text-sm font-bold mb-6 border border-red-100 flex items-center gap-3 shadow-sm">
                    <i class="fas fa-exclamation-circle text-lg"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-xs font-extrabold text-[#0a2d5a] uppercase tracking-widest mb-2 ml-1">Username</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#f6c505] transition-colors">
                            <i class="fas fa-user"></i>
                        </div>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f6c505] focus:border-[#f6c505] focus:bg-white transition-all text-sm font-bold text-[#0a2d5a] outline-none shadow-sm" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#0a2d5a] uppercase tracking-widest mb-2 ml-1">Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#f6c505] transition-colors">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" name="password" class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f6c505] focus:border-[#f6c505] focus:bg-white transition-all text-sm font-bold text-[#0a2d5a] outline-none shadow-sm" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="w-full bg-[#0a2d5a] text-white font-black py-4 rounded-xl hover:bg-[#082244] shadow-xl shadow-[#0a2d5a]/20 hover:shadow-[#0a2d5a]/40 transform hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest text-sm mt-8 flex items-center justify-center gap-2">
                    MASUK SISTEM <i class="fas fa-arrow-right"></i>
                </button>
            </form>
            
            <div class="mt-8 text-center">
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
                    &copy; {{ date('Y') }} Rutan Kelas IIB Rembang
                </p>
            </div>
        </div>
    </div>

</body>
</html>