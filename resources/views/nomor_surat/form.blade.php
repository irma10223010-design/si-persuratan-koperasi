@extends('layouts.app')

@section('title', ($data ? 'Edit' : 'Tambah') . ' Aturan Nomor Surat')

@section('content')
<div>
    <h2 class="font-headline-md text-headline-md text-on-surface">{{ $data ? 'Edit' : 'Tambah' }} Aturan Nomor Surat</h2>
    <p class="text-on-surface-variant font-body-md">Atur jenis surat dan format penomorannya.</p>
</div>

@if ($errors->any())
<div class="p-4 rounded-lg bg-red-50 border border-error text-error">
    <ul class="list-disc list-inside">
        @foreach ($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ $data ? route('nomor-surat.update', $data->id_nomor) : route('nomor-surat.store') }}" class="glass-card rounded-xl p-6 space-y-5 max-w-2xl">
    @csrf
    @if($data) @method('PUT') @endif

    <div class="grid grid-cols-2 gap-5">
        <div class="col-span-2">
            <label class="font-label-md text-on-surface block mb-1">Jenis Surat</label>
            <input type="text" name="jenis_surat" value="{{ old('jenis_surat', $data->jenis_surat ?? '') }}" placeholder="Contoh: Surat Keputusan, Undangan Rapat" required class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
        </div>
        <div>
            <label class="font-label-md text-on-surface block mb-1">Prefix</label>
            <input type="text" name="prefix" value="{{ old('prefix', $data->prefix ?? '') }}" placeholder="Contoh: SK-KSP" required class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
        </div>
        <div>
            <label class="font-label-md text-on-surface block mb-1">Tahun</label>
            <input type="number" name="tahun" value="{{ old('tahun', $data->tahun ?? date('Y')) }}" required class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
        </div>
        <div class="col-span-2">
            <label class="font-label-md text-on-surface block mb-1">Nomor Terakhir</label>
            <input type="number" name="nomor_terakhir" value="{{ old('nomor_terakhir', $data->nomor_terakhir ?? 0) }}" min="0" required class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
            <p class="text-xs text-on-surface-variant mt-1">Nomor terakhir yang sudah dipakai. Nomor berikutnya otomatis jadi angka ini + 1.</p>
        </div>
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="px-6 py-2.5 bg-primary-container text-white rounded-lg font-label-md">Simpan</button>
        <a href="{{ route('nomor-surat.index') }}" class="px-6 py-2.5 border border-outline-variant rounded-lg font-label-md">Batal</a>
    </div>
</form>
@endsection