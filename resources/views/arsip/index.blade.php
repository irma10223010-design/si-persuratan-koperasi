@extends('layouts.app')

@section('title', 'Arsip Surat - SI Persuratan Koperasi')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h2 class="font-headline-md text-headline-md text-on-surface">Arsip Surat Digital</h2>
        <p class="font-body-md text-on-surface-variant">Total {{ $totalArsip }} surat sudah diarsipkan secara digital.</p>
    </div>
</div>

<form method="GET" class="flex gap-3">
    <div class="relative flex-1 max-w-md">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
        <input type="text" name="cari" value="{{ $keyword }}" placeholder="Cari nomor surat, perihal, atau pihak terkait..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest focus:ring-2 focus:ring-secondary outline-none text-body-md"/>
    </div>
    <select name="tahun" onchange="this.form.submit()" class="px-4 py-2.5 rounded-lg border border-outline-variant">
        <option value="">Semua Tahun</option>
        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
        <option value="{{ $y }}" @selected($tahun == $y)>{{ $y }}</option>
        @endfor
    </select>
    <button type="submit" class="px-5 py-2.5 bg-secondary text-white rounded-lg font-label-md">Cari</button>
</form>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-surface-container text-on-surface-variant">
                <tr>
                    <th class="px-6 py-4 font-label-md">Nomor Surat</th>
                    <th class="px-6 py-4 font-label-md">Perihal</th>
                    <th class="px-6 py-4 font-label-md">Asal / Tujuan</th>
                    <th class="px-6 py-4 font-label-md">Tipe</th>
                    <th class="px-6 py-4 font-label-md">Tanggal Arsip</th>
                    <th class="px-6 py-4 font-label-md text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($arsip as $a)
                <tr class="hover:bg-surface-container-low transition-colors">
                    <td class="px-6 py-4 font-mono text-sm text-secondary">{{ $a->nomor_surat }}</td>
                    <td class="px-6 py-4 text-on-surface-variant truncate max-w-[220px]">{{ $a->perihal }}</td>
                    <td class="px-6 py-4">{{ $a->pihak }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-[10px] font-bold {{ $a->tipe === 'Masuk' ? 'bg-secondary/10 text-secondary' : 'bg-primary-container/10 text-primary-container' }}">
                            {{ strtoupper($a->tipe) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($a->tanggal_arsip)->translatedFormat('d M Y') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            @if($a->file_surat)
                            <a href="{{ route('file.lihat', str_replace('/', '|', $a->file_surat)) }}" target="_blank" class="p-1.5 hover:bg-secondary/10 text-secondary rounded-lg" title="Lihat File">
                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                            </a>
                            @else
                            <span class="text-xs text-on-surface-variant italic">Tidak ada file</span>
                            @endif
                            <a href="{{ $a->tipe === 'Masuk' ? route('surat-masuk.edit', $a->id) : route('surat-keluar.edit', $a->id) }}" class="p-1.5 hover:bg-on-surface/5 text-on-surface-variant rounded-lg" title="Detail">
                                <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-8 text-on-surface-variant">Belum ada surat yang diarsipkan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-outline-variant">
        {{ $arsip->links() }}
    </div>
</div>
@endsection