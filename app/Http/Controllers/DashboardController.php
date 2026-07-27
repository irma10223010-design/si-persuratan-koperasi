<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSuratMasuk = DB::table('surat_masuk')->count();
        $totalSuratKeluar = DB::table('surat_keluar')->count();

        $belumArsipMasuk = DB::table('surat_masuk')->where('status_arsip', '!=', 'Terarsip')->count();
        $belumArsipKeluar = DB::table('surat_keluar')->where('status_arsip', '!=', 'Terarsip')->count();
        $belumDiarsipkan = $belumArsipMasuk + $belumArsipKeluar;

        $totalUser = DB::table('users')->count();

        $suratMasuk = DB::table('surat_masuk')
            ->select('nomor_surat', 'perihal', 'tanggal_surat as tanggal', 'status_arsip', DB::raw("'Masuk' as tipe"));

        $aktivitasTerkini = DB::table('surat_keluar')
            ->select('nomor_surat', 'perihal', 'tanggal_surat as tanggal', 'status_arsip', DB::raw("'Keluar' as tipe"))
            ->unionAll($suratMasuk)
            ->orderByDesc('tanggal')
            ->limit(8)
            ->get();

        // --- Data buat grafik "Statistik Bulanan" ---
        $tahunIni = date('Y');

        $masukPerBulan = DB::table('surat_masuk')
            ->selectRaw('MONTH(tanggal_surat) as bulan, COUNT(*) as jumlah')
            ->whereYear('tanggal_surat', $tahunIni)
            ->groupBy('bulan')
            ->pluck('jumlah', 'bulan');

        $keluarPerBulan = DB::table('surat_keluar')
            ->selectRaw('MONTH(tanggal_surat) as bulan, COUNT(*) as jumlah')
            ->whereYear('tanggal_surat', $tahunIni)
            ->groupBy('bulan')
            ->pluck('jumlah', 'bulan');

        $dataMasukBulanan = [];
        $dataKeluarBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataMasukBulanan[] = (int) ($masukPerBulan[$i] ?? 0);
            $dataKeluarBulanan[] = (int) ($keluarPerBulan[$i] ?? 0);
        }

        // --- Data buat grafik "Media Penerimaan" ---
        $mediaRaw = DB::table('surat_masuk')
            ->selectRaw('media_penerimaan, COUNT(*) as jumlah')
            ->groupBy('media_penerimaan')
            ->pluck('jumlah', 'media_penerimaan');

        $mediaLabel = $mediaRaw->keys();
        $mediaData = $mediaRaw->values();

        return view('dashboard', compact(
            'totalSuratMasuk',
            'totalSuratKeluar',
            'belumDiarsipkan',
            'totalUser',
            'aktivitasTerkini',
            'dataMasukBulanan',
            'dataKeluarBulanan',
            'mediaLabel',
            'mediaData'
        ));
    }
}