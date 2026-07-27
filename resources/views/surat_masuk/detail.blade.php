@extends('layouts.app')

@section('title','Detail Surat Masuk')

@section('content')

<div class="mb-5">
    <a href="{{ route('surat-masuk.index') }}"
       class="inline-flex items-center gap-2 text-secondary hover:text-blue-700 transition font-medium">
        <span class="material-symbols-outlined">arrow_back</span>
        <span>Kembali ke Surat Masuk</span>
    </a>
</div>

<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="font-headline-md text-headline-md text-on-surface">
            Detail Surat Masuk
        </h2>

        <p class="text-on-surface-variant">
            Informasi lengkap surat masuk.
        </p>
    </div>

    <a href="{{ route('surat-masuk.edit',$surat->id_surat_masuk) }}"
       class="inline-flex items-center gap-2 bg-primary-container text-white px-5 py-2.5 rounded-lg hover:bg-black transition">

        <span class="material-symbols-outlined">edit</span>
        Edit

    </a>
</div>

<div class="glass-card rounded-xl p-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            <label class="text-sm text-gray-500">Nomor Surat</label>
            <p class="font-medium">{{ $surat->nomor_surat }}</p>
        </div>

        <div>
            <label class="text-sm text-gray-500">Media Penerimaan</label>
            <p class="font-medium">{{ $surat->media_penerimaan }}</p>
        </div>

        <div>
            <label class="text-sm text-gray-500">Tanggal Surat</label>
            <p class="font-medium">
                {{ \Carbon\Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y') }}
            </p>
        </div>

        <div>
            <label class="text-sm text-gray-500">Tanggal Terima</label>
            <p class="font-medium">
                {{ \Carbon\Carbon::parse($surat->tanggal_terima)->translatedFormat('d F Y') }}
            </p>
        </div>

        <div class="md:col-span-2">
            <label class="text-sm text-gray-500">Pengirim / Instansi</label>
            <p class="font-medium">{{ $surat->pengirim }}</p>
        </div>

        <div class="md:col-span-2">
            <label class="text-sm text-gray-500">Perihal</label>
            <p class="font-medium">{{ $surat->perihal }}</p>
        </div>

        <div class="md:col-span-2">
            <label class="text-sm text-gray-500">Keterangan Lampiran</label>
            <p class="font-medium">
                {{ $surat->lampiran ?: '-' }}
            </p>
        </div>

        <div class="md:col-span-2">
            <label class="text-sm text-gray-500">Status Arsip</label>

            <span class="inline-block mt-2 px-3 py-1 rounded-full text-sm font-semibold
            {{ $surat->status_arsip=='Terarsip'
                ? 'bg-emerald-100 text-emerald-700'
                : 'bg-amber-100 text-amber-700' }}">
                {{ $surat->status_arsip }}
            </span>
        </div>

        <div class="md:col-span-2">
            <label class="text-sm text-gray-500 block mb-2">
                File Surat
            </label>

            @if($surat->file_surat)

                <a href="{{ asset('storage/'.$surat->file_surat) }}"
                   target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">

                    <span class="material-symbols-outlined">description</span>
                    Lihat File Surat

                </a>

            @else

                <span class="text-gray-400">
                    Tidak ada file.
                </span>

            @endif
        </div>

    </div>

</div>

@endsection