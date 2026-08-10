<!DOCTYPE html>
<html class="light" lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>

<title>@yield('title', 'SI Persuratan Koperasi')</title>

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;600;700;800&family=Inter:wght@400;500;600&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

<script id="tailwind-config">
tailwind.config = {
    darkMode: "class",

    theme: {
        extend: {

            colors: {
                "on-background": "#0b1c30",
                "primary-container": "#001b3d",
                "on-primary-container": "#6f84ac",

                "surface": "#f8f9ff",
                "surface-container-lowest": "#ffffff",
                "surface-container": "#e5eeff",
                "surface-container-low": "#eff4ff",

                "outline": "#74777f",
                "outline-variant": "#c4c6cf",

                "on-surface": "#0b1c30",
                "on-surface-variant": "#44474e",

                "on-tertiary-container": "#7b8592",

                "secondary": "#0059bb",

                "background": "#f8f9ff",

                "error": "#ba1a1a",
                "error-container": "#ffdad6",
            },

            spacing: {
                "gutter": "1.5rem"
            },

            fontFamily: {
                "display-lg": ["Hanken Grotesk"],
                "headline-md": ["Hanken Grotesk"],
                "headline-sm": ["Hanken Grotesk"],
                "body-lg": ["Inter"],
                "body-md": ["Inter"],
                "label-md": ["Inter"],
            },

            fontSize: {

                "display-lg": [
                    "36px",
                    {
                        lineHeight: "44px",
                        letterSpacing: "-0.02em",
                        fontWeight: "700"
                    }
                ],

                "headline-md": [
                    "24px",
                    {
                        lineHeight: "32px",
                        fontWeight: "600"
                    }
                ],

                "headline-sm": [
                    "20px",
                    {
                        lineHeight: "28px",
                        fontWeight: "600"
                    }
                ],

                "body-lg": [
                    "16px",
                    {
                        lineHeight: "24px",
                        fontWeight: "400"
                    }
                ],

                "body-md": [
                    "14px",
                    {
                        lineHeight: "20px",
                        fontWeight: "400"
                    }
                ],

                "label-md": [
                    "12px",
                    {
                        lineHeight: "16px",
                        fontWeight: "600"
                    }
                ],
            },
        },
    },
}
</script>

<style>

.material-symbols-outlined {
    font-variation-settings:
        'FILL' 0,
        'wght' 400,
        'GRAD' 0,
        'opsz' 24;
}

.glass-card {
    background: rgba(255,255,255,.8);
    border: 1px solid rgba(226,232,240,.8);
}

/* Label wajib */
.required {
    color: #dc2626;
    margin-left: 2px;
    font-weight: 700;
}

/* Input normal */
input,
select,
textarea {
    transition: .2s ease;
}

/* Saat diklik */
input:focus,
select:focus,
textarea:focus {
    border-color: #2563eb !important;
    box-shadow: 0 0 0 3px rgba(37,99,235,.15);
}

/* Jika field wajib masih kosong */
input:required:invalid,
select:required:invalid,
textarea:required:invalid {
    border-color: #dc2626;
}

/* Jika sudah valid */
input:required:valid,
select:required:valid,
textarea:required:valid {
    border-color: #16a34a;
}

</style>
</head>


<body class="bg-background font-body-md text-on-surface overflow-x-hidden">


@php
    $role = session('role');
    $isAdminCS = $role === 'Customer Service';
@endphp


