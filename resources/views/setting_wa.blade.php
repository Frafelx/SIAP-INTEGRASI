@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex justify-between items-end mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-[#0a2d5a] tracking-tight uppercase">Setting Template WhatsApp</h1>
            <p class="text-sm text-gray-500 mt-1 font-medium italic">
                Sesuaikan isi pesan otomatis untuk layanan pendaftaran integrasi.
            </p>
        </div>
        <div class="bg-blue-50 border border-blue-100 px-4 py-2 rounded-xl text-[10px] text-blue-700 font-bold flex gap-3 uppercase tracking-widest shadow-sm">
            <span>{nama_wbp}</span>
            <span>{nama_penjamin}</span>
            <span>{hubungan}</span>
            <span>{no_hp}</span>
            <span>{tanggal_tpp}</span>
            <span>{tanggal_sk}</span>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-500 text-white rounded-2xl shadow-lg flex items-center gap-3 font-bold text-sm animate-bounce">
        <i class="fas fa-check-circle text-xl"></i> {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('setting.wa.update') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        <div class="lg:col-span-2 space-y-6">
            @php 
                $labels = [
                    'info' => ['label' => 'Kirim Info Persyaratan', 'icon' => 'fa-file-invoice', 'color' => 'blue'],
                    'vcall' => ['label' => 'Permintaan Video Call', 'icon' => 'fa-video', 'color' => 'purple'],
                    'pengingat' => ['label' => 'Pengingat Berkas Kurang', 'icon' => 'fa-bell', 'color' => 'orange'],
                    'diterima' => ['label' => 'Pendaftaran Diterima', 'icon' => 'fa-check-double', 'color' => 'green'],
                    'form' => ['label' => 'Kirim Form Super Penjamin', 'icon' => 'fa-file-alt', 'color' => 'indigo'],
                    'pengingat_wbp' => ['label' => 'Kirim Pengingat Super Penjamin', 'icon' => 'fa-bell', 'color' => 'amber'],
                    'info_lengkap' => ['label' => 'Kirim Info Lengkap', 'icon' => 'fa-info', 'color' => 'slate'],
                    'info_litmas' => ['label' => 'Kirim Info Litmas', 'icon' => 'fa-signature', 'color' => 'emerald'],
                    'info_tpp' => ['label' => 'Kirim Info TPP', 'icon' => 'fa-info-circle', 'color' => 'cyan'],
                    'sk_integrasi' => ['label' => 'Surat Keputusan Integrasi', 'icon' => 'fa-award', 'color' => 'red'],
                ];
            @endphp

            @foreach($settings as $key => $value)
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-{{ $labels[$key]['color'] }}-100 text-{{ $labels[$key]['color'] }}-600 flex items-center justify-center">
                        <i class="fas {{ $labels[$key]['icon'] }}"></i>
                    </div>
                    <label class="text-sm font-black text-gray-700 uppercase tracking-tight">{{ $labels[$key]['label'] }}</label>
                </div>
                <textarea name="{{ $key }}" rows="4" 
                    class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 text-sm text-gray-600 focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all outline-none leading-relaxed"
                    placeholder="Masukkan template pesan...">{{ $value }}</textarea>
            </div>
            @endforeach
        </div>

        <div class="space-y-6">
            <div class="bg-[#0a2d5a] rounded-3xl p-8 text-white shadow-xl relative overflow-hidden">
                <i class="fas fa-info-circle absolute -right-4 -top-4 text-8xl opacity-10"></i>
                <h3 class="text-lg font-black uppercase mb-4 relative z-10">Panduan Variabel</h3>
                <ul class="space-y-4 text-xs font-medium text-blue-100 relative z-10">
                    <li class="flex gap-3 items-start">
                        <span class="text-yellow-400 font-bold bg-white/10 px-1.5 rounded">{nama_wbp}</span>
                        <span>Akan otomatis berubah menjadi Nama WBP yang bersangkutan.</span>
                    </li>
                    <li class="flex gap-3 items-start">
                        <span class="text-yellow-400 font-bold bg-white/10 px-1.5 rounded">{nama_penjamin}</span>
                        <span>Akan otomatis berubah menjadi Nama Penjamin/Keluarga.</span>
                    </li>
                    <li class="flex gap-3 items-start">
                        <span class="text-yellow-400 font-bold bg-white/10 px-1.5 rounded">{hubungan}</span>
                        <span>Akan berubah menjadi status hubungan (Istri/Ayah, dll).</span>
                    </li>
                    <li class="flex gap-3 items-start">
                        <span class="text-yellow-400 font-bold bg-white/10 px-1.5 rounded">{no_hp}</span>
                        <span>Menampilkan nomor HP penjamin di dalam pesan.</span>
                    </li>
                    <li class="flex gap-3 items-start">
                        <span class="text-yellow-400 font-bold bg-white/10 px-1.5 rounded">{tanggal_tpp}</span>
                        <span>Menampilkan tanggal Sidang TPP yang telah diinput.</span>
                    </li>
                    <li class="flex gap-3 items-start">
                        <span class="text-yellow-400 font-bold bg-white/10 px-1.5 rounded">{tanggal_sk}</span>
                        <span>Menampilkan tanggal Surat Keputusan Integrasi yang telah diinput.</span>
                    </li>
                </ul>
            </div>

            <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-500 text-[#0a2d5a] font-black py-5 rounded-3xl shadow-lg transition-all transform hover:-translate-y-1 flex items-center justify-center gap-3 uppercase tracking-widest text-sm">
                <i class="fas fa-save text-xl"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection