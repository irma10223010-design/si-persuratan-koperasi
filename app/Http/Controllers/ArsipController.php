<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->cari;
        $tahun = $request->tahun;

        $arsipMasuk = DB::table('surat_masuk')
            ->select(
                'id_surat_masuk as id',
                'nomor_surat',
                'perihal',
                'pengirim as pihak',
                'tanggal_terima as tanggal_arsip',
                'file_surat',
                DB::raw("'Keluar' as tipe")
            )
            ->where('status_arsip', 'Terarsip');

        $arsipKeluar = DB::table('surat_keluar')
            ->select(
                'id_surat_keluar as id',
                'nomor_surat',
                'perihal',
                'tujuan as pihak',
                'tanggal_surat as tanggal_arsip',
                'file_surat',
                DB::raw("'Masuk' as tipe")
            )
            ->where('status_arsip', 'Terarsip');

        if ($keyword) {
            $arsipMasuk->where(function ($q) use ($keyword) {
                $q->where('nomor_surat', 'like', "%$keyword%")
                  ->orWhere('perihal', 'like', "%$keyword%")
                  ->orWhere('pengirim', 'like', "%$keyword%");
            });
            $arsipKeluar->where(function ($q) use ($keyword) {
                $q->where('nomor_surat', 'like', "%$keyword%")
                  ->orWhere('perihal', 'like', "%$keyword%")
                  ->orWhere('tujuan', 'like', "%$keyword%");
            });
        }

        if ($tahun) {
            $arsipMasuk->whereYear('tanggal_terima', $tahun);
            $arsipKeluar->whereYear('tanggal_surat', $tahun);
        }

        $arsip = $arsipMasuk->unionAll($arsipKeluar)
            ->orderByDesc('tanggal_arsip')
            ->paginate(10)
            ->withQueryString();

        $totalArsip = DB::table('surat_masuk')->where('status_arsip', 'Diarsipkan')->count()
            + DB::table('surat_keluar')->where('status_arsip', 'Terarsip')->count();

        return view('arsip.index', compact('arsip', 'keyword', 'tahun', 'totalArsip'));
    }
}