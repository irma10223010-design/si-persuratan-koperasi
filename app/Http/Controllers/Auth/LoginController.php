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

        $user = DB::table('users')
            ->where('username', $request->username)
            ->first();

        if (!$user) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.'
                ])
                ->withInput($request->only('username'));
        }

        if (isset($user->password) && str_starts_with($user->password, '$2y$')) {
            $passwordCocok = Hash::check(
                $request->password,
                $user->password
            );
        } else {
            $passwordCocok = $request->password === $user->password;
        }

        if (!$passwordCocok) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.'
                ])
                ->withInput($request->only('username'));
        }

        if (
            isset($user->status) &&
            strtolower($user->status) === 'tidak aktif'
        ) {
            return back()
                ->withErrors([
                    'username' => 'Akun Anda sedang tidak aktif. Hubungi Admin.'
                ])
                ->withInput($request->only('username'));
        }

        $request->session()->regenerate();

        session([
            'user_id'  => $user->id_user,
            'nama'     => $user->nama,
            'username' => $user->username,
            'role'     => $user->role,
        ]);

        try {
            DB::table('users')
                ->where('id_user', $user->id_user)
                ->update([
                    'last_login' => now(),
                ]);
        } catch (\Exception $e) {
            // Abaikan jika kolom last_login belum tersedia.
        }

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}