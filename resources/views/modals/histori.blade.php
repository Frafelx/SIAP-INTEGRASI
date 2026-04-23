<!-- Modal Histori Informasi -->
<div id="modalHistori" onclick="handleBackdropClick(event,'modalHistori')" class="hidden fixed inset-0 bg-[#0a2d5a]/60 items-center justify-center z-50 p-4 backdrop-blur-md">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="p-8 border-b border-gray-100 bg-white flex justify-between items-center">
            <h2 class="text-2xl font-black text-[#0a2d5a] tracking-tight uppercase">Histori Proses Informasi</h2>
            <button onclick="toggleModal('modalHistori')" class="w-10 h-10 rounded-full bg-gray-50 text-gray-400 hover:bg-red-50 hover:text-red-500 transition-all flex items-center justify-center text-xl">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 overflow-y-auto bg-gray-50 flex-1">
            <div class="space-y-4" id="historiContent">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
    </div>
</div>

<style>
    .histori-item {
        background: white;
        border-radius: 1rem;
        padding: 1rem;
        border-left: 4px solid #3B82F6;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: all 0.2s ease;
    }
    .histori-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .histori-timestamp {
        font-size: 0.75rem;
        color: #6B7280;
        font-weight: 600;
    }
    .histori-label {
        font-size: 0.875rem;
        font-weight: 700;
        color: #1F2937;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .histori-empty {
        text-align: center;
        padding: 3rem;
        color: #9CA3AF;
        font-style: italic;
    }
</style>