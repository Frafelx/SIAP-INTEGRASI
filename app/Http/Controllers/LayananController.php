<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LayananController extends Controller
{
    /**
     * Tampilan Dashboard Utama
     */
    public function dashboard(Request $request)
    {
        // Filter tanggal
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $baseQuery = DB::table('layanan_integrasi');

        if ($startDate && $endDate) {
            $baseQuery->whereBetween('tanggal_daftar', [$startDate, $endDate]);
        }

        $totalPengajuan = (clone $baseQuery)->count();

        // --- LOGIKA WATERFALL (PINDAH KAMAR) BERDASARKAN HISTORI WA ---
        $menungguRespon = (clone $baseQuery)->whereNull('histori_info_persyaratan_awal_diterima')->count();
        $syaratAwalLengkap = (clone $baseQuery)->whereNotNull('histori_info_persyaratan_awal_diterima')->whereNull('histori_info_pernyataan_penjamin_diterima')->count();
        $syaratPenjaminLengkap = (clone $baseQuery)->whereNotNull('histori_info_pernyataan_penjamin_diterima')->whereNull('histori_info_litmas_diterima')->count();
        $litmasDiterima = (clone $baseQuery)->whereNotNull('histori_info_litmas_diterima')->whereNull('histori_info_sidang_tpp')->count();
        $sidangTpp = (clone $baseQuery)->whereNotNull('histori_info_sidang_tpp')->whereNull('histori_info_turun_sk')->count();
        $turunSk = (clone $baseQuery)->whereNotNull('histori_info_turun_sk')->count();
        $sudahTerlayani = $turunSk;

        $terbaru = DB::table('layanan_integrasi')->orderBy('id', 'desc')->limit(5)->get();

        // === TAMBAHAN BARU DI SINI ===
        // Ambil data pendukung untuk dropdown Modal di halaman Dashboard
        $dataWbp = DB::connection('sipirman')->table('data_titipan')->select('nama_tahanan')->distinct()->get();
        $dataPenjamin = DB::connection('sipirman')->table('penitip')->select('nama', 'hp')->distinct()->get();

        // === PASTIKAN dataWbp & dataPenjamin DITAMBAHKAN KE COMPACT ===
        return view('dashboard', compact(
            'totalPengajuan', 'menungguRespon', 'syaratAwalLengkap', 
            'syaratPenjaminLengkap', 'litmasDiterima', 'sidangTpp', 'turunSk', 'sudahTerlayani',
            'terbaru', 'startDate', 'endDate', 'dataWbp', 'dataPenjamin'
        ));
    }

    /**
     * --- BAGIAN LAYANAN INTEGRASI ---
     */
    public function index(Request $request)
    {
        $search = $request->search;
        
        $query = DB::table('layanan_integrasi')
            ->select(
                'id', 'tanggal_daftar', 'jenis_integrasi', 'nama_wbp', 'nama_penjamin', 'hubungan', 'no_hp',
                'ktp', 'kk', 'surat_nikah', 'super_penjamin', 'super_wbp', 'litmas', 
                'tgl_sidang_tpp', 'foto_sidang_tpp', 'tanggal_sk', 'dokumen_sk', 'catatan_persyaratan',
                'histori_info_persyaratan_awal', 
                'histori_pengingat_persyaratan_awal', 
                'histori_validasi_vcall',
                'histori_info_persyaratan_awal_diterima', 
                'histori_info_pernyataan_penjamin', 
                'histori_pengingat_pernyataan_penjamin',
                'histori_info_pernyataan_penjamin_diterima', 
                'histori_info_litmas_diterima', 
                'histori_info_sidang_tpp', 
                'histori_info_turun_sk',
                DB::raw("DATE_FORMAT(tanggal_sk, '%d/%m/%Y') as formatted_tanggal_sk")
            );

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_wbp', 'LIKE', "%$search%")
                  ->orWhere('nama_penjamin', 'LIKE', "%$search%");
            });
        }

        $datalayanan = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        $dataWbp = DB::connection('sipirman')->table('data_titipan')->select('nama_tahanan')->distinct()->get();
        $dataPenjamin = DB::connection('sipirman')->table('penitip')->select('nama', 'hp')->distinct()->get();

        $path = storage_path('app/settings_wa.json');
        if (!file_exists($path)) {
            $defaultTemplates = [
                'info' => 'Halo {nama_penjamin}, info persyaratan WBP {nama_wbp}...',
                'vcall' => 'Halo {nama_penjamin}, jadwal V-Call WBP {nama_wbp}...',
                'pengingat' => 'Halo {nama_penjamin}, pengingat berkas WBP {nama_wbp}...',
                'diterima' => 'Halo {nama_penjamin}, berkas WBP {nama_wbp} DITERIMA.',
                'form' => 'Halo {nama_penjamin}, berikut form terkait Super Penjamin untuk WBP {nama_wbp}.',
                'pengingat_wbp' => 'Halo {nama_penjamin}, ini pengingat untuk Super WBP terkait WBP {nama_wbp}.',
                'info_litmas' => 'Halo {nama_penjamin}, info dokumen Litmas untuk WBP {nama_wbp}.',
                'info_tpp' => 'Halo {nama_penjamin}, info Sidang TPP untuk WBP {nama_wbp} pada tanggal {tanggal_tpp}.',
                'info_lengkap' => 'Halo {nama_penjamin}, berikut info lengkap untuk WBP {nama_wbp}.',
                'sk_integrasi' => 'Halo {nama_penjamin}, SK Integrasi untuk WBP {nama_wbp} telah diterbitkan pada tanggal {tanggal_sk}.',
            ];
            file_put_contents($path, json_encode($defaultTemplates, JSON_PRETTY_PRINT));
            $wa_templates = $defaultTemplates;
        } else {
            $existing = json_decode(file_get_contents($path), true);
            $defaultTemplates = [
                'info' => 'Halo {nama_penjamin}, info persyaratan WBP {nama_wbp}...',
                'vcall' => 'Halo {nama_penjamin}, jadwal V-Call WBP {nama_wbp}...',
                'pengingat' => 'Halo {nama_penjamin}, pengingat berkas WBP {nama_wbp}...',
                'diterima' => 'Halo {nama_penjamin}, berkas WBP {nama_wbp} DITERIMA.',
                'form' => 'Halo {nama_penjamin}, berikut form terkait Super Penjamin untuk WBP {nama_wbp}.',
                'pengingat_wbp' => 'Halo {nama_penjamin}, ini pengingat untuk Super WBP terkait WBP {nama_wbp}.',
                'info_litmas' => 'Halo {nama_penjamin}, info dokumen Litmas untuk WBP {nama_wbp}.',
                'info_tpp' => 'Halo {nama_penjamin}, info Sidang TPP untuk WBP {nama_wbp} pada tanggal {tanggal_tpp}.',
                'info_lengkap' => 'Halo {nama_penjamin}, berikut info lengkap untuk WBP {nama_wbp}.',
                'sk_integrasi' => 'Halo {nama_penjamin}, SK Integrasi untuk WBP {nama_wbp} telah diterbitkan pada tanggal {tanggal_sk}.',
            ];
            $wa_templates = array_merge($defaultTemplates, is_array($existing) ? $existing : []);
        }

        return view('layanan', compact('datalayanan', 'dataWbp', 'dataPenjamin', 'search', 'wa_templates'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_wbp' => 'required', 'nama_penjamin' => 'required', 'no_hp' => 'required']);

        $file_ktp = $request->hasFile('ktp') ? $request->file('ktp')->store('uploads/layanan', 'public') : null;
        $file_kk = $request->hasFile('kk') ? $request->file('kk')->store('uploads/layanan', 'public') : null;
        $file_sn = $request->hasFile('surat_nikah') ? $request->file('surat_nikah')->store('uploads/layanan', 'public') : null;

        DB::table('layanan_integrasi')->insert([
            'tanggal_daftar' => $request->tanggal_daftar,
            'jenis_integrasi' => $request->jenis_integrasi,
            'nama_wbp'       => $request->nama_wbp,
            'nama_penjamin'  => $request->nama_penjamin,
            'hubungan'       => $request->hubungan,
            'no_hp'          => $request->no_hp,
            'ktp'            => $file_ktp,
            'kk'             => $file_kk,
            'surat_nikah'    => $file_sn,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return redirect()->route('layanan')->with('success', 'Data Pendaftaran Berhasil Disimpan!');
    }

    public function update(Request $request, $id)
{
    $request->validate(['nama_wbp' => 'required', 'nama_penjamin' => 'required', 'no_hp' => 'required']);

    DB::table('layanan_integrasi')->where('id', $id)->update([
        'jenis_integrasi' => $request->jenis_integrasi, // <-- TAMBAHKAN INI
        'nama_wbp'        => $request->nama_wbp,
        'nama_penjamin'   => $request->nama_penjamin,
        'hubungan'        => $request->hubungan,
        'no_hp'           => $request->no_hp,
        'tgl_sidang_tpp'  => $request->tgl_sidang_tpp,
        'catatan_persyaratan' => $request->catatan_persyaratan,
        'updated_at'      => now(),
    ]);

    return redirect()->route('layanan')->with('success', 'Data berhasil diperbarui!');
}

    public function uploadBerkas(Request $request, $id)
    {
        $request->validate([
            'ktp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'kk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'surat_nikah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'super_penjamin' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'super_wbp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'litmas' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'sidang_tpp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'dokumen_sk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'tgl_sidang_tpp' => 'nullable|date',
            'tanggal_sk' => 'nullable|date',
        ]);

        $layanan = DB::table('layanan_integrasi')->where('id', $id)->first();
        $updateData = [];
        $fields = [
            'ktp' => 'ktp', 'kk' => 'kk', 'surat_nikah' => 'surat_nikah', 
            'super_penjamin' => 'super_penjamin', 'super_wbp' => 'super_wbp', 
            'litmas' => 'litmas', 'sidang_tpp' => 'foto_sidang_tpp', 'dokumen_sk' => 'dokumen_sk'
        ];

        foreach ($fields as $inputName => $dbColumn) {
            if ($request->hasFile($inputName)) {
                if ($layanan && isset($layanan->$dbColumn) && $layanan->$dbColumn) {
                    Storage::disk('public')->delete($layanan->$dbColumn);
                }
                $updateData[$dbColumn] = $request->file($inputName)->store('uploads/layanan', 'public');
            }
        }

        if ($request->filled('tgl_sidang_tpp')) {
            $updateData['tgl_sidang_tpp'] = $request->tgl_sidang_tpp;
        }

        if ($request->filled('tanggal_sk')) {
            $updateData['tanggal_sk'] = $request->tanggal_sk;
        }

        if (!empty($updateData)) {
            DB::table('layanan_integrasi')->where('id', $id)->update($updateData);
            return redirect()->back()->with('success', 'Berkas berhasil diperbarui!');
        }
        return redirect()->back()->with('info', 'Tidak ada berkas yang diunggah.');
    }

    public function destroy($id)
    {
        $layanan = DB::table('layanan_integrasi')->where('id', $id)->first();
        if ($layanan) {
            $fields = ['ktp', 'kk', 'surat_nikah', 'super_penjamin', 'super_wbp', 'litmas', 'foto_sidang_tpp', 'dokumen_sk'];
            foreach ($fields as $field) {
                if (isset($layanan->$field) && $layanan->$field) {
                    Storage::disk('public')->delete($layanan->$field);
                }
            }
            DB::table('layanan_integrasi')->where('id', $id)->delete();
            return redirect()->route('layanan')->with('success', 'Data Berhasil Dihapus!');
        }
        return redirect()->route('layanan')->with('error', 'Data tidak ditemukan!');
    }

    /**
     * --- FITUR SETTING WHATSAPP ---
     */
    public function settingWA()
    {
        $path = storage_path('app/settings_wa.json');
        $default = [
            'info' => '',
            'vcall' => '',
            'pengingat' => '',
            'diterima' => '',
            'form' => '',
            'pengingat_wbp' => '',
            'info_lengkap' => '',
            'info_litmas' => '',
            'info_tpp' => '',
            'sk_integrasi' => '',
        ];
        if (!file_exists($path)) {
            file_put_contents($path, json_encode($default, JSON_PRETTY_PRINT));
        }
        $settings = array_merge($default, json_decode(file_get_contents($path), true) ?? []);
        return view('setting_wa', compact('settings'));
    }

    public function updateSettingWA(Request $request)
    {
        $path = storage_path('app/settings_wa.json');
        $data = $request->except('_token');
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
        return redirect()->back()->with('success', 'Template pesan berhasil diperbarui!');
    }

    /**
     * --- MASTER DATA WBP (SIPIRMAN) ---
     */
    public function wbpIndex(Request $request)
    {
        $search = $request->input('search');
        $query = DB::connection('sipirman')->table('tahanan')
            ->select('id', 'code_napi', 'nama', 'nama_ayah', 'jenis_kelamin'); // nama_ayah & jenis_kelamin wajib ada
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                  ->orWhere('code_napi', 'LIKE', "%{$search}%")
                  ->orWhere('nama_ayah', 'LIKE', "%{$search}%"); // search nama ayah juga
            });
        }
        $dataWbp = $query->orderBy('nama', 'asc')->paginate(20)->withQueryString();
        return view('wbp.index', compact('dataWbp', 'search'));
    }

    public function wbpStore(Request $request)
    {
        $request->validate(['nama' => 'required', 'nama_ayah' => 'required', 'jenis_kelamin' => 'required']);
        do {
            $uniqueCode = strtoupper(Str::random(8));
            $exists = DB::connection('sipirman')->table('tahanan')->where('code_napi', $uniqueCode)->exists();
        } while ($exists);
        DB::connection('sipirman')->table('tahanan')->insert([
            'nama' => $request->nama, 'code_napi' => $uniqueCode, 'nama_ayah' => $request->nama_ayah,
            'jenis_kelamin' => $request->jenis_kelamin, 'tanggal_masuk' => now(),
        ]);
        return redirect()->route('wbp.index')->with('success', 'Data WBP Berhasil Ditambahkan!');
    }

    public function wbpUpdate(Request $request, $id)
    {
        DB::connection('sipirman')->table('tahanan')->where('id', $id)->update([
            'nama' => $request->nama, 'nama_ayah' => $request->nama_ayah, 'jenis_kelamin' => $request->jenis_kelamin,
        ]);
        return redirect()->back()->with('success', 'Data WBP berhasil diperbarui!');
    }

    public function wbpDelete($id)
    {
        DB::connection('sipirman')->table('tahanan')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data WBP telah dihapus!');
    }

    /**
     * --- MASTER DATA PENJAMIN (SIPIRMAN) ---
     */
    public function penjaminIndex(Request $request)
    {
        $search = $request->search;
        $query = DB::connection('sipirman')->table('penitip');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'LIKE', "%$search%")->orWhere('hp', 'LIKE', "%$search%");
            });
        }
        $dataPenjamin = $query->paginate(20)->withQueryString();
        return view('penjamin.index', compact('dataPenjamin', 'search'));
    }

    public function penjaminStore(Request $request)
    {
        $request->validate(['nama' => 'required', 'hp' => 'required']);
        $data = ['nama' => $request->nama, 'nik' => $request->nik, 'hp' => $request->hp];
        if ($request->hasFile('foto')) { $data['foto'] = $request->file('foto')->store('uploads/penjamin', 'public'); }
        if ($request->hasFile('foto_ktp')) { $data['foto_ktp'] = $request->file('foto_ktp')->store('uploads/penjamin', 'public'); }
        DB::connection('sipirman')->table('penitip')->insert($data);
        return redirect()->route('penjamin.index')->with('success', 'Data Penjamin Berhasil Ditambahkan!');
    }

    public function penjaminUpdate(Request $request, $id)
    {
        $request->validate(['nama' => 'required', 'hp' => 'required']);
        $data = ['nama' => $request->nama, 'nik' => $request->nik, 'hp' => $request->hp];
        if ($request->hasFile('foto')) { $data['foto'] = $request->file('foto')->store('uploads/penjamin', 'public'); }
        if ($request->hasFile('foto_ktp')) { $data['foto_ktp'] = $request->file('foto_ktp')->store('uploads/penjamin', 'public'); }
        DB::connection('sipirman')->table('penitip')->where('id', $id)->update($data);
        return redirect()->route('penjamin.index')->with('success', 'Data Penjamin Berhasil Diperbarui!');
    }

    public function penjaminDelete($id)
    {
        DB::connection('sipirman')->table('penitip')->where('id', $id)->delete();
        return redirect()->route('penjamin.index')->with('success', 'Data Penjamin Berhasil Dihapus!');
    }

    /**
     * Update histori informasi ketika WA dikirim
     */
    public function updateHistoriInformasi(Request $request, $id)
    {
        $request->validate([
            'jenis_informasi' => 'required|string'
        ]);

        $jenisInformasi = $request->jenis_informasi;
        $kolomHistori = '';

        switch ($jenisInformasi) {
            case 'info':
                $kolomHistori = 'histori_info_persyaratan_awal';
                break;
            case 'pengingat':
                $kolomHistori = 'histori_pengingat_persyaratan_awal';
                break;
            case 'vcall':
                $kolomHistori = 'histori_validasi_vcall';
                break;
            case 'diterima':
                $kolomHistori = 'histori_info_persyaratan_awal_diterima';
                break;
            case 'form_penjamin':
                $kolomHistori = 'histori_info_pernyataan_penjamin';
                break;
            case 'pengingat_penjamin':
                $kolomHistori = 'histori_pengingat_pernyataan_penjamin';
                break;
            case 'info_lengkap':
                $kolomHistori = 'histori_info_pernyataan_penjamin_diterima';
                break;
            case 'info_litmas':
                $kolomHistori = 'histori_info_litmas_diterima';
                break;
            case 'info_tpp':
                $kolomHistori = 'histori_info_sidang_tpp';
                break;
            case 'sk_integrasi':
                $kolomHistori = 'histori_info_turun_sk';
                break;
            default:
                return response()->json(['success' => false, 'message' => 'Jenis informasi tidak valid']);
        }

        DB::table('layanan_integrasi')
            ->where('id', $id)
            ->update([$kolomHistori => now()]);

        return response()->json(['success' => true, 'message' => 'Histori informasi berhasil diperbarui']);
    }
}