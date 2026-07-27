<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NomorSuratController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('nomor_surat')->orderBy('jenis_surat');

        if ($request->filled('cari')) {
            $keyword = $request->cari;
            $query->where(function ($q) use ($keyword) {
                $q->where('jenis_surat', 'like', "%$keyword%")
                  ->orWhere('prefix', 'like', "%$keyword%");
            });
        }

        $nomorSurat = $query->paginate(10)->withQueryString();

        return view('nomor_surat.index', compact('nomorSurat'));
    }

    public function create()
    {
        return view('nomor_surat.form', ['data' => null]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);
        DB::table('nomor_surat')->insert($validated);

        return redirect()->route('nomor-surat.index')->with('sukses', 'Jenis nomor surat berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = DB::table('nomor_surat')->where('id_nomor', $id)->first();

        if (!$data) {
            return redirect()->route('nomor-surat.index')->with('error', 'Data tidak ditemukan.');
        }

        return view('nomor_surat.form', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validated = $this->validasi($request);
        DB::table('nomor_surat')->where('id_nomor', $id)->update($validated);

        return redirect()->route('nomor-surat.index')->with('sukses', 'Jenis nomor surat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::table('nomor_surat')->where('id_nomor', $id)->delete();
        return redirect()->route('nomor-surat.index')->with('sukses', 'Jenis nomor surat berhasil dihapus.');
    }

    private function validasi(Request $request)
    {
        return $request->validate([
            'jenis_surat'    => 'required|string|max:100',
            'nomor_terakhir' => 'required|integer|min:0',
            'tahun'          => 'required|digits:4',
            'prefix'         => 'required|string|max:50',
        ]);
    }
}