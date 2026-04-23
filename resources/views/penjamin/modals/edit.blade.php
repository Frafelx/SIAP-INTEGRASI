<div id="modalEditPenjamin" class="hidden fixed inset-0 bg-[#0a2d5a]/60 items-center justify-center z-50 p-4 backdrop-blur-md">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="p-8 border-b border-gray-100 bg-white flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-black text-[#0a2d5a] tracking-tight uppercase">Edit Data Penjamin</h2>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">Perbarui Informasi Penjamin Sipirman</p>
            </div>
            <button onclick="toggleModal('modalEditPenjamin')" class="w-10 h-10 rounded-full bg-gray-50 text-gray-400 hover:bg-red-50 hover:text-red-500 transition-all flex items-center justify-center text-xl">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 overflow-y-auto bg-gray-50 flex-1">
            <form id="formEditPenjamin" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">Nama Lengkap</label>
                        <input type="text" name="nama" id="edit_penjamin_nama" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-bold text-[#0a2d5a]" required>
                    </div>

                    <div>
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">NIK (Opsional)</label>
                        <input type="number" name="nik" id="edit_penjamin_nik" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-bold text-[#0a2d5a]">
                    </div>

                    <div>
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">No. HP</label>
                        <input type="number" name="hp" id="edit_penjamin_hp" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-bold text-[#0a2d5a]" required>
                    </div>

                    <div>
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">Ganti Foto Diri</label>
                        <input type="file" name="foto" class="w-full bg-white border-0 shadow-sm rounded-2xl p-3 text-xs">
                    </div>

                    <div>
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">Ganti Foto KTP</label>
                        <input type="file" name="foto_ktp" class="w-full bg-white border-0 shadow-sm rounded-2xl p-3 text-xs">
                    </div>
                </div>

                <div class="mt-10 flex gap-4">
                    <button type="submit" class="flex-1 bg-[#0a2d5a] text-white font-black py-4 rounded-2xl hover:bg-blue-900 shadow-xl shadow-blue-100 transition-all uppercase tracking-widest text-sm">
                        <i class="fas fa-save mr-2"></i> Update Penjamin
                    </button>
                    <button type="button" onclick="toggleModal('modalEditPenjamin')" class="flex-1 bg-white text-gray-400 font-bold py-4 rounded-2xl border border-gray-200 hover:bg-gray-100 transition uppercase tracking-widest text-xs">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>