<!-- SIDEBAR -->
<aside class="flex flex-col h-screen fixed left-0 top-0 z-40 bg-surface-container-lowest w-[280px] border-r border-outline-variant">

    <!-- LOGO -->
    <div class="p-6 flex flex-col gap-1 border-b border-outline-variant mb-4">

        <h1 class="font-headline-md text-headline-md font-bold text-on-surface">
            SI Persuratan
        </h1>

        <p class="font-label-md text-label-md text-on-tertiary-container">
            Koperasi Simpan Pinjam
        </p>

    </div>


    <!-- MENU -->
    <nav class="flex-1 overflow-y-auto px-2 space-y-1">


        <!-- DASHBOARD -->
        <a
            href="{{ route('dashboard') }}"
            class="flex items-center gap-3 px-4 py-3 transition-colors
            {{ request()->routeIs('dashboard')
                ? 'bg-secondary/10 border-l-4 border-secondary text-secondary font-bold'
                : 'text-on-surface-variant hover:bg-surface-container-low border-l-4 border-transparent' }}"
        >

            <span class="material-symbols-outlined">
                dashboard
            </span>

            <span class="font-label-md text-label-md">
                Dashboard
            </span>

        </a>


        <!-- SURAT MASUK -->
        <a
            href="{{ route('surat-masuk.index') }}"
            class="flex items-center gap-3 px-4 py-3 transition-colors
            {{ request()->routeIs('surat-masuk.*')
                ? 'bg-secondary/10 border-l-4 border-secondary text-secondary font-bold'
                : 'text-on-surface-variant hover:bg-surface-container-low border-l-4 border-transparent' }}"
        >

            <span class="material-symbols-outlined">
                inbox
            </span>

            <span class="font-label-md text-label-md">
                Surat Masuk
            </span>

        </a>


        <!-- SURAT KELUAR -->
        <a
            href="{{ route('surat-keluar.index') }}"
            class="flex items-center gap-3 px-4 py-3 transition-colors
            {{ request()->routeIs('surat-keluar.*')
                ? 'bg-secondary/10 border-l-4 border-secondary text-secondary font-bold'
                : 'text-on-surface-variant hover:bg-surface-container-low border-l-4 border-transparent' }}"
        >

            <span class="material-symbols-outlined">
                send
            </span>

            <span class="font-label-md text-label-md">
                Surat Keluar
            </span>

        </a>


        <!-- PENCARIAN -->
        <a
            href="{{ route('pencarian.index') }}"
            class="flex items-center gap-3 px-4 py-3 transition-colors
            {{ request()->routeIs('pencarian.*')
                ? 'bg-secondary/10 border-l-4 border-secondary text-secondary font-bold'
                : 'text-on-surface-variant hover:bg-surface-container-low border-l-4 border-transparent' }}"
        >

            <span class="material-symbols-outlined">
                search
            </span>

            <span class="font-label-md text-label-md">
                Pencarian Surat
            </span>

        </a>


        <!-- NOMOR SURAT -->
        <a
            href="{{ route('nomor-surat.index') }}"
            class="flex items-center gap-3 px-4 py-3 transition-colors
            {{ request()->routeIs('nomor-surat.*')
                ? 'bg-secondary/10 border-l-4 border-secondary text-secondary font-bold'
                : 'text-on-surface-variant hover:bg-surface-container-low border-l-4 border-transparent' }}"
        >

            <span class="material-symbols-outlined">
                format_list_numbered
            </span>

            <span class="font-label-md text-label-md">
                Nomor Surat
            </span>

        </a>


        <!-- ARSIP -->
        <a
            href="{{ route('arsip.index') }}"
            class="flex items-center gap-3 px-4 py-3 transition-colors
            {{ request()->routeIs('arsip.*')
                ? 'bg-secondary/10 border-l-4 border-secondary text-secondary font-bold'
                : 'text-on-surface-variant hover:bg-surface-container-low border-l-4 border-transparent' }}"
        >

            <span class="material-symbols-outlined">
                archive
            </span>

            <span class="font-label-md text-label-md">
                Arsip Surat
            </span>

        </a>


        <!-- SAMPAH -->
        <a
            href="{{ route('sampah.index') }}"
            class="flex items-center gap-3 px-4 py-3 transition-colors
            {{ request()->routeIs('sampah.*')
                ? 'bg-secondary/10 border-l-4 border-secondary text-secondary font-bold'
                : 'text-on-surface-variant hover:bg-surface-container-low border-l-4 border-transparent' }}"
        >

            <span class="material-symbols-outlined">
                delete
            </span>

            <span class="font-label-md text-label-md">
                Sampah
            </span>

        </a>


        <!-- LAPORAN -->
        <a
            href="{{ route('laporan.index') }}"
            class="flex items-center gap-3 px-4 py-3 transition-colors
            {{ request()->routeIs('laporan.*')
                ? 'bg-secondary/10 border-l-4 border-secondary text-secondary font-bold'
                : 'text-on-surface-variant hover:bg-surface-container-low border-l-4 border-transparent' }}"
        >

            <span class="material-symbols-outlined">
                bar_chart
            </span>

            <span class="font-label-md text-label-md">
                Laporan
            </span>

        </a>


        <!-- AKUN -->
        <div class="pt-8 pb-4">

            <p class="px-4 text-[10px] font-bold uppercase tracking-widest text-outline">
                Akun Anda
            </p>

        </div>


        <!-- PROFIL -->
        <a
            href="{{ route('profil.index') }}"
            class="flex items-center gap-3 px-4 py-3 transition-colors
            {{ request()->routeIs('profil.*')
                ? 'bg-secondary/10 border-l-4 border-secondary text-secondary font-bold'
                : 'text-on-surface-variant hover:bg-surface-container-low border-l-4 border-transparent' }}"
        >

            <span class="material-symbols-outlined">
                account_circle
            </span>

            <span class="font-label-md text-label-md">
                Profil Saya
            </span>

        </a>


        <!-- MANAJEMEN USER -->
        @if($isAdminCS)

        <a
            href="{{ route('manajemen-user.index') }}"
            class="flex items-center gap-3 px-4 py-3 transition-colors
            {{ request()->routeIs('manajemen-user.*')
                ? 'bg-secondary/10 border-l-4 border-secondary text-secondary font-bold'
                : 'text-on-surface-variant hover:bg-surface-container-low border-l-4 border-transparent' }}"
        >

            <span class="material-symbols-outlined">
                group
            </span>

            <span class="font-label-md text-label-md">
                Manajemen User
            </span>

        </a>

        @endif

    </nav>


    <!-- LOGOUT -->
    <form
        id="logout-form"
        action="{{ route('logout') }}"
        method="POST"
        class="px-2 pb-4 pt-2 border-t border-outline-variant"
    >

        @csrf

        <button
            type="button"
            onclick="konfirmasiLogout()"
            class="w-full flex items-center gap-3 px-4 py-3 text-error hover:bg-error-container transition-colors text-left rounded-lg"
        >

            <span class="material-symbols-outlined">
                logout
            </span>

            <span class="font-label-md text-label-md">
                Logout
            </span>

        </button>

    </form>


    <!-- USER INFO -->
    <div class="p-6 border-t border-outline-variant">

        <div class="flex items-center gap-3">

            <div class="w-10 h-10 rounded-full bg-secondary flex items-center justify-center text-white font-bold">

                {{ strtoupper(substr(session('nama', 'U'), 0, 2)) }}

            </div>

            <div>

                <p class="font-label-md text-label-md text-on-surface">
                    {{ session('nama') }}
                </p>

                <p class="text-[10px] text-on-surface-variant">
                    {{ session('role') }}
                </p>

            </div>

        </div>

    </div>

