<?php

namespace App\Models;

use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Cache;

class ApiModel extends Model
{
    use HasFactory;
    public string $url_api;
    public string $api_token;
    public string $api_url_dokter;

    public function __construct()
    {
        $this->url_api = config('api_sql_server.api_url');
        $this->api_token = config('api_sql_server.api_token');
        $this->api_url_dokter = config('api_sql_server.api_url_dokter');
    }

    public function dataPasienRanapApi($apiUrl, $asalPasien, $searchParams, $rowParams)
    {
        try{
            $urlRanap = $apiUrl . 'api/pasien/' . $asalPasien;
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

    public function dataDokterApi($apiUrlDokter)
    {
        $nama = Cache::get('semuaDokter');
        if($nama){
            return $nama;
        }
        try{
            $response = Http::get($apiUrlDokter);
            $data_dokter = $response->json();
            $nama = $data_dokter["_embedded"]["dokters"];
            Cache::put('semuaDokter', $nama, now()->addDays(15));

            return $nama;
        }
        catch(\Exception $e){
            return [
                'error' => 'Failed to fetch data from API: ' . $e->getMessage(),
            ];
        }
    }

    // public function dataPavilliun($apiUrl)
    // {
    //     $pavilliun = Cache::get('cachePavilliun');
    //     if($pavilliun)
    //     {
    //         return $pavilliun;
    //     }
    //         try{
    //             $urlPavilliun = $apiUrl . 'api/paviliun';
    //             $responsePavilliun = Http::withHeaders([
    //                 'Content-Type' => 'application/json',
    //                 'Accept' => 'application/json',
    //             ])->get($urlPavilliun);

    //             if (!$responsePavilliun->ok()) {
    //                 if ($responsePavilliun->status() == 404) {
    //                     return false;
    //                 }
    //                 return false;
    //             }
    //             $array = $responsePavilliun->json();
    //             $pavilliun = $array['data'];

    //             Cache::put('cachePavilliun', $pavilliun, now()->addDays(30));
    //             return $pavilliun;
    //         }catch(\Exception $e){
    //             // return [
    //             //     'error' => 'Failed to fetch data from API: ' . $e->getMessage(),
    //             // ];
    //             return redirect()->route('tambah_jadwal_ranap');
    //         }
    // }
}
