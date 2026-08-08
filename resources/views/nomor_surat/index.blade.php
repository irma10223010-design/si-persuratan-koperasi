@extends('layouts.app')

@section('title', 'Nomor Surat - SI Persuratan Koperasi')

@section('content')

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h2 class="font-headline-md text-headline-md text-on-surface">
            Manajemen Penomoran Surat
        </h2>
        <p class="font-body-md text-on-surface-variant">
            Atur jenis surat, prefix, dan nomor urut terakhir.
        </p>
    </div>

    <a href="{{ route('nomor-surat.create') }}"
       class="flex items-center justify-center gap-2 bg-primary-container text-white px-6 py-2.5 rounded-lg hover:bg-black transition-all font-label-md shadow-sm">

        <span class="material-symbols-outlined text-[20px]">add</span>
        Tambah Aturan

    </a>
</div>


@if(session('sukses'))
<div class="p-4 rounded-lg bg-emerald-50 border border-emerald-400 text-emerald-700 font-body-md">
    {{ session('sukses') }}
</div>
@endif


@if(session('error'))
<div class="p-4 rounded-lg bg-red-50 border border-red-400 text-red-700 font-body-md">
    {{ session('error') }}
</div>
@endif


<form method="GET" class="flex gap-3">

    <div class="relative flex-1 max-w-md">

        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">
            search
        </span>

        <input
            type="text"
            name="cari"
            value="{{ request('cari') }}"
            placeholder="Cari jenis atau prefix surat..."
            class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest focus:ring-2 focus:ring-secondary outline-none text-body-md"
        />

    </div>

    <button
        type="submit"
        class="px-5 py-2.5 bg-secondary text-white rounded-lg font-label-md">
        Cari
    </button>

</form>


<div class="glass-card rounded-xl overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full text-left border-collapse">

            <thead class="bg-surface-container text-on-surface-variant">

                <tr>

                    <th class="px-6 py-4 font-label-md">
                        Jenis Surat
                    </th>

                    <th class="px-6 py-4 font-label-md">
                        Prefix
                    </th>

                    <th class="px-6 py-4 font-label-md">
                        Tahun
                    </th>

                    <th class="px-6 py-4 font-label-md">
                        Nomor Terakhir
                    </th>

                    <th class="px-6 py-4 font-label-md">
                        Format Preview
                    </th>

                    <th class="px-6 py-4 font-label-md text-center">
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody class="divide-y divide-outline-variant">

                @forelse($nomorSurat as $n)

                <tr class="hover:bg-surface-container-low transition-colors">

                    <td class="px-6 py-4 font-medium">
                        {{ $n->jenis_surat }}
                    </td>

                    <td class="px-6 py-4 font-mono text-sm">
                        {{ $n->prefix }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $n->tahun }}
                    </td>

                    <td class="px-6 py-4">

                        <span class="px-2 py-1 rounded bg-secondary/10 text-secondary font-bold text-sm">
                            {{ str_pad($n->nomor_terakhir, 3, '0', STR_PAD_LEFT) }}
                        </span>

                    </td>

                    <td class="px-6 py-4 font-mono text-sm text-on-surface-variant">

                        {{ str_pad($n->nomor_terakhir + 1, 3, '0', STR_PAD_LEFT) }}/{{ $n->prefix }}/{{ $n->tahun }}

                    </td>

                    <td class="px-6 py-4">

                        <div class="flex items-center justify-center gap-2">

                            {{-- EDIT --}}

                            <a
                                href="{{ route('nomor-surat.edit', $n->id_nomor) }}"
                                class="p-1.5 hover:bg-on-surface/5 text-on-surface-variant rounded-lg"
                                title="Edit">

                                <span class="material-symbols-outlined text-[18px]">
                                    edit
                                </span>

                            </a>


                            {{-- HAPUS --}}

                            <button
                                type="button"
                                onclick="bukaModalHapus('{{ route('nomor-surat.destroy', $n->id_nomor) }}')"
                                class="p-1.5 hover:bg-error/10 text-error rounded-lg"
                                title="Hapus">

                                <span class="material-symbols-outlined text-[18px]">
                                    delete
                                </span>

                            </button>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="6"
                        class="text-center py-8 text-on-surface-variant">

                        Belum ada aturan penomoran surat.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <div class="p-4 border-t border-outline-variant">

        {{ $nomorSurat->links() }}

    </div>

</div>



{{-- ====================================================== --}}
{{-- MODAL KONFIRMASI HAPUS --}}
{{-- ====================================================== --}}

<div
    id="modalHapus"
    class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 backdrop-blur-sm px-4">

    <div
        class="w-full max-w-md bg-surface-container-lowest rounded-2xl shadow-2xl overflow-hidden">

        {{-- HEADER --}}

        <div class="p-6 text-center">

            <div class="mx-auto flex items-center justify-center w-14 h-14 rounded-full bg-red-100 mb-4">

                <span class="material-symbols-outlined text-red-600 text-3xl">
                    delete
                </span>

            </div>

            <h3 class="text-xl font-bold text-on-surface">
                Hapus Aturan Nomor?
            </h3>

            <p class="mt-2 text-sm text-on-surface-variant">
                Apakah kamu yakin ingin menghapus aturan nomor surat ini?
            </p>

            <p class="mt-1 text-sm text-on-surface-variant">
                Data yang dihapus tidak dapat dikembalikan.
            </p>

        </div>


        {{-- TOMBOL --}}

        <div class="flex gap-3 px-6 pb-6">

            <button
                type="button"
                onclick="tutupModalHapus()"
                class="flex-1 px-4 py-2.5 rounded-lg border border-outline-variant text-on-surface font-label-md hover:bg-surface-container transition">

                Batal

            </button>


            <form
                id="formHapus"
                method="POST"
                class="flex-1">

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="w-full px-4 py-2.5 rounded-lg bg-red-600 text-white font-label-md hover:bg-red-700 transition">

                    Ya, Hapus

                </button>

            </form>

        </div>

    </div>

</div>



{{-- ====================================================== --}}
{{-- JAVASCRIPT MODAL --}}
{{-- ====================================================== --}}

<script>

    function bukaModalHapus(url) {

        const modal = document.getElementById('modalHapus');
        const form = document.getElementById('formHapus');

        form.action = url;

        modal.classList.remove('hidden');
        modal.classList.add('flex');

    }


    function tutupModalHapus() {

        const modal = document.getElementById('modalHapus');

        modal.classList.add('hidden');
        modal.classList.remove('flex');

    }


    // Klik area luar modal untuk menutup
    document.getElementById('modalHapus').addEventListener('click', function(event) {

        if (event.target === this) {

            tutupModalHapus();

        }

    });


    // Tekan tombol ESC untuk menutup
    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            tutupModalHapus();

        }

    });

</script>

@endsection