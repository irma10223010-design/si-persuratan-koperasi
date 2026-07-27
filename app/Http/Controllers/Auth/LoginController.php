<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (session('user_id')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = DB::table('users')->where('username', $request->username)->first();

        if (!$user) {
            return back()
                ->withErrors('Username atau password salah.')
                ->withInput($request->only('username'));
        }

        $passwordCocok = false;

        if (str_starts_with($user->password, '$2y$')) {
            $passwordCocok = Hash::check($request->password, $user->password);
        } else {
            $passwordCocok = $request->password === $user->password;
        }

        if (!$passwordCocok) {
            return back()
                ->withErrors('Username atau password salah.')
                ->withInput($request->only('username'));
        }

        if (isset($user->status) && strtolower($user->status) === 'tidak aktif') {
            return back()
                ->withErrors('Akun Anda sedang tidak aktif. Hubungi Admin.')
                ->withInput($request->only('username'));
        }

        session([
            'user_id'   => $user->id_user,
            'nama'      => $user->nama,
            'username'  => $user->username,
            'role'      => $user->role,
        ]);

        // Catat waktu login terakhir
        DB::table('users')->where('id_user', $user->id_user)->update([
            'last_login' => now(),
        ]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect()->route('login');
    }
}