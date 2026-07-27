@extends('layouts.app')

@section('title', 'Sampah')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Sampah
</h1>

@if(session('sukses'))
<div class="bg-green-100 text-green-700 p-3 rounded-lg mb-5">
    {{ session('sukses') }}
</div>
@endif

<div class="bg-white rounded-xl shadow p-6">

    <h2 class="text-xl font-semibold mb-4">
        Surat Masuk
    </h2>

    <table class="w-full border mb-10">
        <thead class="bg-gray-100">
        <tr>
            <th class="border p-2">Nomor</th>
            <th class="border p-2">Perihal</th>
            <th class="border p-2">Tanggal</th>
            <th class="border p-2">Aksi</th>
        </tr>
        </thead>

        <tbody>

        @forelse($suratMasuk as $item)

        <tr>

            <td class="border p-2">{{ $item->nomor_surat }}</td>

            <td class="border p-2">{{ $item->perihal }}</td>

            <td class="border p-2">{{ $item->tanggal_surat }}</td>

            <td class="border p-2">

                <form action="{{ route('sampah.restore',['tipe'=>'masuk','id'=>$item->id_surat_masuk]) }}" method="POST" class="inline">
                    @csrf
                    <button class="bg-green-600 text-white px-3 py-1 rounded">
                        Restore
                    </button>
                </form>

                <form action="{{ route('sampah.forceDelete',['tipe'=>'masuk','id'=>$item->id_surat_masuk]) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')

                    <button onclick="return confirm('Hapus permanen?')" class="bg-red-600 text-white px-3 py-1 rounded">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="4" class="text-center p-4">
                Tidak ada data.
            </td>

        </tr>

        @endforelse

        </tbody>

    </table>

    <h2 class="text-xl font-semibold mb-4">
        Surat Keluar
    </h2>

    <table class="w-full border">

        <thead class="bg-gray-100">

        <tr>

            <th class="border p-2">Nomor</th>

            <th class="border p-2">Perihal</th>

            <th class="border p-2">Tanggal</th>

            <th class="border p-2">Aksi</th>

        </tr>

        </thead>

        <tbody>

        @forelse($suratKeluar as $item)

        <tr>

            <td class="border p-2">{{ $item->nomor_surat }}</td>

            <td class="border p-2">{{ $item->perihal }}</td>

            <td class="border p-2">{{ $item->tanggal_surat }}</td>

            <td class="border p-2">

                <form action="{{ route('sampah.restore',['tipe'=>'keluar','id'=>$item->id_surat_keluar]) }}" method="POST" class="inline">
                    @csrf

                    <button class="bg-green-600 text-white px-3 py-1 rounded">
                        Restore
                    </button>

                </form>

                <form action="{{ route('sampah.forceDelete',['tipe'=>'keluar','id'=>$item->id_surat_keluar]) }}" method="POST" class="inline">

                    @csrf
                    @method('DELETE')

                    <button onclick="return confirm('Hapus permanen?')" class="bg-red-600 text-white px-3 py-1 rounded">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="4" class="text-center p-4">
                Tidak ada data.
            </td>

        </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection