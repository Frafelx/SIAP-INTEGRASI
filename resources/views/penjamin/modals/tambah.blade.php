<div id="modalTambahPenjamin" class="hidden fixed inset-0 bg-[#0a2d5a]/60 items-center justify-center z-50 p-4 backdrop-blur-md">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="p-8 border-b border-gray-100 bg-white flex justify-between items-center">
            <h2 class="text-2xl font-black text-[#0a2d5a] uppercase">Pendaftaran Penjamin</h2>
            <button onclick="toggleModal('modalTambahPenjamin')" class="text-gray-400 hover:text-red-500 transition-all text-2xl">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 overflow-y-auto bg-gray-50 flex-1">
            <form action="{{ route('penjamin.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">Nama Lengkap</label>
                        <input type="text" name="nama" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm outline-none" required>
                    </div>
                    <div>
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">NIK (Opsional)</label>
                        <input type="number" name="nik" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm outline-none">
                    </div>
                    <div>
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">No. HP</label>
                        <input type="number" name="hp" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm outline-none" required>
                    </div>
                    <div>
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">Foto Diri (Opsional)</label>
                        <input type="file" name="foto" class="w-full bg-white border-0 shadow-sm rounded-2xl p-3 text-xs">
                    </div>
                    <div>
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">Foto KTP (Opsional)</label>
                        <input type="file" name="foto_ktp" class="w-full bg-white border-0 shadow-sm rounded-2xl p-3 text-xs">
                    </div>
                </div>
                <div class="mt-8 flex gap-4">
                    <button type="submit" class="flex-1 bg-[#0a2d5a] text-white font-black py-4 rounded-2xl hover:bg-blue-900 transition-all uppercase tracking-widest text-sm">SIMPAN DATA</button>
                    <button type="button" onclick="toggleModal('modalTambahPenjamin')" class="flex-1 bg-white text-gray-400 font-bold py-4 rounded-2xl border border-gray-200 uppercase tracking-widest text-xs text-center">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>