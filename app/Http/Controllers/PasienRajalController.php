<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Status;
use App\Models\ApiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class PasienRajalController extends Controller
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

    public function tambah_jadwal_rajal_Asli(Request $request){

        if($request->search){
            //mendapatkan pasien rawat inap yang dicari
            $urlRajal = $this->url_api . 'api/pasien/jalan/';
            $keyword = $request->search;
            $responseRajal = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $this->api_token,
            ])->get($urlRajal,[
                'search' => $keyword,
                'row' => 50
            ]);
            $array = $responseRajal->json();
            if ($array['data']) {
                $pasien_rajal = $array['data']['data'];
            } else {
                return redirect()->route('tambah-jadwal-rajal')->with('data tidak ditemukan');
            }
        }
        else{
            //mendapatkan semua pasien rawat inap
            $urlRajal = $this->url_api . 'api/pasien/jalan/';
            $responseRajal = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $this->api_token,
            ])->get($urlRajal);
            $array = $responseRajal->json();
            $pasien_rajal = $array['data']['data'];
        }
        //mendapatkan daftar nama dokter
        $urlDokter = $this->api_url_dokter;
        $response = Http::get($urlDokter);
        $data_dokter = $response->json();
        $nama = $data_dokter["_embedded"]["dokters"];
        

        $user = Auth::user();
        $iduser = $user->id;

        return view('halaman.tambah_jadwal_pasien_rajal',[
            'iduser' => $iduser,
            'list'=> $nama,
            'list_rajal'=> $pasien_rajal,
            'page'=> 'pasien-rajal'
        ]);
    }

    public function tambah_jadwal_rajal(Request $request)
    {
        // URL API yang ingin Anda gunakan
        $apiUrl = $this->url_api;
        //ASAL PASIEN
        $asalPasien = 'jalan/';
        // Inisialisasi model
        $model = new ApiModel();

        if($request->search)
        {
            $searchValue = $request->input('search');
            // Panggil fungsi getDataFromApi dengan parameter pencarian
            $searchParams = $searchValue; // Sesuaikan nama parameter berdasarkan API
            $rowParams = 50;
            $pasien_rajal = $model->dataPasienRanapApi($apiUrl, $asalPasien, $searchParams, $rowParams);
            if($pasien_rajal){
                $pasien_rajal;
            }else{
                return redirect()->route('tambah_jadwal_rajal')->with('eror', 'Data Pasien Tidak Ditemukan');
            }
        }else
        {
            $searchParams = [];
            $rowParams = [];
            $pasien_rajal = $model->dataPasienRanapApi($apiUrl, $asalPasien, $searchParams, $rowParams);
        }
        
        //Ambil List Data Dokter
        $apiUrlDokter = $this->api_url_dokter;
        $nama = $model->dataDokterApi($apiUrlDokter);
        //MENDAPATKAN ID USER YANG LOGIN
        $user = Auth::user();
        $iduser = $user->id;
        
        $data = [
            'iduser' => $iduser,
            'list'=> $nama,
            'list_rajal'=> $pasien_rajal,
            'page'=> 'pasien-rajal'
        ];

        if (session('pesan')) {
            $data['pesan'] = session('pesan');
        } elseif (session('eror')) {
            $data['eror'] = session('eror');
        }
        
        return view('halaman.tambah_jadwal_pasien_rajal', $data);
    }
    
    public function simpan_jadwalok_rajal($id, Request $request){
        $savedata = $request->all();
        Jadwal::create($savedata);

        return redirect()->route('tambah_jadwal_rajal')->with('pesan', 'Data Berhasil Tersimpan');
    }
}
