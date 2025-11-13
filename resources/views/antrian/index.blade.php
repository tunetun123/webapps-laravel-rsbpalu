@extends('layouts.main')

@section('content')
    <div class="row justify-content-lg-center">
        <div class="col-lg-12 mb-4">
            <div class="px-4 py-3 mb-4 bg-white rounded-2 shadow-sm">
                <!-- judul halaman -->
                <div class="d-flex align-items-center me-md-auto">
                    <i class="bi-people-fill text-success me-3 fs-3"></i>
                    <h1 class="h5 pt-2">Cetak Nomor Antrian</h1>
                </div>
            </div>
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
            <div class="row">
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center d-grid p-5">
                            <div class="border border-success rounded-2 py-2 mb-5">
                                <h3 class="pt-4">NOMOR ANTRIAN</h3>
                                <!-- menampilkan informasi jumlah antrian -->
                                <h1 id="antrian" class="display-1 fw-bold text-success text-center lh-1 pb-2"></h1>
                            </div>
                            <!-- button pengambilan nomor antrian -->
                            <a id="insert" href="javascript:void(0)" onclick="validateAndPrint();"
                                class="btn btn-success btn-block rounded-pill fs-5 px-5 py-4 mb-2">
                                <i class="bi-person-plus fs-4 me-2"></i> Ambil Nomor
                            </a>
                        </div>
                        <div class="text-danger text-center">
                            <p>
                                Silahkan hubungi petugas jika anda mengalami kesulitan
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="antrian" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div id="printAntrianLoket" style="display: none;" class="cetak">
                                <!-- Set width for receipt size (80mm = ~302px) -->
                                <div
                                    style="width: 302px; font-family: 'Courier New', monospace; font-size: 12px; margin: 0 auto;">
                                    <!-- Header -->
                                    <div style="text-align: center; margin-bottom: 10px;">
                                        <h5 style="margin: 0; font-size: 14px;">RUMAH SAKIT</h5>
                                        <h5 style="margin: 0; font-size: 14px;">BHAYANGKARA PALU</h5>
                                        <div style="border-bottom: 1px dashed black; margin: 5px 0;"></div>
                                    </div>

                                    <!-- Nomor Antrian -->
                                    <div style="text-align: center; margin: 10px 0;">
                                        <h1 style="margin: 0; font-size: 48px; font-weight: bold;" id="print_nomor_antrian">
                                        </h1>
                                    </div>

                                    <!-- Details -->
                                    <div style="margin: 10px 0;">
                                        <p style="margin: 5px 0;">Poli: <span id="print_poli"
                                                style="font-weight: bold;"></span></p>
                                        <p style="margin: 5px 0;">Dokter: <span id="print_dokter"
                                                style="font-weight: bold;"></span></p>
                                    </div>

                                    <!-- Footer -->
                                    <div style="text-align: center; margin-top: 10px;">
                                        <p style="margin: 5px 0; font-size: 10px;">Silahkan menunggu nomor antrian anda
                                            dipanggil</p>
                                        <p style="margin: 5px 0; font-size: 10px;">{{ date('d/m/Y H:i') }}</p>
                                        <div style="border-bottom: 1px dashed black; margin: 5px 0;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script type="text/javascript">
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

                        fetchAntrian(selectedOption.val());
                    });


                },
                error: function(xhr) {
                    console.error("Terjadi kesalahan:", xhr.responseText || 'Tidak diketahui');
                    $('#pilihPoli').html('<option value="">Error loading poli</option>');
                    $('#pilihDokter').html('<option value="">Error loading dokter</option>');
                }
            });
        }

        // Add event listener for poli selection
        $('#pilihPoli').on('change', function() {
            const selectedPoli = $(this).val();
            const selectedOption = $(this).find('option:selected');
            const dokter = selectedOption.data('dokter');

            if (selectedPoli && dokter) {
                // Store selected values in hidden inputs or use them as needed
                $('#selectedKdPoli').val(selectedPoli);
                $('#selectedKdDokter').val(dokter);
            }
        });

        function printDiv(eleId) {
            var PW = window.open('', '_blank', 'Print content');
            PW.document.write(document.getElementById(eleId).innerHTML);
            PW.document.close();
            PW.focus();
            PW.print();
            PW.close();
            // Redirect after close
            window.location.href = "/apm";
        }

        function fetchAntrian(kdDokter) {
            $.ajax({
                url: `/api/apm/antrian/nomor-antrian/${kdDokter}`,
                type: 'GET',
                dataType: 'json', // Memastikan respons berupa JSON
                success: function(response) {
                    const nomorAntrian = response.nomor_antrian ||
                        '-'; // Pastikan ada fallback jika respons kosong

                    $('#antrian').text(nomorAntrian);
                },
                error: function(xhr) {
                    console.error("Terjadi kesalahan:", xhr.responseText || 'Tidak diketahui');
                }
            });
        }

        function validateAndPrint() {
            const kdDokter = $('#selectedKdDokter').val();
            const kdPoli = $('#selectedKdPoli').val();
            const poliSelected = $('#pilihPoli').val();
            const dokterSelected = $('#pilihDokter').val();

            if (!poliSelected || !dokterSelected) {
                alert('Silakan pilih Poli dan Dokter terlebih dahulu');
                return false;
            }

            insertAntrian(kdDokter, kdPoli);
        }

        // Proses insert data berdasarkan loketId
        function insertAntrian(kdDokter, kdPoli) {
            $.ajax({
                type: 'POST',
                url: `/api/apm/antrian/cetak/${kdDokter}/${kdPoli}`,
                dataType: 'json',
                success: function(result) {
                    if (result.message === 'Sukses') {
                        // Update displayed number
                        $('#antrian').text(result.no_antrian);
                        // Update print preview
                        $('#print_nomor_antrian').text(result.no_antrian);
                        $('#print_poli').text($('#pilihPoli option:selected').text().trim());
                        $('#print_dokter').text($('#pilihDokter option:selected').text().trim());

                        // Print the ticket
                        printDiv('printAntrianLoket');
                    } else {
                        alert('Gagal menambahkan antrian: ' + (result.error || 'Tidak diketahui'));
                    }
                },
                error: function(xhr) {
                    console.error("Terjadi kesalahan: ", xhr.responseText);
                    alert("Gagal menyimpan data. Silakan coba lagi.");
                }
            });
        }

        $(document).ready(function() {
            getPoliHariIni();

            // auto reload data antrian setiap 1 menit untuk menampilkan data secara realtime
            setInterval(function() {
                getPoliHariIni();
            }, 30000);
        });
    </script>
@endsection
