@extends('layouts.app')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-extrabold text-[#0a2d5a] tracking-tight uppercase">Data Penjamin</h1>
            <p class="text-sm text-gray-500 mt-1 flex items-center gap-2 font-medium">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                Total Terdaftar: {{ $dataPenjamin->total() }} Penjamin
            </p>
        </div>
        <button onclick="toggleModal('modalTambahPenjamin')" class="bg-[#0a2d5a] text-white px-6 py-3 rounded-2xl shadow-lg hover:bg-blue-800 transition-all transform hover:scale-105 font-bold text-xs flex items-center gap-2 uppercase">
            <i class="fas fa-user-plus text-lg"></i> Tambah Penjamin
        </button>
    </div>

    <div class="mt-6">
        <form action="{{ route('penjamin.index') }}" method="GET" class="max-w-md relative">
            <input type="text" name="search" value="{{ $search }}" 
                placeholder="Cari Nama, NIK, atau No. HP..." 
                class="w-full bg-white border border-gray-100 rounded-2xl px-6 py-4 pl-12 shadow-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all text-sm font-bold text-[#0a2d5a]">
            <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-400"></i>
            
            @if($search)
                <a href="{{ route('penjamin.index') }}" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 hover:text-red-500 transition-colors">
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
                    <th class="px-6 py-6 border-b text-left">Nama Penjamin</th>
                    <th class="px-6 py-6 border-b text-left">NIK</th>
                    <th class="px-6 py-6 border-b text-left text-blue-800">No. HP</th>
                    <th class="px-6 py-6 border-b text-center">Foto Diri</th>
                    <th class="px-6 py-6 border-b text-center">Foto KTP</th>
                    <th class="px-6 py-6 border-b text-center w-44">Opsi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-[13px]">
                @forelse($dataPenjamin as $index => $p)
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-8 py-5 text-center font-bold text-gray-400">
                        {{ $dataPenjamin->firstItem() + $index }}
                    </td>
                    <td class="px-6 py-5 font-black text-[#0a2d5a] uppercase italic tracking-wide text-left">
                        {{ $p->nama }}
                    </td>
                    <td class="px-6 py-5 font-mono text-gray-500 font-bold text-left">
                        {{ $p->nik ?? '—' }}
                    </td>
                    <td class="px-6 py-5 text-blue-600 font-black text-left">
                        {{ $p->hp }}
                    </td>
                    
                    <!-- FOTO DIRI -->
                    <td class="px-6 py-5 text-center">
                        @if($p->foto)
                            <!-- URL diperbaiki dengan menambahkan folder foto_diri/ -->
                            <button onclick="previewImage('{{ asset('storage/foto_diri/' . $p->foto) }}', 'Foto Diri - {{ $p->nama }}')" class="group relative flex items-center justify-center w-14 h-14 mx-auto rounded-2xl overflow-hidden border-2 border-gray-100 hover:border-blue-400 transition-all shadow-sm">
                                <img src="{{ asset('storage/foto_diri/' . $p->foto) }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                <!-- Efek Overlay Premium saat Hover -->
                                <div class="absolute inset-0 bg-[#0a2d5a]/60 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center backdrop-blur-sm">
                                    <i class="fas fa-eye text-white text-lg drop-shadow-md"></i>
                                </div>
                            </button>
                        @else
                            <div class="w-14 h-14 mx-auto rounded-2xl bg-gray-50 border-2 border-dashed border-gray-200 flex items-center justify-center">
                                <i class="fas fa-user text-gray-300"></i>
                            </div>
                        @endif
                    </td>

                    <!-- FOTO KTP -->
                    <td class="px-6 py-5 text-center border-l border-gray-50">
                        @if($p->foto_ktp)
                            <!-- URL diperbaiki dengan menambahkan folder foto_ktp/ -->
                            <button onclick="previewImage('{{ asset('storage/foto_ktp/' . $p->foto_ktp) }}', 'Foto KTP - {{ $p->nama }}')" class="group relative flex items-center justify-center w-20 h-14 mx-auto rounded-2xl overflow-hidden border-2 border-gray-100 hover:border-blue-400 transition-all shadow-sm">
                                <img src="{{ asset('storage/foto_ktp/' . $p->foto_ktp) }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                <!-- Efek Overlay Premium saat Hover -->
                                <div class="absolute inset-0 bg-[#0a2d5a]/60 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center backdrop-blur-sm">
                                    <i class="fas fa-id-card text-white text-xl drop-shadow-md"></i>
                                </div>
                            </button>
                        @else
                            <div class="w-20 h-14 mx-auto rounded-2xl bg-gray-50 border-2 border-dashed border-gray-200 flex items-center justify-center">
                                <i class="fas fa-id-card text-gray-300"></i>
                            </div>
                        @endif
                    </td>

                    <td class="px-6 py-5 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <button onclick="openEditPenjamin({{ json_encode($p) }})" class="flex items-center gap-2 px-3 py-2 bg-yellow-50 text-yellow-700 rounded-xl hover:bg-yellow-500 hover:text-white transition-all border border-yellow-100 font-black text-[9px] uppercase tracking-tighter shadow-sm">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            
                            <form action="{{ route('penjamin.delete', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus penjamin ini?')">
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
                    <td colspan="7" class="p-32 text-center text-gray-300 font-black uppercase tracking-widest italic">
                        Data penjamin tidak ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-10 mb-6 flex flex-col md:flex-row items-center justify-between gap-4 px-4">
    <div class="text-[11px] font-black text-gray-400 uppercase tracking-widest">
        Menampilkan {{ $dataPenjamin->firstItem() ?? 0 }} sampai {{ $dataPenjamin->lastItem() ?? 0 }} dari {{ $dataPenjamin->total() }} Data
    </div>
    
    <nav class="flex items-center gap-1">
        @if ($dataPenjamin->onFirstPage())
            <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-50 text-gray-300 border border-gray-100 cursor-not-allowed italic font-bold text-xs"><i class="fas fa-chevron-left"></i></span>
        @else
            <a href="{{ $dataPenjamin->previousPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white text-[#0a2d5a] border border-gray-200 hover:bg-[#0a2d5a] hover:text-white transition-all shadow-sm"><i class="fas fa-chevron-left text-xs"></i></a>
        @endif

        <div class="flex items-center gap-1 mx-2">
            @php
                $currentPage = $dataPenjamin->currentPage();
                $lastPage = $dataPenjamin->lastPage();
            @endphp

            @if ($lastPage <= 10)
                @foreach ($dataPenjamin->getUrlRange(1, $lastPage) as $page => $url)
                    <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center rounded-xl font-bold text-xs transition-all {{ $page == $currentPage ? 'bg-[#0a2d5a] text-white shadow-lg shadow-blue-100' : 'bg-white text-gray-400 border border-gray-100 hover:border-[#0a2d5a] hover:text-[#0a2d5a]' }}">{{ $page }}</a>
                @endforeach
            @else
                @foreach ($dataPenjamin->getUrlRange(1, 3) as $page => $url)
                    <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center rounded-xl font-bold text-xs transition-all {{ $page == $currentPage ? 'bg-[#0a2d5a] text-white shadow-lg shadow-blue-100' : 'bg-white text-gray-400 border border-gray-100 hover:border-[#0a2d5a] hover:text-[#0a2d5a]' }}">{{ $page }}</a>
                @endforeach
                @if ($currentPage > 5) <span class="w-8 h-10 flex items-center justify-center text-gray-300 font-black tracking-widest">...</span> @endif
                @if ($currentPage > 3 && $currentPage < $lastPage - 2)
                    <a href="{{ $dataPenjamin->url($currentPage) }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-[#0a2d5a] text-white font-bold text-xs shadow-lg shadow-blue-100">{{ $currentPage }}</a>
                @endif
                @if ($currentPage < $lastPage - 4) <span class="w-8 h-10 flex items-center justify-center text-gray-300 font-black tracking-widest">...</span> @endif
                @foreach ($dataPenjamin->getUrlRange($lastPage - 2, $lastPage) as $page => $url)
                    <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center rounded-xl font-bold text-xs transition-all {{ $page == $currentPage ? 'bg-[#0a2d5a] text-white shadow-lg shadow-blue-100' : 'bg-white text-gray-400 border border-gray-100 hover:border-[#0a2d5a] hover:text-[#0a2d5a]' }}">{{ $page }}</a>
                @endforeach
            @endif
        </div>

        @if ($dataPenjamin->hasMorePages())
            <a href="{{ $dataPenjamin->nextPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white text-[#0a2d5a] border border-gray-200 hover:bg-[#0a2d5a] hover:text-white transition-all shadow-sm"><i class="fas fa-chevron-right text-xs"></i></a>
        @else
            <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-50 text-gray-300 border border-gray-100 cursor-not-allowed italic font-bold text-xs"><i class="fas fa-chevron-right"></i></span>
        @endif
    </nav>
</div>

<div id="modalPreview" class="hidden fixed inset-0 bg-[#0a2d5a]/90 items-center justify-center z-[100] p-4 backdrop-blur-sm" onclick="closePreview()">
    <div class="relative max-w-4xl w-full flex flex-col items-center" onclick="event.stopPropagation()">
        <button onclick="closePreview()" class="absolute -top-12 right-0 text-white text-3xl hover:text-red-400 transition-colors">
            <i class="fas fa-times"></i>
        </button>
        <h3 id="previewTitle" class="text-white font-black uppercase tracking-widest mb-4">Preview</h3>
        <div class="bg-white p-2 rounded-3xl shadow-2xl overflow-hidden max-h-[80vh]">
            <img id="imgPreview" src="" class="max-w-full max-h-[75vh] object-contain rounded-2xl shadow-inner border-4 border-white">
        </div>
    </div>
</div>

@include('penjamin.modals.tambah')
@include('penjamin.modals.edit')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function toggleModal(id) {
        const modal = document.getElementById(id);
        modal.classList.toggle('hidden');
        modal.classList.toggle('flex');
    }

    function openEditPenjamin(data) {
        $('#formEditPenjamin').attr('action', '/penjamin/update/' + data.id);
        $('#edit_penjamin_nama').val(data.nama);
        $('#edit_penjamin_nik').val(data.nik);
        $('#edit_penjamin_hp').val(data.hp);
        toggleModal('modalEditPenjamin');
    }

    function previewImage(src, title) {
        const modal = document.getElementById('modalPreview');
        const img = document.getElementById('imgPreview');
        const titleLabel = document.getElementById('previewTitle');
        
        img.src = src;
        titleLabel.innerText = title;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePreview() {
        const modal = document.getElementById('modalPreview');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { height: 8px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    nav svg { display: none !important; }
</style>
@endsection