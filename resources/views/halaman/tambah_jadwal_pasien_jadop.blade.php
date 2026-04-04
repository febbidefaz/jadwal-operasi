@extends('layout.main')

@section('content')
@if(Auth::user()->role == 'admin' || Auth::user()->role == 'perawat')
<div class="content-wrapper">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <section class="content">
        <div class="container-fluid">

            <h3>Data Jadwal Operasi</h3>
                      <form method="GET" action="{{ route('tambah_jadwal_jadop') }}" class="mb-3">
                <div class="row align-items-end">
                    <div class="col-md-3">
                        <label for="tanggal_awal">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control"
                            value="{{ request('tanggal_awal', date('Y-m-d')) }}">
                    </div>

                    <div class="col-md-3">
                        <label for="tanggal_akhir">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control"
                            value="{{ request('tanggal_akhir', date('Y-m-d')) }}">
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('tambah_jadwal_jadop') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            <ul class="nav nav-tabs mb-3" id="jadwalTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#op" role="tab">Jadwal OP BPJS</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#opws" role="tab">Jadwal OP</a>
                </li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active" id="op" role="tabpanel">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Dokter</th>
                                <th>Tanggal</th>
                                <th>Jam</th>                               
                                <th>Tindakan</th>
                                <th>Diagnosa</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwalOP as $item)
                            <tr>
                                <td ata-bs-toggle="modal" data-bs-target="#tambahjadwalOP{{ $item->ID }}" style="cursor:pointer;">
                                    {{ $loop->iteration }}</td>
                                <td data-bs-toggle="modal" data-bs-target="#tambahjadwalOP{{ $item->ID }}" style="cursor:pointer;">
                                    {{ $item->ID }}</td>
                                <td data-bs-toggle="modal" data-bs-target="#tambahjadwalOP{{ $item->ID }}" style="cursor:pointer;">
                                    {{ $item->Nama }}</td>
                                <td data-bs-toggle="modal" data-bs-target="#tambahjadwalOP{{ $item->ID }}" style="cursor:pointer;">
                                    {{ $item->DokterID }}</td>
                                <td data-bs-toggle="modal" data-bs-target="#tambahjadwalOP{{ $item->ID }}" style="cursor:pointer;">
                                    {{ \Carbon\Carbon::parse($item->Tanggal)->format('d-m-Y') }}</td>
                                <td data-bs-toggle="modal" data-bs-target="#tambahjadwalOP{{ $item->ID }}" style="cursor:pointer;">
                                    {{ $item->Jam ? \Carbon\Carbon::parse($item->Jam)->format('H:i') : '-' }}</td>                              
                                <td data-bs-toggle="modal" data-bs-target="#tambahjadwalOP{{ $item->ID }}" style="cursor:pointer;">
                                    {{ $item->TindakanID }}</td>
                                <td data-bs-toggle="modal" data-bs-target="#tambahjadwalOP{{ $item->ID }}" style="cursor:pointer;">
                                    {{ $item->DiagnosaID }} / {{ $item->KetDiag }}</td>
                                <td>
                                    @if($item->Status == 'Selesai' || $item->Status == 1)
                                        <span class="badge bg-success px-3 py-2">Selesai</span>
                                    @else
                                        <form action="{{ route('jadwal_jadop.selesai') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item->ID }}">
                                            <button type="submit"
                                                    class="badge bg-warning text-dark border-0 px-3 py-2"
                                                    style="cursor:pointer;"
                                                    onclick="return confirm('Yakin ubah status menjadi selesai?')">
                                                Daftar
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Data Jadwal OP tidak ditemukan</td>
                            </tr>
                            @endforelse
                        </tbody>         
                    </table>
                    @foreach($jadwalOP as $key => $item)
                    <div class="modal fade" id="tambahjadwalOP{{ $item->ID }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <form action="{{ route('jadwal_jadop.InputJadwal') }}" method="POST">
                                @csrf
                                <input type="hidden" name="source" value="api">
                                <input type="hidden" name="pasien_id" value="{{ $item->ID }}">
                                <input type="hidden" name="nama_pasien" value="{{ $item->Nama }}">
                                <input type="hidden" name="users_id" value="{{ auth()->id() }}">
                                <input type="hidden" name="status" value="1">

                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Tambah ke Jadwal OK</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label>ID</label>
                                                <input type="text" class="form-control" value="{{ $item->ID }}" readonly>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Nama Pasien</label>
                                                <input type="text" class="form-control" value="{{ $item->Nama }}" readonly>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Tindakan</label>
                                                <input type="text" class="form-control" name="tindakan" value="{{ $item->TindakanID }}" >
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Tanggal Operasi</label>
                                                <input type="date" name="tanggal" class="form-control" value="{{ \Carbon\Carbon::parse($item->Tanggal)->format('Y-m-d') }}" required>                                                
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Jam Operasi</label>                                               
                                                <input type="time" name="jam" class="form-control" value="{{ $item->Jam ? \Carbon\Carbon::parse($item->Jam)->format('H:i') : '' }}" required>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Dokter Operator</label>
                                                <input type="hidden" name="dokter_id" value="{{ $item->IDDokter }}">
                                                <input type="text" name="dokter" class="form-control" value="{{ $item->DokterID }}" readonly>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Diagnosa</label>
                                                <input type="text" name="diagnosa" class="form-control" value="{{ $item->DiagnosaID }} / {{ $item->KetDiag }}" >
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Ruang OK</label>
                                                <input type="text" name="ruangOK" class="form-control" placeholder="Contoh: OK 1 / OK 2">                                         
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Keterangan</label>
                                                <input type="text" name="keterangan" class="form-control">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Simpan ke Jadwal OK</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="tab-pane fade" id="opws" role="tabpanel">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Dokter</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Tindakan</th>
                                <th>Diagnosa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwalOPWS as $item)
                            <tr data-bs-toggle="modal" data-bs-target="#tambahjadwalOPWS{{ $item->ID }}" style="cursor:pointer;">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->ID }}</td>
                                <td>{{ $item->Nama }}</td>
                                <td>{{ $item->NamaDokter }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->Tanggal)->format('d-m-Y') }}</td>
                                <td>{{ $item->Jam ? \Carbon\Carbon::parse($item->Jam)->format('H:i') : '-' }}</td>
                                <td>{{ $item->TindakanID }}</td>
                                <td>{{ $item->DiagnosaID }} / {{ $item->KetDiag }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Data Jadwal OS tidak ditemukan</td>
                            </tr>
                            @endforelse
                        </tbody>                  
                    </table>
                    @foreach($jadwalOPWS as $key => $item)
                    <div class="modal fade" id="tambahjadwalOPWS{{ $item->ID }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <form action="{{ route('jadwal_jadop.InputJadwal') }}" method="POST">
                                @csrf                           
                                <input type="hidden" name="source" value="api">
                                <input type="hidden" name="pasien_id" value="{{ $item->ID }}">
                                <input type="hidden" name="nama_pasien" value="{{ $item->Nama }}">
                                <input type="hidden" name="users_id" value="{{ auth()->id() }}">
                                <input type="hidden" name="status" value="1">

                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Tambah ke Jadwal OK</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label>ID</label>
                                                <input type="text" class="form-control" value="{{ $item->ID }}" readonly>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Nama Pasien</label>
                                                <input type="text" class="form-control" value="{{ $item->Nama }}" readonly>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Dokter</label>
                                                <input type="hidden" name="dokter_id" value="{{ $item->IDDokter }}">
                                                <input type="text" class="form-control" name="dokter" value="{{ $item->NamaDokter }}" readonly>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Tindakan</label>
                                                <input type="text" class="form-control" name="tindakan" value="{{ $item->TindakanID }}" >
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Diagnosa</label>
                                                <input type="text" name="diagnosa" class="form-control" value="{{ $item->DiagnosaID }} / {{ $item->KetDiag }}">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Tanggal Operasi</label>
                                                <input type="date" name="tanggal" class="form-control" value="{{ \Carbon\Carbon::parse($item->Tanggal)->format('Y-m-d') }}" required>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Jam Operasi</label>
                                                <input type="time" name="jam" class="form-control" value="{{ $item->Jam ? \Carbon\Carbon::parse($item->Jam)->format('H:i') : '' }}" required>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Ruang OK</label>
                                                <input type="text" name="ruangOK" class="form-control" placeholder="Contoh: OK 1 / OK 2">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label>Keterangan</label>
                                                <input type="text" name="keterangan" class="form-control">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Simpan ke Jadwal OK</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>

        </div>
    </section>
</div>
@endif
@endsection

@push('Select2')
<script>
    $(document).ready(function() {
        @foreach ($jadwalOP as $key => $item)
            $(".pilihRuang{{ $key }}").select2({
                dropdownParent: $('#tambahjadwalOP{{ $item->ID }}')
            });
        @endforeach

        @foreach ($jadwalOPWS as $key => $item)
            $(".pilihRuangOPWS{{ $key }}").select2({
                dropdownParent: $('#tambahjadwalOPWS{{ $item->ID }}')
            });
        @endforeach
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modals = document.querySelectorAll('.modal');

        modals.forEach(function(modal) {
            modal.addEventListener('shown.bs.modal', function() {
                var inputTanggal = modal.querySelector('input[name="tanggal"]');
                var inputJam = modal.querySelector('input[name="jam"]');

                var today = new Date();
                var tanggal = today.toISOString().split('T')[0];
                var jam = today.getHours().toString().padStart(2, '0') + ":" + today.getMinutes().toString().padStart(2, '0');

                if (inputTanggal && !inputTanggal.value) {
                    inputTanggal.value = tanggal;
                }

                if (inputJam && !inputJam.value) {
                    inputJam.value = jam;
                }
            });
        });
    });
</script>
@endpush