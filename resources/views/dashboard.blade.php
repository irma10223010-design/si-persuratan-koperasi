@extends('layouts.app')

@section('title', 'Dashboard - SI Persuratan Koperasi')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Header Section -->
<div class="flex justify-between items-end">
    <div>
        <h2 class="font-display-lg text-display-lg text-primary-container">Selamat Datang, {{ session('nama') }}</h2>
        <p class="text-on-surface-variant font-body-lg">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('laporan.index') }}" class="px-4 py-2 bg-white border border-secondary text-secondary rounded-lg font-label-md flex items-center gap-2 hover:bg-secondary/5 transition-colors">
            <span class="material-symbols-outlined">file_download</span>
            Laporan Bulanan
        </a>

        <div class="relative">
            <button onclick="document.getElementById('menuSuratBaru').classList.toggle('hidden')"
                    class="px-6 py-2 bg-primary-container text-white rounded-lg font-label-md flex items-center gap-2 hover:bg-black transition-all shadow-lg shadow-primary-container/20">
                <span class="material-symbols-outlined">add_circle</span>
                Surat Baru
            </button>
            <div id="menuSuratBaru" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-outline-variant z-50 overflow-hidden">
                <a href="{{ route('surat-masuk.create') }}" class="flex items-center gap-2 px-4 py-3 hover:bg-surface-container-low text-on-surface text-sm">
                    <span class="material-symbols-outlined text-[18px]">inbox</span>
                    Surat Masuk
                </a>
                <a href="{{ route('surat-keluar.create') }}" class="flex items-center gap-2 px-4 py-3 hover:bg-surface-container-low text-on-surface text-sm border-t border-outline-variant">
                    <span class="material-symbols-outlined text-[18px]">send</span>
                    Surat Keluar
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stat Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div class="glass-card p-6 rounded-xl">
        <div class="flex justify-between items-start">
            <div class="p-3 bg-secondary/10 rounded-lg text-secondary">
                <span class="material-symbols-outlined">inbox</span>
            </div>
        </div>
        <div class="mt-4">
            <p class="text-on-surface-variant font-label-md">Total Surat Masuk</p>
            <h3 class="text-display-lg font-bold text-primary-container">{{ $totalSuratMasuk }}</h3>
        </div>
    </div>

    <div class="glass-card p-6 rounded-xl">
        <div class="flex justify-between items-start">
            <div class="p-3 bg-primary-container/10 rounded-lg text-primary-container">
                <span class="material-symbols-outlined">send</span>
            </div>
        </div>
        <div class="mt-4">
            <p class="text-on-surface-variant font-label-md">Total Surat Keluar</p>
            <h3 class="text-display-lg font-bold text-primary-container">{{ $totalSuratKeluar }}</h3>
        </div>
    </div>

    <div class="glass-card p-6 rounded-xl border-l-4 border-error">
        <div class="flex justify-between items-start">
            <div class="p-3 bg-error-container/20 rounded-lg text-error">
                <span class="material-symbols-outlined">pending_actions</span>
            </div>
            @if($belumDiarsipkan > 0)
            <span class="text-error bg-error-container px-2 py-1 rounded text-[10px] font-bold">PERLU ARSIP</span>
            @endif
        </div>
        <div class="mt-4">
            <p class="text-on-surface-variant font-label-md">Belum Diarsipkan</p>
            <h3 class="text-display-lg font-bold text-primary-container">{{ $belumDiarsipkan }}</h3>
        </div>
    </div>

    <div class="glass-card p-6 rounded-xl">
        <div class="flex justify-between items-start">
            <div class="p-3 bg-on-tertiary-container/10 rounded-lg text-on-tertiary-container">
                <span class="material-symbols-outlined">group</span>
            </div>
        </div>
        <div class="mt-4">
            <p class="text-on-surface-variant font-label-md">Total Pengguna</p>
            <h3 class="text-display-lg font-bold text-primary-container">{{ $totalUser }}</h3>
        </div>
    </div>
</div>

<!-- Grafik -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="glass-card rounded-xl p-6 lg:col-span-2">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Statistik Bulanan ({{ date('Y') }})</h3>
        <canvas id="chartBulanan" height="90"></canvas>
    </div>
    <div class="glass-card rounded-xl p-6">
        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4">Media Penerimaan</h3>
        @if(count($mediaLabel) > 0)
        <canvas id="chartMedia" height="200"></canvas>
        @else
        <p class="text-sm text-on-surface-variant text-center py-8">Belum ada data surat masuk.</p>
        @endif
    </div>
</div>

<!-- Aktivitas Terkini -->
<div class="glass-card rounded-xl p-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-headline-sm text-headline-sm text-on-surface">Aktivitas Terkini</h3>
        <a class="text-secondary font-label-md text-label-md hover:underline" href="{{ route('pencarian.index') }}">Lihat Semua</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-outline-variant text-on-surface-variant font-label-md text-label-md">
                    <th class="py-3 pr-4">Nomor Surat</th>
                    <th class="py-3 pr-4">Perihal</th>
                    <th class="py-3 pr-4">Tipe</th>
                    <th class="py-3 pr-4">Tanggal</th>
                    <th class="py-3 pr-4">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aktivitasTerkini as $item)
                <tr class="border-b border-outline-variant/50 font-body-md">
                    <td class="py-3 pr-4 text-secondary">{{ $item->nomor_surat }}</td>
                    <td class="py-3 pr-4">{{ $item->perihal }}</td>
                    <td class="py-3 pr-4">
                        <span class="px-2 py-1 rounded text-[10px] font-bold {{ $item->tipe === 'Masuk' ? 'bg-secondary/10 text-secondary' : 'bg-primary-container/10 text-primary-container' }}">
                            {{ $item->tipe }}
                        </span>
                    </td>
                    <td class="py-3 pr-4">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</td>
                    <td class="py-3 pr-4">
                        <span class="px-2 py-1 rounded text-[10px] font-bold {{ $item->status_arsip === 'Terarsip' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                            {{ $item->status_arsip }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-6 text-center text-on-surface-variant">Belum ada data surat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('click', function(e) {
    const menu = document.getElementById('menuSuratBaru');
    if (!e.target.closest('.relative')) menu.classList.add('hidden');
});

const ctxBulanan = document.getElementById('chartBulanan');
new Chart(ctxBulanan, {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
        datasets: [
            {
                label: 'Surat Masuk',
                data: @json($dataMasukBulanan),
                borderColor: '#0059bb',
                backgroundColor: 'rgba(0,89,187,0.1)',
                tension: 0.3,
                fill: true,
            },
            {
                label: 'Surat Keluar',
                data: @json($dataKeluarBulanan),
                borderColor: '#001b3d',
                backgroundColor: 'rgba(0,27,61,0.1)',
                tension: 0.3,
                fill: true,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

@if(count($mediaLabel) > 0)
const ctxMedia = document.getElementById('chartMedia');
new Chart(ctxMedia, {
    type: 'doughnut',
    data: {
        labels: @json($mediaLabel),
        datasets: [{
            data: @json($mediaData),
            backgroundColor: ['#0059bb', '#001b3d', '#7b8592', '#94a3b8'],
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
@endif
</script>
@endsection