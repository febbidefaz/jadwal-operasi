@extends('layout.main')
@section('content')

@if(Auth::user()->role == 'admin')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                <h1 class="m-0">Tambah Jadwal OK </h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
            @isset($pesan)
                @if($pesan)
                {{-- @dd($pesan) --}}
                    <div class="alert alert-success">
                        <ul>
                            {{$pesan}}
                        </ul>
                    </div>
                @endif
            @endisset
            @isset($eror)
                @if($eror)
                {{-- @dd($eror) --}}
                    <div class="alert alert-danger">
                        <ul>
                            {{$eror}}
                        </ul>
                    </div>
                @endif
            @endisset
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <x-nav-tabs :page="$page" />
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">DAFTAR PASIEN SEMENTARA</h2>
                                    <div style="text-align: right">
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahPasien">
                                            <i class="fas fa-plus"></i> Tambah Pasien
                                        </button>
                                    </div>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body table-responsive p-0">
                                    <table class="table table-hover text-nowrap">
                                        <thead>
                                        <tr>
                                            <th>ID Pasien</th>
                                            <th>Nama Pasien</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($pasien_temporary as $key => $tmp)
                                                <tr data-bs-toggle="modal" data-bs-target="#tambahjadwal{{$tmp['pasien_id']}}" 
                                                style="cursor:pointer;">
                                                    <td>{{$tmp['pasien_id']}}</td>
                                                    <td>{{$tmp['nama'] }}</td>
                                                    <td class="no-click">
                                                        <button type="button" class="btn btn-warning edit-button" 
                                                        data-bs-toggle="modal" data-bs-target="#editPasien{{$tmp['pasien_id']}}">
                                                            <i class="fas fa-pen"></i> Edit
                                                        </button>
                                                    </td>
                                                </tr>
                                                {{-- MODAL UNTUK MENAMBAHKAN PASIEN KE JADWAL --}}
                                                <div class="modal fade modalTambah" id="tambahjadwal{{$tmp['pasien_id']}}" 
                                                data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header btn-primary">
                                                                <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Jadwal OK</h1>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form method="post" action="{{route('simpan_jadwalok_temporary',$tmp['pasien_id'])}}">
                                                                    @csrf
                                                                    <input type="hidden" name="users_id" value="{{$iduser}}">
                                                                    <input type="hidden" name="status" value="1">
                                                                    <div class="mb-3">
                                                                        <label for="recipient-name" class="col-form-label">Nama Pasien : </label>
                                                                        {{$tmp['nama']}}
                                                                        <input type="hidden" name="pasien_id" value="{{$tmp['pasien_id']}}">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="recipient-name" class="col-form-label">Tanggal Operasi : </label>
                                                                        <input type="date" name="tanggal" value="" required>
                                                                        <label for="recipient-name" class="col-form-label">Jam Operasi : </label>
                                                                        <input type="time" name="jam" value="" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="recipient-name" class="col-form-label">Dokter : </label>
                                                                        <select style="width: 50%"
                                                                        class="pilihDokter{{ $key }}" id="pilihDokter{{ $key }}" 
                                                                        aria-label="Pilih Dokter" name="dokter_id">
                                                                            @foreach ($namaDokter as $item)
                                                                                <option value="{{$item['id']}}">{{$item['dokter']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="recipient-name" class="col-form-label">Diagnosa</label>
                                                                        <textarea placeholder="Ketikkan Diagnosa" class="form-control" id="message-text" name="diagnosa"></textarea>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="recipient-name" class="col-form-label">Ruang OK</label>
                                                                        <textarea placeholder="Ketikkan Ruang OK" class="form-control" id="message-text" name="ruangOK"></textarea>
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
                                                {{-- MODAL UNTUK EDIT PASIEN SEMENTARA --}}
                                                <div class="modal fade modalEdit" id="editPasien{{$tmp['pasien_id']}}" 
                                                data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header btn-warning">
                                                                <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Pasien Sementara</h1>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form class="tambahPasien" method="post" action="{{route('edit_pasien_sementara',$tmp['pasien_id'])}}">
                                                                    @csrf
                                                                    <input type="hidden" name="users_id" value="{{$iduser}}">
                                                                    <input type="hidden" name="status" value="0">
                                                                    <div class="mb-3">
                                                                        <label for="nama" class="col-form-label">Nama Pasien</label>
                                                                        <input type="text" class="form-control" id="message-text" name="nama" value="{{$tmp['nama']}}"></input>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        Sembunyikan Pasien
                                                                        <input type="checkbox" id="status" name="status" value="1" {{ $tmp['status'] == 1 ? 'checked' : '' }}>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                        <button type="submit" class="btn btn-success">Simpan</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> 
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.card-body -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>       
        </section>
    </div>
    <div class="modal fade" id="tambahPasien" 
    data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header btn-warning">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Pasien Sementara</h1>
                </div>
                <div class="modal-body">
                    <form class="tambahPasien" method="post" action="{{route('simpan_tambah_pasien')}}">
                        @csrf
                        <input type="hidden" name="users_id" value="{{$iduser}}">
                        <input type="hidden" name="status" value="0">
                        <div class="mb-3">
                            <label for="nama" class="col-form-label">Nama Pasien</label>
                            <input type="text" class="form-control" id="message-text" name="nama"></input>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> 
@endif



@push('Select2')
<script>
    $(document).ready(function() {
        @foreach ($pasien_temporary as $key => $tmp)
            $(".pilihDokter{{ $key }}").select2({
            dropdownParent: $('#tambahjadwal{{$tmp['pasien_id']}}')
            });
        @endforeach

        // Menambahkan event listener untuk setiap modal
        var modals = document.querySelectorAll('.modalTambah');
        
        modals.forEach(function(modal) {
            // Mengatur event 'shown.bs.modal' ketika modal ditampilkan
            modal.addEventListener('shown.bs.modal', function() {
                // Ambil elemen input date dan time dari modal tersebut
                var inputTanggal = modal.querySelector('input[type="date"]');
                var inputJam = modal.querySelector('input[type="time"]');
                
                // Dapatkan tanggal dan waktu saat ini
                var today = new Date();
                var tanggal = today.toISOString().split('T')[0];
                var jam = today.getHours().toString().padStart(2, '0') + ":" + today.getMinutes().toString().padStart(2, '0');
                
                // Set nilai default ke input date dan time
                if (inputTanggal && inputJam) {
                    inputTanggal.value = tanggal;
                    inputJam.value = jam;
                }
            });
        });

        document.querySelectorAll('.edit-button').forEach(function(button) {
            button.addEventListener('click', function(event) {
                event.stopPropagation();
            });
        });
    });
</script>
@endpush
@endsection