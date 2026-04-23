<div id="modalPreview" class="hidden fixed inset-0 bg-[#0a2d5a]/90 items-center justify-center z-[100] p-4 backdrop-blur-sm" onclick="closePreview()">
    <div class="relative max-w-5xl w-full h-[90vh] flex flex-col items-center" onclick="event.stopPropagation()">
        <button onclick="closePreview()" class="absolute -top-10 right-0 text-white text-3xl hover:text-red-400 transition-colors">
            <i class="fas fa-times"></i>
        </button>
        <h3 id="previewTitle" class="text-white font-black uppercase tracking-widest mb-4 text-center">Preview Dokumen</h3>
        
        <div id="previewContent" class="bg-white p-2 rounded-2xl shadow-2xl w-full h-full overflow-hidden flex justify-center italic bg-gray-100">
            </div>
    </div>
</div>