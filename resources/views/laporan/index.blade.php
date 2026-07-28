@extends('layouts.app')

@section('title', 'Laporan - SI Persuratan Koperasi')

@section('content')
<style>
    @media print {
        aside, header, form, .no-print { display: none !important; }
        main { margin-left: 0 !important; width: 100% !important; }
        body { background: white !important; }
    }
</style>

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h2 class="font-headline-md text-headline-md text-on-surface">Manajemen Pelaporan</h2>
        <p class="font-body-md text-on-surface-variant">Kelola dan cetak data surat berdasarkan periode.</p>
    </div>
    <button onclick="window.print()" class="no-print flex items-center justify-center gap-2 bg-primary-container text-white px-6 py-2.5 rounded-lg hover:bg-black transition-all font-label-md shadow-sm">
        <span class="material-symbols-outlined text-[20px]">print</span>
        Cetak / Export PDF
    </button>
</div>

<form method="GET" class="glass-card rounded-xl p-6 grid grid-cols-1 md:grid-cols-4 gap-4">
    <div>
        <label class="font-label-md text-on-surface block mb-1">Jenis Laporan</label>
        <select name="jenis" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant">
            @foreach(['Semua' => 'Semua Surat', 'Masuk' => 'Surat Masuk', 'Keluar' => 'Surat Keluar'] as $val => $label)
            <option value="{{ $val }}" @selected($jenis === $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="font-label-md text-on-surface block mb-1">Periode Awal</label>
        <input type="date" name="awal" value="{{ $awal }}" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
    </div>
    <div>
        <label class="font-label-md text-on-surface block mb-1">Periode Akhir</label>
        <input type="date" name="akhir" value="{{ $akhir }}" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
    </div>
    <div class="flex items-end">
        <button type="submit" class="w-full px-4 py-2.5 bg-secondary text-white rounded-lg font-label-md">Terapkan Filter</button>
    </div>
</form>

<div class="grid grid-cols-3 gap-4">
    <div class="glass-card p-5 rounded-xl">
        <p class="text-on-surface-variant font-label-md">Total Surat</p>
        <h3 class="text-2xl font-bold text-primary-container">{{ $hasil->count() }}</h3>
    </div>
    <div class="glass-card p-5 rounded-xl">
        <p class="text-on-surface-variant font-label-md">Surat Masuk</p>
        <h3 class="text-2xl font-bold text-secondary">{{ $totalMasuk }}</h3>
    </div>
    <div class="glass-card p-5 rounded-xl">
        <p class="text-on-surface-variant font-label-md">Surat Keluar</p>
        <h3 class="text-2xl font-bold text-primary-container">{{ $totalKeluar }}</h3>
    </div>
</div>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="p-6 border-b border-outline-variant">
        <h3 class="font-headline-sm text-headline-sm">Hasil Rekapitulasi Data</h3>
        <p class="text-sm text-on-surface-variant">
            Periode: {{ $awal ? \Carbon\Carbon::parse($awal)->translatedFormat('d M Y') : 'Awal' }}
            s/d {{ $akhir ? \Carbon\Carbon::parse($akhir)->translatedFormat('d M Y') : 'Sekarang' }}
        </p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-surface-container text-on-surface-variant">
                <tr>
                    <th class="px-6 py-3 font-label-md">Nomor Surat</th>
                    <th class="px-6 py-3 font-label-md">Perihal</th>
                    <th class="px-6 py-3 font-label-md">Pihak Terkait</th>
                    <th class="px-6 py-3 font-label-md">Tipe</th>
                    <th class="px-6 py-3 font-label-md">Tanggal</th>
                    <th class="px-6 py-3 font-label-md">Status</th>
                    <th class="px-6 py-3 font-label-md text-center no-print">
    Aksi
</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($hasil as $h)
                <tr>
                    <td class="px-6 py-3 font-mono text-sm">{{ $h->nomor_surat }}</td>
                    <td class="px-6 py-3">{{ $h->perihal }}</td>
                    <td class="px-6 py-3">{{ $h->pihak }}</td>
                    <td class="px-6 py-3">
                        <span class="px-2 py-1 rounded text-[10px] font-bold {{ $h->tipe === 'Masuk' ? 'bg-secondary/10 text-secondary' : 'bg-primary-container/10 text-primary-container' }}">
                            {{ strtoupper($h->tipe) }}
                        </span>
                    </td>
                    <td class="px-6 py-3">{{ \Carbon\Carbon::parse($h->tanggal)->translatedFormat('d M Y') }}</td>
                    <td class="px-6 py-3">{{ $h->status_arsip }}</td>
                    <td class="px-6 py-3 text-center no-print">
    @if($h->tipe == 'Masuk')
        <a href="{{ route('surat-masuk.show', $h->id) }}">
            <span class="material-symbols-outlined text-secondary hover:text-blue-700">
                visibility
            </span>
        </a>
    @else
        <a href="{{ route('surat-keluar.show', $h->id) }}">
            <span class="material-symbols-outlined text-primary-container hover:text-green-700">
                visibility
            </span>
        </a>
    @endif
</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-8 text-on-surface-variant">Tidak ada data pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection