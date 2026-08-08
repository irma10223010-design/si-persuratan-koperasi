@extends('layouts.app')

@section('title', 'Detail Surat - SI Persuratan Koperasi')

@section('content')

<div class="mb-6">
    <a
        href="{{ route('pencarian.index') }}"
        class="inline-flex items-center gap-2 text-secondary hover:underline font-label-md"
    >
        <span class="material-symbols-outlined text-[20px]">
            arrow_back
        </span>

        Kembali ke Pencarian
    </a>
</div>

<div class="glass-card rounded-xl overflow-hidden">

    <div class="p-6 border-b border-outline-variant">
        <div class="flex items-center justify-between gap-4">

            <div>
                <span class="px-2 py-1 rounded text-[10px] font-bold
                    {{ $tipe === 'Masuk'
                        ? 'bg-secondary/10 text-secondary'
                        : 'bg-primary-container/10 text-primary-container' }}">

                    SURAT {{ strtoupper($tipe) }}

                </span>

                <h2 class="font-headline-md text-headline-md text-on-surface mt-2">
                    Detail Surat
                </h2>
            </div>

        </div>
    </div>

    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-6">

        {{-- Nomor Surat --}}
        <div>
            <p class="text-sm text-on-surface-variant">
                Nomor Surat
            </p>

            <p class="font-medium text-on-surface mt-1">
                {{ $surat->nomor_surat }}
            </p>
        </div>

        {{-- Tanggal Surat --}}
        <div>
            <p class="text-sm text-on-surface-variant">
                Tanggal Surat
            </p>

            <p class="font-medium text-on-surface mt-1">
                {{ \Carbon\Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y') }}
            </p>
        </div>

        {{-- SURAT MASUK --}}
        @if($tipe === 'Masuk')

            <div>
                <p class="text-sm text-on-surface-variant">
                    Media Penerimaan
                </p>

                <p class="font-medium text-on-surface mt-1">
                    {{ $surat->media_penerimaan ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-on-surface-variant">
                    Tanggal Terima
                </p>

                <p class="font-medium text-on-surface mt-1">
                    {{ !empty($surat->tanggal_terima)
                        ? \Carbon\Carbon::parse($surat->tanggal_terima)->translatedFormat('d F Y')
                        : '-' }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-on-surface-variant">
                    Pengirim / Instansi
                </p>

                <p class="font-medium text-on-surface mt-1">
                    {{ $surat->pengirim }}
                </p>
            </div>

        {{-- SURAT KELUAR --}}
        @else

            <div class="md:col-span-2">
                <p class="text-sm text-on-surface-variant">
                    Tujuan
                </p>

                <p class="font-medium text-on-surface mt-1">
                    {{ $surat->tujuan }}
                </p>
            </div>

        @endif

        {{-- PERIHAL --}}
        <div class="md:col-span-2">
            <p class="text-sm text-on-surface-variant">
                Perihal
            </p>

            <p class="font-medium text-on-surface mt-1">
                {{ $surat->perihal }}
            </p>
        </div>

        {{-- LAMPIRAN --}}
        <div class="md:col-span-2">
            <p class="text-sm text-on-surface-variant">
                Keterangan Lampiran
            </p>

            <p class="font-medium text-on-surface mt-1">
                {{ $surat->lampiran ?? '-' }}
            </p>
        </div>

        {{-- STATUS ARSIP --}}
        <div>
            <p class="text-sm text-on-surface-variant">
                Status Arsip
            </p>

            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-bold
                {{ $surat->status_arsip === 'Terarsip'
                    ? 'bg-emerald-100 text-emerald-700'
                    : 'bg-amber-100 text-amber-700' }}">

                {{ $surat->status_arsip }}

            </span>
        </div>

        {{-- FILE SURAT --}}
        <div>
            <p class="text-sm text-on-surface-variant">
                File Surat
            </p>

            @if(!empty($surat->file_surat))

                <a
                    href="{{ route('file.lihat', str_replace('/', '|', $surat->file_surat)) }}"
                    target="_blank"
                    class="inline-flex items-center gap-2 mt-2 text-secondary hover:underline"
                >
                    <span class="material-symbols-outlined text-[20px]">
                        visibility
                    </span>

                    Lihat File Surat
                </a>

            @else

                <p class="text-sm text-on-surface-variant mt-2">
                    Tidak ada file.
                </p>

            @endif

        </div>

    </div>

</div>

@endsection