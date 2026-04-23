<div id="modalEdit" onclick="handleBackdropClick(event,'modalEdit')" class="hidden fixed inset-0 bg-[#0a2d5a]/60 items-center justify-center z-50 p-4 backdrop-blur-md">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="p-8 border-b border-gray-100 bg-white flex justify-between items-center">
            <h2 class="text-2xl font-black text-[#0a2d5a] tracking-tight uppercase">Edit Pendaftaran</h2>
            <button onclick="toggleModal('modalEdit')" class="w-10 h-10 rounded-full bg-gray-50 text-gray-400 hover:bg-red-50 hover:text-red-500 transition-all flex items-center justify-center text-xl">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 overflow-y-auto bg-gray-50 flex-1">
            <form id="formEdit" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">Jenis Integrasi</label>
                        <select name="jenis_integrasi" id="edit_jenis_integrasi" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
                            <option value="">-- Pilih Jenis Integrasi --</option>
                            <option value="CB">CB</option>
                            <option value="PB">PB</option>
                            <option value="CMB">CMB</option>
                            <option value="ASIMILASI">ASIMILASI</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-[11px] font-black text-blue-700 uppercase ml-1">Nama WBP (SIPIRMAN)</label>
                        <select name="nama_wbp" id="edit_wbp" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
                            <option value="">-- Pilih Tahanan --</option>
                            @foreach($dataWbp as $wbp)
                                <option value="{{ $wbp->nama_tahanan }}">{{ $wbp->nama_tahanan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[11px] font-black text-blue-700 uppercase ml-1">Nama Penjamin (SIPIRMAN)</label>
                        <select name="nama_penjamin" id="edit_penjamin" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
                            <option value="">-- Pilih Penjamin --</option>
                            @foreach($dataPenjamin as $p)
                                <option value="{{ $p->nama }}" data-hp="{{ $p->hp }}">{{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[11px] font-black text-gray-400 uppercase ml-1">Hubungan</label>
                        <select name="hubungan" id="edit_hubungan" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
                            <option value="">-- Pilih Hubungan --</option>
                            <option value="Suami">Suami</option>
                            <option value="Istri">Istri</option>
                            <option value="Ayah">Ayah</option>
                            <option value="Ibu">Ibu</option>
                            <option value="Anak">Anak</option>
                            <option value="Kakak">Kakak</option>
                            <option value="Adik">Adik</option>
                            <option value="Keluarga">Keluarga</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[11px] font-black text-gray-400 uppercase ml-1">No. HP Penjamin</label>
                        <input type="number" name="no_hp" id="edit_hp" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-bold" required>
                    </div>
                    <input type="hidden" name="tgl_sidang_tpp" id="edit_tgl_sidang">
                    <input type="hidden" name="catatan_persyaratan" id="edit_catatan">
                </div>
                <div class="mt-10 flex gap-4">
                    <button type="submit" class="flex-1 bg-[#0a2d5a] text-white font-black py-4 rounded-2xl hover:bg-blue-900 shadow-xl transition-all uppercase tracking-widest text-sm">SIMPAN PERUBAHAN</button>
                    <button type="button" onclick="toggleModal('modalEdit')" class="flex-1 bg-white text-gray-400 font-bold py-4 rounded-2xl border border-gray-200 hover:bg-gray-100 transition uppercase tracking-widest text-xs">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>