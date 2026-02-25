<?php

namespace App\Models;

use App\Constants\StatusConstant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Cache;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';

    
    public $incrementing = false;
    
    protected $primaryKey = 'pasien_id';
    
    public $timestamps = true;
    
    protected $fillable = [
        'pasien_id',
        'dokter_id',
        'users_id',
        'ruangOK',
        'diagnosa',
        'tanggal',
        'status',
        'jam',
        'source'
    ];
    protected $appends = ['nama_dokter'];

    public string $url_api;
    public string $api_token;
    public string $api_url_dokter;

    public function __construct()
    {
        $this->url_api = config('api_sql_server.api_url');
        $this->api_token = config('api_sql_server.api_token');
        $this->api_url_dokter = config('api_sql_server.api_url_dokter');
    }

    public function getNamaPasienRanapAttribute()
    {    
        $source = $this->source;
        if($source == 'api'){
            $cache_key = $this->pasien_id;
            $getDetailPasienRanap = Cache::get($cache_key);
            // dd($getDetailPasienRanap);
            if($getDetailPasienRanap)
            {
                return $getDetailPasienRanap;
            }

            $urlRanap = $this->url_api . 'api/pasien/inap/';
            $getNamaPasienRanap = Http::withHeaders([
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
                'Authorization' => 'Bearer ' . $this->api_token
            ])->get($urlRanap . $this->pasien_id);
            if($getNamaPasienRanap->ok()){
                $data = $getNamaPasienRanap->json();
                $resArray = $data['data'];
                $id = $resArray['ID'];
                $nama = $resArray['Nama'];
                $tglLahir = $resArray['Tanggal_Lahir'];
                $ruangan = $resArray['Ruang'];
                $detailPasienRanap = [
                    'id' => $id,
                    'nama' => $nama,
                    'tglLahir' => $tglLahir,
                    'ruangan' => $ruangan,
                ];
                Cache::put($cache_key, $detailPasienRanap, now()->addDay());
                return [
                    'id' => $id,
                    'nama' => $nama,
                    'tglLahir' => $tglLahir,
                    'ruangan' => $ruangan,
                ];
            }
            return [
                "id" => "",
                "nama" => "",
                "tglLahir" => "",
                "ruangan" => ""
            ];
        }else{
            $idPasien = $this->pasien_id;
            $data = PasienTemporary::where('pasien_id', $idPasien)->firstOrFail();
            // dd($data);
            return [
                "id" => $idPasien, 
                "nama" => $data['nama'],
                "tglLahir" => "",
                "ruangan" => '<button type="button" class="btn-sm btn-primary edit-ID pt-0 pb-0"
                data-doc-id="'.$idPasien.'" style="font-size:15px;"><i class="fas fa-pen"></i></button>'
            ];

        }   
    }
    public function getNamaDokterAttribute()
    {   
        $cache_key = $this->dokter_id;
        $getDetailDokter = Cache::get($cache_key);
        if($getDetailDokter){
            return $getDetailDokter;
        } 
            $urlDokter = $this->api_url_dokter;
            $getNamaDokter = Http::get($urlDokter . '/' . $this->dokter_id);
            // dd($getNamaDokter);
    
            if($getNamaDokter->ok()){
                $resArray1 = $getNamaDokter->json(); 
                $id = $resArray1['id'];
                $dokter = $resArray1['dokter'];
                $detailDokter = [
                    'id' => $id,
                    'dokter' => $dokter,
                ];
                Cache::put($cache_key, $detailDokter, now()->addDays(2));
                return [
                    'id' => $id,
                    'dokter' => $dokter,
                ];
            }
            return [
                'id' => '',
                'dokter' => '',
            ];
    }

    public function getStatusConstAttribute()
    {
        if(in_array($this->status, StatusConstant::REQUEST)){
            return 'bg-light'; // Untuk status 1 dan 2
        }
        elseif(in_array($this->status, StatusConstant::CALL)){
            return 'bg-success'; // Untuk status 3 dan 4
        }
        elseif($this->status == StatusConstant::OTS){
            return 'bg-warning'; // Untuk status 5
        }
        elseif($this->status == StatusConstant::DURANTE){
            return 'bg-primary'; // Untuk status 8
        }
        elseif(in_array($this->status, StatusConstant::SELESAI)){
            return 'bg-danger'; // Untuk status 6 dan 7
        }else{
            return 'bg-dark'; // Default
        }
    }

    public function getStatusPasienAttribute()
    {
        if(in_array($this->status, StatusConstant::REQUEST)){
            return 'Daftar Pasien'; // Untuk status 1 dan 2
        }
        elseif(in_array($this->status, StatusConstant::CALL)){
            return 'Pasien Dipanggil'; // Untuk status 3 dan 4
        }
        elseif($this->status == StatusConstant::OTS){
            return 'Pasien Sudah Di OK'; // Untuk status 5
        }
        elseif($this->status == StatusConstant::DURANTE){
            return 'Durante'; // Untuk status 8
        }
        elseif(in_array($this->status, StatusConstant::SELESAI)){
            return 'Selesai'; // Untuk status 6 dan 7
        }else{
            return ''; // Default untuk status lain
        }
    }

    // public function getAllPasienAttribute(){

    //     $urlRanap = $this->url_api . 'api/v2/pasien/';
    //     $getPasien = Http::withHeaders([
    //         'Content-Type'  => 'application/json',
    //         'Accept'        => 'application/json',
    //         'Authorization' => 'Bearer ' . $this->api_token
    //     ])->get($urlRanap);
    //     if($getPasien->ok()){
    //         $data = $getPasien->json();
    //         $allPasien = $data['data']['data'];
    //         return $allPasien;
    //     }
    //     return null;
    // }

    public function dataAllPasienpApi($apiUrl, $searchParams, $rowParams)
    {
        try{
            $urlRanap = $apiUrl . 'api/v2/pasien/';
            $responseRanap = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $this->api_token,
            ])->get($urlRanap,[
                'search' => $searchParams,
                'row' => $rowParams
            ]);

            if (!$responseRanap->ok()) {
                if ($responseRanap->status() == 404) {
                    return false;
                }
                return false;
            }
            $array = $responseRanap->json();
            $pasien_ranap = $array['data']['data'];

            return $pasien_ranap;
        }catch(\Exception $e){
            // return [
            //     'error' => 'Failed to fetch data from API: ' . $e->getMessage(),
            // ];
            return redirect()->route('tambah_jadwal_ranap');
        }
    }
    
    public function User(){
        return $this->belongsTo(User::class);
    }
    public function Status()
    {
        return $this->hasMany(Status::class);
    }
}

