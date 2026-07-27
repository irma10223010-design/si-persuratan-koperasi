@extends('layouts.app')

@section('title', ($surat ? 'Edit' : 'Tambah') . ' Surat Keluar')

@section('content')
<div class="mb-4">
    <a href="{{ route('surat-keluar.index') }}"
       class="inline-flex items-center gap-2 text-secondary hover:text-blue-700 transition font-medium">

        <span class="material-symbols-outlined text-[20px]">
            arrow_back
        </span>

        <span>Kembali ke Surat Keluar</span>
    </a>
</div>
<div>
    <h2 class="font-headline-md text-headline-md text-on-surface">
        {{ $surat ? 'Edit' : 'Tambah' }} Surat Keluar
    </h2>

    <p class="text-on-surface-variant font-body-md">
        @if($surat)
            Nomor surat tidak bisa diubah setelah dibuat.
        @else
            Pilih jenis surat, nomor akan dibuat otomatis.
        @endif
    </p>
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
      action="{{ $surat ? route('surat-keluar.update',$surat->id_surat_keluar) : route('surat-keluar.store') }}"
      enctype="multipart/form-data"
      class="glass-card rounded-xl p-6 space-y-5 max-w-3xl">

    @csrf
    @if($surat)
        @method('PUT')
    @endif

    <div class="grid grid-cols-2 gap-5">

        @if(!$surat)

        {{-- Jenis Surat --}}
        <div>
            <label class="font-label-md text-on-surface block mb-1">
                Jenis / Kategori Surat
            </label>

            <select
                name="id_nomor"
                id="id_nomor"
                required
                onchange="updatePreview()"
                class="w-full px-4 py-2.5 rounded-lg border
                @error('id_nomor')
                    border-red-500
                @else
                    border-outline-variant
                @enderror">

                <option value="">-- Pilih Jenis Surat --</option>

                @foreach($jenisNomor as $jn)
                    <option
                        value="{{ $jn->id_nomor }}"
                        data-prefix="{{ $jn->prefix }}"
                        data-tahun="{{ $jn->tahun }}"
                        data-next="{{ str_pad($jn->nomor_terakhir+1,3,'0',STR_PAD_LEFT) }}">

                        {{ $jn->jenis_surat }} ({{ $jn->prefix }})

                    </option>
                @endforeach

            </select>

            @error('id_nomor')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror

        </div>

        {{-- Preview Nomor --}}
        <div>

            <label class="font-label-md text-on-surface block mb-1">
                Nomor Surat (Otomatis)
            </label>

            <input
                type="text"
                id="previewNomor"
                disabled
                value="Pilih jenis surat dulu"
                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface-container-low">

        </div>

        @else

        {{-- Edit --}}
        <div>

            <label class="font-label-md text-on-surface block mb-1">
                Jenis Surat
            </label>

            <input
                type="text"
                value="{{ $jenisTerpilih->jenis_surat ?? '-' }}"
                disabled
                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface-container-low">

        </div>

        <div>

            <label class="font-label-md text-on-surface block mb-1">
                Nomor Surat
            </label>

            <input
                type="text"
                value="{{ $surat->nomor_surat }}"
                disabled
                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant bg-surface-container-low">

        </div>

        @endif

        {{-- Tanggal --}}
        <div>

            <label class="font-label-md text-on-surface block mb-1">
                Tanggal Surat
            </label>

            <input
                type="date"
                name="tanggal_surat"
                value="{{ old('tanggal_surat',$surat->tanggal_surat ?? '') }}"
                required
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

        {{-- Tujuan --}}
        <div>

            <label class="font-label-md text-on-surface block mb-1">
                Tujuan
            </label>

            <input
                type="text"
                name="tujuan"
                value="{{ old('tujuan',$surat->tujuan ?? '') }}"
                required
                class="w-full px-4 py-2.5 rounded-lg border
                @error('tujuan')
                    border-red-500
                @else
                    border-outline-variant
                @enderror">

            @error('tujuan')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror

        </div>

    </div>

    {{-- Perihal --}}
    <div>

        <label class="font-label-md text-on-surface block mb-1">
            Perihal
        </label>

        <textarea
            name="perihal"
            rows="3"
            required
            class="w-full px-4 py-2.5 rounded-lg border
            @error('perihal')
                border-red-500
            @else
                border-outline-variant
            @enderror">{{ old('perihal',$surat->perihal ?? '') }}</textarea>

        @error('perihal')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror

    </div>

    {{-- Upload --}}
    <div>

        <label class="font-label-md text-on-surface block mb-1">
            Upload File Surat (Opsional)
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

    {{-- Tombol --}}
    <div class="flex gap-3 pt-2">

        <button
            type="submit"
            class="px-6 py-2.5 bg-primary-container text-white rounded-lg">

            Simpan

        </button>

        <a
            href="{{ route('surat-keluar.index') }}"
            class="px-6 py-2.5 border border-outline-variant rounded-lg">

            Batal

        </a>

    </div>

</form>

<script>
function updatePreview() {

    const sel = document.getElementById('id_nomor');
    const opt = sel.options[sel.selectedIndex];

    const preview = document.getElementById('previewNomor');

    const prefix = opt.getAttribute('data-prefix');
    const tahun = opt.getAttribute('data-tahun');
    const next = opt.getAttribute('data-next');

    preview.value = prefix
        ? next + '/' + prefix + '/' + tahun
        : 'Pilih jenis surat dulu';
}
</script>

@endsection