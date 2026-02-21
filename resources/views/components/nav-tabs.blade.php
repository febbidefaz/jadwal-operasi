<div>
    <ul class="nav nav-tabs">
        <li class="nav-item">
          <a class="nav-link {{ $page =='pasien-ranap' ? 'active' : '' }}" aria-current="page" href="{{route('tambah_jadwal_ranap')}}">Pasien Rawat Inap</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ $page=='pasien-rajal' ? 'active' : '' }}" aria-current="page" href="{{route('tambah_jadwal_rajal')}}">Pasien Rawat Jalan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ $page=='pasien-temporary' ? 'active' : '' }}" aria-current="page" href="{{route('tambah_jadwal_temporary')}}">Pasien Sementara</a>
        </li>
    </ul>
</div>