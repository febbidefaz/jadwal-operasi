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
            pointer-events: none; /* Disable interaksi klik pada elemen ini */
        }
    </style>
</head>

<body style="background-color:  #D0CFEC;">
    <div style="position: sticky; top: 0; z-index: 1000; 
    background-color: #6A8E7F; color: white">
        <div class="container-fluid">
            <div class="row mb-1 align-items-center" style="display: flex; align-items: center;">
                <div class="col-md-4" style="flex: 1; display: flex; align-items: center;">
                    <img src="{{asset('images/logo.png')}}" alt="AdminLTE Logo" 
                    class="brand-image img-circle elevation-7 large-logo" 
                    style="opacity: .8; width: 40px; height: 40px;">
                    <span style="font-size: 25px; font-family: Calibri; line-height: 30px; margin-left: 9px;">
                        <b>RS Aisyiyah Bojonegoro</b>
                    </span>
                </div>
                <div class="col-md-5 ml-2" style="flex: 2; text-align: left; font-size: 25px; line-height: 35px;">
                    <span style="font-family: Calibri"><b>JADWAL KEGIATAN OPERASI
                        {{ $hariDays }} {{date('d-m-Y',strtotime($hariIni))}} </b>
                    </span>
                </div><!-- /.col -->
                <div class="col-md-2">
                    
                </div>
                <div class="col-md-1 loginEdit" style="flex: 1; text-align: right;">
                    @if (Auth::user())
                        <a href="{{ route('edit_jadwalok') }}" target="_blank" class="btn btn-warning">Edit</a>
                    @else
                        <a href="{{ route('login') }}" target="_blank" class="btn btn-primary">Login</a>
                    @endif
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


    <div style="position: fixed; bottom: 0; z-index: 1000; 
    background-color: #6A8E7F; text-align: center; width: 100%; 
    display: flex; justify-content: space-between; align-items: center; padding: 3px;">

        <div style="margin-right: auto">
            <span style="font-family: Calibri; color: white; ">Reload Halaman: <span id="countdown">2</span> detik</span>
        </div>

        <div style="display: flex; justify-content: center; flex-grow: 1;">
            <button class="btn bg-light">Daftar Pasien</button>
            <button class="btn bg-success">Pasien Dipanggil</button>
            <button class="btn bg-warning">Pasien Sudah Di OK</button>
            <button class="btn bg-danger">Selesai</button>
        </div>
        
        <div style="margin-left: auto; padding-right: 10px;">
            <span class="jmlh_pasien" style="font-family: Calibri; color: white; font-size: 19pt;">Jumlah Operasi </span>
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