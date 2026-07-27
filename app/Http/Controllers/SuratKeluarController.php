<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('surat_keluar')
    ->whereNull('deleted_at')
    ->orderByDesc('tanggal_surat');

        if ($request->filled('cari')) {
            $keyword = $request->cari;
            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_surat', 'like', "%$keyword%")
                  ->orWhere('tujuan', 'like', "%$keyword%")
                  ->orWhere('perihal', 'like', "%$keyword%");
            });
        }

        $suratKeluar = $query->paginate(10)->withQueryString();

        return view('surat_keluar.index', compact('suratKeluar'));
    }

    public function create()
    {
        $jenisNomor = DB::table('nomor_surat')->get();
        return view('surat_keluar.form', [
            'surat' => null,
            'jenisTerpilih' => null,
            'jenisNomor' => $jenisNomor
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_nomor'      => 'required|integer|exists:nomor_surat,id_nomor',
            'tanggal_surat' => 'required|date',
            'tujuan'        => 'required|string|max:150',
            'perihal'       => 'required|string|max:255',
            'file_surat'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $nomorSuratBaru = null;

        DB::transaction(function () use ($request, &$nomorSuratBaru) {

            $jenis = DB::table('nomor_surat')
                ->where('id_nomor', $request->id_nomor)
                ->lockForUpdate()
                ->first();

            $urutBaru = $jenis->nomor_terakhir + 1;

            $nomorSuratBaru = str_pad($urutBaru, 3, '0', STR_PAD_LEFT)
                . '/' . $jenis->prefix
                . '/' . $jenis->tahun;

            $data = [
                'id_user'       => session('user_id'),
                'id_nomor'      => $request->id_nomor,
                'nomor_surat'   => $nomorSuratBaru,
                'tanggal_surat' => $request->tanggal_surat,
                'tujuan'        => $request->tujuan,
                'perihal'       => $request->perihal,
                'status_arsip'  => 'Aktif',
            ];

            if ($request->hasFile('file_surat')) {
                $data['file_surat'] = $request->file('file_surat')->store('surat_keluar', 'public');
            }

            DB::table('surat_keluar')->insert($data);

            DB::table('nomor_surat')
                ->where('id_nomor', $request->id_nomor)
                ->update([
                    'nomor_terakhir' => $urutBaru
                ]);
        });

        return redirect()->route('surat-keluar.index')
            ->with('sukses', "Surat keluar berhasil disimpan dengan nomor: $nomorSuratBaru");
    }

    public function show($id)
{
    $surat = DB::table('surat_keluar')
        ->where('id_surat_keluar', $id)
        ->whereNull('deleted_at')
        ->first();

    if (!$surat) {
        return redirect()
            ->route('surat-keluar.index')
            ->with('error', 'Data tidak ditemukan.');
    }

    $jenis = DB::table('nomor_surat')
        ->where('id_nomor', $surat->id_nomor)
        ->first();

    return view('surat_keluar.detail', compact('surat', 'jenis'));
}

public function edit($id)
{
    $surat = DB::table('surat_keluar')
        ->where('id_surat_keluar', $id)
        ->first();

    if (!$surat) {
        return redirect()
            ->route('surat-keluar.index')
            ->with('error', 'Data tidak ditemukan.');
    }

    $jenisTerpilih = DB::table('nomor_surat')
        ->where('id_nomor', $surat->id_nomor)
        ->first();

    return view('surat_keluar.form', [
        'surat' => $surat,
        'jenisTerpilih' => $jenisTerpilih,
        'jenisNomor' => []
    ]);
}

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_surat' => 'required|date',
            'tujuan'        => 'required|string|max:150',
            'perihal'       => 'required|string|max:255',
            'file_surat'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'tanggal_surat' => $request->tanggal_surat,
            'tujuan'        => $request->tujuan,
            'perihal'       => $request->perihal,
        ];

        if ($request->hasFile('file_surat')) {
            $data['file_surat'] = $request->file('file_surat')->store('surat_keluar', 'public');
        }

        DB::table('surat_keluar')
            ->where('id_surat_keluar', $id)
            ->update($data);

        return redirect()->route('surat-keluar.index')
            ->with('sukses', 'Surat keluar berhasil diperbarui.');
    }

    public function destroy($id)
{
    DB::table('surat_keluar')
        ->where('id_surat_keluar', $id)
        ->update([
            'deleted_at' => now()
        ]);

    return redirect()->route('surat-keluar.index')
        ->with('sukses', 'Surat keluar berhasil dihapus.');
}

    public function arsipkan($id)
    {
        $surat = DB::table('surat_keluar')
            ->where('id_surat_keluar', $id)
            ->first();

        $statusBaru = $surat->status_arsip === 'Terarsip'
            ? 'Aktif'
            : 'Terarsip';

        DB::table('surat_keluar')
            ->where('id_surat_keluar', $id)
            ->update([
                'status_arsip' => $statusBaru
            ]);

        return back()->with('sukses', "Status arsip diubah menjadi: $statusBaru");
    }
}