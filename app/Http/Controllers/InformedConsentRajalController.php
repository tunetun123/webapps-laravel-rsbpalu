<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InformedConsentRajalController extends Controller
{
    public function index()
    {
        $nosurat = DB::table('antripersetujuanumum')
            ->select('*')
            ->first();

        if (!$nosurat) {
            return view('persetujuan.layouts.notfound', [
                'title' => 'RS Bhayangkara Palu',
                'title_form' => 'Persetujuan Tidak Ditemukan'
            ]);
        }


        $pasien = DB::table('reg_periksa')
            ->select('pasien.no_rkm_medis', 'pasien.nm_pasien', 'pasien.no_ktp', 'pasien.tmp_lahir', 'pasien.tgl_lahir')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->where('reg_periksa.no_rawat', '=', $nosurat->no_rawat)
            ->first();

        $pj = DB::table('surat_persetujuan_umum')
            ->select()
            ->where('no_surat', $nosurat->no_surat)
            ->first();

        return view('persetujuan.informedconsentrajal', [
            'title' => 'RS Bhayangkara Palu',
            'title_form' => 'Silahkan membaca & menyetujui Informed Consent Rawat Jalan RS Bhayangkara Palu',
            'nomorsurat' => $nosurat,
            'pasien' => $pasien,
            'pj' => $pj,
        ]);
    }

    public function store(Request $request)
    {
        // Validasi request
        $validated = $request->validate([
            'no_surat' => 'required',
            'signature' => 'required',
        ]);

        // 1. Proses dan simpan gambar tanda tangan
        $signatureImage = $request->signature; // data:image/png;base64,iVBORw0KGgo...

        // Pisahkan header dari data base64
        @list($type, $data) = explode(';', $signatureImage);
        @list(, $data)      = explode(',', $data);

        // Jika data tidak ada, kirim error
        if (!$data) {
            return response()->json(['message' => 'Format data tanda tangan tidak valid.'], 400);
        }

        // Decode data base64
        $decodedData = base64_decode($data);

        // Buat nama file yang unik
        $filename = 'surat/informed-consent/signatures/ttd-persetujuan-' . $validated['no_surat'] . '.jpeg';

        // Simpan file ke storage (public/signatures)
        Storage::disk('public')->put($filename, $decodedData);

        // 2. Update database
        DB::transaction(function () use ($validated, $filename) {
            // Update tabel surat_persetujuan_umum_pembuat_pernyataan dengan path file tanda tangan
            DB::table('surat_persetujuan_umum_pembuat_pernyataan')
                ->insert([
                    'no_surat' => $validated['no_surat'],
                    'photo' => $filename,
                ]);

            DB::table('surat_persetujuan_umum')
                ->where('no_surat', $validated['no_surat'])
                ->update([
                    'pengobatan_kepada' => '',
                    'nilai_kepercayaan' => '',
                ]);

            // Hapus antrian dari tabel antripersetujuanumum
            DB::table('antripersetujuanumum')->where('no_surat', $validated['no_surat'])->delete();
        });

        return response()->json(['success' => true, 'message' => 'Persetujuan berhasil disimpan. Anda akan dialihkan...']);
    }
}
