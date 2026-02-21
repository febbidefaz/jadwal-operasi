<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\ApiModel;
use Illuminate\Http\Request;
use App\Models\PasienTemporary;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PasienTemporaryController extends Controller
{
    public string $url_api;
    public string $api_token;
    public string $api_url_dokter;

    public function __construct()
    {
        $this->url_api = config('api_sql_server.api_url');
        $this->api_token = config('api_sql_server.api_token');
        $this->api_url_dokter = config('api_sql_server.api_url_dokter');
    }

    public function tambah_jadwal_temporary(Request $request)
    {
        // Inisialisasi model
        $model = new ApiModel();

        $pasien_temporary = PasienTemporary::where('status', '0')
        ->orderBy('pasien_id', 'desc')->get();
        
        //Ambil List Data Dokter
        $apiUrlDokter = $this->api_url_dokter;
        $nama = $model->dataDokterApi($apiUrlDokter);
        //MENDAPATKAN ID USER YANG LOGIN
        $user = Auth::user();
        $iduser = $user->id;
        
        $data = [
            'iduser' => $iduser,
            'namaDokter'=> $nama,
            'pasien_temporary'=> $pasien_temporary,
            'page'=> 'pasien-temporary'
        ];

        if (session('pesan')) {
            $data['pesan'] = session('pesan');
        } elseif (session('eror')) {
            $data['eror'] = session('eror');
        }
        
        return view('halaman.tambah_jadwal_pasien_temporary', $data);
    }
    
    public function simpan_jadwalok_temporary($id, Request $request){
        $savedata = $request->all();
        $savedata['source'] = 'db';
        DB::beginTransaction();
            Jadwal::create($savedata);
            PasienTemporary::where('pasien_id', $savedata['pasien_id'])
            ->update([
                'status' => '1'
            ]);
        DB::commit();

        return redirect()->route('tambah_jadwal_temporary')->with('pesan', 'Data Berhasil Tersimpan');
    }

    public function simpan_tambah_pasien(Request $request){
        $savedata = $request->all();

        // dd($savedata);
        PasienTemporary::create($savedata);

        return redirect()->route('tambah_jadwal_temporary')->with('pesan', 'Pasien Berhasil Ditambahkan');
    }
    public function edit_pasien_sementara($id, Request $request){
        $savedata = $request->all();
        unset($savedata['_token']);
        PasienTemporary::where('pasien_id', $id)->update($savedata);
        
        // Redirect kembali dengan pesan sukses
        return redirect()->route('tambah_jadwal_temporary')->with('pesan', 'Pasien Berhasil Diupdate');
    }
}
