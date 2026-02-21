@extends('layout.main')
@section('content')

  @if(Auth::user()->role == 'admin' || Auth::user()->role == 'perawat')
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
                                        <h2 class="card-title">DAFTAR PASIEN RAWAT INAP</h2>
                                        <div style="text-align: right">
                                            <form action="{{ route('tambah_jadwal_ranap') }}" method="GET">
                                                <input type="search" name="search" placeholder="Cari...">
                                            </form>
                                        </div>
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body table-responsive p-0">
                                        <table class="table table-hover text-nowrap">
                                            <thead>
                                            <tr>
                                                <th>ID Pasien</th>
                                                <th>Nama Pasien</th>
                                                <th>Alamat</th>
                                                <th>Asal Ruangan</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                {{-- @dd($data) --}}
                                                @foreach ($list_ranap as $key => $rm)
                                                    <tr data-bs-toggle="modal" data-bs-target="#tambahjadwal{{$rm['ID']}}" 
                                                    style="cursor:pointer;">
                                                        <td>{{$rm['ID']}}</td>
                                                        <td>{{$rm['Nama'] }}</td>
                                                        <td>{{$rm['Addr']}}</td>
                                                        <td>{{$rm['RoomName']}}</td>
                                                    </tr>
                                                    {{-- MODAL UNTUK MENAMBAHKAN PASIEN KE JADWAL --}}
                                                    <div class="modal fade" id="tambahjadwal{{$rm['ID']}}" data-backdrop="static" 
                                                    data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header btn-primary">
                                                                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Jadwal OK</h1>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <form method="post" action="{{route('simpan_jadwalok_ranap',$rm['ID'])}}">
                                                                        @csrf
                                                                        <input type="hidden" name="users_id" value="{{$iduser}}">
                                                                        <input type="hidden" name="status" value="1">
                                                                        <div class="mb-3">
                                                                            <label for="recipient-name" class="col-form-label">Nama Pasien : </label>
                                                                            {{$rm['Nama']}}
                                                                            <input type="hidden" name="pasien_id" value="{{$rm['ID']}}">
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label for="recipient-name" class="col-form-label">Asal Ruangan : </label>
                                                                            {{$rm['RoomName']}}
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
                                                                                @foreach ($list as $item)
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
@endif



@push('Select2')
<script>
    $(document).ready(function() {
        @foreach ($list_ranap as $key => $rm)
            $(".pilihDokter{{ $key }}").select2({
            dropdownParent: $('#tambahjadwal{{$rm['ID']}}')
            });
        @endforeach
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modals = document.querySelectorAll('.modal');

        modals.forEach(function(modal) {
            modal.addEventListener('shown.bs.modal', function() {
                // Ambil ID modal
                var modalId = modal.getAttribute('id');
                
                // Ambil elemen input date dan time dari modal tersebut
                var inputTanggal = modal.querySelector('input[type="date"]');
                var inputJam = modal.querySelector('input[type="time"]');
                
                // Dapatkan tanggal dan waktu saat ini
                var today = new Date();
                var tanggal = today.toISOString().split('T')[0];
                var jam = today.getHours().toString().padStart(2, '0') + ":" + today.getMinutes().toString().padStart(2, '0');
                
                // Set nilai default ke input date dan time
                inputTanggal.value = tanggal;
                inputJam.value = jam;
            });
        });
    });
</script>
@endpush
@endsection