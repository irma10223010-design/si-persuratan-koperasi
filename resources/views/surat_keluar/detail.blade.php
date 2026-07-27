@extends('layouts.app')

@section('title', 'Detail Surat Keluar')

@section('content')

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h2 class="font-headline-md text-headline-md text-on-surface">
            Detail Surat Keluar
        </h2>
        <p class="font-body-md text-on-surface-variant">
            Informasi lengkap surat keluar.
        </p>
    </div>

    <div class="flex gap-2">
        <a href="{{ route('surat-keluar.edit',$surat->id_surat_keluar) }}"
            class="px-5 py-2.5 bg-primary-container text-white rounded-lg hover:bg-black transition">
            Edit
        </a>

        <a href="{{ route('surat-keluar.index') }}"
            class="px-5 py-2.5 border border-outline-variant rounded-lg">
            Kembali
        </a>
    </div>
</div>

<div class="glass-card rounded-xl p-8">

    <div class="grid grid-cols-2 gap-6">

        <div>
            <label class="text-xs text-on-surface-variant uppercase">Nomor Surat</label>
            <div class="mt-1 font-mono text-lg">
                {{ $surat->nomor_surat }}
            </div>
        </div>

        <div>
            <label class="text-xs text-on-surface-variant uppercase">Jenis Surat</label>
            <div class="mt-1">
                {{ $jenis->jenis_surat ?? '-' }}
            </div>
        </div>

        <div>
            <label class="text-xs text-on-surface-variant uppercase">Tanggal Surat</label>
            <div class="mt-1">
                {{ \Carbon\Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y') }}
            </div>
        </div>

        <div>
            <label class="text-xs text-on-surface-variant uppercase">Tujuan</label>
            <div class="mt-1">
                {{ $surat->tujuan }}
            </div>
        </div>

        <div class="col-span-2">
            <label class="text-xs text-on-surface-variant uppercase">Perihal</label>
            <div class="mt-1">
                {{ $surat->perihal }}
            </div>
        </div>

        <div>
            <label class="text-xs text-on-surface-variant uppercase">Status Arsip</label>

            <div class="mt-2">
                <span class="px-3 py-1 rounded-full text-[11px] font-bold
                {{ $surat->status_arsip=='Terarsip'
                ?'bg-emerald-100 text-emerald-700'
                :'bg-amber-100 text-amber-700' }}">
                    {{ $surat->status_arsip }}
                </span>
            </div>
        </div>

    </div>

    @if($surat->file_surat)

    <div class="mt-8 border-t pt-6">

        <a href="{{ route('file.lihat',str_replace('/','|',$surat->file_surat)) }}"
            target="_blank"
            class="inline-flex items-center gap-2 bg-secondary text-white px-5 py-2 rounded-lg">

            <span class="material-symbols-outlined">
                description
            </span>

            Lihat File Surat

        </a>

    </div>

    @endif

</div>

@endsection