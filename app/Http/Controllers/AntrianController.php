<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AntrianController extends Controller
{

    public function getPoli(Request $request)
    {
        if ($request->ajax()) {

            $hari = now()->format('N');

            switch ($hari) {
                case 1:
                    $hari = 'SENIN';
                    break;
                case 2:
                    $hari = 'SELASA';
                    break;
                case 3:
                    $hari = 'RABU';
                    break;
                case 4:
                    $hari = 'KAMIS';
                    break;
                case 5:
                    $hari = 'JUMAT';
                    break;
                case 6:
                    $hari = 'SABTU';
                    break;
                case 7:
                    $hari = 'AKHAD';
                    break;
            }

            $poli = DB::table('jadwal')
                ->select(
                    'dokter.nm_dokter',
                    'poliklinik.nm_poli',
                    'jadwal.jam_mulai',
                    'jadwal.jam_selesai',
                    'poliklinik.kd_poli',
                    'dokter.kd_dokter'
                )
                ->join('dokter', 'dokter.kd_dokter', '=', 'jadwal.kd_dokter')
                ->join('poliklinik', 'jadwal.kd_poli', '=', 'poliklinik.kd_poli')
                ->where('jadwal.hari_kerja', $hari)
                ->whereRaw('CURTIME() BETWEEN DATE_SUB(jadwal.jam_mulai, INTERVAL 60 MINUTE)
                   AND DATE_ADD(jadwal.jam_selesai, INTERVAL 10 MINUTE)')
                ->groupBy('jadwal.kd_poli', 'dokter.kd_dokter')
                ->get();

            return response()->json($poli);
        }
        // Jika bukan request AJAX, kembalikan response error
        return response()->json(['error' => 'Invalid request'], 400);
    }
    /**
     * Mendapatkan jumlah antrian untuk loket tertentu
     *
     * @param Request $request
     * @param int $loketId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAntrian(Request $request, $kdDokter)
    {
        // Validasi apakah ini adalah request AJAX
        if ($request->ajax()) {
            // Ambil tanggal sekarang (timezone UTC +7)
            $tanggal = now()->format('Y-m-d');

            // Hitung jumlah antrian berdasarkan tanggal dan loket_id
            $jumlahAntrian = DB::table('tbl_antrian')
                ->where('tanggal', $tanggal)
                ->where('kd_dokter', $kdDokter)
                ->count();

            // Tentukan nomor antrian berikutnya
            $nomorAntrian = $jumlahAntrian + 1;

            // Format dan kembalikan data sebagai response JSON
            return response()->json([
                'nomor_antrian' => number_format($nomorAntrian, 0, '', '.'),
            ]);
        }

        // Jika bukan request AJAX, kembalikan response error
        return response()->json(['error' => 'Invalid request'], 400);
    }

    /**
     * Tambahkan nomor antrian baru untuk loket tertentu
     *
     * @param Request $request
     * @param int $loketId
     * @return \Illuminate\Http\JsonResponse
     */
    public function postAntrian(Request $request, $kdDokter, $kdPoli)
    {
        // Validasi apakah ini adalah request AJAX
        if ($request->ajax()) {
            // Ambil tanggal sekarang (timezone UTC +7)
            $tanggal = now()->format('Y-m-d');

            // Cari nomor antrian terakhir berdasarkan tanggal dan loket_id
            $lastNoAntrian = DB::table('tbl_antrian')
                ->where('tanggal', $tanggal)
                ->where('kd_dokter', $kdDokter)
                ->max('no_antrian');

            // Tentukan nomor antrian berikutnya
            $noAntrian = $lastNoAntrian ? $lastNoAntrian + 1 : 1;

            // Masukkan data baru ke tabel "tbl_antrian"
            $insert = DB::table('tbl_antrian')->insert([
                'kd_dokter' => $kdDokter,
                'kd_poli' => $kdPoli,
                'tanggal' => $tanggal,
                'no_antrian' => $noAntrian,
                'updated_date' => now()->format('Y-m-d H:i:s'),
            ]);

            // Jika berhasil, kembalikan pesan sukses
            if ($insert) {
                return response()->json(['message' => 'Sukses', 'no_antrian' => $noAntrian]);
            }

            // Jika gagal, kembalikan pesan error
            return response()->json(['error' => 'Gagal menambahkan antrian'], 500);
        }

        // Jika bukan request AJAX, kembalikan response error
        return response()->json(['error' => 'Invalid request'], 400);
    }

    public function getAntrianDashboard(Request $request)
    {
        // Periksa apakah request adalah AJAX
        if ($request->ajax()) {

            $tanggal = now()->format('Y-m-d');
            // $hari = now()->format('N');
            // Lakukan satu query untuk mengambil semua data yang diperlukan
            $antrian = DB::table('tbl_antrian')
                ->select(
                    'tbl_antrian.kd_poli',
                    'tbl_antrian.status',
                    'poliklinik.nm_poli',
                    'dokter.nm_dokter',
                    DB::raw('SUM(CASE WHEN tbl_antrian.status = 0 THEN 1 ELSE 0 END) as sisa_antrian'),
                    DB::raw('MAX(CASE WHEN tbl_antrian.status = 1 THEN tbl_antrian.no_antrian END) as antrian_sekarang'),
                    DB::raw('MIN(CASE WHEN tbl_antrian.status = 0 THEN tbl_antrian.no_antrian END) as antrian_selanjutnya')
                )
                ->join('poliklinik', 'tbl_antrian.kd_poli', '=', 'poliklinik.kd_poli')
                ->join('dokter', 'tbl_antrian.kd_dokter', '=', 'dokter.kd_dokter')
                ->where('tbl_antrian.tanggal', $tanggal)
                ->groupBy('tbl_antrian.kd_poli')
                ->get();

            $response = [];
            foreach ($antrian as $data) {
                $response[$data->kd_poli] = [
                    'nm_poli' => $data->nm_poli,
                    'nm_dokter' => $data->nm_dokter,
                    'no_antrian' => $data->antrian_sekarang ? number_format($data->antrian_sekarang, 0, '', '.') : '-',
                    'sisa_antrian' => number_format($data->sisa_antrian, 0, '', '.'),
                    'antrian_selanjutnya' => $data->antrian_selanjutnya ? number_format($data->antrian_selanjutnya, 0, '', '.') : '-'
                ];
            }

            return response()->json($response);
        }

        // Jika bukan AJAX request, return error
        return response()->json(['error' => 'Invalid request'], 400);
    }

    public function getAntrianStatus(Request $request, $kdDokter)
    {
        // Periksa apakah request adalah AJAX
        if ($request->ajax()) {

            $tanggal = now()->format('Y-m-d');
            // $hari = now()->format('N');
            // Lakukan satu query untuk mengambil semua data yang diperlukan
            $antrian = DB::table('tbl_antrian')
                ->select(
                    DB::raw('SUM(CASE WHEN tbl_antrian.status = 0 THEN 1 ELSE 0 END) as sisa_antrian'),
                    DB::raw('MAX(CASE WHEN tbl_antrian.status = 1 THEN tbl_antrian.no_antrian END) as antrian_sekarang'),
                    DB::raw('MIN(CASE WHEN tbl_antrian.status = 0 THEN tbl_antrian.no_antrian END) as antrian_selanjutnya')
                )
                ->where('tbl_antrian.tanggal', $tanggal)
                ->where('tbl_antrian.kd_dokter', $kdDokter)
                ->first();

            $response = [
                'no_antrian' => $antrian->antrian_sekarang ? number_format($antrian->antrian_sekarang, 0, '', '.') : '-',
                'sisa_antrian' => number_format($antrian->sisa_antrian, 0, '', '.'),
                'antrian_selanjutnya' => $antrian->antrian_selanjutnya ? number_format($antrian->antrian_selanjutnya, 0, '', '.') : '-'
            ];


            return response()->json($response);
        }

        // Jika bukan AJAX request, return error
        return response()->json(['error' => 'Invalid request'], 400);
    }

    // public function getInformasiAntrian($loketId)
    // {
    //     $tanggal = now()->format('Y-m-d');

    //     $jumlahAntrian = DB::table('tbl_antrian')
    //         ->where('tanggal', $tanggal)
    //         ->where('loket_id', $loketId)
    //         ->count();

    //     $antrianSekarang = DB::table('tbl_antrian')
    //         ->where('tanggal', $tanggal)
    //         ->where('loket_id', $loketId)
    //         ->where('status', 1)
    //         ->orderBy('updated_date', 'desc')
    //         ->value('no_antrian');

    //     $antrianSelanjutnya = DB::table('tbl_antrian')
    //         ->where('tanggal', $tanggal)
    //         ->where('loket_id', $loketId)
    //         ->where('status', 0)
    //         ->orderBy('no_antrian', 'asc')
    //         ->value('no_antrian');

    //     $sisaAntrian = DB::table('tbl_antrian')
    //         ->where('tanggal', $tanggal)
    //         ->where('loket_id', $loketId)
    //         ->where('status', 0)
    //         ->count('id');

    //     return response()->json([
    //         'jumlah_antrian' => number_format($jumlahAntrian, 0, '', '.'),
    //         'antrian_sekarang' => number_format($antrianSekarang, 0, '', '.'),
    //         'antrian_selanjutnya' => number_format($antrianSelanjutnya, 0, '', '.'),
    //         'sisa_antrian' => number_format($sisaAntrian, 0, '', '.'),
    //     ]);
    // }


    public function updateAntrian(Request $request)
    {
        $id = $request->input('id');
        DB::table('tbl_antrian')->where('id', $id)->update(['status' => 1]);

        return response()->json(['message' => 'Antrian berhasil diperbarui']);
    }

    public function getAntrianData(Request $request, $kdDokter)
    {
        // Periksa apakah request adalah AJAX
        if ($request->ajax()) {
            $tanggal = now()->format('Y-m-d');
            $antrian = DB::table('tbl_antrian')
                ->where('tanggal', $tanggal)
                ->where('kd_dokter', $kdDokter)
                ->get();

            return response()->json(['data' => $antrian]);
        }

        // Jika bukan AJAX request, return error
        return response()->json(['error' => 'Invalid request'], 400);
    }
}
