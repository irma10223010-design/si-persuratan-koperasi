@extends('layouts.app')

@section('title', ($surat ? 'Edit' : 'Tambah') . ' Surat Masuk')

@section('content')
<div class="mb-4">
    <a href="{{ route('surat-masuk.index') }}"
       class="inline-flex items-center gap-2 text-secondary hover:text-blue-700 transition font-medium">

        <span class="material-symbols-outlined text-[20px]">
            arrow_back
        </span>

        <span>Kembali ke Surat Masuk</span>
    </a>
</div>

<div>
    <h2 class="font-headline-md text-headline-md text-on-surface">
        {{ $surat ? 'Edit' : 'Tambah' }} Surat Masuk
    </h2>

   <p class="text-on-surface-variant font-body-md">
    Lengkapi data surat masuk di bawah ini.
</p>

<div class="mt-1 text-sm text-gray-500">
    <span class="text-red-500 font-semibold">*</span> Wajib diisi
</div>

@if ($errors->any())
<div class="p-4 rounded-lg bg-red-50 border border-red-500 text-red-600">
    <ul class="list-disc list-inside">
        @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST"
      action="{{ $surat ? route('surat-masuk.update',$surat->id_surat_masuk) : route('surat-masuk.store') }}"
      enctype="multipart/form-data"
      class="glass-card rounded-xl p-6 space-y-5 max-w-3xl mx-auto">

    @csrf
    @if($surat)
        @method('PUT')
    @endif

    <div class="grid grid-cols-2 gap-5">

        {{-- Nomor Surat --}}
        <div>
    

<label class="font-label-md text-on-surface block mb-1">
    Nomor Surat <span class="text-red-500">*</span>
</label>
           <input
    type="text"
    name="nomor_surat"
    value="{{ old('nomor_surat', $surat->nomor_surat ?? '') }}"
    required
    oninvalid="this.setCustomValidity('Nomor surat wajib diisi')"
    oninput="this.setCustomValidity('')"
    class="w-full px-4 py-2.5 rounded-lg border
    @error('nomor_surat')
        border-red-500
    @else
        border-outline-variant
    @enderror">

@error('nomor_surat')
    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
@enderror
        </div>

        {{-- Media --}}
        <div>
            <label class="font-label-md text-on-surface block mb-1">
    Media Penerimaan <span class="text-red-500">*</span>
</label>

<select
    name="media_penerimaan"
    required
    oninvalid="this.setCustomValidity('Media penerimaan wajib diisi')"
    oninput="this.setCustomValidity('')"
    class="w-full px-4 py-2.5 rounded-lg border
    @error('media_penerimaan')
        border-red-500
    @else
        border-outline-variant
    @enderror">

    <option value="">-- Pilih Media --</option>

    @foreach(['Pos','Email','WhatsApp','Web'] as $media)
        <option value="{{ $media }}"
            @selected(old('media_penerimaan', $surat->media_penerimaan ?? '') == $media)>
            {{ $media }}
        </option>
    @endforeach

</select>

@error('media_penerimaan')
    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
@enderror
        </div>

        {{-- Tanggal Surat --}}
        <div>
           <label class="font-label-md text-on-surface block mb-1">
    Tanggal Surat <span class="text-red-500">*</span>
</label>

<input
    type="date"
    name="tanggal_surat"
    value="{{ old('tanggal_surat', $surat->tanggal_surat ?? '') }}"
    required
    oninvalid="this.setCustomValidity('Tanggal surat wajib diisi')"
    oninput="this.setCustomValidity('')"
    class="w-full px-4 py-2.5 rounded-lg border
    @error('tanggal_surat')
        border-red-500
    @else
        border-outline-variant
    @enderror">

@error('tanggal_surat')
    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
@enderror
        </div>

        {{-- Tanggal Terima --}}
        <div>
           <label class="font-label-md text-on-surface block mb-1">
    Tanggal Terima <span class="text-red-500">*</span>
</label>

<input
    type="date"
    name="tanggal_terima"
    value="{{ old('tanggal_terima', $surat->tanggal_terima ?? '') }}"
    required
    oninvalid="this.setCustomValidity('Tanggal terima wajib diisi')"
    oninput="this.setCustomValidity('')"
    class="w-full px-4 py-2.5 rounded-lg border
    @error('tanggal_terima')
        border-red-500
    @else
        border-outline-variant
    @enderror">

@error('tanggal_terima')
    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
@enderror
        </div>

    </div>

    {{-- Pengirim --}}
    <div>

       <label class="font-label-md text-on-surface block mb-1">
    Pengirim / Instansi <span class="text-red-500">*</span>
</label>

<input
    type="text"
    name="pengirim"
    value="{{ old('pengirim', $surat->pengirim ?? '') }}"
    required
    oninvalid="this.setCustomValidity('Pengirim atau instansi wajib diisi')"
    oninput="this.setCustomValidity('')"
    class="w-full px-4 py-2.5 rounded-lg border
    @error('pengirim')
        border-red-500
    @else
        border-outline-variant
    @enderror">

@error('pengirim')
    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
@enderror
    </div>

    {{-- Perihal --}}
    <div>

       <label class="font-label-md text-on-surface block mb-1">
    Perihal <span class="text-red-500">*</span>
</label>

<textarea
    name="perihal"
    rows="3"
    required
    oninvalid="this.setCustomValidity('Perihal wajib diisi')"
    oninput="this.setCustomValidity('')"
    class="w-full px-4 py-2.5 rounded-lg border
    @error('perihal')
        border-red-500
    @else
        border-outline-variant
    @enderror">{{ old('perihal', $surat->perihal ?? '') }}</textarea>

@error('perihal')
    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
@enderror
    </div>

    {{-- Lampiran --}}
    <div>

        <label class="font-label-md text-on-surface block mb-1">
            Keterangan Lampiran (Opsional)
        </label>

        <input
            type="text"
            name="lampiran"
            value="{{ old('lampiran',$surat->lampiran ?? '') }}"
            class="w-full px-4 py-2.5 rounded-lg border
            @error('lampiran')
                border-red-500
            @else
                border-outline-variant
            @enderror">

        @error('lampiran')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror

    </div>

    {{-- Upload --}}
    <div>

        <label class="font-label-md text-on-surface block mb-1">
            Upload File Surat (PDF/Gambar)
        </label>

        <input
            type="file"
            name="file_surat"
            class="w-full px-4 py-2.5 rounded-lg border
            @error('file_surat')
                border-red-500
            @else
                border-outline-variant
            @enderror">

        @error('file_surat')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror

        @if(!empty($surat->file_surat))
            <p class="text-xs text-on-surface-variant mt-2">
                File saat ini :
                {{ $surat->file_surat }}
            </p>
        @endif

    </div>

    <div class="flex gap-3 pt-2">

        <button
            type="submit"
            class="px-6 py-2.5 bg-primary-container text-white rounded-lg">

            Simpan

        </button>

        <a
            href="{{ route('surat-masuk.index') }}"
            class="px-6 py-2.5 border border-outline-variant rounded-lg">

            Batal

        </a>

    </div>

</form>

@endsection