</aside>


<!-- MAIN -->
<main class="ml-[280px] w-[calc(100%-280px)] min-h-screen flex flex-col">


    <!-- HEADER -->
    <header class="flex justify-between items-center h-16 px-gutter bg-surface border-b border-outline-variant sticky top-0 z-30">

        <div class="flex items-center gap-4">

            <div class="bg-surface-container-low flex items-center px-4 py-2 rounded-full border border-outline-variant w-80">

                <span class="material-symbols-outlined text-outline">
                    search
                </span>

                <input
                    class="bg-transparent border-none focus:ring-0 text-body-md w-full ml-2 placeholder:text-outline-variant"
                    placeholder="Cari surat atau nomor..."
                    type="text"
                />

            </div>

        </div>


        <div class="flex items-center gap-4">

            <button class="hover:bg-surface-container-low rounded-full p-2 relative">

                <span class="material-symbols-outlined text-on-surface-variant">
                    notifications
                </span>

            </button>


            <div class="h-8 w-[1px] bg-outline-variant mx-2"></div>


            <div class="flex items-center gap-3">

                <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-white text-xs font-bold">

                    {{ strtoupper(substr(session('nama', 'U'), 0, 1)) }}

                </div>

                <span class="font-label-md text-on-surface">
                    {{ session('role') }}
                </span>

            </div>

        </div>

    </header>


    <!-- CONTENT -->
    <div class="p-8 space-y-8 flex-1">


        <!-- SUCCESS ALERT -->
        @if(session('sukses'))

        <div
            id="success-alert"
            class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 text-green-700 px-5 py-4 shadow-sm mb-5"
        >

            <span class="material-symbols-outlined">
                check_circle
            </span>


            <div class="flex-1">

                <p class="font-semibold">
                    Berhasil
                </p>

                <p>
                    {{ session('sukses') }}
                </p>

            </div>


            <button
                type="button"
                onclick="document.getElementById('success-alert').remove()"
            >

                <span class="material-symbols-outlined">
                    close
                </span>

            </button>

        </div>


        <script>

            setTimeout(function () {

                const alert = document.getElementById('success-alert');

                if (alert) {

                    alert.style.transition = "0.4s";
                    alert.style.opacity = "0";
                    alert.style.transform = "translateY(-10px)";

                    setTimeout(() => alert.remove(), 400);

                }

            }, 3000);

        </script>

        @endif


        @yield('content')


    </div>

</main>


<!-- SWEETALERT2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>


<!-- LOGOUT CONFIRMATION -->
<script>

function konfirmasiLogout() {

    Swal.fire({

        icon: 'warning',

        title: 'Yakin ingin keluar?',

        text: 'Kamu akan keluar dari sistem SI Persuratan Koperasi.',

        showCancelButton: true,

        confirmButtonText: 'Ya, Logout',

        cancelButtonText: 'Batal',

        reverseButtons: true,

        focusCancel: true,

        buttonsStyling: false,

        customClass: {

            popup: 'rounded-2xl',

            title: 'text-xl font-bold text-on-surface',

            htmlContainer: 'text-sm text-on-surface-variant',

            confirmButton: 'px-5 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 ml-2',

            cancelButton: 'px-5 py-2.5 rounded-lg border border-outline-variant bg-white text-on-surface font-semibold hover:bg-surface-container'

        }

    }).then((result) => {

        if (result.isConfirmed) {

            document.getElementById('logout-form').submit();

        }

    });

}

</script>


</body>
</html>