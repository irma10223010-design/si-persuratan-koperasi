@extends('layouts.app')

@section('title', 'Profil Saya - SI Persuratan Koperasi')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- KOLOM KIRI --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- INFORMASI DASAR --}}
        <div class="glass-card rounded-xl p-6">

            <h3 class="font-headline-sm text-headline-sm mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary">
                    manage_accounts
                </span>
                Informasi Dasar
            </h3>

            <form
                method="POST"
                action="{{ route('profil.update') }}"
                class="space-y-5"
            >
                @csrf
                @method('PUT')

                <div>
                    <label class="font-label-md text-on-surface block mb-1">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama', $user->nama) }}"
                        required
                        class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-white"
                    >
                </div>

                <div>
                    <label class="font-label-md text-on-surface block mb-1">
                        Username
                    </label>

                    <input
                        type="text"
                        name="username"
                        value="{{ old('username', $user->username) }}"
                        required
                        class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-white"
                    >
                </div>

                <div>
                    <label class="font-label-md text-on-surface block mb-1">
                        Role
                    </label>

                    <input
                        type="text"
                        value="{{ $user->role }}"
                        readonly
                        class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface-container-low text-on-surface-variant"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full px-6 py-2.5 bg-primary-container text-white rounded-lg font-label-md hover:bg-black transition-all"
                >
                    Simpan Perubahan
                </button>

            </form>

        </div>


        {{-- KEAMANAN AKUN --}}
        <div class="glass-card rounded-xl p-6">

            <h3 class="font-headline-sm text-headline-sm mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary">
                    lock_reset
                </span>
                Keamanan Akun
            </h3>

            <form
                method="POST"
                action="{{ route('profil.updatePassword') }}"
                class="space-y-5"
            >
                @csrf
                @method('PUT')

                <div>
                    <label class="font-label-md text-on-surface block mb-1">
                        Password Saat Ini
                    </label>

                    <input
                        type="password"
                        name="password_lama"
                        required
                        class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-white"
                    >
                </div>

                <div>
                    <label class="font-label-md text-on-surface block mb-1">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        name="password_baru"
                        required
                        minlength="6"
                        class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-white"
                    >
                </div>

                <div>
                    <label class="font-label-md text-on-surface block mb-1">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        name="password_baru_confirmation"
                        required
                        minlength="6"
                        class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-white"
                    >
                </div>

                <p class="text-xs text-on-surface-variant">
                    Gunakan minimal 6 karakter untuk password baru.
                </p>

                <button
                    type="submit"
                    class="w-full px-6 py-2.5 bg-primary-container text-white rounded-lg font-label-md hover:bg-black transition-all"
                >
                    Update Password
                </button>

            </form>

        </div>

    </div>


    {{-- KOLOM KANAN --}}
    <div class="space-y-6">

        {{-- INFORMASI AKUN --}}
        <div class="glass-card rounded-xl p-6">

            <h3 class="font-headline-sm text-headline-sm mb-6">
                Informasi Akun
            </h3>

            <div class="flex flex-col items-center text-center">

                <div class="w-20 h-20 rounded-full bg-secondary flex items-center justify-center text-white text-2xl font-bold mb-4">
                    {{ strtoupper(substr($user->nama ?? 'U', 0, 2)) }}
                </div>

                <h4 class="font-headline-sm text-on-surface">
                    {{ $user->nama }}
                </h4>

                <p class="text-sm text-on-surface-variant mt-1">
                    {{ $user->username }}
                </p>

                <span class="mt-3 px-3 py-1 rounded-full bg-secondary/10 text-secondary text-xs font-bold">
                    {{ $user->role }}
                </span>

            </div>

        </div>


        {{-- STATISTIK --}}
        <div class="glass-card rounded-xl p-6">

            <h3 class="font-headline-sm text-headline-sm mb-4">
                Statistik Aktivitas
            </h3>

            <div class="space-y-3">

                <div class="flex items-center justify-between p-3 bg-surface-container-low rounded-lg">

                    <span class="flex items-center gap-2 text-sm text-on-surface-variant">

                        <span class="material-symbols-outlined text-[18px] text-amber-600">
                            pending_actions
                        </span>

                        Surat Diproses

                    </span>

                    <span class="font-bold text-lg text-primary-container">
                        {{ $suratDiproses ?? 0 }}
                    </span>

                </div>


                <div class="flex items-center justify-between p-3 bg-surface-container-low rounded-lg">

                    <span class="flex items-center gap-2 text-sm text-on-surface-variant">

                        <span class="material-symbols-outlined text-[18px] text-emerald-600">
                            task_alt
                        </span>

                        Surat Selesai

                    </span>

                    <span class="font-bold text-lg text-primary-container">
                        {{ $suratSelesai ?? 0 }}
                    </span>

                </div>

            </div>

        </div>


        {{-- INFORMASI SISTEM --}}
        <div class="bg-primary-container rounded-xl p-6 text-white">

            <div class="flex items-start gap-3">

                <span class="material-symbols-outlined">
                    info
                </span>

                <div>

                    <p class="font-semibold mb-1">
                        Informasi
                    </p>

                    <p class="text-sm text-on-primary-container">
                        Data profil yang dapat diubah adalah nama lengkap dan username.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection