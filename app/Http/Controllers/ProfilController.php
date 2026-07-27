<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $userId = session('user_id');
        $user = DB::table('users')->where('id_user', $userId)->first();

        $suratDiproses = DB::table('surat_masuk')->where('id_user', $userId)->where('status_arsip', 'Aktif')->count()
            + DB::table('surat_keluar')->where('id_user', $userId)->where('status_arsip', 'Aktif')->count();

        $suratSelesai = DB::table('surat_masuk')->where('id_user', $userId)->where('status_arsip', 'Terarsip')->count()
            + DB::table('surat_keluar')->where('id_user', $userId)->where('status_arsip', 'Terarsip')->count();

        return view('profil.index', compact('user', 'suratDiproses', 'suratSelesai'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string|max:100',
            'username'   => 'required|string|max:50',
            'email'      => 'nullable|email|max:100',
            'no_telp'    => 'nullable|string|max:20',
            'departemen' => 'nullable|string|max:100',
            'id_pegawai' => 'nullable|string|max:50',
            'foto'       => 'nullable|image|max:2048',
        ]);

        $data = [
            'nama'       => $request->nama,
            'username'   => $request->username,
            'email'      => $request->email,
            'no_telp'    => $request->no_telp,
            'departemen' => $request->departemen,
            'id_pegawai' => $request->id_pegawai,
        ];

        if ($request->hasFile('foto')) {
            $data['foto_profil'] = $request->file('foto')->store('profil', 'public');
        }

        DB::table('users')->where('id_user', session('user_id'))->update($data);

        session([
            'nama'     => $request->nama,
            'username' => $request->username,
        ]);

        return redirect()->route('profil.index')->with('sukses', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6|confirmed',
        ], [], [
            'password_baru' => 'Password Baru',
        ]);

        $user = DB::table('users')->where('id_user', session('user_id'))->first();

        $cocok = str_starts_with($user->password, '$2y$')
            ? Hash::check($request->password_lama, $user->password)
            : $request->password_lama === $user->password;

        if (!$cocok) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.']);
        }

        DB::table('users')->where('id_user', session('user_id'))->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect()->route('profil.index')->with('sukses', 'Password berhasil diperbarui.');
    }
}