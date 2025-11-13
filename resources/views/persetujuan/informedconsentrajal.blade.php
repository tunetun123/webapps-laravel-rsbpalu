@extends('persetujuan.layouts.main')
@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form action="/persetujuan/rajal/informed-consent" method="POST" id="consentForm">
                @csrf
                {{-- Hidden input untuk data pasien, bisa disesuaikan --}}
                <input type="hidden" name="no_surat" value="{{ $nomorsurat->no_surat ?? '' }}">

                <!-- Data Pasien -->
                <div class="row mb-2">
                    <div class="col-md-12">
                        <label class="form-label fw-bold">1. Biodata Pasien</label>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Pasien</label>
                        <input type="text" class="form-control" value="{{ $pasien->nm_pasien ?? 'Nama Pasien' }}"
                            readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nomor Rekam Medis</label>
                        <input type="text" class="form-control" value="{{ $pasien->no_rkm_medis ?? '00-00-00' }}"
                            readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Lahir</label>
                        <input type="text" class="form-control" value="{{ $pasien->tgl_lahir ?? 'dd-mm-yyyy' }}"
                            readonly>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <label class="form-label fw-bold">2. Biodata Penanggung Jawab</label>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Nama Penanggung Jawab</label>
                        <input type="text" class="form-control" value="{{ $pj->nama_pj ?? 'Nama Pasien' }}" readonly>
                    </div>
                    <div class="col-md-1 mb-3">
                        <label class="form-label fw-bold">Umur</label>
                        <input type="text" class="form-control" value="{{ $pj->umur_pj ?? '00-00-00' }}" readonly>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Nomor KTP</label>
                        <input type="text" class="form-control" value="{{ $pj->no_ktppj ?? 'dd-mm-yyyy' }}" readonly>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label fw-bold">Nomor HP</label>
                        <input type="text" class="form-control" value="{{ $pj->no_hp ?? '08xx-xxxx-xxxx' }}" readonly>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Hubungan dengan Pasien</label>
                        <input type="text" class="form-control" value="{{ $pj->hubungan ?? 'Hubungan' }}" readonly>
                    </div>
                </div>

                <hr>

                <!-- Isi Informed Consent -->
                <div class="mb-4">
                    <div class="border rounded p-3" style="max-height: 500px; overflow-y: auto;">
                        <h5 class="text-center">PERSETUJUAN UMUM (GENERAL CONSENT)</h5>
                        <h6 class="text-center">NOMOR SURAT : {{ $nomorsurat->no_surat }}</h6>
                        <p>
                            Saya yang bertanda tangan di bawah ini, menyatakan bahwa saya telah menerima informasi dan
                            memahami mengenai:
                        </p>
                        <ol>
                            <li>
                                <strong>Hak dan Kewajiban Pasien:</strong> Saya memahami hak saya sebagai pasien dan
                                kewajiban yang harus saya penuhi selama mendapatkan pelayanan di RS Bhayangkara Palu.
                            </li>
                            <li>
                                <strong>Persetujuan Pelayanan Kesehatan:</strong> Saya menyetujui untuk menerima
                                perawatan, diagnostik, dan prosedur medis lain yang diperlukan yang direkomendasikan oleh
                                dokter dan tenaga kesehatan lainnya.
                            </li>
                            <li>
                                <strong>Pelepasan Informasi:</strong> Saya memberikan izin kepada rumah sakit untuk
                                memberikan informasi tentang diagnosis, hasil pelayanan dan pengobatan saya kepada keluarga
                                dekat atau pihak lain yang saya tunjuk, serta kepada perusahaan asuransi atau pihak lain
                                yang bertanggung jawab atas pembiayaan saya.
                            </li>
                            <li>
                                <strong>Privasi dan Kerahasiaan:</strong> Saya mengerti bahwa informasi kesehatan saya
                                akan dijaga kerahasiaannya sesuai dengan peraturan yang berlaku.
                            </li>
                            <li>
                                <strong>Barang Berharga:</strong> Saya bertanggung jawab penuh atas semua barang pribadi
                                yang saya bawa dan tidak akan menuntut pihak rumah sakit atas kehilangan atau kerusakan.
                            </li>
                            <li>
                                <strong>... (Tambahkan poin-poin lain sesuai kebutuhan) ...</strong>
                            </li>
                        </ol>
                        <!-- Checkbox Persetujuan -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" value="" id="agreement" required>
                            <label class="form-check-label" for="agreement">
                                Saya dengan ini menyatakan telah membaca dan memahami seluruh isi dari formulir persetujuan
                                ini dan
                                menyetujuinya.
                            </label>
                        </div>

                        <!-- Tanda Tangan -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Tanda Tangan Pasien/Wali</label>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-2">
                                        <p class="text-center text-muted mb-2">Bubuhkan Tanda Tangan Anda di sini:</p>
                                        <canvas id="signature-pad" class="w-100"></canvas>
                                    </div>
                                    <div class="mt-2">
                                        <button type="button" id="clear-signature"
                                            class="btn btn-sm btn-outline-secondary me-2">Ulangi</button>
                                        <button type="button" id="save-signature-preview"
                                            class="btn btn-sm btn-primary">Simpan Tanda Tangan</button>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-2" style="min-height: 150px;">
                                        <p class="text-center text-muted mb-2">Pratinjau Tanda Tangan:</p>
                                        <img id="signature-preview" src="" alt="Tanda tangan akan tampil di sini"
                                            style="width: 100%; height: auto; display: none;">
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="signature" id="signature-data">
                        </div>
                    </div>
                </div>



                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-center">
                    <button type="submit" id="submit-button" class="btn btn-success">Setuju & Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script>
        $(function() { // Shorthand untuk $(document).ready()
            const canvas = $('#signature-pad')[0]; // Ambil elemen DOM mentah untuk SignaturePad
            const signaturePad = new SignaturePad(canvas, {
                backgroundColor: 'rgb(255, 255, 255)' // Latar belakang putih untuk tanda tangan
            });

            const $signaturePreview = $('#signature-preview'); // Elemen img untuk pratinjau
            const $signatureDataInput = $('#signature-data'); // Input hidden untuk data tanda tangan

            // Fungsi untuk menyesuaikan ukuran kanvas
            function resizeCanvas() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = (canvas.offsetHeight || 150) * ratio; // Tinggi default 150px
                canvas.getContext("2d").scale(ratio, ratio);
                // Menggambar ulang gambar yang ada jika sudah ada di pratinjau
                if ($signatureDataInput.val()) {
                    signaturePad.fromDataURL($signatureDataInput.val());
                }
            }

            // Panggil resizeCanvas saat halaman dimuat dan saat ukuran jendela berubah
            resizeCanvas(); // Panggilan awal
            $(window).on("resize", resizeCanvas); // Panggilan saat resize

            // Event listener untuk tombol "Ulangi"
            $('#clear-signature').on('click', function() {
                signaturePad.clear();
                $signaturePreview.attr('src', '').hide(); // Hapus gambar pratinjau dan sembunyikan
                $signatureDataInput.val(''); // Kosongkan data di input hidden
            });

            // Event listener untuk tombol "Simpan Tanda Tangan"
            $('#save-signature-preview').on('click', function() {
                if (signaturePad.isEmpty()) {
                    alert("Mohon bubuhkan tanda tangan terlebih dahulu sebelum menyimpan.");
                    return;
                }

                const dataUrl = signaturePad.toDataURL('image/jpeg'); // Ambil data gambar dari kanvas
                $signatureDataInput.val(dataUrl); // Masukkan data ke input hidden
                $signaturePreview.attr('src', dataUrl).show(); // Tampilkan di elemen pratinjau
            });

            // Event listener untuk pengiriman formulir
            $('#consentForm').on('submit', function(e) {
                e.preventDefault(); // Mencegah pengiriman formulir standar

                // Validasi checkbox persetujuan
                if (!$('#agreement').is(':checked')) {
                    Swal.fire('Peringatan', 'Anda harus mencentang kotak persetujuan terlebih dahulu.',
                        'warning');
                    return;
                }

                // Validasi tanda tangan
                if (!$signatureDataInput.val()) { // Periksa apakah input hidden sudah terisi
                    Swal.fire('Peringatan', 'Mohon bubuhkan dan simpan tanda tangan Anda terlebih dahulu.',
                        'warning');
                    return;
                }

                const $submitButton = $('#submit-button');
                $submitButton.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan...'
                );

                $.ajax({
                    url: $(this).attr('action'),
                    method: $(this).attr('method'),
                    data: $(this).serialize(),
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '/apm'; // Arahkan ke halaman APM
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terjadi kesalahan saat menyimpan data.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire('Gagal', errorMessage, 'error');
                        $submitButton.prop('disabled', false).text('Setuju & Simpan');
                    }
                });

            });
        });
    </script>
@endsection
