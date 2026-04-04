<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal OK</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('lte/plugins/fontawesome-free/css/all.min.css') }}">
    {{-- Bootsrap 5 --}}
    <link rel="stylesheet" href="{{ asset('lte/plugins/bootstrap5/BS5.min.css') }}"> 
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('lte/dist/css/adminlte.min.css') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('lte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">

    <style>
        .no-click {
            pointer-events: none;
        }
    
        body {
            background: #eef3f7;
            font-family: Calibri, sans-serif;
            padding-bottom: 78px;
        }
    
        .table td {
            font-size: 17px;
        }
    
        .table tr {
            transition: all 0.2s ease-in-out;
            cursor: pointer;
        }
    
        .table tr:hover {
            transform: scale(1.005);
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
    
        .card {
            border-radius: 18px;
        }
    
        .topbar-style1 {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: linear-gradient(90deg, #0b6b63, #0f766e);
            color: white;
            padding: 12px 18px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
    
        .brand-box {
            display: flex;
            align-items: center;
            gap: 12px;
        }
    
        .brand-box img {
            width: 60px;
            height: 46px;
            border-radius: 60%;
        }
    
        .brand-title {
            margin: 0;
            font-size: 25px;
            font-weight: 700;
            line-height: 1.1;
        }
    
        .brand-subtitle {
            margin: 0;
            font-size: 12px;
            opacity: .9;
        }
    
        .page-title-style1 {
            text-align: center;
        }
    
        .page-title-style1 h1 {
            margin: 0;
            font-size: 35px;
            font-weight: 700;
            font-family: Georgia, serif;
        }
    
        .date-pill-style1 {
            display: inline-block;
            margin-top: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255,255,255,.12);
            font-size: 18px;
        }
    
        .summary-card-style1 {
            background: white;
            border-radius: 22px;
            padding: 22px 24px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.05);
            height: 100%;
        }
    
        .summary-label {
            color: #5b6b7a;
            font-size: 15px;
            margin-bottom: 8px;
        }
    
        .summary-value {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #0f172a;
        }
    
        .mini-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background: #dff3ea;
            color: #0f5132;
            font-size: 14px;
            font-weight: 600;
        }
    
        .section-card-style1 {
            background: white;
            border-radius: 24px;
            padding: 20px;
            margin-top: 18px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.05);
        }
    
        .section-header-style1 {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            border-bottom: 1px dashed #d8dee6;
            padding-bottom: 12px;
        }
    
        .section-header-style1 h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }
    
        .section-header-style1 p {
            margin: 0;
            color: #64748b;
        }
    
        .footer-style1 {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: #1f2a44;
            color: white;
            padding: 10px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .footer-left {
            min-width: 230px;
            font-size: 14px;
            text-align: left;
            white-space: nowrap;
        }

        .footer-center {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            flex: 1;
            flex-wrap: wrap;
        }

        .footer-right {
            min-width: 230px;
            text-align: right;
            font-size: 22px;
            font-weight: 600;
            white-space: nowrap;
        }

        .legend-pill {
            border: none;
            border-radius: 999px;
            padding: 8px 16px;
            font-size: 15px;
            font-weight: 600;
            line-height: 1;
        }

        .legend-daftar {
            background: #dfe0e2;
            color: rgb(12, 12, 12);
        }

        .legend-panggil {
            background: #16a34a;
            color: white;
        }

        .legend-ok {
            background: #f59e0b;
            color: #1f2937;
        }

        .legend-durante {
            background: #2563eb;
            color: white;
        }

        .legend-selesai {
            background: #ef4444;
            color: white;
        }

        @media (max-width: 768px) {
            .footer-style1 {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }

            .footer-left,
            .footer-right {
                min-width: unset;
                text-align: center;
            }

            .footer-center {
                justify-content: center;
            }
        }
    </style>
</head>

<body style="background-color: #EEF3F7;">    
    <div class="topbar-style1">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <div class="brand-box">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo">
                        <div>
                            <p class="brand-title">RS Aisyiyah Bojonegoro</p>
                            <p class="brand-subtitle">Cepat Menangani Ramah Melayani Dengan Islami</p>
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="page-title-style1">
                        <h1>Jadwal Operasi</h1>                        
                    </div>
                </div>
    
                <div class="col-md-3 text-end">
                    <div style="display:flex; align-items:center; justify-content:flex-end; gap:10px;">
                
                        <div class="date-pill-style1" style="margin-top:0;">
                            {{ $hariDays }}, {{ \Carbon\Carbon::parse($hariIni)->translatedFormat('d F Y') }}
                        </div>
                
                        @if (Auth::user())
                            <a href="{{ route('edit_jadwalok') }}" target="_blank"
                               class="btn btn-light"
                               style="border-radius:50%; width:42px; height:42px; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-bars"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" target="_blank" class="btn btn-light">
                                Login
                            </a>
                        @endif
                
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="content" style="margin-bottom: 30px;">
        <div class="container-fluid">
            <div id="jadwalDokter"> <!-- Beri id khusus untuk bagian yang ingin di-update via AJAX -->
                @include('halaman.partials.jadwalok')
            </div>
        </div>
    </section>


    <div class="footer-style1">
    <div class="footer-left">
        Reload halaman dalam <span id="countdown">2</span> detik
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
            let countdownTime = 2; // Set interval duration (in seconds)
            let countdown; // Variable to store the countdown
            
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
                                '<a href="{{ route('login') }}" target="_blank" class="btn btn-primary">Login</a>'
                            );
                        } else {
                            // Update HTML untuk user yang login
                            $('.loginEdit').html(
                                '<a href="{{ route('edit_jadwalok') }}" target="_blank" class="btn btn-warning">Edit</a>'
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
            
            function isModalOpen() {
                return $('.modal:visible').length > 0;  // Mengecek apakah ada modal yang terbuka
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