<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ManajemenUserController extends Controller
{
    /**
     * Cek di setiap method: cuma Customer Service (Admin) yang boleh masuk.
     */
    private function cekAkses()
    {
        if (session('role') !== 'Customer Service') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    public function index(Request $request)
    {
        $this->cekAkses();

        $query = DB::table('users')->orderBy('nama');

        if ($request->filled('cari')) {
            $keyword = $request->cari;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%$keyword%")
                  ->orWhere('username', 'like', "%$keyword%")
                  ->orWhere('email', 'like', "%$keyword%");
            });
        }

        $users = $query->paginate(10)->withQueryString();
        $totalAktif = DB::table('users')->where('status', 'Aktif')->count();

        return view('manajemen_user.index', compact('users', 'totalAktif'));
    }

    public function create()
    {
        $this->cekAkses();
        return view('manajemen_user.form', ['data' => null]);
    }

    public function store(Request $request)
    {
        $this->cekAkses();

        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:Customer Service,Manager',
            'email'    => 'nullable|email|max:100',
            'status'   => 'required|in:Aktif,Tidak Aktif',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        DB::table('users')->insert($validated);

        return redirect()->route('manajemen-user.index')->with('sukses', 'User baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $this->cekAkses();

        $data = DB::table('users')->where('id_user', $id)->first();

        if (!$data) {
            return redirect()->route('manajemen-user.index')->with('error', 'Data tidak ditemukan.');
        }

        return view('manajemen_user.form', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $this->cekAkses();

        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $id . ',id_user',
            'role'     => 'required|in:Customer Service,Manager',
            'email'    => 'nullable|email|max:100',
            'status'   => 'required|in:Aktif,Tidak Aktif',
        ]);

        // Password cuma diupdate kalau diisi (opsional saat edit)
        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:6']);
            $validated['password'] = Hash::make($request->password);
        }

        DB::table('users')->where('id_user', $id)->update($validated);

        return redirect()->route('manajemen-user.index')->with('sukses', 'Data user berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->cekAkses();

        if ($id == session('user_id')) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        DB::table('users')->where('id_user', $id)->delete();
        return redirect()->route('manajemen-user.index')->with('sukses', 'User berhasil dihapus.');
    }
}