// public function getStatusConstAttribute()
//     {
//         if($this->status == StatusConstant::REQUEST_RAJAL){
//             return 'bg-success-subtle';
//         }
//         elseif($this->status == StatusConstant::REQUEST_RANAP){
//             return 'bg-primary';
//         }
//         elseif($this->status == StatusConstant::ACCEPTED){
//             return 'bg-info';
//         }
//         elseif($this->status == StatusConstant::PENDING){
//             return 'bg-danger';
//         }
//         elseif($this->status == StatusConstant::WAITING){
//             return 'bg-warning';
//         }
//         elseif($this->status == StatusConstant::SEDANG_OP){
//             return 'bg-success';
//         }
//         elseif($this->status == StatusConstant::PEMULIHAN){
//             return 'bg-secondary';
//         }
//     }
// public function getStatusPasienAttribute()
// {
//     if($this->status == StatusConstant::REQUEST_RAJAL){
//         return 'Request Rawat Jalan';
//     }
//     elseif($this->status == StatusConstant::REQUEST_RANAP){
//         return 'Request Rawat Inap';
//     }
//     elseif($this->status == StatusConstant::ACCEPTED){
//         return 'Diterima';
//     }
//     elseif($this->status == StatusConstant::PENDING){
//         return 'Tertunda';
//     }
//     elseif($this->status == StatusConstant::WAITING){
//         return 'Menunggu';
//     }
//     elseif($this->status == StatusConstant::SEDANG_OP){
//         return 'Sedang Operasi';
//     }
//     elseif($this->status == StatusConstant::PEMULIHAN){
//         return 'Selesai';
//     }
// }



