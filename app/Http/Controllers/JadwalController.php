<?php

namespace App\Http\Controllers;

use App\Models\PasienTemporary;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Ruang;
use App\Models\Jadwal;
use GuzzleHttp\Client;
use App\Models\ApiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;

class JadwalController extends Controller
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


    // public function lihat_jadwalok(){

    //     Carbon::setLocale('id');

    //     // Mendapatkan nama hari ini
    //     $hariDays = strtoupper(Carbon::now()->isoFormat('dddd'));
    //     // Mengambil data dari database untuk tanggal hari ini
    //     $hariini = Carbon::now()->translatedFormat('Y-m-d');
    //     // $hariini = '2024-05-28';
    //     $data = Jadwal::where('tanggal', $hariini)->orderBy('status', 'asc')->get();
    //     // Membuat array kosong untuk menyimpan detail pasien untuk setiap dokter
    //     $dokterUnik = [];
    //     $detailPasienPerDokter = [];

    //     // dd($data);

    //     // Iterasi melalui setiap array di $data
    //     foreach ($data as $array) {
    //         // Mengambil ID dokter dari setiap array
    //         $idDokter = $array->dokter_id;
    //         // dd($array);
    //         // Memeriksa apakah data dokter sudah ada dalam array $dokterUnik
    //         if (!isset($dokterUnik[$idDokter])) {
    //             // Jika belum, tambahkan data dokter ke dalam array $dokterUnik
    //             $dokterUnik[$idDokter] = $array->nama_dokter;
    //         }

    //         // Jika belum ada data pasien untuk dokter saat ini, inisialisasi array kosong
    //         if (!isset($detailPasienPerDokter[$idDokter])) {
    //             $detailPasienPerDokter[$idDokter] = [];
    //         }

    //         // Tambahkan detail pasien ke dalam array $detailPasienPerDokter untuk dokter saat ini
    //         $detailPasienPerDokter[$idDokter][] = [
    //             'pasienRanap' => $array->nama_pasien_ranap,
    //             // 'pasienRajal' => $array->nama_pasien_rajal,
    //             'ruangOK' => $array->ruangOK,
    //             'diagnosa' => $array->diagnosa,
    //             'tanggal' => $array->tanggal,
    //             'status' => $array->status_const,
    //             'statusPasien' => $array->status_pasien,
    //             'jam' => $array->jam,
    //         ];
    //     }
    //     // dd($detailPasienPerDokter);
    //     return view('halaman.jadwalok', [
    //         'dokterUnik' => $dokterUnik,
    //         'detailPasienPerDokter' => $detailPasienPerDokter,
    //         'hariIni' => $hariini,
    //         'hariDays' => $hariDays,
    //     ]);
    // }


    public function edit_jadwalok(Request $request){
        //* Inisialisasi model
        $model = new ApiModel();
        //* Mengambil data dari database untuk tanggal hari ini
        $hariini = Carbon::now()->translatedFormat('Y-m-d');

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        // Mulai query builder untuk model Patient
        $patients = Jadwal::query();

        if($request->search){
            $search = $request->query('search');
            $patients = $patients->where('pasien_id', 'LIKE', "%$search%");
        }
        if($startDate && $endDate){
            $patients = $patients->where('tanggal', '>=', $startDate)
            ->where('tanggal', '<=', $endDate);
        }
        //* Mengambil data sesuai pagination
        $patients = $patients->orderBy('tanggal','desc')
        ->orderBy('status','asc')->paginate(15);
        $detailPasien = [];

        foreach ($patients as $array) {
            // Tambahkan detail pasien ke dalam array $detailPasienPerDokter untuk dokter saat ini
            $detailPasien[] = [
                'pasienRanap' => $array->nama_pasien_ranap,
                'ruangOK' => $array->ruangOK,
                'diagnosa' => $array->diagnosa,
                'dokterUnik' => $array->nama_dokter,
                'tanggal' => $array->tanggal,
                'status' => $array->status_const,
                'statusId' => $array->status,
                'statusPasien' => $array->status_pasien,
                'jam' => $array->jam,
                'Doc_Id' => $array->Doc_Id,
            ];
        }

        // dd($detailPasien);
        //* Ambil List Data Dokter
            $apiUrlDokter = $this->api_url_dokter;
            $nama = $model->dataDokterApi($apiUrlDokter);
        //* MENDAPATKAN ID USER YANG LOGIN
            $user = Auth::user();
            $iduser = $user->id;
        // dd($nama);


        return view('halaman.edit_jadwalok', [
            'detail' => $detailPasien,
            'pagination' => $patients,
            'list' => $nama,
            'iduser' => $iduser,
            'hariIni' => $hariini
        ]);   
    }

    public function tableAllPasien(Request $request)
    {
        $apiUrl = $this->url_api;
        $model = new Jadwal();
        
        // Ambil parameter pencarian dari request
        $searchValue = $request->input('searchID');
        $rowParams = 50;

        // Panggil fungsi getDataFromApi dengan parameter pencarian
        if ($searchValue) {
            $allPasien = $model->dataAllPasienpApi($apiUrl, $searchValue, $rowParams);
        } else {
            $allPasien = $model->dataAllPasienpApi($apiUrl, [], $rowParams);
        }

        return response()->json($allPasien);
    }

    public function gantiId(Request $request)
    {
        $idBefore = $request->input('pasienIdBefore');
        $id = $request->input('pasienId');
        try {
            DB::beginTransaction();
                $update = Jadwal::where('pasien_id', $idBefore)
                                ->update([
                                    'pasien_id' => $id,
                                    'source' => 'api',
                                ]);
                // PasienTemporary::where('pasien_id', $idBefore)
                // ->update([
                //     'status' => '1'
                // ]);
            DB::commit();
            return response()->json(['success' => 'ID berhasil diganti']);
        }
        catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => 'Terjadi kesalahan saat mengganti ID: '. $e->getMessage()], 500);
        }
    }

    public function updateJadwal(Request $request, $id){
        $savedata = $request->all();
        unset($savedata['_token']);
        Jadwal::where('Doc_Id', $id)->update($savedata);

        return redirect()->route('edit_jadwalok')->with('pesan', 'Data Berhasil Tersimpan');
    }

    public function lihat_jadwalok() {
        Carbon::setLocale('id');

        // Mendapatkan nama hari ini
        $hariDays = strtoupper(Carbon::now()->isoFormat('dddd'));
        // Mengambil data dari database untuk tanggal hari ini
        $hariini = Carbon::now()->translatedFormat('Y-m-d');
        // $hariini = '2024-05-28';
        $data = Jadwal::where('tanggal', $hariini)
        ->orderBy('status', 'asc')->get();

        $jumlahPasien = $data->count();
        // Membuat array kosong untuk menyimpan detail pasien untuk setiap dokter
        $dokterUnik = [];
        $detailPasienPerDokter = [];

        // dd($data);

        // Iterasi melalui setiap array di $data
        foreach ($data as $array) {
            // Mengambil ID dokter dari setiap array
            $idDokter = $array->dokter_id;
            // dd($array);
            // Memeriksa apakah data dokter sudah ada dalam array $dokterUnik
            if (!isset($dokterUnik[$idDokter])) {
                // Jika belum, tambahkan data dokter ke dalam array $dokterUnik
                $dokterUnik[$idDokter] = $array->nama_dokter;
            }

            // Jika belum ada data pasien untuk dokter saat ini, inisialisasi array kosong
            if (!isset($detailPasienPerDokter[$idDokter])) {
                $detailPasienPerDokter[$idDokter] = [];
            }

            // Tambahkan detail pasien ke dalam array $detailPasienPerDokter untuk dokter saat ini
            $detailPasienPerDokter[$idDokter][] = [
                'pasienRanap' => $array->nama_pasien_ranap,
                // 'pasienRajal' => $array->nama_pasien_rajal,
                'ruangOK' => $array->ruangOK,
                'diagnosa' => $array->diagnosa,
                'tanggal' => $array->tanggal,
                'status' => $array->status_const,
                'statusId' => $array->status,
                'statusPasien' => $array->status_pasien,
                'jam' => $array->jam,
                'Doc_Id' => $array -> Doc_Id
            ];
        }

        $user = Auth::user();
        // dd($detailPasienPerDokter);
        // Jika request datang dari AJAX, kembalikan hanya bagian yang ingin diperbarui
        if (request()->ajax()) {
            $html = view('halaman.partials.jadwalok', [
                'dokterUnik' => $dokterUnik,
                'detailPasienPerDokter' => $detailPasienPerDokter,
                'hariDays' => $hariDays,
                'hariIni' => $hariini,
            ])->render();
        
            return response()->json([
                'html' => $html, // HTML yang dirender
                'user' => $user, // Data user yang sedang login
                'jumlahPasien' => $jumlahPasien,
            ]);
        }

        // Jika bukan AJAX, kembalikan halaman penuh
        return view('halaman.jadwalok', [
            'dokterUnik' => $dokterUnik,
            'detailPasienPerDokter' => $detailPasienPerDokter,
            'hariDays' => $hariDays,
            'hariIni' => $hariini,
            'user' => $user,
            'jumlahPasien' => $jumlahPasien,
        ]);
    }

    public function updateStatus(Request $request, $id){
        $savedata = $request->all();
        $user = Auth::user();
        $idUser = $user->id;
        $savedata['users_id'] = $idUser;
        unset($savedata['_token']);
        Jadwal::where('Doc_Id', $id)->update($savedata);

        return redirect()->route('lihat-jadwalok')->with('pesan', 'Data Berhasil Tersimpan');
    }

    // Method untuk menghapus jadwal
    public function hapusJadwal($id)
    {
        // Cari jadwal berdasarkan ID
        // Cari jadwal berdasarkan Doc_id
        $jadwal = Jadwal::where('Doc_id', $id)->firstOrFail();

        // Hapus jadwal
        $jadwal->delete();
        // Redirect kembali ke halaman sebelumnya atau halaman lain dengan pesan sukses
        return redirect()->route('edit_jadwalok');
    }
}
