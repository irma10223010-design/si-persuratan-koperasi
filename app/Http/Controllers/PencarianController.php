<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PencarianController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->q;
        $jenis = $request->jenis ?? 'Semua';
        $tahun = $request->tahun;

        $suratMasukQuery = DB::table('surat_masuk')
            ->select(
                'id_surat_masuk as id',
                'nomor_surat',
                'perihal',
                'tanggal_surat as tanggal',
                'status_arsip',
                DB::raw("'Masuk' as tipe"),
                'pengirim as pihak'
            );

        $suratKeluarQuery = DB::table('surat_keluar')
            ->select(
                'id_surat_keluar as id',
                'nomor_surat',
                'perihal',
                'tanggal_surat as tanggal',
                'status_arsip',
                DB::raw("'Keluar' as tipe"),
                'tujuan as pihak'
            );

        if ($keyword) {
            $suratMasukQuery->where(function ($q) use ($keyword) {
                $q->where('nomor_surat', 'like', "%$keyword%")
                    ->orWhere('perihal', 'like', "%$keyword%")
                    ->orWhere('pengirim', 'like', "%$keyword%");
            });

            $suratKeluarQuery->where(function ($q) use ($keyword) {
                $q->where('nomor_surat', 'like', "%$keyword%")
                    ->orWhere('perihal', 'like', "%$keyword%")
                    ->orWhere('tujuan', 'like', "%$keyword%");
            });
        }

        if ($tahun) {
            $suratMasukQuery->whereYear('tanggal_surat', $tahun);
            $suratKeluarQuery->whereYear('tanggal_surat', $tahun);
        }

        if ($jenis === 'Masuk') {
            $hasil = $suratMasukQuery
                ->orderByDesc('tanggal_surat')
                ->paginate(10)
                ->withQueryString();

        } elseif ($jenis === 'Keluar') {
            $hasil = $suratKeluarQuery
                ->orderByDesc('tanggal_surat')
                ->paginate(10)
                ->withQueryString();

        } else {
            $hasil = $suratMasukQuery
                ->unionAll($suratKeluarQuery)
                ->orderByDesc('tanggal')
                ->paginate(10)
                ->withQueryString();
        }

        $tahunList = DB::table('surat_masuk')
            ->selectRaw('YEAR(tanggal_surat) as tahun')
            ->unionAll(
                DB::table('surat_keluar')
                    ->selectRaw('YEAR(tanggal_surat) as tahun')
            )
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        return view('pencarian.index', compact(
            'hasil',
            'keyword',
            'jenis',
            'tahun',
            'tahunList'
        ));
    }

    /**
     * Detail surat khusus dari menu Pencarian
     */
    public function detail($tipe, $id)
    {
        if ($tipe === 'masuk') {

            $surat = DB::table('surat_masuk')
                ->where('id_surat_masuk', $id)
                ->first();

            if (!$surat) {
                abort(404, 'Surat masuk tidak ditemukan.');
            }

            return view('pencarian.detail', [
                'surat' => $surat,
                'tipe' => 'Masuk'
            ]);
        }

        if ($tipe === 'keluar') {

            $surat = DB::table('surat_keluar')
                ->where('id_surat_keluar', $id)
                ->first();

            if (!$surat) {
                abort(404, 'Surat keluar tidak ditemukan.');
            }

            return view('pencarian.detail', [
                'surat' => $surat,
                'tipe' => 'Keluar'
            ]);
        }

        abort(404);
    }
}