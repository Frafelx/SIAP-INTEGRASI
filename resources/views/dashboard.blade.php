@extends('layouts.app')

@section('content')
<div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-4xl font-black text-[#0a2d5a] tracking-tight uppercase">
            DASHBOARD SIAP INTEGRASI
        </h1>
        <p class="text-gray-400 font-medium italic text-sm">Selamat bekerja, akses cepat kendali integrasi ada di sini.</p>
    </div>
    <div class="flex gap-2">
        <button type="button" onclick="toggleModal('modalTambah')" class="bg-[#f6c505] text-[#0a2d5a] px-6 py-3 rounded-2xl font-black text-xs shadow-lg shadow-yellow-100 hover:bg-yellow-500 transition-all flex items-center gap-2 uppercase tracking-tighter cursor-pointer">
            <i class="fas fa-plus-circle text-lg"></i> INPUT DATA
        </button>
    </div>
</div>

<div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 mb-8">
    <form action="{{ route('dashboard') }}" method="GET" class="flex flex-col sm:flex-row gap-4 items-end">
        <div class="flex-1">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Filter Tanggal</label>
            <div class="flex gap-4">
                <div class="flex-1">
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                    <p class="text-xs text-gray-500 mt-1">Tanggal Mulai</p>
                </div>
                <div class="flex-1">
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                    <p class="text-xs text-gray-500 mt-1">Tanggal Akhir</p>
                </div>
            </div>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-blue-700 transition-all flex items-center gap-2">
                <i class="fas fa-filter"></i> Filter
            </button>
            <a href="{{ route('dashboard') }}" class="bg-gray-500 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-gray-600 transition-all flex items-center gap-2">
                <i class="fas fa-times"></i> Reset
            </a>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <div class="bg-gradient-to-br from-[#0a2d5a] to-blue-900 p-8 rounded-4xl shadow-xl shadow-blue-900/20 border border-blue-800 relative overflow-hidden group transition-all hover:shadow-2xl hover:shadow-blue-900/40">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full group-hover:scale-150 transition-all duration-700"></div>
        <div class="relative">
            <div class="w-14 h-14 bg-white/20 text-white rounded-2xl flex items-center justify-center mb-6 text-xl shadow-inner backdrop-blur-sm">
                <i class="fas fa-file-alt"></i>
            </div>
            <p class="text-[10px] font-black text-blue-200 uppercase tracking-[0.2em]">TOTAL PENGAJUAN</p>
            <h3 class="text-4xl font-black text-white mt-1">{{ $totalPengajuan }}</h3>
            <div class="flex items-center gap-1.5 mt-3">
                <span class="w-1.5 h-1.5 bg-blue-300 rounded-full shadow-[0_0_8px_rgba(147,197,253,0.8)]"></span>
                <p class="text-[10px] text-blue-200 font-bold uppercase tracking-tighter">Total Data</p>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 p-8 rounded-4xl shadow-xl shadow-emerald-900/20 border border-emerald-600 relative overflow-hidden group transition-all hover:shadow-2xl hover:shadow-emerald-900/40">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full group-hover:scale-150 transition-all duration-700"></div>
        <div class="relative">
            <div class="w-14 h-14 bg-white/20 text-white rounded-2xl flex items-center justify-center mb-6 text-xl shadow-inner backdrop-blur-sm">
                <i class="fas fa-check-double"></i>
            </div>
            <p class="text-[10px] font-black text-emerald-100 uppercase tracking-[0.2em]">SUDAH TERLAYANI</p>
            <h3 class="text-4xl font-black text-white mt-1">{{ $sudahTerlayani }}</h3>
            <div class="flex items-center gap-1.5 mt-3">
                <span class="w-1.5 h-1.5 bg-emerald-200 rounded-full shadow-[0_0_8px_rgba(167,243,208,0.8)]"></span>
                <p class="text-[10px] text-emerald-100 font-bold uppercase tracking-tighter">Proses Selesai</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
    <div class="bg-white p-8 rounded-4xl shadow-xl shadow-gray-200/50 border border-gray-50 relative overflow-hidden group transition-all hover:shadow-2xl">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-yellow-50 rounded-full group-hover:scale-150 transition-all duration-700 opacity-50"></div>
        <div class="relative">
            <div class="w-14 h-14 bg-yellow-100 text-yellow-600 rounded-2xl flex items-center justify-center mb-6 text-xl shadow-inner">
                <i class="fas fa-clock"></i>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">MENUNGGU RESPON</p>
            <h3 class="text-4xl font-black text-yellow-600 mt-1">{{ $menungguRespon }}</h3>
            <div class="flex items-center gap-1.5 mt-3">
                <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full animate-pulse"></span>
                <p class="text-[10px] text-gray-500 font-bold uppercase tracking-tighter">Belum Direspon</p>
            </div>
        </div>
    </div>

    <div class="bg-white p-8 rounded-4xl shadow-xl shadow-gray-200/50 border border-gray-50 relative overflow-hidden group transition-all hover:shadow-2xl">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition-all duration-700 opacity-50"></div>
        <div class="relative">
            <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-6 text-xl shadow-inner">
                <i class="fas fa-check-circle"></i>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">SYARAT AWAL LENGKAP</p>
            <h3 class="text-4xl font-black text-blue-600 mt-1">{{ $syaratAwalLengkap }}</h3>
            <div class="flex items-center gap-1.5 mt-3">
                <span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span>
                <p class="text-[10px] text-gray-500 font-bold uppercase tracking-tighter">KTP & KK Lengkap</p>
            </div>
        </div>
    </div>

    <div class="bg-white p-8 rounded-4xl shadow-xl shadow-gray-200/50 border border-gray-50 relative overflow-hidden group transition-all hover:shadow-2xl">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-green-50 rounded-full group-hover:scale-150 transition-all duration-700 opacity-50"></div>
        <div class="relative">
            <div class="w-14 h-14 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center mb-6 text-xl shadow-inner">
                <i class="fas fa-user-check"></i>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">SYARAT PENJAMIN LENGKAP</p>
            <h3 class="text-4xl font-black text-green-600 mt-1">{{ $syaratPenjaminLengkap }}</h3>
            <div class="flex items-center gap-1.5 mt-3">
                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                <p class="text-[10px] text-gray-500 font-bold uppercase tracking-tighter">Super Penjamin</p>
            </div>
        </div>
    </div>

    <div class="bg-white p-8 rounded-4xl shadow-xl shadow-gray-200/50 border border-gray-50 relative overflow-hidden group transition-all hover:shadow-2xl">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-50 rounded-full group-hover:scale-150 transition-all duration-700 opacity-50"></div>
        <div class="relative">
            <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center mb-6 text-xl shadow-inner">
                <i class="fas fa-file-signature"></i>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">LITMAS DITERIMA</p>
            <h3 class="text-4xl font-black text-purple-600 mt-1">{{ $litmasDiterima }}</h3>
            <div class="flex items-center gap-1.5 mt-3">
                <span class="w-1.5 h-1.5 bg-purple-500 rounded-full"></span>
                <p class="text-[10px] text-gray-500 font-bold uppercase tracking-tighter">Dokumen Litmas</p>
            </div>
        </div>
    </div>

    <div class="bg-white p-8 rounded-4xl shadow-xl shadow-gray-200/50 border border-gray-50 relative overflow-hidden group transition-all hover:shadow-2xl">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-orange-50 rounded-full group-hover:scale-150 transition-all duration-700 opacity-50"></div>
        <div class="relative">
            <div class="w-14 h-14 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center mb-6 text-xl shadow-inner">
                <i class="fas fa-gavel"></i>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">SIDANG TPP</p>
            <h3 class="text-4xl font-black text-orange-600 mt-1">{{ $sidangTpp }}</h3>
            <div class="flex items-center gap-1.5 mt-3">
                <span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span>
                <p class="text-[10px] text-gray-500 font-bold uppercase tracking-tighter">Foto Sidang TPP</p>
            </div>
        </div>
    </div>

    <div class="bg-white p-8 rounded-4xl shadow-xl shadow-gray-200/50 border border-gray-50 relative overflow-hidden group transition-all hover:shadow-2xl">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-50 rounded-full group-hover:scale-150 transition-all duration-700 opacity-50"></div>
        <div class="relative">
            <div class="w-14 h-14 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center mb-6 text-xl shadow-inner">
                <i class="fas fa-file-contract"></i>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">TURUN SK</p>
            <h3 class="text-4xl font-black text-red-600 mt-1">{{ $turunSk }}</h3>
            <div class="flex items-center gap-1.5 mt-3">
                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                <p class="text-[10px] text-gray-500 font-bold uppercase tracking-tighter">Dokumen SK</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-10">
    <div class="lg:col-span-2 bg-white rounded-4xl shadow-xl shadow-gray-200/50 border border-gray-50 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex justify-between items-center bg-white">
            <h3 class="font-black text-[#0a2d5a] text-sm uppercase tracking-widest">Pendaftaran Terbaru</h3>
            <a href="{{ route('layanan') }}" class="bg-blue-50 text-blue-600 px-4 py-1.5 rounded-full text-[10px] font-black hover:bg-blue-600 hover:text-white transition-all">LIHAT SEMUA</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50/50 text-[10px] text-gray-400 uppercase font-black">
                    <tr>
                        <th class="px-8 py-5 text-left">Nama WBP</th>
                        <th class="px-8 py-5 text-left">Penjamin</th>
                        <th class="px-8 py-5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($terbaru ?? [] as $data)
                    <tr class="hover:bg-blue-50/30 transition-all">
                        <td class="px-8 py-5">
                            <div class="font-black text-[#0a2d5a] text-xs uppercase italic tracking-wide">{{ $data->nama_wbp }}</div>
                        </td>
                        <td class="px-8 py-5 text-gray-500 text-xs font-semibold">{{ $data->nama_penjamin }}</td>
                        <td class="px-8 py-5 text-center">
                            <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-lg text-[9px] font-black uppercase">Terdaftar</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-8 py-14 text-center text-gray-300 text-xs italic font-bold uppercase tracking-widest">
                            <i class="fas fa-inbox text-4xl mb-3 block opacity-20"></i>
                            Belum ada data masuk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-[#0a2d5a] p-8 rounded-4xl text-white shadow-2xl relative overflow-hidden group">
            <i class="fas fa-shield-alt absolute -bottom-4 -right-4 text-8xl opacity-10 group-hover:scale-110 transition-transform"></i>
            <h4 class="text-sm font-black text-[#f6c505] uppercase tracking-widest mb-4">Protokol Keamanan</h4>
            <p class="text-xs leading-relaxed text-blue-100 font-medium">
                Setiap dokumen yang diunggah harus sesuai dengan data asli dari database **SIPIRMAN**. Hindari manipulasi data penjamin.
            </p>
            <div class="mt-8 pt-8 border-t border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-xs border border-white/5 shadow-inner">
                        <i class="fas fa-lock"></i>
                    </div>
                    <span class="text-[10px] font-black text-blue-200 uppercase tracking-[0.2em]">Encrypted Database</span>
                </div>
            </div>
        </div>

        <div class="bg-yellow-50 p-6 rounded-4xl border border-yellow-100">
            <div class="flex items-start gap-4">
                <div class="shrink-0 text-yellow-600 mt-1">
                    <i class="fas fa-lightbulb text-xl"></i>
                </div>
                <div>
                    <h5 class="text-xs font-black text-yellow-800 uppercase tracking-widest">Tips Setting</h5>
                    <p class="text-[11px] text-yellow-700 mt-1 leading-normal font-medium italic">
                        Cek kolom WhatsApp untuk mengirim formulir pendaftaran secara otomatis ke penjamin.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@include('modals.tambah')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

@endsection