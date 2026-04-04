@extends('layout.main')
@section('content')
    


  @if(Auth::user()->role == 'admin' || Auth::user()->role == 'perawat')
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">
                @if (Auth::user()->role == 'admin')
                  Dashboard Admin
                @elseif (Auth::user()->role == 'perawat')
                  Dashboard Perawat
                @endif
              </h1>
            </div><!-- /.row -->
          </div><!-- /.container-fluid -->
        </div>
      </div>
      <!-- /.content-header -->
    
      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">
          <!-- Small boxes (Stat box) -->
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <div class="d-flex">
                    <div class="me-auto pt-3">
                      <h2 class="card-title" style="font-size: 20px;">
                        <b>HALAMAN EDIT JADWAL OPERASI PASIEN</b>
                      </h2>
                    </div>
                    <div class="p-2">
                      <form action="{{ route('edit_jadwalok') }}" method="GET">
                        <input class="form-control" type="search" name="search" 
                        placeholder="Cari Berdasarkan ID" style="width: 180px;">
                      </form>
                    </div>
                  </div>
                </div>
                <div class="card-header">
                  <form action="{{ route('edit_jadwalok') }}" method="GET">
                    <div class="input-group" style="width: 50%; margin-left: auto;">
                      <span class="input-group-text">Start Date:</span>
                      <input class="form-control" type="date" style="width: 100px;"
                      id="start_date" name="start_date">
                      <span class="input-group-text">End Date:</span>
                      <input class="form-control" type="date" style="width: 100px;" 
                      id="end_date" name="end_date">
                      <button class="btn btn-outline-primary" type="submit">Filter</button>
                    </div>
                  </form>
                </div>
                @if (Auth::user()->role == 'admin' || Auth::user()->role == 'perawat')
                  @if (count($detail) > 0)
                    <div class="card-body">
                      
                      <table class="table table-bordered m-0 table-hover">
                        <thead>
                          <tr>
                            <th>ID Pasien</th>
                            <th>Dokter</th>
                            <th>Nama Pasien</th>
                            <th>Ruang OK</th>
                            <th>Diagnosa</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Ruangan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($detail as $key => $detailPasien)
                          <tr class="editable-row" data-doc-id="{{ $detailPasien['Doc_Id'] }}">
                            <td>{{ $detailPasien['pasienRanap']['id'] }}</td>
                            <td>{{ $detailPasien['dokterUnik']['dokter'] }}</td>
                            <td>{{ $detailPasien['pasienRanap']['nama'] }}</td>
                            <td>{{ $detailPasien['ruangOK'] }}</td>
                            <td>{{ $detailPasien['diagnosa'] }}</td>
                            <td>{{ date('d-m-Y', strtotime($detailPasien['tanggal'])) }}</td>
                            <td>{{ date('H:i', strtotime($detailPasien['jam'])) }}</td>
                            <td>{!! $detailPasien['pasienRanap']['ruangan'] !!}</td>
                            <td class="{{ $detailPasien['status'] }}">
                              {{ $detailPasien['statusPasien'] }}
                            </td>
                            <td>
                              <form action="{{ route('hapusJadwal', $detailPasien['Doc_Id']) }}" method="POST" class="form-hapus">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm hapus_data">Hapus</button>
                              </form>
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                      
                      <!-- MODAL UNTUK EDIT JADWAL PASIEN -->
                      @foreach ($detail as $key => $detailPasien)
                      <div class="modal fade" id="editJadwalOk{{$detailPasien['Doc_Id']}}" data-backdrop="static" data-keyboard="false"
                        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                          <div class="modal-content">
                            <div class="modal-header btn-primary">
                              <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Jadwal OK</h1>
                            </div>
                            <div class="modal-body">
                              <form method="post" action="{{route('updateJadwal',$detailPasien['Doc_Id'])}}">
                                @csrf
                                <input type="hidden" name="users_id" value="{{$iduser}}">
                                <div class="mb-3">
                                  <label for="recipient-name" class="col-form-label">Nama Pasien : </label>
                                  {{ $detailPasien['pasienRanap']['nama']}} / {{ $detailPasien['pasienRanap']['id']}}
                                </div>
                                <div class="mb-3">
                                  <label for="recipient-name" class="col-form-label">Sub-Layanan : </label>
                                  {!! $detailPasien['pasienRanap']['ruangan']!!}
                                </div>
                                @php
                                $tanggal = $detailPasien['tanggal'] ? date('Y-m-d',strtotime($detailPasien['tanggal'])) : '';
                                $jam = $detailPasien['jam'] ? date('H:i',strtotime($detailPasien['jam'])) : '';
                                @endphp
                                <div class="mb-3">
                                  <label for="recipient-name" class="col-form-label">Tanggal Operasi : </label>
                                  <input type="date" name="tanggal" value="{{ old('tanggal', $tanggal) }}">
                                  <label for="recipient-name" class="col-form-label">Jam Operasi : </label>
                                  <input type="time" name="jam" value="{{ old('jam', $jam) }}">
                                </div>
                                <div class="mb-3">
                                  <label for="recipient-name" class="col-form-label">Dokter : </label>
                                  <select class="pilihDokter{{ $key }}" id="pilihDokter{{ $key }}" aria-label="Pilih Dokter" style="width: 100%"
                                    name="dokter_id">
                                    <option selected value="{{$detailPasien['dokterUnik']['id']}}">{{$detailPasien['dokterUnik']['dokter']}}</option>
                                    @foreach ($list as $item)
                                    <option value="{{$item['id']}}">{{$item['dokter']}}</option>
                                    @endforeach
                                  </select>
                                </div>
                                <div class="mb-3">
                                  <label for="recipient-name" class="col-form-label">Diagnosa</label> <br>
                                  <input style="width: 100%" type="text" name="diagnosa" value="{{ $detailPasien['diagnosa'] }}">
                                </div>
                                <div class="mb-3">
                                  <label for="recipient-name" class="col-form-label">Ruang OK</label> <br>
                                  <input style="width: 100%" type="text" name="ruangOK" value="{{ $detailPasien['ruangOK'] }}">
                                </div>
                                <div class="mb-3">
                                  <label for="recipient-name" class="col-form-label">Status Pasien</label> <br>
                                  <select style="width: 50%" class="form-select js-example-basic-single" aria-label="Pilih Status" name="status">
                                    <option selected value="{{ $detailPasien['statusId'] }}">{{ $detailPasien['statusPasien'] }}</option>
                                    <option value="1">Daftar Pasien</option>
                                    <option value="3">Pasien Dipanggil</option>
                                    <option value="5">Pasien Sudah Di OK</option>
                                    <option value="8">Durante</option>
                                    <option value="7">Selesai</option>
                                  </select>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                  <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>
                      @endforeach
                      
                      @if (Auth::user()->role == 'admin')
                        <!-- MODAL UNTUK EDIT ID PASIEN -->
                        @foreach ($detail as $key => $detailPasien)
                        <div class="modal fade modalEditID" id="editIDPasien{{$detailPasien['pasienRanap']['id']}}" data-keyboard="false" tabindex="-1"
                          aria-labelledby="staticBackdropLabel" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                            <div class="modal-content">
                              <div class="modal-header btn-warning">
                                <div class="mb-3">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel">EDIT ID PASIEN</h1>
                                </div>
                                <div class="p-2">
                                  <input class="form-control" type="search" id="searchID{{$detailPasien['pasienRanap']['id']}}" 
                                  placeholder="Cari Berdasarkan ID" style="width: 180px;">
                                </div>
                              </div>
                              <div class="modal-body">
                                <div class="mb-3" style="font-size: 15pt;">
                                  <span>Nama : {{$detailPasien['pasienRanap']['nama']}}</span> <br>
                                  <span>ID : {{$detailPasien['pasienRanap']['id']}}</span>
                                </div>
                                <div class="mb-3" style="font-size: 15pt;">
                                  <table class="tableAllPasien table-bordered m-0 table-hover" style="width: 100%">
                                    <thead>
                                      <tr>
                                        <th>ID Pasien</th>
                                        <th>Nama Pasien</th>
                                        <th>Asal Ruangan</th>
                                      </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                  </table>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        @endforeach
                      @endif
                      
                    </div>
                    <div class="card-footer">
                      {{ $pagination->appends(request()->except('page'))->links() }}
                    </div>
                  @else
                    <p>No patients found for the selected criteria.</p>
                  @endif
                @endif
                <!-- /.card-body -->
              </div>
              <!-- /.card -->
            </div>
          </div>
          <!-- /.row (main row) -->
        </div><!-- /.container-fluid -->
      </section>
    </div>
  @endif

  @push('Select2')
    <script>
      $(document).ready(function() {
        // Inisialisasi select2 pada elemen yang sesuai
        @foreach ($detail as $key => $detailPasien)
            $(".pilihDokter{{ $key }}").select2({
                dropdownParent: $('#editJadwalOk{{$detailPasien['Doc_Id']}}')
            });
        @endforeach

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

        document.querySelectorAll('.edit-ID').forEach(function(button) {
            button.addEventListener('click', function(event) {
                event.stopPropagation();
                const docId = button.getAttribute('data-doc-id');
                const modalTarget = `#editIDPasien${docId}`;
                const modalElement = document.querySelector(modalTarget);

                loadTableAllPasien('', docId);
                // Periksa apakah modal ditemukan dan buka
                if (modalElement) {
                    $(modalElement).modal('show');
                } else {
                    console.error(`Modal dengan ID ${modalTarget} tidak ditemukan`);
                }
            });
        });

        $('input[type="search"]').on('input', function() {
          const searchValue = $(this).val(); // Ambil nilai pencarian
          
          const docId = $(this).attr('id').replace('searchID', ''); // Ambil ID pasien dari input
          loadTableAllPasien(searchValue, docId); // Panggil fungsi loadTableAllPasien dengan nilai pencarian
        });

        // Membuka modal yang sesuai ketika elemen <tr> diklik
        document.querySelectorAll('.editable-row').forEach(row => {
          row.addEventListener('click', function(event) {
              const isDeleteButton = event.target.closest('.hapus_data');
              if (!isDeleteButton) {
                  const docId = row.getAttribute('data-doc-id');
                  const modalTarget = `#editJadwalOk${docId}`;
                  const modalElement = document.querySelector(modalTarget);

                  // Periksa apakah modal ditemukan dan buka
                  if (modalElement) {
                      $(modalElement).modal('show');
                  } else {
                      console.error(`Modal dengan ID ${modalTarget} tidak ditemukan`);
                  }
              }
          });
        });

        document.querySelectorAll('.form-hapus button[type="submit"]').forEach(button => {
          button.addEventListener('click', function(event) {
              event.preventDefault(); // Cegah submit default
              event.stopPropagation(); // Hentikan bubbling agar modal tidak terbuka

              const confirmed = confirm('Apakah Anda yakin ingin menghapus data ini?');
              if (confirmed) {
                  button.closest('form').submit(); // Submit form setelah konfirmasi
              }
          });
        });
      });
    </script>
  @endpush
  

@endsection



