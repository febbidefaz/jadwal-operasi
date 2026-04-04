<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalJadopController extends Controller
{
    public function tambahJadwalJadop(Request $request)
    {
        $jadwalOP = DB::connection('sqlsrv')
            ->table('JadwalOP')
            ->join('Therapy', 'Therapy.ID', '=', 'JadwalOP.ID')
            ->join('PasienList', 'PasienList.RegNum', '=', 'Therapy.Register')
            ->leftJoin('Dokter', 'JadwalOP.DokterID', '=', 'Dokter.DokterAlias')  
            ->select(
                'PasienList.Nama',
                'Dokter.ID as IDDokter',
                'JadwalOP.ID',
                'JadwalOP.Nomor',
                'JadwalOP.TindakanID',
                'JadwalOP.KelasID',
                'JadwalOP.RoomID',
                'JadwalOP.DokterID',
                'JadwalOP.Tanggal',
                'JadwalOP.Jam',
                'JadwalOP.Status',
                'JadwalOP.DiagnosaID',
                'JadwalOP.KetDiag'
            );

        $jadwalOPWS = DB::connection('sqlsrv')
         //   ->table('PasienList')
         //   ->join('Therapy', 'PasienList.RegNum', '=', 'Therapy.Register')
         //   ->join('JadwalOPWS', 'Therapy.ID', '=', 'JadwalOPWS.ID')
            ->table('JadwalOPWS')
            ->join('Therapy', 'Therapy.ID', '=', 'JadwalOPWS.ID')
            ->join('PasienList', 'PasienList.RegNum', '=', 'Therapy.Register')
            ->leftJoin('Dokter', 'JadwalOPWS.DokterID', '=', 'Dokter.ID')
            ->select(
                'JadwalOPWS.ID',
                'JadwalOPWS.Nomor',
              //  'JadwalOPWS.Nomor  as NamaDokter',
                'Dokter.Dokter as NamaDokter',
                'Dokter.ID as IDDokter',
                'PasienList.Nama',
                'JadwalOPWS.TindakanID',
                'JadwalOPWS.Tanggal',
                'JadwalOPWS.Jam',
                'JadwalOPWS.DiagnosaID',
                'JadwalOPWS.KetDiag',
                'JadwalOPWS.pembiayaan'
            );
          //  ->where('JadwalOPWS.pembiayaan', '<>', 'BPJS'); 

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $range = [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ];

            $jadwalOP->whereBetween(DB::raw('CAST(JadwalOP.Tanggal as date)'), $range);
            $jadwalOPWS->whereBetween(DB::raw('CAST(JadwalOPWS.Tanggal as date)'), $range);
        } else {
            $today = now()->toDateString();
            $jadwalOP->whereDate('JadwalOP.Tanggal', $today);
            $jadwalOPWS->whereDate('JadwalOPWS.Tanggal', $today);
        }

        return view('halaman.tambah_jadwal_pasien_jadop', [
            'jadwalOP' => $jadwalOP->orderBy('JadwalOP.Tanggal', 'desc')->get(),
            'jadwalOPWS' => $jadwalOPWS->orderBy('JadwalOPWS.Tanggal', 'desc')->get()
        ]);
    }   

    public function inputJadwal(Request $request)
    {
        $request->validate([
            'pasien_id' => 'required',
            'dokter_id' => 'required',
            'tanggal'   => 'required|date',
            'jam'       => 'required',
            'source'    => 'required',
        ]);

        try {
                        
            $sudahAda = DB::table('jadwal')
            ->where('pasien_id', $request->pasien_id)
            ->whereDate('tanggal', $request->tanggal)
            ->exists();
            
        if ($sudahAda) {
            return redirect()
                ->route('tambah_jadwal_jadop')
                ->with('error', 'Data sudah ada di Jadwal OK untuk ID pasien: ' . $request->pasien_id . ' | Nama: ' . $request->nama_pasien);
        }
            DB::table('jadwal')->insert([
                'pasien_id'  => $request->pasien_id,
                'dokter_id'  => $request->dokter_id,
                'users_id'   => $request->users_id ?? auth()->id(),
                'ruangOK'    => $request->ruangOK,
                'diagnosa'   => $request->diagnosa,
                'status'     => $request->status ?? '1',
                'tanggal'    => $request->tanggal,
                'jam'        => $request->jam,
                'source'     => $request->source,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            

            return redirect()
                ->route('tambah_jadwal_jadop')
                ->with('success', 'Jadwal berhasil ditambahkan');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function setSelesai(Request $request)
{
    DB::connection('sqlsrv')
        ->table('JadwalOP')
        ->where('ID', $request->id)
        ->where('Status', 'Daftar') // biar aman
        ->update([
            'Status' => 'Selesai'
        ]);

    return back()->with('success', 'Status berhasil diubah ke Selesai');
}
}