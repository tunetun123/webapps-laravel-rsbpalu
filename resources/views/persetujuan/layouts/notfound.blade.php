@extends('persetujuan.layouts.main')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-5 text-center">
            <div class="mb-4">
                <i class="bi-exclamation-triangle-fill text-warning" style="font-size: 4rem;"></i>
            </div>
            <h3 class="fw-bold">Data Tidak Ditemukan</h3>
            <p class="text-muted fs-5">
                Data Persetujuan Umum (General Consent) untuk Anda belum disiapkan oleh petugas pendaftaran.
            </p>
            <p class="mb-4">
                Silakan hubungi petugas pendaftaran untuk mempersiapkan formulir, kemudian segarkan kembali halaman ini.
            </p>
            <button onclick="window.location.reload()" class="btn btn-primary btn-lg">
                <i class="bi-arrow-clockwise me-2"></i>
                Refresh Halaman
            </button>
        </div>
    </div>
@endsection
