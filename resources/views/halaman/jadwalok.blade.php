<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jadwal OK</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('lte/plugins/fontawesome-free/css/all.min.css') }}">
    {{-- Bootsrap 5 --}}
    <link rel="stylesheet" href="{{ asset('lte/plugins/bootstrap5/BS5.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('lte/dist/css/adminlte.min.css') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('lte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">

    <style>
        :root {
            --bg: #f3f6fb;
            --bg-accent: #e2ecf7;
            --brand: #0f766e;
            --brand-dark: #0b4d47;
            --ink: #0f172a;
            --muted: #64748b;
            --card: #ffffff;
            --border: #e2e8f0;
            --ok: #16a34a;
            --warn: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
        }

        body {
            font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif;
            background: radial-gradient(circle at top, var(--bg-accent), var(--bg));
            color: var(--ink);
            min-height: 100vh;
        }

        .page-shell {
            padding-bottom: 72px;
        }

        .page-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: linear-gradient(90deg, #0f766e 0%, #0b4d47 100%);
            color: #f8fafc;
            box-shadow: 0 10px 30px rgba(15, 118, 110, 0.2);
        }

        .header-inner {
            display: grid;
            grid-template-columns: 1.2fr 2fr 1fr;
            align-items: center;
            gap: 16px;
            padding: 16px 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            border: 2px solid rgba(255, 255, 255, 0.4);
        }

        .brand-title {
            font-weight: 700;
            font-size: 18px;
            letter-spacing: 0.3px;
        }

        .brand-subtitle {
            font-size: 12px;
            color: rgba(248, 250, 252, 0.7);
        }

        .page-title {
            text-align: center;
        }

        .page-title h1 {
            font-family: "Playfair Display", serif;
            font-weight: 700;
            font-size: 26px;
            margin: 0;
            letter-spacing: 0.6px;
        }

        .page-title span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: rgba(248, 250, 252, 0.8);
        }

        .page-title .pulse {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.9);
            animation: pulse 1.6s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.9); }
            70% { box-shadow: 0 0 0 10px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        .header-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
        }

        .header-actions .btn {
            border-radius: 999px;
            padding: 8px 18px;
            font-weight: 600;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-top: 24px;
        }

        .summary-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        }

        .summary-card h3 {
            font-size: 14px;
            color: var(--muted);
            margin: 0 0 6px;
        }

        .summary-card .value {
            font-size: 22px;
            font-weight: 700;
        }

        .summary-card .chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(15, 118, 110, 0.1);
            color: var(--brand-dark);
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
        }

        .schedule-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 18px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            margin-top: 20px;
        }

        .schedule-scroll {
            max-height: 62vh;
            overflow: hidden;
            position: relative;
        }

        .schedule-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 12px;
            border-bottom: 1px dashed var(--border);
            margin-bottom: 16px;
        }

        .schedule-card-header h2 {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .schedule-card-header p {
            margin: 0;
            font-size: 13px;
            color: var(--muted);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f8fafc;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.6px;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }

        .table tbody tr {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .table tbody tr:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.08);
        }

        .ok-card {
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.06);
        }

        .ok-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.12), rgba(16, 185, 129, 0.12));
        }

        .ok-card-title {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--ink);
        }

        .ok-card-kicker {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--muted);
        }

        .ok-card-meta {
            font-size: 12px;
            font-weight: 600;
            color: var(--brand-dark);
            background: rgba(15, 118, 110, 0.12);
            padding: 4px 10px;
            border-radius: 999px;
        }

        .ok-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
            margin: 0;
        }

        .ok-table thead th {
            font-size: 11px;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--muted);
            padding: 6px 12px;
            border-bottom: none;
        }

        .ok-table tbody tr {
            background: #f8fafc;
        }

        .ok-table tbody td {
            padding: 10px 12px;
            border-top: none;
            vertical-align: middle;
        }

        .ok-patient {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .ok-patient-name {
            font-weight: 600;
            color: var(--ink);
        }

        .ok-patient-id {
            font-size: 12px;
            color: var(--muted);
        }

        .ok-room {
            display: flex;
            flex-direction: column;
            gap: 2px;
            font-size: 13px;
        }

        .ok-room strong {
            color: var(--ink);
        }

        .ok-table tbody tr.bg-danger,
        .ok-table tbody tr.bg-danger td,
        .ok-table tbody tr.bg-danger .ok-patient-name,
        .ok-table tbody tr.bg-danger .ok-patient-id,
        .ok-table tbody tr.bg-danger .ok-room strong {
            color: #ffffff;
        }

        .status-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(15, 23, 42, 0.9);
            color: #e2e8f0;
            backdrop-filter: blur(10px);
            padding: 10px 20px;
        }

        .status-content {
            display: grid;
            grid-template-columns: 1fr 2fr 1fr;
            align-items: center;
            gap: 12px;
            font-size: 13px;
        }

        .legend {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .legend-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .legend-chip::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        .legend-waiting { background: rgba(148, 163, 184, 0.2); color: #e2e8f0; }
        .legend-waiting::before { background: #94a3b8; }

        .legend-call { background: rgba(34, 197, 94, 0.2); color: #bbf7d0; }
        .legend-call::before { background: #22c55e; }

        .legend-done { background: rgba(245, 158, 11, 0.2); color: #fde68a; }
        .legend-done::before { background: #f59e0b; }

            .legend-durante { background: rgba(59, 130, 246, 0.2); color: #bfdbfe; }
        .legend-durante::before { background: #3b82f6; }

        .legend-finish { background: rgba(246, 246, 246, 0.2); color: #fecaca; }
        .legend-finish::before { background: #ef4444; }

        .jmlh_pasien {
            font-weight: 700;
            font-size: 16px;
        }

        @media (max-width: 991px) {
            .header-inner {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .header-actions {
                justify-content: center;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .status-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .status-content > div {
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="page-shell">
        <header class="page-header">
            <div class="container-fluid">
                <div class="header-inner">
                    <div class="brand">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo RS Aisyiyah Bojonegoro">
                        <div>
                            <div class="brand-title">RS Aisyiyah Bojonegoro</div>
                            <div class="brand-subtitle">Pusat informasi jadwal operasi</div>
                        </div>
                    </div>
                    <div class="page-title">
                        <h1>Jadwal Kegiatan Operasi</h1>
                        <span><span class="pulse"></span>{{ $hariDays }} {{ date('d-m-Y', strtotime($hariIni)) }}</span>
                    </div>
                    <div class="header-actions loginEdit">
                        @if (Auth::user())
                            <div class="dropdown">
                                <button class="btn btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu">
                                    <i class="fas fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('edit_jadwalok') }}" target="_blank">Edit Jadwal</a></li>
                                </ul>
                            </div>
                        @else
                            <div class="dropdown">
                                <button class="btn btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu">
                                    <i class="fas fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('login') }}" target="_blank">Login</a></li>
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <main class="container-fluid">
            <div class="summary-grid">
                <div class="summary-card">
                    <h3>Total operasi hari ini</h3>
                    <div class="value jmlh_pasien">Jumlah Operasi</div>
                    <span class="chip"><i class="fas fa-calendar-check"></i> Terjadwal</span>
                </div>
                {{-- <div class="summary-card">
                    <h3>Auto refresh</h3>
                    <div class="value">Setiap 2 detik</div>
                    <span class="chip"><i class="fas fa-sync-alt"></i> Real time</span>
                </div> --}}
                <div class="summary-card">
                    <h3>Informasi penanggung jawab</h3>
                    <div class="value">Tim OK &amp; Perawat Bedah</div>
                    <span class="chip"><i class="fas fa-user-nurse"></i> Terkoordinasi</span>
                </div>
            </div>

            <section class="schedule-card">
                <div class="schedule-card-header">
                    <div>
                        <h2>Jadwal Operasi</h2>
                        <p>Daftar operasi pada hari ini.</p>
                    </div>
                    <div class="chip"><i class="fas fa-shield-alt"></i> Informasi internal</div>
                </div>
                <div id="jadwalDokter" class="schedule-scroll">
                    @include('halaman.partials.jadwalok')
                </div>
            </section>
        </main>
    </div>

    <div class="status-bar">
        <div class="status-content container-fluid">
            <div>Reload halaman dalam <strong id="countdown">2</strong> detik</div>
            <div class="legend">
                <span class="legend-chip legend-waiting">Daftar Pasien</span>
                <span class="legend-chip legend-call">Pasien Dipanggil</span>
                <span class="legend-chip legend-done">Pasien Sudah Di OK</span>
                 <span class="legend-chip legend-durante">Durante</span>
                <span class="legend-chip legend-finish">Selesai</span>
            </div>
            <div class="text-end"><span class="jmlh_pasien">Jumlah Operasi</span></div>
        </div>
    </div>

    <div class="footer-center">
        <button type="button" class="legend-pill legend-daftar">Daftar Pasien</button>
        <button type="button" class="legend-pill legend-panggil">Pasien Dipanggil</button>
        <button type="button" class="legend-pill legend-ok">Pasien Sudah Di OK</button>
        <button type="button" class="legend-pill legend-durante">Durante</button>
        <button type="button" class="legend-pill legend-selesai">Selesai</button>
    </div>

    <div class="footer-right">
        <span class="jmlh_pasien">{{ $jumlahPasien ?? 0 }}</span>
    </div>
</div>
</body>
{{-- lkhdsflkh --}}
<footer>
    <!-- jQuery -->
    <script src="{{ asset('lte/plugins/jquery/jquery.min.js')}}"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{ asset('lte/plugins/jquery-ui/jquery-ui.min.js')}}"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 5 -->
    <script src="{{ asset('lte/plugins/bootstrap5/BS5.min.js')}}"></script>
    <script src="{{ asset('lte/plugins/bootstrap5/jquery.min.js')}}"></script>
    <script src="{{ asset('lte/plugins/bootstrap5/toastr.min.js')}}"></script>
    <!-- overlayScrollbars -->
    <script src="{{ asset('lte/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('lte/dist/js/adminlte.js')}}"></script>
    <script src="{{ asset('js/sweetalert.all.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            const csrf_token = $('meta[name="csrf-token"]').attr('content')
            let refreshInterval; // Variable to store the interval ID
            let countdownTime = 1; // Set interval duration (in seconds)
            let countdown; // Variable to store the countdown
            let autoScrollInterval;
            let scrollDirection = 1;
            let isScrollPaused = false;
            let pauseTimer;

            refreshData();
            // Fungsi untuk melakukan AJAX request
            function refreshData() {
                $.ajax({
                    url: '{{ route('lihat-jadwalok') }}', // Pastikan route benar
                    type: 'GET',
                    success: function(data) {

                        $('#jadwalDokter').html(data.html); // Update bagian ini dengan respon dari server

                        if (data.user == null) {
                            $('.loginEdit').html(
                                '<div class="dropdown">' +
                                    '<button class="btn btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu">' +
                                        '<i class="fas fa-bars"></i>' +
                                    '</button>' +
                                    '<ul class="dropdown-menu dropdown-menu-end">' +
                                        '<li><a class="dropdown-item" href="{{ route('login') }}" target="_blank">Login</a></li>' +
                                    '</ul>' +
                                '</div>'
                            );
                        } else {
                            // Update HTML untuk user yang login
                            $('.loginEdit').html(
                                '<div class="dropdown">' +
                                    '<button class="btn btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu">' +
                                        '<i class="fas fa-bars"></i>' +
                                    '</button>' +
                                    '<ul class="dropdown-menu dropdown-menu-end">' +
                                        '<li><a class="dropdown-item" href="{{ route('edit_jadwalok') }}" target="_blank">Edit Jadwal</a></li>' +
                                    '</ul>' +
                                '</div>'
                            );
                        }
                        $('.jmlh_pasien').text('Jumlah Operasi' + ' ' + data.jumlahPasien);
                        $('#users_id').val(data.user.id);

                        // Re-bind event listener setelah data di-refresh
                        document.querySelectorAll('.editable-row').forEach(row => {
                            row.addEventListener('click', function(event) {
                                const isEditButton = event.target.closest('.edit-ID');
                                // Jika klik bukan pada tombol edit, buka modal umum
                                if (!isEditButton) {
                                    const docId = row.getAttribute('data-id');
                                    openModal(docId);
                                }
                            });
                        });

                        document.querySelectorAll('.edit-ID').forEach(function(button) {
                            button.addEventListener('click', function(event) {
                                event.stopPropagation();  // Mencegah propagasi event ke elemen <tr>

                                const docId = button.getAttribute('data-doc-id');
                                selectedIdPasien = docId;
                                const modalTarget = `#editIDPasien${docId}`;
                                const modalElement = document.querySelector(modalTarget);

                                loadTableAllPasien('', docId);  // Fungsi untuk memuat data tabel pasien
                                // Cek apakah modal ditemukan dan buka modal
                                if (modalElement) {
                                    $(modalElement).modal('show');
                                } else {
                                    console.error(`Modal dengan ID ${modalTarget} tidak ditemukan`);
                                }
                            });
                        });

                        startAutoScroll();
                        document.querySelectorAll('.close-modal-btn').forEach(function(button) {
                            button.addEventListener('click', function() {
                                closeModal();
                            });
                        });
                    }
                });
            }

            function pauseInterval() {
                clearInterval(refreshInterval);
                clearInterval(countdown);
            }

            // Fungsi untuk melanjutkan interval
            function resumeInterval() {
                startInterval();  // Mulai kembali interval
            }
            // Fungsi untuk memulai countdown dan interval
            function startInterval() {
                clearInterval(refreshInterval); // Hentikan interval yang lama jika ada
                clearInterval(countdown); // Hentikan countdown yang lama jika ada
                countdownTime = 2; // Reset countdown ke 20 detik

                // Mulai countdown
                countdown = setInterval(function() {
                    countdownTime--;
                    $('#countdown').text(countdownTime); // Update tampilan countdown
                    if (countdownTime <= 0) {

                        // Pastikan modal hanya ditutup jika memang seharusnya
                        if (selectedDocId && modalIsOpen(selectedDocId)) {
                            closeModal();
                        }
                        closeModalEditID();
                        refreshData(); // Lakukan refresh data jika countdown selesai
                        countdownTime = 2; // Reset countdown ke 20 detik lagi
                    }
                }, 1000); // Update setiap 1 detik

                // Mulai interval refresh setiap 2 detik
                refreshInterval = setInterval(function() {
                    if (selectedDocId) {
                        refreshData(); // Panggil fungsi refreshData setiap 2 detik
                        countdownTime = 2; // Reset countdown ke 2 detik
                    }
                }, 2000); // Set interval ke 2 detik (2000 ms)
            }

            // Jalankan interval saat halaman pertama kali dimuat
            startInterval();
            startAutoScroll();

            function isModalOpen() {
                return $('.modal:visible').length > 0;  // Mengecek apakah ada modal yang terbuka
            }

            function startAutoScroll() {
                const container = document.getElementById('jadwalDokter');
                if (!container) {
                    return;
                }

                if (autoScrollInterval) {
                    clearInterval(autoScrollInterval);
                }

                // Auto-scroll jadwal: ubah angka interval (ms) untuk memperlambat/mempercepat.
                // Jeda di atas/bawah diatur lewat pauseTimer saat mentok.
                autoScrollInterval = setInterval(function() {
                    if (isModalOpen()) {
                        return;
                    }

                    if (isScrollPaused) {
                        return;
                    }

                    const maxScroll = container.scrollHeight - container.clientHeight;
                    if (maxScroll <= 0) {
                        container.scrollTop = 0;
                        return;
                    }

                    container.scrollTop += scrollDirection;

                    if (container.scrollTop >= maxScroll) {
                        scrollDirection = -1;
                        container.scrollTop = maxScroll;
                        isScrollPaused = true;
                        clearTimeout(pauseTimer);
                        pauseTimer = setTimeout(function() {
                            isScrollPaused = false;
                        }, 1000);
                    } else if (container.scrollTop <= 0) {
                        scrollDirection = 1;
                        container.scrollTop = 0;
                        isScrollPaused = true;
                        clearTimeout(pauseTimer);
                        pauseTimer = setTimeout(function() {
                            isScrollPaused = false;
                        }, 1000);
                    }
                }, 90);
            }

            $(document).on('shown.bs.modal', '.modal', function() {
                pauseInterval();
            });

            $(document).on('hidden.bs.modal', '.modal', function() {
                resumeInterval();
            });

            // Reset interval dan countdown setiap kali mouse digerakkan
            $(document).mousemove(function() {
                if (!isModalOpen()) {  // Cek apakah modal terbuka, jika tidak baru jalankan interval
                    startInterval();
                }
            });

            $(document).on('input', 'input[type="search"]', function() {
                const searchValue = $(this).val(); // Ambil nilai pencarian
                const docId = $(this).attr('id').replace('searchID', ''); // Ambil ID pasien dari input
                loadTableAllPasien(searchValue, docId); // Panggil fungsi loadTableAllPasien dengan nilai pencarian
            });


            let selectedDocId = null;
            let selectedIdPasien = null;

            function modalIsOpen(docId) {
                var modal = document.getElementById('editJadwalOk' + docId);
                var bootstrapModal = bootstrap.Modal.getInstance(modal);
                return bootstrapModal ? true : false;
            }

            // Fungsi untuk membuka modal
            function openModal(docId) {
                // Cek apakah modal sudah terbuka
                if (selectedDocId) {
                    console.warn('Modal sudah terbuka. Tutup modal sebelum membuka yang baru.');
                    return; // Jangan buka modal baru jika yang lama masih terbuka
                }

                // Simpan data-id ke variabel global
                selectedDocId = docId;

                // Dapatkan modal berdasarkan docId dan buka modal
                var modal = document.getElementById('editJadwalOk' + docId);
                var bootstrapModal = new bootstrap.Modal(modal);
                bootstrapModal.show();

                // Reset countdown ketika modal dibuka
                countdownTime = 2;
            }

            // Fungsi untuk menutup modal
            function closeModal() {
                if (selectedDocId) {
                    // Cek apakah elemen modal dengan ID yang sesuai ada di DOM
                    var modal = document.getElementById('editJadwalOk' + selectedDocId);
                    if (modal) {
                        // Dapatkan atau buat instance modal Bootstrap
                        var bootstrapModal = bootstrap.Modal.getOrCreateInstance(modal);

                        if (bootstrapModal) {
                            bootstrapModal.hide();
                        }
                    } else {
                        console.error('Modal dengan ID: editJadwalOk' + selectedDocId + ' tidak ditemukan!');
                    }

                    // Reset selectedDocId setelah modal ditutup
                    selectedDocId = null;

                }
            }
            function closeModalEditID() {
                if (selectedIdPasien) {
                    // Cek apakah elemen modal dengan ID yang sesuai ada di DOM
                    var modal = document.getElementById('editIDPasien' + selectedIdPasien);
                    if (modal) {
                        // Dapatkan atau buat instance modal Bootstrap
                        var bootstrapModal = bootstrap.Modal.getOrCreateInstance(modal);

                        if (bootstrapModal) {
                            bootstrapModal.hide();
                        }
                    } else {
                        console.error('Modal dengan ID: editIDPasien' + selectedIdPasien + ' tidak ditemukan!');
                    }

                    // Reset selectedDocId setelah modal ditutup
                    selectedIdPasien = null;

                }
            }

            function loadTableAllPasien(searchValue = '', docId = '') {

                $.ajax({
                    url: '{{ route("tableAllPasien") }}',
                    method: 'GET',
                    data: { searchID: searchValue }, // Kirim nilai pencarian
                    success: function(data) {
                        // Kosongkan isi tbody
                        $('.tableAllPasien tbody').empty();

                        // Tambahkan data ke dalam tbody
                        $.each(data, function(index, pasien) {
                            $('.tableAllPasien tbody').append(`
                                <tr data-id="${pasien.id}">
                                    <td>${pasien.id}</td>
                                    <td>${pasien.Nama}</td>
                                    <td>${pasien.RoomName}</td>
                                </tr>
                            `);
                        });

                        // Tambahkan event listener untuk setiap baris tabel setelah data dimuat
                        $('.tableAllPasien tbody tr').on('click', function() {
                            const pasienId = $(this).data('id'); // Ambil ID pasien dari data-id
                            const pasienIdBefore = docId
                            gantiIdPasien(pasienId, pasienIdBefore);
                        });
                    },
                    error: function(xhr) {
                        console.error('Error fetching data:', xhr);
                    }
                });
            }

            function gantiIdPasien(pasienId, pasienIdBefore) {
                if (confirm("Apakah anda yakin ingin mengganti pasien ini ?!!")) {
                    $.ajax({
                        url: '{{ route("gantiId") }}',
                        method: 'POST',
                        data: {
                            pasienId: pasienId,
                            pasienIdBefore: pasienIdBefore
                        },
                        headers: {
                            "X-CSRF-TOKEN": '{{ csrf_token() }}', // Pastikan CSRF token benar
                        },
                        success: function(data) {
                            Swal.fire({
                                title: 'Success',
                                text: data.message, // Pastikan response dari server mengirim message
                                icon: 'success'
                            }).then(() => {
                                $('#editIDPasien' + pasienIdBefore).modal('hide'); // Tutup modal
                                location.reload(); // Reload halaman setelah modal tertutup
                            });
                        },
                        error: function(xhr) {
                            console.error('Error fetching data:', xhr);
                        }
                    });
                }
            }

        });
    </script>
</footer>
</html>
