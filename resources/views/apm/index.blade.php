@extends('layouts.main')
@section('content')
    <div class="row gx-2">

        <!-- link halaman cetak nomor antrian -->
        <div class="col-lg-4 mb-4">
            <a href="/antrian/cetak" class="btn">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-2">
                        <div class="feature-icon-1 bg-info bg-gradient mb-4">
                            <img src="{{ asset('assets/img/home/queue.png') }}" alt="daftar" class="img-fluid">
                        </div>
                        <h3>Cetak Antrean</h3>
                        <p class="mb-4">Cetak antrean untuk pasien daftar secara manual.
                        </p>
                        {{-- <a href="nomor-antrian" class="btn btn-success rounded-pill px-4 py-2">
                        Tampilkan <i class="bi-chevron-right ms-2"></i>
                    </a> --}}
                    </div>
                </div>
            </a>
        </div>

        <div class="col-lg-4 mb-4">
            <a href="/bpjs/biometric/scan" class="btn">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-2">
                        <div class="feature-icon-1 bg-gradient mb-4">
                            <img src="{{ asset('assets/img/home/bpjs.png') }}" alt="daftar" class="img-fluid">
                        </div>
                        <h3>Validasi Biometrik BPJS</h3>
                        <p class="mb-4">Validasi Wajah dan Fingerprint kunjungan pasien BPJS.</p>
                        {{-- <a href="panggilan-antrian" class="btn btn-success rounded-pill px-4 py-2">
                        Tampilkan <i class="bi-chevron-right ms-2"></i>
                    </a> --}}
                    </div>
                </div>
            </a>
        </div>
        <!-- link halaman pendaftaran poliklinik pasien umum -->
        <div class="col-lg-4 mb-4">
            <a href="/daftar-poliklinik" class="btn disabled">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-2">
                        <div class="feature-icon-1 bg-info bg-gradient mb-4">
                            <img src="{{ asset('assets/img/home/medical-checkup.png') }}" alt="daftar" class="img-fluid">
                        </div>
                        <h3>Pendaftaran Poliklinik</h3>
                        <p class="mb-4">Pendaftaran pasien Poliklinik <b>(khusus pasien umum)</b>.</p>
                        {{-- <a href="panggilan-antrian" class="btn btn-success rounded-pill px-4 py-2">
                        Tampilkan <i class="bi-chevron-right ms-2"></i>
                    </a> --}}
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row gx-2">

        <!-- link halaman sep khusus mobile jkn -->
        <div class="col-lg-4 mb-4">
            <a href="/sep-mjkn" class="btn disabled">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-2">
                        <div class="feature-icon-1 bg-gradient mb-4">
                            <img src="{{ asset('assets/img/home/mjkn.png') }}" alt="daftar" class="img-fluid">
                        </div>
                        <h3>Pasien Mobile JKN</h3>
                        <p class="mb-4">Halaman pembuatan SEP khusus pengguna Mobile JKN.</p>

                    </div>
                </div>
            </a>
        </div>

        <!-- link halaman cetak nomor antrian -->
        <div class="col-lg-4 mb-4">
            <a href="/nomor-antrian" class="btn disabled">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-2">
                        <div class="feature-icon-1 bg-gradient mb-4">
                            <img src="{{ asset('assets/img/home/bpjs.png') }}" alt="daftar" class="img-fluid">
                        </div>
                        <h3>CETAK SEP BPJS</h3>
                        <p class="mb-4">Halaman pembuatan SEP secara mandiri untuk pasien rujukan baru.
                        </p>

                    </div>
                </div>
            </a>
        </div>

        <!-- link halaman sep khusus mobile jkn -->
        <div class="col-lg-4 mb-4">
            <a href="/sep" class="btn disabled">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-2">
                        <div class="feature-icon-1 bg-gradient mb-4">
                            <img src="{{ asset('assets/img/home/satusehat.png') }}" alt="daftar" class="img-fluid">
                        </div>
                        <h3>Aktivasi Satu Sehat</h3>
                        <p class="mb-4">Aktivasi rekam medis pada Aplikasi Satusehat Mobile.</p>
                        {{-- <a href="panggilan-antrian" class="btn btn-success rounded-pill px-4 py-2">
                        Tampilkan <i class="bi-chevron-right ms-2"></i>
                    </a> --}}
                    </div>
                </div>
            </a>
        </div>
    </div>
@endsection
