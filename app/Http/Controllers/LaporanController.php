<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->jenis ?? 'Semua';
        $awal = $request->awal;
        $akhir = $request->akhir;

        $suratMasukQuery = DB::table('surat_masuk')
            ->select(
                'nomor_surat',
                'perihal',
                'pengirim as pihak',
                'tanggal_surat as tanggal',
                'status_arsip',
                DB::raw("'Masuk' as tipe")
            );

        $suratKeluarQuery = DB::table('surat_keluar')
            ->select(
                'nomor_surat',
                'perihal',
                'tujuan as pihak',
                'tanggal_surat as tanggal',
                'status_arsip',
                DB::raw("'Keluar' as tipe")
            );

        if ($awal) {
            $suratMasukQuery->whereDate('tanggal_surat', '>=', $awal);
            $suratKeluarQuery->whereDate('tanggal_surat', '>=', $awal);
        }
        if ($akhir) {
            $suratMasukQuery->whereDate('tanggal_surat', '<=', $akhir);
            $suratKeluarQuery->whereDate('tanggal_surat', '<=', $akhir);
        }

        if ($jenis === 'Masuk') {
            $hasil = $suratMasukQuery->orderBy('tanggal_surat')->get();
        } elseif ($jenis === 'Keluar') {
            $hasil = $suratKeluarQuery->orderBy('tanggal_surat')->get();
        } else {
            $hasil = $suratMasukQuery->unionAll($suratKeluarQuery)
                ->orderBy('tanggal')
                ->get();
        }

        $totalMasuk = $hasil->where('tipe', 'Masuk')->count();
        $totalKeluar = $hasil->where('tipe', 'Keluar')->count();

        return view('laporan.index', compact('hasil', 'jenis', 'awal', 'akhir', 'totalMasuk', 'totalKeluar'));
    }
}