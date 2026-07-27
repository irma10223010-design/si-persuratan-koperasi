<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SampahController extends Controller
{
    public function index()
    {
        $suratMasuk = DB::table('surat_masuk')
            ->whereNotNull('deleted_at')
            ->orderByDesc('deleted_at')
            ->get();

        $suratKeluar = DB::table('surat_keluar')
            ->whereNotNull('deleted_at')
            ->orderByDesc('deleted_at')
            ->get();

        return view('sampah.index', compact('suratMasuk', 'suratKeluar'));
    }

    public function restore($tipe, $id)
    {
        if ($tipe == 'masuk') {
            DB::table('surat_masuk')
                ->where('id_surat_masuk', $id)
                ->update([
                    'deleted_at' => null
                ]);
        }

        if ($tipe == 'keluar') {
            DB::table('surat_keluar')
                ->where('id_surat_keluar', $id)
                ->update([
                    'deleted_at' => null
                ]);
        }

        return redirect()
            ->route('sampah.index')
            ->with('sukses', 'Data berhasil dikembalikan.');
    }

    public function forceDelete($tipe, $id)
    {
        if ($tipe == 'masuk') {
            DB::table('surat_masuk')
                ->where('id_surat_masuk', $id)
                ->delete();
        }

        if ($tipe == 'keluar') {
            DB::table('surat_keluar')
                ->where('id_surat_keluar', $id)
                ->delete();
        }

        return redirect()
            ->route('sampah.index')
            ->with('sukses', 'Data berhasil dihapus permanen.');
    }
}