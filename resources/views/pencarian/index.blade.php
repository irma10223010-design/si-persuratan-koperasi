@extends('layouts.app')

@section('title', 'Pencarian Surat - SI Persuratan Koperasi')

@section('content')

<div class="text-center max-w-2xl mx-auto pt-4">
    <h2 class="font-display-lg text-display-lg text-primary-container">
        Temukan Dokumen Anda
    </h2>

    <p class="text-on-surface-variant font-body-lg mt-2">
        Akses ribuan arsip surat dengan cepat menggunakan filter cerdas.
    </p>
</div>

<form method="GET" class="max-w-3xl mx-auto space-y-4">

    <div class="flex gap-3">

        <div class="relative flex-1">

            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">
                search
            </span>

            <input
                type="text"
                name="q"
                value="{{ $keyword }}"
                placeholder="Cari berdasarkan nomor surat, pengirim/tujuan, atau perihal..."
                class="w-full pl-12 pr-4 py-3.5 rounded-full border border-outline-variant bg-surface-container-lowest focus:ring-2 focus:ring-secondary outline-none text-body-lg"
            />

        </div>

        <button
            type="submit"
            class="px-8 py-3.5 bg-secondary text-white rounded-full font-label-md">
            Cari
        </button>

    </div>

    <div class="flex items-center justify-center gap-4">

        <span class="font-label-md text-on-surface-variant">
            Jenis:
        </span>

        <div class="flex bg-surface-container-low rounded-full p-1">

            @foreach(['Semua', 'Masuk', 'Keluar'] as $opsi)

                <button
                    type="submit"
                    name="jenis"
                    value="{{ $opsi }}"
                    class="px-4 py-1.5 rounded-full text-sm font-label-md {{ $jenis === $opsi ? 'bg-secondary text-white' : 'text-on-surface-variant' }}">
                    {{ $opsi }}
                </button>

            @endforeach

        </div>

        <span class="font-label-md text-on-surface-variant">
            Tahun:
        </span>

        <select
            name="tahun"
            onchange="this.form.submit()"
            class="px-3 py-1.5 rounded-lg border border-outline-variant text-sm">

            <option value="">Semua</option>

            @foreach($tahunList as $t)

                <option value="{{ $t }}" @selected($tahun == $t)>
                    {{ $t }}
                </option>

            @endforeach

        </select>

    </div>

</form>

<div class="max-w-3xl mx-auto">

    <div class="flex justify-between items-center mb-4">

        <h3 class="font-headline-sm text-headline-sm text-on-surface">
            Hasil Pencarian
            <span class="text-secondary">
                ({{ $hasil->total() }})
            </span>
        </h3>

    </div>

    <div class="space-y-3">

        @forelse($hasil as $item)

            <div class="glass-card rounded-xl p-4 flex items-center justify-between gap-4">

                <div class="flex items-center gap-4">

                    <span class="material-symbols-outlined text-secondary text-3xl">
                        {{ $item->tipe === 'Masuk' ? 'move_to_inbox' : 'outbound' }}
                    </span>

                    <div>

                        <span class="px-2 py-0.5 rounded text-[10px] font-bold
                            {{ $item->tipe === 'Masuk'
                                ? 'bg-secondary/10 text-secondary'
                                : 'bg-primary-container/10 text-primary-container' }}">

                            SURAT {{ strtoupper($item->tipe) }}

                        </span>

                        <h4 class="font-headline-sm text-base text-on-surface mt-1">
                            {{ $item->perihal }}
                        </h4>

                        <p class="text-xs text-on-surface-variant mt-0.5">

                            #{{ $item->nomor_surat }}

                            &bull;

                            {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}

                            &bull;

                            {{ $item->pihak }}

                        </p>

                    </div>

                </div>

                {{-- Tombol menuju detail khusus dari menu Pencarian --}}
                <a
    href="{{ url('/pencarian/detail/' . ($item->tipe === 'Masuk' ? 'masuk' : 'keluar') . '/' . $item->id) }}"
    class="px-4 py-2 bg-surface-container-low rounded-lg font-label-md text-on-surface hover:bg-surface-container transition-colors"
>
    Lihat
</a>

            </div>

        @empty

            <div class="text-center py-12 text-on-surface-variant">
                Tidak ada surat yang cocok dengan pencarian.
            </div>

        @endforelse

    </div>

    <div class="mt-4">
        {{ $hasil->links() }}
    </div>

</div>

@endsection