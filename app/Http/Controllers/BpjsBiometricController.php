<?php

namespace App\Http\Controllers;

use App\Services\BpjsBiometricService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\StatusCode;
use Illuminate\Database\QueryException;

class BpjsBiometricController extends Controller
{
    private $service;


    public function __construct()
    {
        $this->service = new BpjsBiometricService();
    }

    public function index()
    {
        return view('bpjs.biometric.scan2', [
            'title' => 'Validasi Biometrik BPJS'
        ]);
    }

    public function isRegistered($nik)
    {
        // Logic to handle biometric validation
        try {
            $register = DB::table('pasien')
                ->select(
                    'pasien.no_peserta',
                )
                ->join('reg_periksa', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                ->where('pasien.no_ktp', $nik)
                ->orWhere('pasien.no_peserta', $nik)
                ->whereDate('reg_periksa.tgl_registrasi', now()->format('Y-m-d'))
                ->first();

            if (!$register) {
                $result = "Anda Belum melakukan pendaftaran hari ini. Silahkan melakukan pendaftaran terlebih dahulu.";
                return response()->json($result, 400);
            }
            return true;
        } catch (QueryException $e) {
            $result = "Tidak dapat terhubung ke database. Silahkan hubungi IT. \n Error Message: " . $e->getMessage();
            return response()->json($result, 503);
        }
    }

    public function verify(Request $request)
    {
        $request->validate([
            'nik' => 'required',
            'image' => 'required',
            'encoding' => 'required|array' // Sekarang kita menerima array 'encoding'
        ]);

        $isRegistered = $this->isRegistered($request->nik);

        if ($isRegistered) {
            $this->service->init('Bhayangkaraida', '#Bhayangkara2025');

            // Kirim array encoding ke service, bukan gambar base64
            $match = $this->service->verifyFace($request->nik, $request->encoding);

            if ($match['status'] === StatusCode::OK || $match['status'] === StatusCode::ALREADY_REGISTERED) {
                // echo "✅ Verification successful";
                return response()->json($match['message']);
            } else if ($match['status'] === StatusCode::UNREGISTERED) {
                // return response()->json($match['message'], 400);

                $this->register($request->nik, $request->image);
            } else {
                return response()->json($match['message'], 400);
            }
        }
    }

    public function register($nik, $photo)
    {

        $match = $this->service->registerFace($nik, $photo, false);

        if ($match['status'] === StatusCode::OK || $match['status'] === StatusCode::ALREADY_REGISTERED) {
            // echo "✅ Verification successful";
            return response()->json($match['message']);
        } else {
            return response()->json($match['message'], 400);
        }
    }
}
