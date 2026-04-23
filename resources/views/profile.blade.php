@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-black text-[#0a2d5a] tracking-tight uppercase">Pengaturan Profil</h1>
    <p class="text-gray-400 font-medium italic text-sm mt-1">Kelola informasi akun dan kata sandi Anda di sini.</p>
</div>

<div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-50 overflow-hidden max-w-3xl">
    <div class="p-8 border-b border-gray-50 flex items-center gap-4 bg-[#0a2d5a] text-white">
        <div class="w-16 h-16 bg-[#f6c505] text-[#0a2d5a] rounded-2xl flex items-center justify-center text-2xl shadow-inner">
            <i class="fas fa-user-cog"></i>
        </div>
        <div>
            <h2 class="text-xl font-black tracking-wide uppercase">Data Akun</h2>
            <p class="text-blue-200 text-xs font-medium">Petugas Integrasi</p>
        </div>
    </div>

    <div class="p-8">
        @if(session('success'))
            <div class="bg-green-50 text-green-600 p-4 rounded-xl text-sm font-bold mb-6 border border-green-100 flex items-center gap-3">
                <i class="fas fa-check-circle text-lg"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 text-red-500 p-4 rounded-xl text-sm font-bold mb-6 border border-red-100 flex items-center gap-3">
                <i class="fas fa-exclamation-circle text-lg"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                <label class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2 ml-1">Nama Petugas (Username)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-user-tag"></i>
                    </div>
                    <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f6c505] focus:border-[#f6c505] transition-all text-sm font-bold text-[#0a2d5a]" required>
                </div>
                <p class="text-[10px] text-gray-400 mt-2 ml-1 italic">*Nama ini digunakan untuk login ke dalam sistem.</p>
            </div>

            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                <label class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2 ml-1">Kata Sandi Baru</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-key"></i>
                    </div>
                    <input type="password" name="password" class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f6c505] focus:border-[#f6c505] transition-all text-sm font-bold" placeholder="Kosongkan jika tidak ingin mengubah password">
                </div>
                <p class="text-[10px] text-gray-400 mt-2 ml-1 italic">*Minimal 6 karakter. Jika diisi, Anda harus menggunakan kata sandi baru ini pada login berikutnya.</p>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100">
                <button type="submit" class="bg-[#0a2d5a] text-white px-8 py-3 rounded-xl font-black text-sm hover:bg-blue-900 shadow-xl shadow-blue-900/20 transition-all uppercase tracking-widest flex items-center gap-2">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection