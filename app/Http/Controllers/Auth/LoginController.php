```php
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLoginForm()
    {
        if (session('user_id')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses login pengguna.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Cari pengguna berdasarkan username
        $user = DB::table('users')
            ->where('username', $request->username)
            ->first();

        // Username tidak ditemukan
        if (!$user) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.'
                ])
                ->withInput($request->only('username'));
        }

        // Cek password
        $passwordCocok = false;

        if (
            isset($user->password) &&
            str_starts_with($user->password, '$2y$')
        ) {
            // Password terenkripsi
            $passwordCocok = Hash::check(
                $request->password,
                $user->password
            );
        } else {
            // Password biasa/plain text
            $passwordCocok = $request->password === $user->password;
        }

        // Password salah
        if (!$passwordCocok) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.'
                ])
                ->withInput($request->only('username'));
        }

        // Cek status akun jika kolom status tersedia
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

        /*
        |--------------------------------------------------------------------------
        | Regenerasi Session Setelah Login
        |--------------------------------------------------------------------------
        | Ini membantu mencegah masalah session fixation dan memastikan
        | session baru digunakan setelah pengguna berhasil login.
        */
        $request->session()->regenerate();

        // Simpan data pengguna ke session
        session([
            'user_id'  => $user->id_user,
            'nama'     => $user->nama,
            'username' => $user->username,
            'role'     => $user->role,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Catat waktu login terakhir
        |--------------------------------------------------------------------------
        | Hanya dilakukan jika kolom last_login memang tersedia.
        */
        try {
            DB::table('users')
                ->where('id_user', $user->id_user)
                ->update([
                    'last_login' => now(),
                ]);
        } catch (\Exception $e) {
            // Jika kolom last_login belum tersedia,
            // proses login tetap dilanjutkan.
        }

        return redirect()->route('dashboard');
    }

    /**
     * Proses logout pengguna.
     */
    public function logout(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Hapus seluruh data session
        |--------------------------------------------------------------------------
        */
        $request->session()->invalidate();

        /*
        |--------------------------------------------------------------------------
        | Buat token CSRF baru setelah logout
        |--------------------------------------------------------------------------
        */
        $request->session()->regenerateToken();

        /*
        |--------------------------------------------------------------------------
        | Kembali ke halaman login
        |--------------------------------------------------------------------------
        */
        return redirect()->route('login');
    }
}
```

### Setelah itu

**1. Simpan file tersebut.**

Lokasinya:

```text
app/Http/Controllers/Auth/LoginController.php
```

**2. `routes/web.php` kamu tidak perlu diubah.** Ini sudah benar:

```php
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
```

**3. `app.blade.php` juga tidak perlu diubah.** Form kamu sudah benar:

```blade
<form action="{{ route('logout') }}" method="POST">
    @csrf

    <button type="submit">
        Ya, Logout
    </button>
</form>
```

### ⚠️ Satu catatan penting

Aku sengaja memasukkan `try/catch` pada `last_login`, karena dari project kamu sebelumnya memang pernah ada masalah **kolom `last_login` tidak tersedia**. Dengan kode ini, kalau kolom itu belum ada, proses login **tidak ikut gagal**.

Setelah semuanya disimpan, kalau kamu deploy ke Railway:

```bash
git add .
git commit -m "fix login logout session"
git push
```

Lalu tunggu Railway selesai deploy dan **tes logout Admin maupun Manager**.

Kalau setelah kode ini masih muncul `419`, berarti kita tidak perlu utak-atik logout lagi—berikutnya yang perlu dicek adalah **konfigurasi session/cookie Railway**.
