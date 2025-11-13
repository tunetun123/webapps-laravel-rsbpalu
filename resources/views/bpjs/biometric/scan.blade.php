@extends('layouts.main')
@section('content')
    <div class="row justify-content-lg-center">
        <div class="col-lg-12 mb-1">
            <div class="px-4 py-3 mb-4 bg-white rounded-2 shadow-sm">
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

                            <!-- Camera View -->
                            <div style="position: relative; width: 600px; height: 450px;">
                                <video id="video" width="600" height="450" autoplay muted></video>
                                <canvas id="overlay" width="600" height="450"
                                    style="position:absolute; left:0; top:0;"></canvas>
                            </div>

                            <!-- Tombol Capture -->
                            <button id="captureBtn" class="btn btn-success mt-3" disabled>📸 Ambil Foto</button>

                            {{-- <!-- Form Upload -->
                            <form id="uploadForm" method="POST" action="{{ route('upload.photo') }}">
                                @csrf
                                <input type="hidden" name="image" id="imageInput">
                            </form> --}}
                        </div>

                        <!-- Fingerprint Recognition -->
                        <div class="col-lg-6 text-center d-flex flex-column align-items-center">
                            <h5>Fingerprint Recognition</h5>
                            <p>Silahkan Lakukan Pemindaian Sidik Jari</p>
                            <div id="fingerprint-capture"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(function() {
            const videoElement = $("#video")[0];
            const canvasElement = $("#overlay")[0];
            const canvasCtx = canvasElement.getContext("2d");

            // Init Face Detection
            const faceDetection = new FaceDetection({
                locateFile: (file) => {
                    return `https://cdn.jsdelivr.net/npm/@mediapipe/face_detection/${file}`;
                }
            });

            faceDetection.setOptions({
                model: 'short',
                minDetectionConfidence: 0.7
            });

            faceDetection.onResults(onResults);

            function onResults(results) {
                canvasCtx.clearRect(0, 0, canvasElement.width, canvasElement.height);
                canvasCtx.drawImage(results.image, 0, 0, canvasElement.width, canvasElement.height);

                if (results.detections.length > 0) {
                    $("#captureBtn").prop("disabled", false);

                    $.each(results.detections, function(_, detection) {
                        window.drawRectangle(canvasCtx, detection.boundingBox, {
                            color: 'lime',
                            lineWidth: 3,
                            fillColor: 'rgba(0, 0, 0, 0)'
                        });
                        // window.drawLandmarks(canvasCtx, detection.landmarks, {
                        //     color: 'red',
                        //     radius: 2,
                        // });
                    });
                } else {
                    $("#captureBtn").prop("disabled", true);
                }
            }
            // Kamera
            const camera = new Camera(videoElement, {
                onFrame: async () => {
                    await faceDetection.send({
                        image: videoElement
                    });
                },
                width: 600,
                height: 450
            });
            camera.start();

            // Capture Foto
            $("#captureBtn").on("click", function() {
                const tempCanvas = $("<canvas>")[0];
                tempCanvas.width = videoElement.videoWidth;
                tempCanvas.height = videoElement.videoHeight;
                tempCanvas.getContext("2d").drawImage(videoElement, 0, 0);

                const imageData = tempCanvas.toDataURL("image/png");
                $("#imageInput").val(imageData);
                $("#uploadForm").submit();
            });
        });
    </script>
@endsection
