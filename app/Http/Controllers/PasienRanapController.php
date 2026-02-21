<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\ApiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class PasienRanapController extends Controller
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


    public function tambah_jadwal_ranap(Request $request){

        // URL API yang ingin Anda gunakan
        $apiUrl = $this->url_api;
        //ASAL PASIEN
        $asalPasien = 'inap/';
        // Inisialisasi model
        $model = new ApiModel();

        if($request->search)
        {
            $searchValue = $request->input('search');
            // Panggil fungsi getDataFromApi dengan parameter pencarian
            $searchParams = $searchValue; // Sesuaikan nama parameter berdasarkan API
            $rowParams = 50;
            $pasien_ranap = $model->dataPasienRanapApi($apiUrl, $asalPasien, $searchParams, $rowParams);
            if($pasien_ranap){
                $pasien_ranap;
            }else{
                return redirect()->route('tambah_jadwal_ranap')->with('eror', 'Data Pasien Tidak Ditemukan');
            }
        }else
        {
            $searchParams = [];
            $rowParams = [];
            $pasien_ranap = $model->dataPasienRanapApi($apiUrl, $asalPasien, $searchParams, $rowParams);
        }
        
        //Ambil List Data Dokter
        $apiUrlDokter = $this->api_url_dokter;
        // dd($apiUrlDokter);
        $nama = $model->dataDokterApi($apiUrlDokter);
        //MENDAPATKAN ID USER YANG LOGIN
        $user = Auth::user();
        $iduser = $user->id;

        $data = [
            'iduser' => $iduser,
            'list'=> $nama,
            'list_ranap'=> $pasien_ranap,
            'page'=> 'pasien-ranap'
        ];

        if (session('pesan')) {
            $data['pesan'] = session('pesan');
        } elseif (session('eror')) {
            $data['eror'] = session('eror');
        }
        
        return view('halaman.tambah_jadwal_pasien_ranap', $data);
    }

    public function simpan_jadwalok_ranap(Request $request){
        
        $savedata = $request->all();
        Jadwal::create($savedata);
        return redirect()->route('tambah_jadwal_ranap')->with('pesan', 'Data Berhasil Tersimpan');
    }
}
