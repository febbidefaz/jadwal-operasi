<div class="row g-2">    
    @foreach ($dokterUnik as $idDokter)
        @if ($loop->count == 1)
            <div class="col-12 col-md-12 p-1">
        @elseif ($loop->count >=2)
            <div class="col-12 col-lg-6">  
        @endif
          <div class="card mb-0" style="border-radius: 18px; border: 1px solid #D9E2EC; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow:hidden;">     
                <div class="card-header text-center"
                style="background-color: #DFF1EE; padding: 5px 10px; border-bottom: 1px solid #D9E2EC;">   
                <h3 class="card-title" style="margin: 0; text-align: center; width: 100%;">
                    <span style="font-size: 22px; font-weight: 700; color:#0f172a;">
                        {{ $idDokter['dokter'] }}
                    </span>
                </h3>
                </div>
                <div class="card-body" style="padding: 0px; margin: 0px;">
                    <div class="table-responsive">
                        <table class="table table-borderless m-0">
                            <thead style="background-color:#F8FAFC; color:#64748B;">        
                                <tr>
                                    <th style="padding: 2px 5px; font-size: 14px;">No</th>
                                    <th style="padding: 2px 5px; font-size: 14px;">Nama</th>
                                    <th style="padding: 2px 5px; font-size: 14px;">Ruang/Jam</th>
                                    <th style="padding: 2px 5px; font-size: 14px;">Diagnosa</th>
                                    <th style="padding: 2px 5px; font-size: 14px;">Asal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detailPasienPerDokter[$idDokter['id']] ?? [] as $key => $detailPasien)
                                @php
                                    $statusId = (int) $detailPasien['statusId'];
                                    $statusLabel = match($statusId) {
                                        1 => 'Daftar',
                                        3 => 'Dipanggil',
                                        5 => 'Di OK',
                                        6 => 'Durante',
                                        7 => 'Selesai',
                                        default => '-'
                                    };

                                    $cellStyle = match($statusId) {
                                        1 => 'background:#FFFFFF !important; color:#111827 !important; border:1px solid #E5E7EB;',
                                        3 => 'background:#22C55E !important; color:white !important;',
                                        5 => 'background:#FACC15 !important; color:black !important;',
                                        6 => 'background:#2563EB !important; color:white !important;',
                                        7 => 'background:#DC2626 !important; color:white !important;',
                                        default => 'background:white !important; color:black !important;'
                                    };

                                    $firstCellStyle = match($statusId) {
                                        1 => 'background:#FFFFFF !important; color:#111827 !important; border-left:6px solid transparent;',
                                        3 => 'background:#22C55E !important; color:white !important; border-left:6px solid #22C55E;',
                                        5 => 'background:#FACC15 !important; color:black !important; border-left:6px solid #FACC15;',
                                        6 => 'background:#2563EB !important; color:white !important; border-left:6px solid #2563EB;',
                                        7 => 'background:#DC2626 !important; color:white !important; border-left:6px solid #DC2626;',
                                        default => 'background:white !important; color:black !important;'
                                    };
                                    @endphp
                                  <tr class="editable-row" data-id="{{ $detailPasien['Doc_Id'] }}">
                                        <td style="padding: 2px 5px; {{ $firstCellStyle }}">{{ $key + 1 }}</td>
                                        <td style="padding: 2px 5px; {{ $cellStyle }}">
                                            <strong>{{ $detailPasien['pasienRanap']['nama'] }}</strong> /
                                            {{ $detailPasien['pasienRanap']['id'] }}
                                        </td>
                                        <td style="padding: 2px 5px; {{ $cellStyle }}">
                                            {{ $detailPasien['ruangOK'] }} /
                                            {{ date('H:i', strtotime($detailPasien['jam'])) }}
                                        </td>
                                        <td style="padding: 2px 5px; {{ $cellStyle }}">{{ $detailPasien['diagnosa'] }}</td>
                                        <td style="padding: 2px 5px; {{ $cellStyle }}">
                                            {!! $detailPasien['pasienRanap']['ruangan'] !!}
                                        </td>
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
                                    <label for="recipient-name" class="col-form-label">Nama Pasien : </label>
                                        {{ $detailPasien['pasienRanap']['nama']}} / 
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
                                        <option value="6">Durante</option>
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
    @endforeach
</div>