@extends('layouts.main')
@section('content')
    <div class="row">
        <!-- menampilkan informasi nomor antrian yang sedang dipanggil -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-start">
                        <div class="feature-icon-3 me-4">
                            <i class="bi-person-check text-success"></i>
                        </div>
                        <div>
                            <p id="antrian-sekarang" class="fs-3 text-success mb-1"></p>
                            <p class="mb-0">Antrian Dipanggil</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- menampilkan informasi nomor antrian yang akan dipanggil selanjutnya -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-start">
                        <div class="feature-icon-3 me-4">
                            <i class="bi-person-plus text-info"></i>
                        </div>
                        <div>
                            <p id="antrian-selanjutnya" class="fs-3 text-info mb-1"></p>
                            <p class="mb-0">Antrian Selanjutnya</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- menampilkan informasi jumlah antrian yang belum dipanggil -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-start">
                        <div class="feature-icon-3 me-4">
                            <i class="bi-person text-danger"></i>
                        </div>
                        <div>
                            <p id="sisa-antrian" class="fs-3 text-danger mb-1"></p>
                            <p class="mb-0">Sisa Antrian</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="pilihPoli" class="form-label">Pilih Poli</label>
                                <select id="pilihPoli" class="form-select">
                                    <option value="">-- Pilih Poli --</option>
                                </select>
                                <input type="hidden" id="selectedKdPoli" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="pilihDokter" class="form-label">Pilih Dokter</label>
                                <select id="pilihDokter" class="form-select">
                                    <option value="">-- Pilih Dokter --</option>
                                </select>
                                <input type="hidden" id="selectedKdDokter" value="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table id="tabel-antrian" class="table table-bordered table-striped table-hover" width="100%">
                    <thead>
                        <tr>
                            <th>Nomor Antrian</th>
                            <th>Status</th>
                            <th>Panggil</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    <!-- load file audio bell antrian -->
    <audio id="tingtung" src="{{ asset('assets/audio/tingtung.mp3') }}"></audio>
    <!-- DataTables -->
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/dt-1.10.25/datatables.min.js"></script>
    <!-- Responsivevoice -->
    <!-- Get API Key -> https://responsivevoice.org/ -->
    <script src="https://code.responsivevoice.org/responsivevoice.js?key=jQZ2zcdq"></script>

    <script type="text/javascript">
        let table; // Declare table globally

        // get poli hari ini
        function getPoliHariIni() {
            $.ajax({
                url: '/api/apm/antrian/poli',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    const select = $('#pilihPoli');
                    const dokterSelect = $('#pilihDokter');
                    select.empty(); // Clear existing options
                    select.append('<option value="">-- Pilih Poli --</option>');

                    // Group doctors by poli
                    const poliMap = {};
                    response.forEach(item => {
                        if (!poliMap[item.kd_poli]) {
                            poliMap[item.kd_poli] = {
                                nm_poli: item.nm_poli,
                                doctors: []
                            };
                        }
                        poliMap[item.kd_poli].doctors.push({
                            kd_dokter: item.kd_dokter,
                            nm_dokter: item.nm_dokter,
                            jam_mulai: item.jam_mulai,
                            jam_selesai: item.jam_selesai
                        });
                    });

                    // Sort poli by name
                    Object.entries(poliMap).sort((a, b) =>
                        a[1].nm_poli.localeCompare(b[1].nm_poli)
                    ).forEach(([kd_poli, data]) => {
                        select.append(`<option value="${kd_poli}">
                            ${data.nm_poli}
                        </option>`);
                    });

                    // Handle poli selection change
                    select.off('change').on('change', function() {
                        const selectedPoli = $(this).val();
                        dokterSelect.empty();
                        dokterSelect.append('<option value="">-- Pilih Dokter --</option>');

                        if (selectedPoli && poliMap[selectedPoli]) {
                            // Add doctors for selected poli
                            poliMap[selectedPoli].doctors.forEach(dokter => {
                                dokterSelect.append(`<option value="${dokter.kd_dokter}"
                                    data-jam="${dokter.jam_mulai} - ${dokter.jam_selesai}">
                                    ${dokter.nm_dokter} (${dokter.jam_mulai} - ${dokter.jam_selesai})
                                </option>`);
                            });
                        }

                    });

                    // Handle doctor selection change
                    dokterSelect.off('change').on('change', function() {
                        const selectedOption = $(this).find(':selected');
                        const jam = selectedOption.data('jam');
                        if (jam) {
                            $('#jamPoli').text(jam);
                        }

                        $('#selectedKdDokter').val(selectedOption.val());
                        $('#selectedKdPoli').val($('#pilihPoli').val());

                        updateInformasi(selectedOption.val());

                        initializeDataTable(selectedOption.val());

                    });


                },
                error: function(xhr) {
                    console.error("Terjadi kesalahan:", xhr.responseText || 'Tidak diketahui');
                    $('#pilihPoli').html('<option value="">Error loading poli</option>');
                    $('#pilihDokter').html('<option value="">Error loading dokter</option>');
                }
            });
        }

        function updateInformasi(kdDokter) {
            // Debounce untuk menghindari request terlalu sering
            if (window.updateTimeout) {
                clearTimeout(window.updateTimeout);
            }
            window.updateTimeout = setTimeout(() => {
                $.ajax({
                    url: `/api/apm/antrian/informasi/${kdDokter}`,
                    type: 'GET',
                    success: function(data) {
                        // Update elemen informasi antrian
                        $('#antrian-sekarang').text(data.no_antrian || '0');
                        $('#antrian-selanjutnya').text(data.antrian_selanjutnya || '0');
                        $('#sisa-antrian').text(data.sisa_antrian || '0');

                    },
                    error: function(xhr) {
                        console.error('Error fetching informasi antrian:', xhr.responseText);

                        // Tampilkan placeholder jika gagal
                        $('#antrian-sekarang').text('-');
                        $('#antrian-selanjutnya').text('-');
                        $('#sisa-antrian').text('-');

                    },
                });
            }, 500); // Debounce dengan 500ms
        }

        // Inisialisasi DataTable
        function initializeDataTable(kdDokter) {
            if (table) {
                table.destroy();
            }
            table = $('#tabel-antrian').DataTable({
                ajax: `/api/apm/antrian/data/${kdDokter}`,
                columns: [{
                        data: 'no_antrian',
                        className: 'text-center',
                        width: '250px'
                    },
                    {
                        data: 'status',
                        visible: false
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        width: '100px',
                        className: 'text-center',
                        render: function(data) {
                            if (data.status === null || data.status === '') {
                                return '-';
                            } else if (data.status == 0) {
                                return '<button class="btn btn-success btn-sm rounded-circle"><i class="bi-mic-fill"></i></button>';
                            } else {
                                return '<button class="btn btn-secondary btn-sm rounded-circle"><i class="bi-mic-fill"></i></button>';
                            }
                        },
                    },
                ],
                order: [
                    [0, 'asc']
                ],
                lengthChange: false,
                searching: false,
                pageLength: 10,
            });

            return table;
        }

        function panggilAntrian(data) {
            const selectedPoliName = $('#pilihPoli option:selected').text().trim();
            const selectedDokterName = $('#pilihDokter option:selected').text().trim().split('(')[0]
                .trim(); // Remove time part

            if (!selectedPoliName || selectedPoliName === '-- Pilih Poli --') {
                alert('Silakan pilih Poli terlebih dahulu');
                return;
            }

            if (!selectedDokterName || selectedDokterName === '-- Pilih Dokter --') {
                alert('Silakan pilih Dokter terlebih dahulu');
                return;
            }

            // Check if ResponsiveVoice is ready
            if (!responsiveVoice || !responsiveVoice.voiceSupport()) {
                console.error('ResponsiveVoice not ready');
                return;
            }

            let bell = document.getElementById('tingtung');
            if (!bell) {
                console.error('Bell audio element not found');
                return;
            }

            bell.pause();
            bell.currentTime = 0;
            bell.play().then(() => {
                let durasiBell = bell.duration * 1000;

                setTimeout(function() {
                    responsiveVoice.speak(
                        `Nomor Antrian, ${data.no_antrian}, ${selectedPoliName}, silahkan menuju, loket pendaftaran`,
                        'Indonesian Female', {
                            rate: 0.9,
                            pitch: 1,
                            volume: 1,
                            onstart: function() {
                                console.log('Voice started speaking');
                            },
                            onend: function() {
                                console.log('Voice finished speaking');
                            }
                        }
                    );
                }, durasiBell);
            }).catch(error => {
                console.error('Error playing bell sound:', error);
            });

            // $.ajax({
            //     type: 'POST',
            //     url: '/api/antrian/update',
            //     data: {
            //         id: data.id
            //     },
            //     success: function() {
            //         updateInformasi($('#selectedKdDokter').val());
            //         table.ajax.reload();
            //     },
            //     error: function(xhr) {
            //         console.error('Error updating antrian:', xhr.responseText);
            //     },
            // });
        }

        $(document).ready(function() {
            // Initialize ResponsiveVoice
            if (responsiveVoice) {
                responsiveVoice.init();
            }

            getPoliHariIni();

            // Event untuk tombol aksi panggil menggunakan event delegation
            $('#tabel-antrian').on('click', 'button', function() {
                const tr = $(this).closest('tr');
                const data = table.row(tr).data();
                if (data) {
                    panggilAntrian(data);
                }
            });
        });
    </script>

    {{-- <script type="text/javascript">

        $(document).ready(function() {
            let table = initializeDataTable();

            // Update informasi awal (default ke Loket 1)
            // let loketId = $('#loket').val(); // Ambil nilai dropdown awal
            updateInformasi(1);

            // Event dropdown change untuk mengganti loket
            $('#loket').on('change', function() {
                loketId = $(this).val(); // Ambil nilai dropdown yang dipilih
                console.log(`Loket yang dipilih: ${loketId}`);

                // Update URL DataTable dan reload data
                table.ajax.url(`/api/antrian/data/${loketId}`).load();

                // Update informasi berdasarkan loket yang dipilih
                updateInformasi(loketId);
            });

            // Timer untuk update informasi real-time
            let updateInterval = setInterval(function() {
                let loketId = $('#loket').val();
                updateInformasi(loketId);
                table.ajax.reload(null, false);
            }, 5000); // Perpanjang interval untuk mengurangi frekuensi request

            // Event untuk tombol aksi panggil
            $('#tabel-antrian tbody').on('click', 'button', function() {
                let data = table.row($(this).parents('tr')).data();
                loketId = $('#loket').val();
                panggilAntrian(data, loketId);
            });
        });

        // Inisialisasi DataTable
        function initializeDataTable() {
            return $('#tabel-antrian').DataTable({
                ajax: '/api/antrian/data/1', // Default ke Loket 1
                columns: [{
                        data: 'no_antrian',
                        className: 'text-center',
                        width: '250px'
                    },
                    {
                        data: 'status',
                        visible: false
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        width: '100px',
                        className: 'text-center',
                        render: function(data) {
                            if (data.status === null || data.status === '') {
                                return '-';
                            } else if (data.status === '0') {
                                return '<button class="btn btn-success btn-sm rounded-circle"><i class="bi-mic-fill"></i></button>';
                            } else {
                                return '<button class="btn btn-secondary btn-sm rounded-circle"><i class="bi-mic-fill"></i></button>';
                            }
                        },
                    },
                ],
                order: [
                    [0, 'asc']
                ],
                lengthChange: false,
                searching: false,
                pageLength: 10,
            });
        }

        function updateInformasi(loketId) {
            // Debounce untuk menghindari request terlalu sering
            if (window.updateTimeout) {
                clearTimeout(window.updateTimeout);
            }
            window.updateTimeout = setTimeout(() => {
                $.ajax({
                    url: `/api/antrian/informasi`,
                    type: 'GET',
                    success: function(data) {
                        if (loketId == 1) {
                            // Update elemen informasi antrian
                            $('#jumlah-antrian').text(data.jumlah_antrian || '-');
                            $('#antrian-sekarang').text(data.no_antrian || '-');
                            $('#antrian-selanjutnya').text(data.antrian_selanjutnya || '-');
                            $('#sisa-antrian').text(data.sisa_antrian || '-');
                        } else if (loketId == 2) {
                            // Update elemen informasi antrian
                            $('#jumlah-antrian').text(data.jumlah_antrian_bpjs || '-');
                            $('#antrian-sekarang').text(data.no_antrian_bpjs || '-');
                            $('#antrian-selanjutnya').text(data.antrian_selanjutnya_bpjs || '-');
                            $('#sisa-antrian').text(data.sisa_antrian_bpjs || '-');
                        }
                    },
                    error: function(xhr) {
                        console.error('Error fetching informasi antrian:', xhr.responseText);

                        // Tampilkan placeholder jika gagal
                        $('#jumlah-antrian').text('-');
                        $('#antrian-sekarang').text('-');
                        $('#antrian-selanjutnya').text('-');
                        $('#sisa-antrian').text('-');

                        // Update elemen informasi antrian
                        $('#jumlah-antrian').text('-');
                        $('#antrian-sekarang').text('-');
                        $('#antrian-selanjutnya').text('-');
                        $('#sisa-antrian').text('-');
                    },
                });
            }, 500); // Debounce dengan 500ms
        }

        function panggilAntrian(data, loketId) {
            let bell = document.getElementById('tingtung');
            bell.pause();
            bell.currentTime = 0;
            bell.play();

            let durasiBell = bell.duration * 1000;

            setTimeout(function() {
                responsiveVoice.speak(
                    `Nomor Antrian, ${loketId == 1 ? 'A,' : 'B,'} ${data.no_antrian}, silahkan menuju, loket pendaftaran`,
                    'Indonesian Female', {
                        rate: 0.9,
                        pitch: 1,
                        volume: 1
                    }
                );
            }, durasiBell);

            $.ajax({
                type: 'POST',
                url: '/api/antrian/update',
                data: {
                    id: data.id
                },
                success: function() {
                    console.log('Antrian berhasil diperbarui');
                },
                error: function(xhr) {
                    console.error('Error updating antrian:', xhr.responseText);
                },
            });
        }
    </script> --}}
@endsection
