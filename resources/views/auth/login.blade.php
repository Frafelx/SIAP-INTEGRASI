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

    <div class="absolute inset-0 bg-[#0a2d5a]/60 backdrop-blur-sm"></div>

    <div class="relative z-10 bg-white rounded-3xl shadow-2xl overflow-hidden w-full max-w-4xl flex flex-col md:flex-row">
        
        <div class="bg-[#0a2d5a] p-12 text-white flex flex-col justify-center items-start md:w-1/2 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/5 rounded-full"></div>
            <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-[#f6c505]/20 rounded-full"></div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 bg-[#f6c505] rounded-2xl flex items-center justify-center text-[#0a2d5a] text-3xl mb-6 shadow-lg shadow-[#f6c505]/30">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h1 class="text-4xl font-black tracking-tight mb-2 uppercase">SIAP INTEGRASI</h1>
                <p class="text-blue-200 text-sm leading-relaxed font-medium">Sistem Informasi Pengurusan Penjamin Integrasi. Silakan masuk untuk mengelola data Integrasi WBP.</p>
            </div>
        </div>

        <div class="p-12 md:w-1/2 bg-white flex flex-col justify-center">
            <h2 class="text-2xl font-black text-[#0a2d5a] mb-8 uppercase tracking-wide">Login</h2>

            @if($errors->any())
                <div class="bg-red-50 text-red-500 p-4 rounded-xl text-sm font-bold mb-6 border border-red-100 flex items-center gap-3">
                    <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2 ml-1">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fas fa-user"></i>
                        </div>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full pl-11 pr-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-[#f6c505] focus:bg-white transition-all text-sm font-medium" placeholder="admin" required autofocus>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2 ml-1">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" name="password" class="w-full pl-11 pr-4 py-3 bg-gray-50 border-0 rounded-xl focus:ring-2 focus:ring-[#f6c505] focus:bg-white transition-all text-sm font-medium" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="w-full bg-[#0a2d5a] text-white font-black py-4 rounded-xl hover:bg-blue-900 shadow-xl shadow-blue-900/20 transition-all uppercase tracking-widest text-sm mt-4">
                    MASUK SISTEM
                </button>
            </form>
        </div>
    </div>

</body>
</html>