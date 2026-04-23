<div id="modalUpload" onclick="handleBackdropClick(event,'modalUpload')" class="hidden fixed inset-0 bg-[#0a2d5a]/60 items-center justify-center z-50 p-4 backdrop-blur-md">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-white">
            <div>
                <h2 class="text-xl font-black text-[#0a2d5a] uppercase">Upload Dokumen</h2>
                <p class="text-sm text-gray-500 mt-1">Pilih file baru untuk mengganti dokumen yang sudah ada atau tambahkan file baru.</p>
            </div>
            <button type="button" onclick="toggleModal('modalUpload')" class="text-gray-400 hover:text-red-500 transition-colors"><i class="fas fa-times text-xl"></i></button>
        </div>
        <form id="formUpload" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 bg-gray-50 overflow-y-auto">
            @csrf
            <div class="grid grid-cols-1 gap-3 bg-white rounded-3xl p-4 border border-gray-200">
                <h3 class="text-sm font-black text-[#0a2d5a] uppercase mb-2">Status Dokumen Saat Ini</h3>
                @php 
                    $docs = [
                        'ktp' => 'Foto KTP', 
                        'kk' => 'Kartu Keluarga', 
                        'surat_nikah' => 'Surat Nikah',
                        'super_penjamin' => 'Surat Pernyataan Penjamin',
                        'super_wbp' => 'Surat Pernyataan WBP',
                        'litmas' => 'Dokumen Litmas',
                        'sidang_tpp' => 'Hasil Sidang TPP',
                        'dokumen_sk' => 'Dokumen SK Integrasi'
                    ];
                @endphp
                @foreach($docs as $key => $label)
                <div class="flex items-center justify-between gap-3 text-xs font-bold uppercase tracking-wider text-gray-600">
                    <span>{{ $label }}</span>
                    <span id="status_{{ $key }}" class="px-2 py-1 rounded-full bg-red-100 text-red-600">Belum Ada</span>
                </div>
                <div class="text-[11px] text-gray-500" id="filename_{{ $key }}">Tidak ada file</div>
                @endforeach
            </div>
            <div class="grid grid-cols-1 gap-4">

                @foreach($docs as $key => $label)
                <div>
                    <label class="text-[10px] font-black text-gray-500 uppercase ml-1">{{ $label }}</label>
                    <input type="file" name="{{ $key }}" class="w-full bg-white border border-gray-200 rounded-xl p-2 text-xs transition duration-150 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    @if($key === 'sidang_tpp')
                    <div class="mt-2">
                        <label class="text-[10px] font-black text-gray-500 uppercase ml-1">Tanggal Sidang TPP</label>
                        <input type="date" name="tgl_sidang_tpp" value="{{ $item->tgl_sidang_tpp ?? '' }}" class="w-full bg-white border border-gray-200 rounded-xl p-2 text-xs transition duration-150 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    </div>
                    @elseif($key === 'dokumen_sk')
                    <div class="mt-2">
                        <label class="text-[10px] font-black text-gray-500 uppercase ml-1">Tanggal Pelaksanaan Integrasi</label>
                        <input type="date" name="tanggal_sk" value="{{ $item->tanggal_sk ?? '' }}" class="w-full bg-white border border-gray-200 rounded-xl p-2 text-xs transition duration-150 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    </div>
                    @endif
                </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <button type="submit" class="w-full bg-blue-600 text-white font-black py-4 rounded-2xl hover:bg-blue-700 shadow-lg transition-all uppercase text-xs tracking-widest">
                    Simpan Perubahan Dokumen
                </button>
                <button type="button" onclick="toggleModal('modalUpload')" class="w-full bg-white text-gray-600 font-bold py-4 rounded-2xl border border-gray-200 hover:bg-gray-100 transition-all uppercase text-xs tracking-widest">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>