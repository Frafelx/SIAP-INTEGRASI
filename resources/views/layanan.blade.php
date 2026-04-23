@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Styling Select2 & UI */
    .select2-container--default .select2-selection--single { border: 0 !important; border-radius: 1rem !important; height: 52px !important; padding: 12px !important; box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05) !important; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 50px !important; }
    .select2-smooth-dropdown { animation: select2FadeIn 0.2s ease-out !important; transform-origin: top center !important; }
    .select2-smooth-selection { transition: all 0.2s ease !important; }
    .select2-smooth-selection:hover { box-shadow: 0 2px 4px 0 rgb(0 0 0 / 0.1) !important; }

    @keyframes select2FadeIn {
        from { opacity: 0; transform: translateY(-8px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .select2-container--default .select2-results__option { transition: background-color 0.15s ease, color 0.15s ease !important; }
    .select2-container--default .select2-selection--single .select2-selection__clear { transition: color 0.2s ease !important; }
    .select2-container--default .select2-search--dropdown { padding: 8px !important; }
    .select2-container--default .select2-search--dropdown .select2-search__field { margin: 0 !important; padding: 8px 12px !important; border-radius: 6px !important; border: 1px solid #d1d5db !important; font-size: 14px !important; width: 100% !important; box-sizing: border-box !important; }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus { border-color: #3b82f6 !important; outline: none !important; box-shadow: 0 0 0 3px rgb(59 130 246 / 0.1) !important; }
    .select2-dropdown { z-index: 9999 !important; }
    .select2-container--open { z-index: 10000 !important; }

    .custom-scrollbar::-webkit-scrollbar { height: 8px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    
    .btn-wa-action { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 8px; transition: all 0.2s; color: white; cursor: pointer; border: none; }
    .btn-wa-action:hover { transform: scale(1.1); filter: brightness(1.1); }
</style>

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-extrabold text-[#0a2d5a] tracking-tight uppercase">Data Layanan Integrasi</h1>
        <p class="text-sm text-gray-500 mt-1 flex items-center gap-2 font-medium">
            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
            SIAP INTEGRASI — Terintegrasi SIPIRMAN
        </p>
    </div>
    <button onclick="toggleModal('modalTambah')" class="bg-[#0a2d5a] text-white px-6 py-3 rounded-xl shadow-lg hover:bg-blue-800 transition-all transform hover:scale-105 font-bold text-sm flex items-center gap-2 uppercase tracking-widest">
        <i class="fas fa-plus-circle text-lg"></i> Tambah Pendaftaran
    </button>
</div>

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
    <form action="{{ route('layanan') }}" method="GET" class="flex flex-col sm:flex-row gap-4 items-end">
        <div class="flex-1">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Cari Data Layanan</label>
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari berdasarkan nama WBP atau penjamin..." class="w-full bg-gray-50 border-0 shadow-sm rounded-xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-xl shadow-lg hover:bg-blue-700 transition-all font-bold text-sm flex items-center gap-2 uppercase tracking-widest">
                <i class="fas fa-search"></i> Cari
            </button>
            @if(isset($search) && $search)
                <a href="{{ route('layanan') }}" class="bg-gray-500 text-white px-6 py-3 rounded-xl shadow-lg hover:bg-gray-600 transition-all font-bold text-sm flex items-center gap-2 uppercase tracking-widest">
                    <i class="fas fa-times"></i> Reset
                </a>
            @endif
        </div>
    </form>
    @if(isset($search) && $search)
        <div class="mt-4 text-sm text-gray-600">
            <i class="fas fa-info-circle text-blue-500"></i> Menampilkan hasil pencarian untuk: <strong>"{{ $search }}"</strong> ({{ $datalayanan->total() }} hasil ditemukan)
        </div>
    @endif
</div>

<div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="min-w-[2300px] w-full border-collapse text-left">
            <thead>
                <tr class="bg-gray-50 text-[11px] uppercase tracking-widest text-gray-600 font-bold">
                    <th class="px-4 py-5 border-b text-center w-14">No</th>
                    <th class="px-6 py-5 border-b w-48 text-left">Tanggal Daftar</th>
                    <th class="px-6 py-5 border-b w-48 text-left">Jenis Integrasi</th>
                    <th class="px-6 py-5 border-b w-64 text-left">Nama WBP</th>
                    <th class="px-6 py-5 border-b w-64 text-left">Nama Penjamin</th>
                    <th class="px-6 py-5 border-b text-center w-40">Hubungan</th>
                    <th class="px-6 py-5 border-b text-center w-48">No. HP</th>
                    <th class="px-6 py-5 border-b text-center w-60">Info Persyaratan</th>
                    <th class="px-4 py-5 border-b text-center w-32 text-blue-700">KTP</th>
                    <th class="px-4 py-5 border-b text-center w-32 text-blue-700">KK</th>
                    <th class="px-4 py-5 border-b text-center w-32 text-blue-700">S. Nikah</th>
                    <th class="px-6 py-5 border-b text-center w-48 bg-blue-50/50">Super Penjamin</th>
                    <th class="px-6 py-5 border-b text-center w-40">Super WBP</th>
                    <th class="px-6 py-5 border-b text-center w-48">Info Lengkap</th>
                    <th class="px-6 py-5 border-b text-center w-48 bg-green-50/50">Litmas</th>
                    <th class="px-6 py-5 border-b text-center w-48">Sidang TPP</th>
                    <th class="px-6 py-5 border-b text-center w-48">SK Integrasi</th>
                    <th class="px-6 py-5 border-b text-center sticky right-0 bg-white shadow-[-10px_0_15px_rgba(0,0,0,0.02)]">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-[12px]">
                @forelse($datalayanan as $index => $item)
                @php
                    $hp = $item->no_hp; $pj = $item->nama_penjamin; $wbp = $item->nama_wbp; $hub = $item->hubungan;
                @endphp
                <tr class="hover:bg-blue-50/30 transition-colors group">
                    <td class="px-4 py-4 text-center font-medium text-gray-400 italic">{{ $datalayanan->firstItem() + $index }}</td>
                    <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-600">{{ \Carbon\Carbon::parse($item->tanggal_daftar)->translatedFormat('d F Y') }}</td>
                    <td class="px-6 py-4 font-bold text-gray-700 uppercase">{{ $item->jenis_integrasi }}</td>
                    <td class="px-6 py-4 font-black text-[#0a2d5a] uppercase tracking-wide italic">{{ $item->nama_wbp }}</td>
                    <td class="px-6 py-4 font-bold text-gray-700 uppercase">{{ $item->nama_penjamin }}</td>
                    <td class="px-6 py-4 text-center italic uppercase text-[10px] font-bold text-gray-500">{{ $item->hubungan }}</td>
                    <td class="px-6 py-4 text-center font-bold text-blue-600 underline tracking-tighter">{{ $item->no_hp }}</td>
                    
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap items-center justify-center gap-2">
                            <button id="btn-info-{{ $item->id }}" data-color="bg-blue-600" onclick="sendWA('{{ $item->id }}', '{{ $hp }}', 'info', '{{ $pj }}', '{{ $wbp }}', '{{ $hub }}')" class="btn-wa-action {{ !empty($item->histori_info_persyaratan_awal) ? 'bg-blue-600' : 'bg-gray-400' }}" title="Kirim Info Persyaratan"><i class="fas fa-file-invoice"></i></button>
                            <button id="btn-pengingat-{{ $item->id }}" data-color="bg-orange-500" onclick="sendWA('{{ $item->id }}', '{{ $hp }}', 'pengingat', '{{ $pj }}', '{{ $wbp }}', '{{ $hub }}')" class="btn-wa-action {{ !empty($item->histori_pengingat_persyaratan_awal) ? 'bg-orange-500' : 'bg-gray-400' }}" title="Pengingat"><i class="fas fa-bell"></i></button>
                            <button id="btn-vcall-{{ $item->id }}" data-color="bg-purple-500" onclick="sendWA('{{ $item->id }}', '{{ $hp }}', 'vcall', '{{ $pj }}', '{{ $wbp }}', '{{ $hub }}')" class="btn-wa-action {{ !empty($item->histori_validasi_vcall) ? 'bg-purple-500' : 'bg-gray-400' }}" title="V-Call"><i class="fas fa-video"></i></button>
                            <button onclick="sendWA('{{ $item->id }}', '{{ $hp }}', 'cek', '{{ $pj }}', '{{ $wbp }}', '{{ $hub }}')" class="btn-wa-action bg-teal-500" title="Cek WA"><i class="fas fa-search"></i></button>
                            <button id="btn-diterima-{{ $item->id }}" data-color="bg-green-500" onclick="sendWA('{{ $item->id }}', '{{ $hp }}', 'diterima', '{{ $pj }}', '{{ $wbp }}', '{{ $hub }}')" class="btn-wa-action {{ !empty($item->histori_info_persyaratan_awal_diterima) ? 'bg-green-500' : 'bg-gray-400' }}" title="Diterima"><i class="fas fa-check-double"></i></button>
                        </div>
                    </td>

                    <td class="px-4 py-4 text-center">@if($item->ktp) <button onclick="openFile('{{ asset('storage/' . $item->ktp) }}', 'KTP')" class="bg-blue-100 text-blue-700 px-3 py-1.5 rounded-lg font-black text-[9px] uppercase border border-blue-200 transition-all hover:bg-blue-200">View</button> @else <span class="text-gray-300 font-bold uppercase text-[9px]">Kosong</span> @endif</td>
                    <td class="px-4 py-4 text-center">@if($item->kk) <button onclick="openFile('{{ asset('storage/' . $item->kk) }}', 'KK')" class="bg-green-100 text-green-700 px-3 py-1.5 rounded-lg font-black text-[9px] uppercase border border-green-200 transition-all hover:bg-green-200">View</button> @else <span class="text-gray-300 font-bold uppercase text-[9px]">Kosong</span> @endif</td>
                    <td class="px-4 py-4 text-center">@if($item->surat_nikah) <button onclick="openFile('{{ asset('storage/' . $item->surat_nikah) }}', 'Surat Nikah')" class="bg-purple-100 text-purple-700 px-3 py-1.5 rounded-lg font-black text-[9px] uppercase border border-purple-200 transition-all hover:bg-purple-200">View</button> @else <span class="text-gray-300 font-bold uppercase text-[9px]">Kosong</span> @endif</td>

                    <td class="px-6 py-4 text-center bg-blue-50/20 space-y-2">
                        @if($item->super_penjamin) <button onclick="openFile('{{ asset('storage/' . $item->super_penjamin) }}', 'S. Penjamin')" class="text-blue-700 hover:underline text-[10px] font-black uppercase"><i class="fas fa-eye"></i> Lihat Dok</button> @else <span class="text-gray-300 text-[9px] uppercase">Belum Ada</span> @endif
                        <button id="btn-form_penjamin-{{ $item->id }}" data-color="bg-indigo-600" onclick="sendWA('{{ $item->id }}', '{{ $hp }}', 'form_penjamin', '{{ $pj }}', '{{ $wbp }}', '{{ $hub }}')" class="w-full text-white px-3 py-2 rounded-lg font-black uppercase tracking-tighter text-[10px] transition-all {{ !empty($item->histori_info_pernyataan_penjamin) ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-gray-400' }}">Kirim Form</button>
                        <button id="btn-pengingat_penjamin-{{ $item->id }}" data-color="bg-orange-600" onclick="sendWA('{{ $item->id }}', '{{ $hp }}', 'pengingat_penjamin', '{{ $pj }}', '{{ $wbp }}', '{{ $hub }}')" class="w-full text-white px-3 py-2 rounded-lg font-black uppercase tracking-tighter text-[10px] transition-all {{ !empty($item->histori_pengingat_pernyataan_penjamin) ? 'bg-orange-600 hover:bg-orange-700' : 'bg-gray-400' }}">Kirim Pengingat</button>
                    </td>
                    
                    <td class="px-6 py-4 text-center space-y-2">
                        @if($item->super_wbp) <button onclick="openFile('{{ asset('storage/' . $item->super_wbp) }}', 'S. WBP')" class="text-blue-700 hover:underline text-[10px] font-black uppercase"><i class="fas fa-file-contract"></i> Lihat</button> @else <span class="text-gray-300 text-[9px] uppercase">Kosong</span> @endif
                    </td>

                    <td class="px-6 py-4 text-center space-y-2">
                        <button id="btn-info_lengkap-{{ $item->id }}" data-color="bg-blue-700" onclick="sendWA('{{ $item->id }}', '{{ $hp }}', 'info_lengkap', '{{ $pj }}', '{{ $wbp }}', '{{ $hub }}')" class="w-full text-white px-3 py-2 rounded-lg font-black uppercase tracking-tighter text-[10px] transition-all {{ !empty($item->histori_info_pernyataan_penjamin_diterima) ? 'bg-blue-700 hover:bg-blue-800' : 'bg-gray-400' }}">Kirim Info Lengkap</button>
                    </td>

                    <td class="px-6 py-4 text-center bg-green-50/20 space-y-2">
                        @if($item->litmas) <button onclick="openFile('{{ asset('storage/' . $item->litmas) }}', 'Litmas')" class="text-green-700 hover:underline text-[10px] font-black uppercase"><i class="fas fa-signature"></i> Lihat Dok</button> @else <span class="text-gray-300 text-[9px] uppercase">Belum Ada</span> @endif
                        <button id="btn-info_litmas-{{ $item->id }}" data-color="bg-green-600" onclick="sendWA('{{ $item->id }}', '{{ $hp }}', 'info_litmas', '{{ $pj }}', '{{ $wbp }}', '{{ $hub }}')" class="w-full text-white px-3 py-2 rounded-lg font-black uppercase tracking-tighter text-[10px] transition-all {{ !empty($item->histori_info_litmas_diterima) ? 'bg-green-600 hover:bg-green-700' : 'bg-gray-400' }}">Kirim Info</button>
                    </td>

                    <td class="px-6 py-4 text-center space-y-2">
                        @if($item->tgl_sidang_tpp) <span class="text-[9px] text-gray-500 font-bold block">Tgl: {{ \Carbon\Carbon::parse($item->tgl_sidang_tpp)->format('d/m/Y') }}</span> @endif
                        @if($item->foto_sidang_tpp) <button onclick="openFile('{{ asset('storage/' . $item->foto_sidang_tpp) }}', 'Sidang TPP')" class="bg-gray-800 hover:bg-black text-white px-3 py-2 rounded-lg font-bold w-full uppercase text-[10px] transition-all">Foto</button> @else <button class="bg-gray-200 text-gray-400 px-3 py-2 rounded-lg font-bold w-full text-[10px] uppercase cursor-not-allowed">Belum Ada</button> @endif
                        <button id="btn-info_tpp-{{ $item->id }}" data-color="bg-cyan-600" onclick="sendWA('{{ $item->id }}', '{{ $hp }}', 'info_tpp', '{{ $pj }}', '{{ $wbp }}', '{{ $hub }}', '{{ $item->tgl_sidang_tpp ?? '' }}')" class="w-full text-white px-3 py-2 rounded-lg font-black uppercase tracking-tighter text-[10px] transition-all {{ !empty($item->histori_info_sidang_tpp) ? 'bg-cyan-600 hover:bg-cyan-700' : 'bg-gray-400' }}">Kirim Info TPP</button>
                    </td>

                    <td class="px-6 py-4 text-center space-y-2">
                        @if($item->tanggal_sk) <span class="text-[9px] text-gray-500 font-bold block">Tgl SK: {{ \Carbon\Carbon::parse($item->tanggal_sk)->format('d/m/Y') }}</span> @endif
                        @if($item->dokumen_sk) <button onclick="openFile('{{ asset('storage/' . $item->dokumen_sk) }}', 'SK Integrasi')" class="text-red-700 hover:underline text-[10px] font-black uppercase"><i class="fas fa-award"></i> Lihat Dok</button> @else <span class="text-gray-300 text-[9px] uppercase">Belum Ada</span> @endif
                        <button id="btn-sk_integrasi-{{ $item->id }}" data-color="bg-red-600" onclick="sendWA('{{ $item->id }}', '{{ $hp }}', 'sk_integrasi', '{{ $pj }}', '{{ $wbp }}', '{{ $hub }}', '', '{{ $item->formatted_tanggal_sk ?? '' }}')" class="w-full text-white px-3 py-2 rounded-lg font-black uppercase tracking-tighter text-[10px] transition-all {{ !empty($item->histori_info_turun_sk) ? 'bg-red-600 hover:bg-red-700' : 'bg-gray-400' }}">Kirim Info SK</button>
                    </td>

                    <td class="px-6 py-4 text-center sticky right-0 bg-white group-hover:bg-blue-50 transition-colors border-l border-gray-50">
                        <div class="flex items-center justify-center gap-3">
                            <button onclick="openHistoriModal('{{ $item->id }}')" class="w-9 h-9 flex items-center justify-center bg-purple-50 text-purple-600 rounded-xl hover:bg-purple-500 hover:text-white transition-all shadow-sm border border-purple-100" title="Histori Informasi"><i class="fas fa-history"></i></button>
                            <button onclick="openUploadModal('{{ $item->id }}')" class="w-9 h-9 flex items-center justify-center bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-500 hover:text-white transition-all shadow-sm border border-blue-100" title="Update Berkas"><i class="fas fa-cloud-upload-alt"></i></button>
                            <button onclick="openEditModal('{{ $item->id }}')" class="w-9 h-9 flex items-center justify-center bg-yellow-50 text-yellow-600 rounded-xl hover:bg-yellow-500 hover:text-white transition-all shadow-sm border border-yellow-100" title="Edit Data"><i class="fas fa-edit"></i></button>
                            <form action="{{ route('layanan.delete', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data pendaftaran?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-9 h-9 flex items-center justify-center bg-red-50 text-red-600 rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-sm border border-red-100"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="17" class="p-24 text-center text-gray-300 italic">Belum Ada Data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-8 flex justify-between items-center px-4">
    <div class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total: {{ $datalayanan->total() }} Data Layanan</div>
    <div>{{ $datalayanan->links() }}</div>
</div>

{{-- INCLUDE MODAL FILES --}}
@include('modals.preview')
@include('modals.upload')
@include('modals.tambah')
@include('modals.edit')
@include('modals.histori')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // 1. DATA GLOBAL SUPER AMAN DARI PHP (Base64)
    // Di-load satu kali saat halaman pertama dibuka
    const encodedAllData = "{{ base64_encode(json_encode($datalayanan->keyBy('id'))) }}";
    const allData = JSON.parse(decodeURIComponent(escape(window.atob(encodedAllData))));
    const waTemplates = @json($wa_templates ?? []);
    const layananUpdateUrl = "{{ url('layanan/update') }}";

    // 2. FORMAT NOMOR HP
    function formatPhoneNumber(number) {
        let formatted = number.replace(/\D/g, ''); 
        if (formatted.startsWith('0')) { formatted = '62' + formatted.substr(1); }
        return formatted;
    }

    // 3. KIRIM WA & UPDATE UI & UPDATE MEMORI JAVASCRIPT REAL-TIME
    function sendWA(id, number, type, penjamin, wbp, hubungan, tanggal_tpp = '', tanggal_sk = '') {
        const cleanNumber = formatPhoneNumber(number);

        // Mapping kunci template WA
        let templateKey = type;
        if (type === 'form_penjamin') templateKey = 'form';
        if (type === 'pengingat_penjamin') templateKey = 'pengingat';
        
        let message = waTemplates[templateKey] || "";
        message = message.replace(/{nama_penjamin}/g, penjamin)
                         .replace(/{nama_wbp}/g, wbp)
                         .replace(/{no_hp}/g, number)
                         .replace(/{hubungan}/g, hubungan)
                         .replace(/{tanggal_tpp}/g, tanggal_tpp)
                         .replace(/{tanggal_sk}/g, tanggal_sk);

        if (type !== 'cek') {
            // A. Update UI Button Langsung Berwarna
            const btnId = `btn-${type}-${id}`;
            const btnElement = document.getElementById(btnId);
            if (btnElement) {
                const activeColor = btnElement.getAttribute('data-color');
                btnElement.classList.remove('bg-gray-400');
                btnElement.classList.add(activeColor);
            }

            // B. Update Memori Global JavaScript (Agar modal history langsung update tanpa reload)
            const typeToHistoryKey = {
                'info': 'histori_info_persyaratan_awal',
                'pengingat': 'histori_pengingat_persyaratan_awal',
                'vcall': 'histori_validasi_vcall',
                'diterima': 'histori_info_persyaratan_awal_diterima',
                'form_penjamin': 'histori_info_pernyataan_penjamin',
                'pengingat_penjamin': 'histori_pengingat_pernyataan_penjamin',
                'info_lengkap': 'histori_info_pernyataan_penjamin_diterima',
                'info_litmas': 'histori_info_litmas_diterima',
                'info_tpp': 'histori_info_sidang_tpp',
                'sk_integrasi': 'histori_info_turun_sk'
            };

            const historyKey = typeToHistoryKey[type];
            if (historyKey && allData[id]) {
                // Buat waktu sesuai timezone komputer pengguna
                let now = new Date();
                let tzOffset = now.getTimezoneOffset() * 60000;
                let localISOTime = new Date(now - tzOffset).toISOString().slice(0, 19).replace('T', ' ');
                allData[id][historyKey] = localISOTime; // Simpan ke ingatan JS
            }
            
            // C. AJAX ke Database
            $.ajax({
                url: `/layanan/update-histori/${id}`,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: { jenis_informasi: type, _token: '{{ csrf_token() }}' },
                success: function(response) { console.log('Berhasil disimpan ke database.'); },
                error: function(xhr) { console.error('AJAX Error:', xhr.responseText); }
            });
        }

        window.open(`https://wa.me/${cleanNumber}?text=${encodeURIComponent(message)}`, '_blank');
    }

    // 4. LOGIC MODAL & SELECT2
    $(document).ready(function() {
        function initSelect2ForModal(modalId) {
            const modal = $(modalId); if (modal.length === 0) return;
            modal.find('select').each(function() {
                if (!$(this).hasClass('select2-hidden-accessible')) {
                    $(this).select2({ placeholder: '-- Pilih --', allowClear: true, width: '100%', dropdownParent: modal, theme: 'default', minimumResultsForSearch: 5, dropdownCssClass: 'select2-smooth-dropdown', selectionCssClass: 'select2-smooth-selection', closeOnSelect: true });
                }
            });
        }
        $(document).on('shown.bs.modal', '#modalTambah, #modalEdit', function() { initSelect2ForModal('#' + this.id); });
        initSelect2ForModal('#modalTambah'); initSelect2ForModal('#modalEdit');
        $(document).on('click', function(e) { if (!$(e.target).closest('.select2-container').length && !$(e.target).closest('.select2-dropdown').length) { $('.select2-container--open').each(function() { $(this).find('select').select2('close'); }); } });
        $(document).on('keydown', function(e) { if (e.keyCode === 27) { $('.select2-container--open').each(function() { $(this).find('select').select2('close'); }); } });
    });

    function toggleModal(id) { const modal = document.getElementById(id); modal.classList.toggle('hidden'); modal.classList.toggle('flex'); }
    function handleBackdropClick(event, id) {
        if (event.target.id === id) {
            $('.select2-container--open').each(function() { $(this).find('select').select2('close'); }); toggleModal(id);
            setTimeout(() => { const modalElement = document.getElementById(id); if (modalElement && modalElement.classList.contains('hidden')) { const form = modalElement.querySelector('form'); if (form) { form.reset(); $(`#${id} select`).each(function() { $(this).val('').trigger('change.select2'); }); } } }, 300);
        }
    }

    // 5. PREVIEW FILE
    function openFile(src, title) {
        const modal = document.getElementById('modalPreview'); const container = document.getElementById('previewContent'); document.getElementById('previewTitle').innerText = title;
        if (src.split('.').pop().toLowerCase() === 'pdf') { container.innerHTML = `<embed src="${src}" type="application/pdf" width="100%" height="100%" class="rounded-xl">`; } else { container.innerHTML = `<img src="${src}" class="max-w-full max-h-full object-contain rounded-xl">`; }
        modal.classList.remove('hidden'); modal.classList.add('flex');
    }
    function closePreview() { document.getElementById('modalPreview').classList.add('hidden'); document.getElementById('modalPreview').classList.remove('flex'); document.getElementById('previewContent').innerHTML = ''; }

    // 6. HISTORI MODAL (BACA LANGSUNG DARI MEMORI JS)
    function openHistoriModal(id) {
        try {
            const data = allData[id];
            if (!data) return;

            const historiContent = document.getElementById('historiContent'); 
            if (!historiContent) return; 
            
            historiContent.innerHTML = '';
            
            const historiItems = [
                { key: 'histori_info_persyaratan_awal', label: 'Info Persyaratan Awal' },
                { key: 'histori_pengingat_persyaratan_awal', label: 'Pengingat Persyaratan Awal' },
                { key: 'histori_validasi_vcall', label: 'Validasi Vcall' },
                { key: 'histori_info_persyaratan_awal_diterima', label: 'Info Persyaratan Awal Diterima' },
                { key: 'histori_info_pernyataan_penjamin', label: 'Info Pernyataan Penjamin' },
                { key: 'histori_pengingat_pernyataan_penjamin', label: 'Pengingat Pernyataan Penjamin' },
                { key: 'histori_info_pernyataan_penjamin_diterima', label: 'Info Pernyataan Penjamin Diterima' },
                { key: 'histori_info_litmas_diterima', label: 'Info Litmas Diterima' },
                { key: 'histori_info_sidang_tpp', label: 'Info Sidang TPP' },
                { key: 'histori_info_turun_sk', label: 'Info Turun SK' }
            ];

            let hasHistori = false;
            historiItems.forEach(item => {
                if (data[item.key]) {
                    hasHistori = true;
                    // Format waktu agar cross-browser support (Safari/Chrome/Edge)
                    const validDateString = data[item.key].replace(' ', 'T'); 
                    const timestamp = new Date(validDateString).toLocaleString('id-ID', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' });
                    historiContent.innerHTML += `<div class="histori-item"><div class="histori-timestamp">${timestamp}</div><div class="histori-label">${item.label}</div></div>`;
                }
            });

            if (!hasHistori) { historiContent.innerHTML = '<div class="histori-empty">Belum ada histori informasi yang tercatat</div>'; }
            toggleModal('modalHistori');
        } catch (error) { console.error('Error:', error); }
    }

    // 7. EDIT & UPLOAD MODAL
    function openEditModal(id) {
        const data = allData[id]; if (!data) return;
        $('#formEdit').attr('action', layananUpdateUrl + '/' + data.id); 
       
        // INI YANG DITAMBAHKAN: .trigger('change') agar riwayatnya muncul di Select2
    $('#edit_hubungan').val(data.hubungan).trigger('change');
        $('#edit_hp').val(data.no_hp); $('#edit_tgl_sidang').val(data.tgl_sidang_tpp); $('#edit_catatan').val(data.catatan_persyaratan); $('#edit_wbp').val(data.nama_wbp).trigger('change'); $('#edit_penjamin').val(data.nama_penjamin).trigger('change'); toggleModal('modalEdit');
    // TAMBAHKAN BARIS INI:
    $('#edit_jenis_integrasi').val(data.jenis_integrasi).trigger('change');
    }
    

    function openUploadModal(id) {
        const data = allData[id]; if (!data) return;
        $('#formUpload').attr('action', '/layanan/upload-berkas/' + data.id); $('input[name="tgl_sidang_tpp"]').val(data.tgl_sidang_tpp || ''); $('input[name="tanggal_sk"]').val(data.tanggal_sk || '');
        const mapping = { 'ktp': data.ktp, 'kk': data.kk, 'surat_nikah': data.surat_nikah, 'super_penjamin': data.super_penjamin, 'super_wbp': data.super_wbp, 'litmas': data.litmas, 'sidang_tpp': data.foto_sidang_tpp, 'dokumen_sk': data.dokumen_sk };
        Object.keys(mapping).forEach(field => {
            const badge = document.getElementById('status_' + field); const nameLabel = document.getElementById('filename_' + field); if (!badge || !nameLabel) return;
            if (mapping[field]) { badge.innerText = 'Ada Filenya'; badge.className = 'px-2 py-1 rounded-full uppercase bg-green-100 text-green-600'; nameLabel.innerText = 'File: ' + mapping[field].split('/').pop(); } else { badge.innerText = 'Masih Kosong'; badge.className = 'px-2 py-1 rounded-full uppercase bg-red-100 text-red-600'; nameLabel.innerText = 'Belum ada dokumen'; }
        });
        toggleModal('modalUpload');
    }
</script>
@endsection