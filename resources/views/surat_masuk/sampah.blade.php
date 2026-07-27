@extends('layouts.app')

@section('title', 'Sampah Surat Masuk')

@section('content')

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h2 class="font-headline-md text-headline-md text-on-surface">
            Sampah Surat Masuk
        </h2>
        <p class="font-body-md text-on-surface-variant">
            Daftar surat yang telah dihapus sementara.
        </p>
    </div>

    <a href="{{ route('surat-masuk.index') }}"
        class="px-5 py-2.5 border border-outline-variant rounded-lg hover:bg-surface-container-low">
        Kembali
    </a>
</div>

@if(session('sukses'))
<div class="p-4 rounded-lg bg-emerald-50 border border-emerald-400 text-emerald-700">
    {{ session('sukses') }}
</div>
@endif

<div class="glass-card rounded-xl overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-surface-container">

                <tr>
                    <th class="px-6 py-4 text-left">Nomor Surat</th>
                    <th class="px-6 py-4 text-left">Pengirim</th>
                    <th class="px-6 py-4 text-left">Perihal</th>
                    <th class="px-6 py-4 text-left">Tanggal Hapus</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>

            </thead>

            <tbody class="divide-y divide-outline-variant">

            @forelse($suratMasuk as $s)

            <tr>

                <td class="px-6 py-4">{{ $s->nomor_surat }}</td>

                <td class="px-6 py-4">{{ $s->pengirim }}</td>

                <td class="px-6 py-4">{{ $s->perihal }}</td>

                <td class="px-6 py-4">
                    {{ \Carbon\Carbon::parse($s->deleted_at)->translatedFormat('d F Y H:i') }}
                </td>

                <td class="px-6 py-4">

                    <div class="flex justify-center gap-2">

                        <form action="{{ route('surat-masuk.restore',$s->id_surat_masuk) }}" method="POST">

                            @csrf

                            <button
                                onclick="return confirm('Pulihkan surat ini?')"
                                class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">

                                Restore

                            </button>

                        </form>

                        <form action="{{ route('surat-masuk.forceDelete',$s->id_surat_masuk) }}" method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Hapus permanen surat ini?')"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">

                                Hapus Permanen

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="5" class="text-center py-10 text-on-surface-variant">

                    Sampah kosong.

                </td>

            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="p-4 border-t border-outline-variant">

        {{ $suratMasuk->links() }}

    </div>

</div>

@endsection