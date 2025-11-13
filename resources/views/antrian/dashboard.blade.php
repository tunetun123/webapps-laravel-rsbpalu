<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon icon -->
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css?family=Raleway:100,200,300,400,500,600,700,800,900&amp;display=swap"
        rel="stylesheet">

    <!-- DataTables -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.10.25/datatables.min.css" />

    <!-- Custom Style -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <title>{{ $title }}</title>

</head>

<body class="d-flex flex-column h-100">
    <main class="flex-shrink-0">
        <div class="container-fluid pt-4">
            <div class="d-flex flex-column flex-md-row px-4 py-3 mb-4 bg-white rounded-2 shadow-sm">
                <div class="d-flex align-items-center me-md-auto">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="logosm" class="img-fluid" width="250"
                        height="100">
                    <div class="row ms-4 mt-2">
                        <div class="col-12 d-flex flex-column justify-content-end pl-2 pr-2 pb-0">
                            <div class="card-title p-2" style="font-size:30px;">
                                <marquee>
                                    Selamat datang di RS Bhayangkara Palu | Silahkan menunggu antrian anda dipanggil.
                                </marquee>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Container untuk informasi antrian -->
            <div id="antrian-container" class="row mt-3">
                <!-- Antrian cards will be dynamically added here -->
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer fixed-bottom mt-auto py-4">
        <div class="container">
            <!-- copyright -->
            <div class="copyright text-center mb-2 mb-md-0">
                &copy; <?= date('Y') ?> - <b class="text-danger"> Team IT RS Bhayangkara Palu</b>. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- jQuery Core -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <!-- Popper and Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js"
        integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT" crossorigin="anonymous">
    </script>

    <script text="text/javascript">
        function fetchAntrian() {
            $.ajax({
                url: '/api/apm/antrian/dashboard',
                type: 'GET',
                success: function(data) {
                    const container = $('#antrian-container');
                    container.empty(); // Clear existing content

                    // Loop through each poli in the response
                    Object.entries(data).forEach(([kd_poli, info]) => {
                        const card = `
                            <div class="col-lg-3 mb-4">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <h4 class="card-title">${info.nm_poli}</h4>
                                        <h5 class="card-title">${info.nm_dokter}</h5>
                                        <div class="antrian-info">
                                            <h5 class="mb-2">
                                                <strong>Antrian Saat Ini:</strong>
                                                <span class="badge bg-success fs-1">${info.no_antrian}</span>
                                            </h5>
                                            <h5 class="mb-2">
                                                <strong>Antrian Selanjutnya:</strong>
                                                <span class="badge bg-info fs-1">${info.antrian_selanjutnya}</span>
                                            </h5>
                                            <h5 class="mb-2">
                                                <strong>Sisa Antrian:</strong>
                                                <span class="badge bg-warning fs-1">${info.sisa_antrian}</span>
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        container.append(card);
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching antrian:', error);
                }
            });
        }

        $(document).ready(function() {
            // tampilkan informasi antrian umum
            fetchAntrian();

            // auto reload data antrian setiap 1 detik untuk menampilkan data secara realtime
            setInterval(function() {
                fetchAntrian();
            }, 1000);
        });
    </script>
</body>

</html>
