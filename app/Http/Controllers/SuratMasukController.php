<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('surat_masuk')
            ->whereNull('deleted_at')
            ->orderByDesc('tanggal_surat');

        if ($request->filled('cari')) {
            $keyword = $request->cari;

            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_surat', 'like', "%$keyword%")
                  ->orWhere('pengirim', 'like', "%$keyword%")
                  ->orWhere('perihal', 'like', "%$keyword%");
            });
        }

        $suratMasuk = $query->paginate(10)->withQueryString();

        return view('surat_masuk.index', compact('suratMasuk'));
    }

    public function create()
{
    $surat = null;

    return view('surat_masuk.form', compact('surat'));
}

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('file_surat')) {
            $data['file_surat'] = $request->file('file_surat')->store('surat_masuk', 'public');
        }

        $data['id_user'] = session('user_id');
        $data['status_arsip'] = 'Aktif';

        DB::table('surat_masuk')->insert($data);

        return redirect()
            ->route('surat-masuk.index')
            ->with('sukses', 'Surat masuk berhasil disimpan.');
    }

    public function show($id)
    {
        $surat = DB::table('surat_masuk')
            ->where('id_surat_masuk', $id)
            ->whereNull('deleted_at')
            ->first();

        if (!$surat) {
            return redirect()
                ->route('surat-masuk.index')
                ->with('error', 'Data tidak ditemukan.');
        }

        return view('surat_masuk.detail', compact('surat'));
    }

    public function edit($id)
{
    $surat = DB::table('surat_masuk')
        ->where('id_surat_masuk', $id)
        ->first();

    if (!$surat) {
        return redirect()
            ->route('surat-masuk.index')
            ->with('error', 'Data tidak ditemukan.');
    }

    return view('surat_masuk.form', compact('surat'));
}

    public function update(Request $request, $id)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('file_surat')) {
            $data['file_surat'] = $request->file('file_surat')->store('surat_masuk', 'public');
        }

        DB::table('surat_masuk')
            ->where('id_surat_masuk', $id)
            ->update($data);

        return redirect()
            ->route('surat-masuk.index')
            ->with('sukses', 'Surat masuk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::table('surat_masuk')
            ->where('id_surat_masuk', $id)
            ->update([
                'deleted_at' => now()
            ]);

        return redirect()
            ->route('surat-masuk.index')
            ->with('sukses', 'Surat masuk berhasil dihapus.');
    }

    public function trash()
{
    $suratMasuk = DB::table('surat_masuk')
        ->whereNotNull('deleted_at')
        ->orderByDesc('deleted_at')
        ->paginate(10);

    return view('surat_masuk.sampah', compact('suratMasuk'));
}

public function restore($id)
{
    DB::table('surat_masuk')
        ->where('id_surat_masuk', $id)
        ->update([
            'deleted_at' => null
        ]);

    return redirect()
        ->route('surat-masuk.trash')
        ->with('sukses', 'Surat berhasil dipulihkan.');
}

public function forceDelete($id)
{
    DB::table('surat_masuk')
        ->where('id_surat_masuk', $id)
        ->delete();

    return redirect()
        ->route('surat-masuk.trash')
        ->with('sukses', 'Surat berhasil dihapus permanen.');
}
    public function arsipkan($id)
    {
        $surat = DB::table('surat_masuk')
            ->where('id_surat_masuk', $id)
            ->first();

        $statusBaru = $surat->status_arsip === 'Terarsip'
            ? 'Aktif'
            : 'Terarsip';

        DB::table('surat_masuk')
            ->where('id_surat_masuk', $id)
            ->update([
                'status_arsip' => $statusBaru
            ]);

        return back()->with(
            'sukses',
            "Status arsip diubah menjadi: $statusBaru"
        );
    }

    private function validasi(Request $request)
    {
        return $request->validate([
            'nomor_surat'      => 'required|string|max:100',
            'tanggal_surat'    => 'required|date',
            'tanggal_terima'   => 'required|date',
            'pengirim'         => 'required|string|max:150',
            'perihal'          => 'required|string|max:255',
            'media_penerimaan' => 'required|in:Pos,Email,WhatsApp,Web',
            'lampiran'         => 'nullable|string|max:100',
            'file_surat'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
    }
}