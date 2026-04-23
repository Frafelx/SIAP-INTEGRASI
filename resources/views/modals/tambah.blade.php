<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div id="modalTambah" onclick="handleBackdropClick(event,'modalTambah')" class="hidden fixed inset-0 bg-[#0a2d5a]/60 items-center justify-center z-50 p-4 backdrop-blur-md">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="p-8 border-b border-gray-100 bg-white flex justify-between items-center">
            <h2 class="text-2xl font-black text-[#0a2d5a] tracking-tight uppercase">Pendaftaran Baru</h2>
            <button onclick="toggleModal('modalTambah')" class="w-10 h-10 rounded-full bg-gray-50 text-gray-400 hover:bg-red-50 hover:text-red-500 transition-all flex items-center justify-center text-xl">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 overflow-y-auto bg-gray-50 flex-1">
            <form action="{{ route('layanan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">Tanggal Daftar</label>
                        <input type="date" name="tanggal_daftar" value="{{ date('Y-m-d') }}" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
                    </div>
                    
                    <div>
                        <label class="text-[11px] font-black text-[#0a2d5a] uppercase ml-1">Jenis Integrasi</label>
                        <select name="jenis_integrasi" id="select_jenis_integrasi" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
                            <option value="">-- Pilih Jenis Integrasi --</option>
                            <option value="CB">CB</option>
                            <option value="PB">PB</option>
                            <option value="CMB">CMB</option>
                            <option value="ASIMILASI">ASIMILASI</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-[11px] font-black text-blue-700 uppercase ml-1">Nama WBP (SIPIRMAN)</label>
                        <select name="nama_wbp" id="select_wbp" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
                            <option value="">-- Pilih Tahanan --</option>
                            @foreach($dataWbp as $wbp)
                                <option value="{{ $wbp->nama_tahanan }}">{{ $wbp->nama_tahanan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[11px] font-black text-blue-700 uppercase ml-1">Nama Penjamin (SIPIRMAN)</label>
                        <select name="nama_penjamin" id="select_penjamin" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
                            <option value="">-- Pilih Penjamin --</option>
                            @foreach($dataPenjamin as $p)
                                <option value="{{ $p->nama }}" data-hp="{{ $p->hp }}">{{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[11px] font-black text-gray-400 uppercase ml-1">Hubungan</label>
                        <select name="hubungan" id="select_hubungan" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none" required>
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
                        <label class="text-[11px] font-black text-gray-400 uppercase ml-1 text-blue-800">No. HP Penjamin</label>
                        <input type="number" name="no_hp" id="input_hp" class="w-full bg-white border-0 shadow-sm rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-bold" required>
                    </div>
                </div>
                <div class="mt-10 flex gap-4">
                    <button type="submit" class="flex-1 bg-[#0a2d5a] text-white font-black py-4 rounded-2xl hover:bg-blue-900 shadow-xl transition-all uppercase tracking-widest text-sm">SIMPAN DATA</button>
                    <button type="button" onclick="toggleModal('modalTambah')" class="flex-1 bg-white text-gray-400 font-bold py-4 rounded-2xl border border-gray-200 hover:bg-gray-100 transition uppercase tracking-widest text-xs">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .select2-container--default .select2-selection--single {
        border: 0 !important;
        border-radius: 1rem !important;
        height: 56px !important;
        padding: 12px !important;
        box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05) !important;
        transition: all 0.2s ease !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 54px !important;
        transition: transform 0.2s ease !important;
    }
    .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow {
        transform: rotate(180deg) !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 0 !important;
        padding-right: 20px !important;
        line-height: 32px !important;
        font-size: 14px !important;
        color: #374151 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #9CA3AF !important;
        font-weight: 500 !important;
    }
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #3B82F6 !important;
        box-shadow: 0 0 0 3px rgb(59 130 246 / 0.1) !important;
    }
    .select2-dropdown {
        border: 0 !important;
        border-radius: 1rem !important;
        box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 10px 10px -5px rgb(0 0 0 / 0.04) !important;
        margin-top: 8px !important;
        animation: select2DropdownFade 0.2s ease-out !important;
    }
    .select2-container--default .select2-results__option {
        padding: 12px 16px !important;
        font-size: 14px !important;
        color: #374151 !important;
        transition: all 0.15s ease !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #EBF4FF !important;
        color: #1E40AF !important;
    }
    .select2-container--default .select2-results__option--selected {
        background-color: #3B82F6 !important;
        color: white !important;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #D1D5DB !important;
        border-radius: 0.5rem !important;
        padding: 8px 12px !important;
        font-size: 14px !important;
        transition: border-color 0.2s ease !important;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #3B82F6 !important;
        outline: none !important;
    }

    @keyframes select2DropdownFade {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Smooth scrolling for modal */
    .modal-content {
        scroll-behavior: smooth;
    }

    /* Loading state for select2 */
    .select2-container--default .select2-selection--single .select2-selection__clear {
        color: #9CA3AF !important;
        font-size: 18px !important;
        font-weight: bold !important;
        transition: color 0.2s ease !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear:hover {
        color: #EF4444 !important;
    }

    /* Smooth Select2 animations and performance optimizations */
    .select2-smooth-dropdown {
        animation: select2FadeIn 0.2s ease-out !important;
    }

    .select2-smooth-selection {
        transition: all 0.15s ease !important;
    }

    .select2-smooth-selection:hover {
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1) !important;
    }

    @keyframes select2FadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Optimize Select2 performance */
    .select2-container--default .select2-results__option {
        transition: background-color 0.15s ease, color 0.15s ease !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__clear {
        transition: color 0.2s ease !important;
    }

    /* Ensure search box is visible and functional */
    .select2-container--default .select2-search--dropdown {
        padding: 8px !important;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field {
        margin: 0 !important;
        padding: 8px 12px !important;
        border-radius: 6px !important;
        border: 1px solid #d1d5db !important;
        font-size: 14px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #3b82f6 !important;
        outline: none !important;
        box-shadow: 0 0 0 3px rgb(59 130 246 / 0.1) !important;
    }

    /* Ensure dropdown can be closed by clicking outside */
    .select2-dropdown {
        z-index: 9999 !important;
    }

    /* Fix for modal backdrop click */
    .select2-container--open {
        z-index: 10000 !important;
    }
</style>

<script>
// Modal functions - optimized for smooth performance
function toggleModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.toggle('hidden');
        modal.classList.toggle('flex');

        // Smooth scroll to top when opening modal
        if (!modal.classList.contains('hidden')) {
            const modalContent = modal.querySelector('.overflow-y-auto');
            if (modalContent) {
                modalContent.scrollTop = 0;
            }
        }
    }
}

function handleBackdropClick(event, id) {
    if (event.target.id === id) {
        // Close any open Select2 dropdowns first
        if (typeof $ !== 'undefined' && $.fn.select2) {
            $('.select2-container--open').each(function() {
                $(this).find('select').select2('close');
            });
        }

        toggleModal(id);

        // Optimized reset - only reset if modal is actually closing
        setTimeout(() => {
            const modalElement = document.getElementById(id);
            if (modalElement && modalElement.classList.contains('hidden')) {
                // Reset form fields smoothly
                const form = modalElement.querySelector('form');
                if (form) {
                    form.reset();
                    // Reset Select2 instances
                    if (typeof $ !== 'undefined' && $.fn.select2) {
                        $(`#${id} select`).each(function() {
                            $(this).val('').trigger('change.select2');
                        });
                    }
                }
            }
        }, 300); // Wait for transition to complete
    }
}

// Prevent modal lag by debouncing rapid clicks
let modalClickTimeout;
function debounceModalToggle(id) {
    clearTimeout(modalClickTimeout);
    modalClickTimeout = setTimeout(() => {
        toggleModal(id);
    }, 100);
}

// Close Select2 dropdown when clicking outside or pressing ESC
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Select2 for modal dropdowns
    function initSelect2ForModal() {
        // Initialize Jenis Integrasi Select2 (BARU)
        $('#select_jenis_integrasi').each(function() {
            if (!$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2({
                    placeholder: '-- Pilih Jenis Integrasi --',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#modalTambah'),
                    theme: 'default',
                    minimumResultsForSearch: -1, // Sembunyikan search box untuk dropdown ini
                    dropdownCssClass: 'select2-smooth-dropdown',
                    selectionCssClass: 'select2-smooth-selection',
                    closeOnSelect: true
                });
            }
        });

        // Initialize WBP Select2
        $('#select_wbp').each(function() {
            if (!$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2({
                    placeholder: '-- Pilih Tahanan --',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#modalTambah'),
                    theme: 'default',
                    minimumResultsForSearch: 5, // Show search for 5+ items
                    dropdownCssClass: 'select2-smooth-dropdown',
                    selectionCssClass: 'select2-smooth-selection',
                    closeOnSelect: true,
                    escapeMarkup: function (markup) {
                        return markup;
                    },
                    templateResult: function (data) {
                        if (data.loading) return data.text;
                        return data.text;
                    },
                    templateSelection: function (data) {
                        return data.text;
                    }
                });
            }
        });

        // Initialize Penjamin Select2
        $('#select_penjamin').each(function() {
            if (!$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2({
                    placeholder: '-- Pilih Penjamin --',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#modalTambah'),
                    theme: 'default',
                    minimumResultsForSearch: 5,
                    dropdownCssClass: 'select2-smooth-dropdown',
                    selectionCssClass: 'select2-smooth-selection',
                    closeOnSelect: true,
                    escapeMarkup: function (markup) {
                        return markup;
                    },
                    templateResult: function (data) {
                        if (data.loading) return data.text;
                        return data.text;
                    },
                    templateSelection: function (data) {
                        return data.text;
                    }
                });
            }
        });

        // Initialize Hubungan Select2
        $('#select_hubungan').each(function() {
            if (!$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2({
                    placeholder: '-- Pilih Hubungan --',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#modalTambah'),
                    theme: 'default',
                    minimumResultsForSearch: -1, // Sembunyikan search box untuk hubungan
                    dropdownCssClass: 'select2-smooth-dropdown',
                    selectionCssClass: 'select2-smooth-selection',
                    closeOnSelect: true
                });
            }
        });
    }

    // Initialize Select2 when modal opens
    const modalTambah = document.getElementById('modalTambah');
    if (modalTambah) {
        // Use MutationObserver to detect when modal becomes visible
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                    const isVisible = !modalTambah.classList.contains('hidden');
                    if (isVisible && typeof $ !== 'undefined' && $.fn.select2) {
                        // Small delay to ensure modal is fully rendered
                        setTimeout(function() {
                            initSelect2ForModal();
                        }, 100);
                    }
                }
            });
        });

        observer.observe(modalTambah, {
            attributes: true,
            attributeFilter: ['class']
        });

        // Also initialize on page load if modal is already visible
        if (!modalTambah.classList.contains('hidden') && typeof $ !== 'undefined' && $.fn.select2) {
            initSelect2ForModal();
        }

        // Auto-fill phone number when penjamin is selected
        $(document).on('change', '#select_penjamin', function() {
            const selectedOption = $(this).find('option:selected');
            const phoneNumber = selectedOption.data('hp');
            if (phoneNumber) {
                $('#input_hp').val(phoneNumber);
            } else {
                $('#input_hp').val('');
            }
        });
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (typeof $ !== 'undefined' && $.fn.select2) {
            if (!$(e.target).closest('.select2-container').length && !$(e.target).closest('.select2-dropdown').length) {
                $('.select2-container--open').each(function() {
                    $(this).find('select').select2('close');
                });
            }
        }
    });

    // ESC key to close dropdown
    document.addEventListener('keydown', function(e) {
        if (e.keyCode === 27) { // ESC key
            if (typeof $ !== 'undefined' && $.fn.select2) {
                $('.select2-container--open').each(function() {
                    $(this).find('select').select2('close');
                });
            }
        }
    });
});
</script>