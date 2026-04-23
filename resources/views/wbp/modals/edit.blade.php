<div id="modalEditWbp" class="hidden fixed inset-0 bg-[#0a2d5a]/60 items-center justify-center z-50 p-4 backdrop-blur-md">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="p-8 border-b border-gray-100 bg-white flex justify-between items-center">
            <h2 class="text-2xl font-black text-[#0a2d5a] tracking-tight uppercase">Edit Data WBP</h2>
            <button onclick="toggleModal('modalEditWbp')" class="w-10 h-10 rounded-full bg-gray-50 text-gray-400 hover:text-red-500 transition-all flex items-center justify-center text-xl">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 overflow-y-auto bg-gray-50 flex-1">
            <form id="formEditWbp" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">Nama Lengkap</label>
                        <input type="text" name="nama" id="edit_wbp_nama" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-bold" required>
                    </div>
                    <div>
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">Nama Ayah</label>
                        <input type="text" name="nama_ayah" id="edit_wbp_ayah" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-bold" required>
                    </div>
                    <div>
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1 mb-2 block">Jenis Kelamin</label>
                        <div class="flex gap-4">
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="jenis_kelamin" id="edit_jk_pria" value="Pria" class="peer hidden">
                                <div class="p-4 bg-white border-2 border-transparent rounded-2xl text-center peer-checked:border-blue-500 peer-checked:bg-blue-50 font-bold text-xs uppercase text-gray-500 peer-checked:text-blue-700">Pria</div>
                            </label>
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="jenis_kelamin" id="edit_jk_wanita" value="Wanita" class="peer hidden">
                                <div class="p-4 bg-white border-2 border-transparent rounded-2xl text-center peer-checked:border-pink-500 peer-checked:bg-pink-50 font-bold text-xs uppercase text-gray-500 peer-checked:text-pink-700">Wanita</div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="mt-10 flex gap-4">
                    <button type="submit" class="flex-1 bg-[#0a2d5a] text-white font-black py-4 rounded-2xl hover:bg-blue-900 shadow-xl uppercase tracking-widest text-sm">Update Data</button>
                    <button type="button" onclick="toggleModal('modalEditWbp')" class="flex-1 bg-white text-gray-400 font-bold py-4 rounded-2xl border border-gray-200 uppercase tracking-widest text-xs">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>