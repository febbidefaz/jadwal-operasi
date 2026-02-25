<div class="row row-cols-auto g-0">
    @foreach ($dokterUnik as $idDokter)
        @if ($loop->count == 1)
            <div class="col-12 col-md-12 p-1">
        @elseif ($loop->count >=2)
            <div class="col-12 col-md-6 p-1">
        @endif
            <div class="card ok-card mb-0">
                <div class="ok-card-header">
                    <div>
                        <div class="ok-card-kicker">Dokter Operator</div>
                        <h3 class="ok-card-title">{{ $idDokter['dokter'] }}</h3>
                    </div>
                    {{-- <div class="ok-card-meta">{{ count($detailPasienPerDokter[$idDokter['id']]) }} Kasus</div> --}}
                </div>
                <div class="card-body p-0 m-0">
                    <div class="table-responsive">
                        <table class="table table-hover ok-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pasien</th>
                                    <th>Ruang</th>
                                    {{-- <th>Diagnosa</th> --}}
                                    <th>Asal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detailPasienPerDokter[$idDokter['id']] as $key => $detailPasien)
                                    <tr class="editable-row {{$detailPasien['status']}}" data-id="{{ $detailPasien['Doc_Id'] }}">
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            <div class="ok-patient">
                                                <span class="ok-patient-name">{{ $detailPasien['pasienRanap']['nama'] }}</span>
                                                <span class="ok-patient-id">#{{ $detailPasien['pasienRanap']['id'] }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ok-room">
                                                <strong>{{ $detailPasien['ruangOK'] }}</strong>
                                                {{-- <span>{{ date('H:i', strtotime($detailPasien['jam'])) }}</span> --}}
                                            </div>
                                        </td>
                                        {{-- <td>{{ $detailPasien['diagnosa'] }}</td> --}}
                                        <td>{!! $detailPasien['pasienRanap']['ruangan'] !!}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
            {{-- MODAL UNTUK EDIT STATUS PASIEN --}}
            @foreach ($detailPasienPerDokter[$idDokter['id']] as $key => $detailPasien)
                <div class="modal fade" id="editJadwalOk{{$detailPasien['Doc_Id']}}" 
                tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false"
                aria-labelledby="staticBackdropLabel">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                        <div class="modal-content">
                            <div class="modal-header btn-primary">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Jadwal OK</h1>
                            </div>
                            <div class="modal-body">
                                <form class="form_status" method="post" action="{{ route('updateStatus', ['id' => $detailPasien['Doc_Id']]) }}">
                                    @csrf
                                    <div class="mb-3">
                                    <label for="recipient-name" class="col-form-label">ID Pasien : </label>
                                        {{-- {{ $detailPasien['pasienRanap']['nama']}} /  --}}
                                        {{ $detailPasien['pasienRanap']['id']}}
                                    </div>
                                    <div class="mb-3">
                                    <label for="recipient-name" class="col-form-label">Sub-Layanan : </label>
                                    {!! $detailPasien['pasienRanap']['ruangan']!!}
                                    </div>
                                    <div class="mb-3">
                                        <label for="recipient-name" class="col-form-label">Status Pasien</label> <br>
                                        <select style="width: 50%" class="form-select js-example-basic-single" 
                                        aria-label="Pilih Dokter" name="status">
                                        <option selected value="{{ $detailPasien['statusId'] }}">{{ $detailPasien['statusPasien'] }}</option>
                                        <option value="1">Daftar Pasien</option>
                                        <option value="3">Pasien Dipanggil</option>
                                        <option value="5">Pasien Sudah Di OK</option>
                                        <option value="8">Durante</option>
                                        <option value="7">Selesai</option>
                                        </select>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary close-modal-btn">Close</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @if(Auth::check() && (Auth::user()->role == 'admin'))
            {{-- MODAL UNTUK EDIT ID PASIEN --}}
            @foreach ($detailPasienPerDokter[$idDokter['id']] as $key => $detailPasien)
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
                            <table class="tableAllPasien table-hover m-0 table-hover" style="width: 100%">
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
    @endforeach
</div>
