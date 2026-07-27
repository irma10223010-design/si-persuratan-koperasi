@extends('layouts.app')

@section('title', 'Profil Saya - SI Persuratan Koperasi')

@section('content')
<div>
    <h2 class="font-headline-md text-headline-md text-on-surface">Profil Saya</h2>
    <p class="font-body-md text-on-surface-variant">Kelola informasi akun dan keamanan login Anda.</p>
</div>

@if(session('sukses'))
<div class="p-4 rounded-lg bg-emerald-50 border border-emerald-400 text-emerald-700 font-body-md">
    {{ session('sukses') }}
</div>
@endif
@if ($errors->any())
<div class="p-4 rounded-lg bg-red-50 border border-error text-error">
    <ul class="list-disc list-inside">
        @foreach ($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Header Card: Foto + Info Utama -->
<div class="glass-card rounded-xl p-6 flex items-center gap-5">
    <div class="relative">
        <div class="w-20 h-20 rounded-full overflow-hidden bg-secondary flex items-center justify-center text-white text-2xl font-bold">
            @if($user->foto_profil)
                <img src="{{ route('file.lihat', str_replace('/', '|', $user->foto_profil)) }}" class="w-full h-full object-cover" alt="Foto Profil">
            @else
                {{ strtoupper(substr($user->nama, 0, 2)) }}
            @endif
        </div>
    </div>
    <div>
        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-secondary/10 text-secondary">
            {{ $user->role }}
        </span>
        <h3 class="font-headline-sm text-headline-sm mt-1">{{ $user->nama }}</h3>
        <p class="text-on-surface-variant text-sm">{{ $user->departemen ?? 'Departemen belum diisi' }}</p>
        <div class="flex gap-6 mt-2 text-sm">
            <div>
                <span class="text-on-surface-variant">ID Pegawai</span><br>
                <span class="font-mono font-medium">{{ $user->id_pegawai ?? '-' }}</span>
            </div>
            <div>
                <span class="text-on-surface-variant">Status</span><br>
                <span class="font-medium {{ $user->status === 'Aktif' ? 'text-emerald-600' : 'text-gray-500' }}">{{ $user->status }}</span>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Kolom Kiri: Form Edit + Password -->
    <div class="lg:col-span-2 space-y-6">

        <div class="glass-card rounded-xl p-6">
            <h3 class="font-headline-sm text-headline-sm mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary">manage_accounts</span>
                Informasi Dasar
            </h3>

            <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="font-label-md text-on-surface block mb-1">Foto Profil</label>
                    <input type="file" name="foto" accept="image/*" class="w-full px-4 py-2 rounded-lg border border-outline-variant"/>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="font-label-md text-on-surface block mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
                    </div>
                    <div>
                        <label class="font-label-md text-on-surface block mb-1">Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
                    </div>
                    <div>
                        <label class="font-label-md text-on-surface block mb-1">Email Kantor</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
                    </div>
                    <div>
                        <label class="font-label-md text-on-surface block mb-1">Nomor Telepon</label>
                        <input type="text" name="no_telp" value="{{ old('no_telp', $user->no_telp) }}" placeholder="+62 812-xxxx-xxxx" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
                    </div>
                    <div>
                        <label class="font-label-md text-on-surface block mb-1">Departemen</label>
                        <input type="text" name="departemen" value="{{ old('departemen', $user->departemen) }}" placeholder="Administrasi & Tata Usaha" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
                    </div>
                    <div>
                        <label class="font-label-md text-on-surface block mb-1">ID Pegawai</label>
                        <input type="text" name="id_pegawai" value="{{ old('id_pegawai', $user->id_pegawai) }}" placeholder="KSP-2026-0001" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
                    </div>
                </div>

                <button type="submit" class="w-full px-6 py-2.5 bg-primary-container text-white rounded-lg font-label-md">
                    Simpan Perubahan
                </button>
            </form>
        </div>

        <div class="glass-card rounded-xl p-6">
            <h3 class="font-headline-sm text-headline-sm mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary">lock_reset</span>
                Keamanan Akun
            </h3>

            <form method="POST" action="{{ route('profil.updatePassword') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="font-label-md text-on-surface block mb-1">Password Saat Ini</label>
                    <input type="password" name="password_lama" required class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="font-label-md text-on-surface block mb-1">Password Baru</label>
                        <input type="password" name="password_baru" required minlength="6" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
                    </div>
                    <div>
                        <label class="font-label-md text-on-surface block mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_baru_confirmation" required minlength="6" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
                    </div>
                </div>
                <p class="text-xs text-on-surface-variant">Gunakan minimal 6 karakter, kombinasikan huruf dan angka untuk keamanan lebih baik.</p>

                <button type="submit" class="w-full px-6 py-2.5 bg-primary-container text-white rounded-lg font-label-md">
                    Update Password
                </button>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Statistik -->
    <div class="space-y-6">
        <div class="glass-card rounded-xl p-6">
            <h3 class="font-headline-sm text-headline-sm mb-4">Statistik Aktivitas</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-surface-container-low rounded-lg">
                    <span class="flex items-center gap-2 text-sm text-on-surface-variant">
                        <span class="material-symbols-outlined text-[18px] text-amber-600">pending_actions</span>
                        Surat Diproses
                    </span>
                    <span class="font-bold text-lg text-primary-container">{{ $suratDiproses }}</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-surface-container-low rounded-lg">
                    <span class="flex items-center gap-2 text-sm text-on-surface-variant">
                        <span class="material-symbols-outlined text-[18px] text-emerald-600">task_alt</span>
                        Surat Selesai
                    </span>
                    <span class="font-bold text-lg text-primary-container">{{ $suratSelesai }}</span>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-outline-variant">
                <p class="text-xs text-on-surface-variant">Login Terakhir</p>
                <p class="font-medium text-sm">
                    {{ $user->last_login ? \Carbon\Carbon::parse($user->last_login)->translatedFormat('d M Y, H:i') . ' WIB' : 'Belum pernah login' }}
                </p>
            </div>
        </div>

        <div class="bg-primary-container rounded-xl p-6 text-white">
            <p class="text-sm text-on-primary-container">
                Hubungi tim IT Koperasi jika Anda mengalami kesulitan mengelola profil atau sinkronisasi data.
            </p>
            <a href="mailto:it@koperasi.com" class="mt-3 inline-block px-4 py-2 bg-secondary rounded-lg text-sm font-label-md">
                Hubungi IT Support
            </a>
        </div>
    </div>
</div>
@endsection