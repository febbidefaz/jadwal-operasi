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
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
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
                  @if (Auth::user()->role == 'admin')
                    <a href="{{route('register')}}" class="btn btn-primary"><i class="fas fa-user-tie"></i> Tambah Admin</a>
                  @endif
                </div>
                @if (Auth::user()->role == 'admin')
                  <div class="card-header">
                      <h2 class="card-title">DAFTAR ADMIN</h2>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                      <thead>
                        <tr>
                          <th>NO</th>
                          <th>Nama</th>
                          <th>Username</th>
                          <th>Role</th>
                          <th>Aksi</th>
                        </tr>
                      </thead>
                      <tbody>
                        {{-- @dd($userid) --}}
                        @foreach ($posts as $post)
                        <tr>
                          <td>{{$loop->iteration}}</td>
                          <td>{{$post['name']}}</td>
                          <td>{{$post['username']}}</td>
                          <td>{{$post['role'] }}</td>
                          <td> 
                            <a class="btn btn-warning" href="{{route('ubahdata',$post['id'])}}"><i class="fas fa-pen"></i> Edit</a>
                            <a data-bs-toggle="modal" data-bs-target="#modal-hapus{{ $post->id }}" class="btn btn-danger"><i class="fas fa-trash"></i> Hapus</a> 
                          </td>
                        </tr>
                            <div class="modal fade" id="modal-hapus{{ $post->id }}">
                              <div class="modal-dialog">
                              <div class="modal-content">
                                  <div class="modal-header">
                                  <h4 class="modal-title">Konfirmasi Hapus Data</h4>
                                  <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                  </button>
                                  </div>
                                  <div class="modal-body">
                                  <p>Apakah anda yakin ingin menghapus data <b>{{ $post->name }}</b></p>
                                  </div>
                                  <div class="modal-footer">
                                      <form action="{{ route('user.delete',['id' => $post->id])}}" method="POST">
                                          @csrf
                                          @method('DELETE')
                                          <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                          <button type="submit" class="btn btn-primary">Ya, Hapus</button>
                                      </form>
                                          
                                  </div>
                              </div>
                              <!-- /.modal-content -->
                              </div>
                              <!-- /.modal-dialog -->
                            </div>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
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


  

@endsection
