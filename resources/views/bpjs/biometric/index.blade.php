@extends('layouts.main')
@section('content')
    <div class="row justify-content-lg-center">
        <div class="col-lg-12 mb-4">
            <div class="px-4 py-3 mb-4 bg-white rounded-2 shadow-sm">
                <!-- judul halaman -->
                <div class="d-flex align-items-center me-md-auto">
                    <i class="bi bi-fingerprint text-success me-3 fs-3"></i>
                    <h1 class="h5 pt-2">{{ $title }}</h1>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="/apm/bpjs/biometric/identify" method="POST">
                        @csrf
                        <div class="mb-3 text-center">
                            <label for="identity" class="form-label">
                                <h4>Silahkan Masukkan Nomor Peserta BPJS atau NIK Anda</h4>
                            </label>
                            <div class="d-flex gap-3">
                                <input type="text"
                                    class="form-control text-center @error('identity') is-invalid @enderror" id="identity"
                                    name="identity" required>
                                <button type="submit" class="btn btn-primary">Validasi</button>
                                <button type="button" class="btn btn-secondary"
                                    onclick="document.getElementById('identity').value = ''">Hapus</button>
                            </div>
                        </div>

                    </form>
                    <div class="text-center">
                        <p>Pastikan anda telah melakukan pendaftaran.</p>
                        <p>Jika anda mengalami kesulitan, silahkan hubungi petugas di rumah sakit.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Script to show modal on page load -->
    <script>
        $(document).ready(function() {
            @error('identity')
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: '{{ $message }}',
                    confirmButtonText: 'OK'
                });
            @enderror
        });
    </script>
@endsection
