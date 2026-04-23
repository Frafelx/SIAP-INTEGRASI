@extends('layouts.app')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-extrabold text-[#0a2d5a] tracking-tight uppercase">Data WBP(WARGA BINAAN PEMASYARAKATAN)</h1>
            <p class="text-sm text-gray-500 mt-1 flex items-center gap-2 font-medium">
                <span class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></span>
                Total Terdaftar: {{ $dataWbp->total() }} WBP
            </p>
        </div>
        <button onclick="toggleModal('modalTambahWbp')" class="bg-[#0a2d5a] text-white px-6 py-3 rounded-2xl shadow-lg hover:bg-blue-800 transition-all transform hover:scale-105 font-bold text-xs flex items-center gap-2 uppercase">
            <i class="fas fa-plus-circle text-lg"></i> Tambah WBP Baru
        </button>
    </div>

    <div class="mt-6">
        <form action="{{ route('wbp.index') }}" method="GET" class="max-w-md relative">
            <input type="text" name="search" value="{{ $search }}" 
                placeholder="Cari Nama, Kode Napi, atau Nama Ayah..." 
                class="w-full bg-white border border-gray-100 rounded-2xl px-6 py-4 pl-12 shadow-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all text-sm font-bold text-[#0a2d5a]">
            <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-400"></i>
            
            @if($search)
                <a href="{{ route('wbp.index') }}" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 hover:text-red-500 transition-colors">
                    <i class="fas fa-times-circle text-lg"></i>
                </a>
            @endif
        </form>
    </div>
</div>

<div class="bg-white rounded-4xl shadow-xl border border-gray-50 overflow-hidden">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-[11px] uppercase tracking-widest text-gray-500 font-black">
                    <th class="px-8 py-6 border-b text-center w-20">No</th>
                    <th class="px-6 py-6 border-b text-left">Kode Tahanan</th>
                    <th class="px-6 py-6 border-b text-left">Nama Lengkap</th>
                    <th class="px-6 py-6 border-b text-left">Nama Ayah</th>
                    <th class="px-6 py-6 border-b text-center">Jenis Kelamin</th>
                    <th class="px-6 py-6 border-b text-center w-44">Opsi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-[13px]">
                @forelse($dataWbp as $index => $wbp)
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-8 py-5 text-center font-bold text-gray-400">
                        {{ $dataWbp->firstItem() + $index }}
                    </td>
                    <td class="px-6 py-5 font-mono text-blue-600 font-black tracking-tighter text-left">
                        {{ $wbp->code_napi ?? '—' }}
                    </td>
                    <td class="px-6 py-5 font-black text-[#0a2d5a] uppercase italic tracking-wide text-left">
                        {{ $wbp->nama }}
                    </td>
                    <td class="px-6 py-5 text-gray-500 font-bold uppercase text-[11px] text-left">
                        {{ $wbp->nama_ayah ?? '—' }}
                    </td>
                    <td class="px-6 py-5 text-center">
                        @if($wbp->jenis_kelamin == 'Pria')
                            <span class="px-4 py-2 rounded-xl text-[10px] font-black uppercase bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center gap-2 mx-auto w-max shadow-sm">
                                <i class="fas fa-mars text-xs"></i> Laki-laki
                            </span>
                        @elseif($wbp->jenis_kelamin == 'Wanita')
                            <span class="px-4 py-2 rounded-xl text-[10px] font-black uppercase bg-pink-50 text-pink-600 border border-pink-100 flex items-center justify-center gap-2 mx-auto w-max shadow-sm">
                                <i class="fas fa-venus text-xs"></i> Perempuan
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-5 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <button onclick="openEditWbp({{ json_encode($wbp) }})" class="flex items-center gap-2 px-3 py-2 bg-yellow-50 text-yellow-700 rounded-xl hover:bg-yellow-500 hover:text-white transition-all border border-yellow-100 font-black text-[9px] uppercase tracking-tighter shadow-sm">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            
                            <form action="{{ route('wbp.delete', $wbp->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="flex items-center gap-2 px-3 py-2 bg-red-50 text-red-600 rounded-xl hover:bg-red-500 hover:text-white transition-all border border-red-100 font-black text-[9px] uppercase tracking-tighter shadow-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-32 text-center text-gray-300 font-black uppercase tracking-widest italic">
                        Data tidak ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-10 mb-6 flex flex-col md:flex-row items-center justify-between gap-4 px-4">
    <div class="text-[11px] font-black text-gray-400 uppercase tracking-widest">
        Menampilkan {{ $dataWbp->firstItem() ?? 0 }} sampai {{ $dataWbp->lastItem() ?? 0 }} dari {{ $dataWbp->total() }} Data
    </div>
    
    <nav class="flex items-center gap-1">
        {{-- Tombol Sebelumnya --}}
        @if ($dataWbp->onFirstPage())
            <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-50 text-gray-300 border border-gray-100 cursor-not-allowed italic font-bold text-xs">
                <i class="fas fa-chevron-left"></i>
            </span>
        @else
            <a href="{{ $dataWbp->previousPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white text-[#0a2d5a] border border-gray-200 hover:bg-[#0a2d5a] hover:text-white transition-all shadow-sm">
                <i class="fas fa-chevron-left text-xs"></i>
            </a>
        @endif

        {{-- Nomor Halaman --}}
        <div class="flex items-center gap-1 mx-2">
            @php
                $currentPage = $dataWbp->currentPage();
                $lastPage = $dataWbp->lastPage();
            @endphp

            @if ($lastPage <= 5)
                {{-- Tampilkan semua jika halaman dikit --}}
                @foreach ($dataWbp->getUrlRange(1, $lastPage) as $page => $url)
                    <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center rounded-xl font-bold text-xs transition-all {{ $page == $currentPage ? 'bg-[#0a2d5a] text-white shadow-lg shadow-blue-100' : 'bg-white text-gray-400 border border-gray-100 hover:border-[#0a2d5a] hover:text-[#0a2d5a]' }}">
                        {{ $page }}
                    </a>
                @endforeach
            @else
                {{-- Logika 3 Awal --}}
                @foreach ($dataWbp->getUrlRange(1, 3) as $page => $url)
                    <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center rounded-xl font-bold text-xs transition-all {{ $page == $currentPage ? 'bg-[#0a2d5a] text-white shadow-lg shadow-blue-100' : 'bg-white text-gray-400 border border-gray-100 hover:border-[#0a2d5a] hover:text-[#0a2d5a]' }}">
                        {{ $page }}
                    </a>
                @endforeach

                {{-- Ellipsis Depan --}}
                @if ($currentPage > 5)
                    <span class="w-8 h-10 flex items-center justify-center text-gray-300 font-black tracking-widest">...</span>
                @endif

                {{-- Halaman Aktif di Tengah --}}
                @if ($currentPage > 3 && $currentPage < $lastPage - 2)
                    @if ($currentPage > 4)
                        <a href="{{ $dataWbp->url($currentPage) }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-[#0a2d5a] text-white font-bold text-xs shadow-lg shadow-blue-100">
                            {{ $currentPage }}
                        </a>
                    @endif
                @endif

                {{-- Ellipsis Belakang --}}
                @if ($currentPage < $lastPage - 4)
                    <span class="w-8 h-10 flex items-center justify-center text-gray-300 font-black tracking-widest">...</span>
                @endif

                {{-- 3 Halaman Akhir --}}
                @foreach ($dataWbp->getUrlRange($lastPage - 2, $lastPage) as $page => $url)
                    <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center rounded-xl font-bold text-xs transition-all {{ $page == $currentPage ? 'bg-[#0a2d5a] text-white shadow-lg shadow-blue-100' : 'bg-white text-gray-400 border border-gray-100 hover:border-[#0a2d5a] hover:text-[#0a2d5a]' }}">
                        {{ $page }}
                    </a>
                @endforeach
            @endif
        </div>

        {{-- Tombol Selanjutnya --}}
        @if ($dataWbp->hasMorePages())
            <a href="{{ $dataWbp->nextPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white text-[#0a2d5a] border border-gray-200 hover:bg-[#0a2d5a] hover:text-white transition-all shadow-sm">
                <i class="fas fa-chevron-right text-xs"></i>
            </a>
        @else
            <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-50 text-gray-300 border border-gray-100 cursor-not-allowed italic font-bold text-xs">
                <i class="fas fa-chevron-right"></i>
            </span>
        @endif
    </nav>
</div>

@include('wbp.modals.tambah')
@include('wbp.modals.edit')

<style>
    .custom-scrollbar::-webkit-scrollbar { height: 8px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    nav svg { display: none !important; }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function toggleModal(id) {
        const modal = document.getElementById(id);
        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        } else {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function openEditWbp(data) {
        $('#formEditWbp').attr('action', '/wbp/update/' + data.id);
        $('#edit_wbp_nama').val(data.nama);
        $('#edit_wbp_ayah').val(data.nama_ayah);
        
        if(data.jenis_kelamin == 'Pria') {
            $('#edit_jk_pria').prop('checked', true);
        } else {
            $('#edit_jk_wanita').prop('checked', true);
        }
        
        toggleModal('modalEditWbp');
    }
</script>
@endsection