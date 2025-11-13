@extends('layouts.main')
@section('content')
    <div class="row justify-content-lg-center">
        <div class="col-lg-12 mb-1">
            <div class="px-4 py-3 mb-1 bg-white rounded-2 shadow-sm">
                <div class="d-flex align-items-center me-md-auto">
                    <i class="bi bi-fingerprint text-success me-3 fs-3"></i>
                    <h1 class="h5 pt-2">{{ $title }} | Silahkan melakukan salah satu dari metode berikut</h1>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="row">
                        <!-- Face Recognition -->
                        <div class="col-lg-6 text-center d-flex flex-column align-items-center border-end">
                            <h5>Face Recognition</h5>
                            <p>Silahkan Lakukan Pemindaian Wajah</p>

                            <!-- Input NIK -->
                            <input type="text" id="nik" class="form-control mt-1 mb-2" placeholder="Masukkan NIK">

                            <!-- Camera View -->
                            <div style="position: relative; width: 600px; height: 450px;">
                                <video id="video" width="600" height="450" autoplay muted></video>
                                <canvas id="overlay" width="600" height="450"
                                    style="position:absolute; left:0; top:0;"></canvas>
                            </div>


                            <!-- Tombol Capture -->
                            <button id="captureBtn" class="btn btn-success mt-3" disabled>📸 Ambil & Kirim Foto</button>

                            <!-- Hasil -->
                            <pre id="result" class="text-start mt-3 bg-light p-2 rounded-2" style="max-height:200px; overflow:auto"></pre>
                        </div>

                        <!-- Fingerprint Recognition -->
                        <div class="col-lg-6 text-center d-flex flex-column align-items-center">
                            <h5>Fingerprint Recognition</h5>
                            <p>Belum Tersedia. Silahkan ke bagian pendaftaran</p>
                            <div id="fingerprint-capture"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Load face-api.js -->
    <script src="{{ asset('face-api/dist/face-api.min.js') }}"></script>

    <script>
        $(function() {
            const videoElement = $("#video")[0];
            const canvasElement = $("#overlay")[0];
            const canvasCtx = canvasElement.getContext("2d");

            // Init Face Detection
            async function startCamera() {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({
                        video: {}
                    });
                    videoElement.srcObject = stream;
                } catch (err) {
                    console.error("Error accessing camera: ", err);
                    Swal.fire({
                        icon: "error",
                        title: "Kamera tidak ditemukan",
                        text: "Pastikan Anda memberikan izin akses kamera."
                    });
                }
            }

            async function loadModels() {
                // Arahkan ke folder model lokal di dalam direktori public
                const MODEL_URL = "{{ asset('/face-api/weights') }}";
                $("#result").text("Memuat model AI...");
                await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
                await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
                await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
                $("#result").text("Model siap. Arahkan wajah ke kamera.");
            }

            async function runDetection() {
                await loadModels();
                await startCamera();

                videoElement.addEventListener('play', () => {
                    setInterval(async () => {
                        const detections = await faceapi.detectAllFaces(videoElement,
                                new faceapi.TinyFaceDetectorOptions()).withFaceLandmarks()
                            .withFaceDescriptors();

                        canvasCtx.clearRect(0, 0, canvasElement.width, canvasElement
                            .height);

                        if (detections.length > 0) {
                            $("#captureBtn").prop("disabled", false);
                            const resizedDetections = faceapi.resizeResults(detections, {
                                width: 600,
                                height: 450
                            });
                            faceapi.draw.drawDetections(canvasElement, resizedDetections);
                        } else {
                            $("#captureBtn").prop("disabled", true);
                        }
                    }, 100);
                });
            }

            runDetection();

            // Capture + Kirim ke Laravel
            $("#captureBtn").on("click", async function() {
                const nik = $("#nik").val();

                if (!nik) {
                    Swal.fire({
                        icon: "warning",
                        title: "NIK belum diisi",
                        text: "Silakan masukkan NIK/Nomor Kartu sebelum melanjutkan"
                    });
                    return;
                } else if (nik.length !== 16 || !/^\d+$/.test(nik)) {
                    Swal.fire({
                        icon: "warning",
                        title: "NIK tidak valid",
                        text: "NIK harus terdiri dari 16 digit angka"
                    });
                    return;
                }

                // --- INI BAGIAN PENTINGNYA ---
                // Deteksi wajah dan dapatkan descriptor (128-float array)
                const detection = await faceapi.detectSingleFace(videoElement, new faceapi
                    .TinyFaceDetectorOptions()).withFaceLandmarks().withFaceDescriptor();

                if (!detection) {
                    Swal.fire({
                        icon: "error",
                        title: "Wajah tidak terdeteksi",
                        text: "Pastikan wajah Anda terlihat jelas di kamera."
                    });
                    return;
                }

                // 'descriptor' adalah array 128 angka desimal yang Anda butuhkan
                const faceEncoding = detection.descriptor;

                const imageData = canvasElement.toDataURL("image/jpeg");

                // Tampilkan hasilnya untuk debugging
                // $("#result").text(JSON.stringify(faceEncoding, null, 2));
                console.log(JSON.stringify(faceEncoding, null, 2));

                // Kirim array ini ke server
                $(this).prop('disabled', true).text('Mengirim...');

                $.ajax({
                    url: "{{ url('/apm/bpjs/biometric/verify') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        nik: nik,
                        image: imageData,
                        // Kirim 'encoding' bukan 'image'
                        encoding: Array.from(
                            faceEncoding) // Konversi Float32Array ke array biasa

                    },
                    success: function(res) {
                        Swal.fire({
                            icon: "success",
                            title: "Verifikasi Berhasil",
                            text: res,
                            width: 600
                        });
                    },
                    error: function(err) {
                        let msg = "Terjadi kesalahan server.";
                        if (err.responseJSON && err.responseJSON.message) {
                            msg = err.responseJSON.message;
                        } else if (err.responseText) {
                            msg = err.responseText;
                        }

                        Swal.fire({
                            icon: "error",
                            title: "Verifikasi Gagal",
                            text: msg
                        });
                    },
                    complete: function() {
                        $("#captureBtn").prop('disabled', false).text(
                            '📸 Ambil & Kirim Foto');
                    }
                });
            });
        });
    </script>
@endsection
