@extends('layouts.app')

@section('title', 'Surat Keluar - SI Persuratan Koperasi')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h2 class="font-headline-md text-headline-md text-on-surface">Kelola Surat Keluar</h2>
        <p class="font-body-md text-on-surface-variant">Daftar surat resmi yang dikirim oleh Koperasi Simpan Pinjam.</p>
    </div>
    <a href="{{ route('surat-keluar.create') }}" class="flex items-center justify-center gap-2 bg-primary-container text-white px-6 py-2.5 rounded-lg hover:bg-black transition-all font-label-md shadow-sm">
        <span class="material-symbols-outlined text-[20px]">add</span>
        Tambah Surat Keluar
    </a>
</div>

@if(session('sukses'))
<div class="p-4 rounded-lg bg-emerald-50 border border-emerald-400 text-emerald-700 font-body-md">
    {{ session('sukses') }}
</div>
@endif

<form method="GET" class="flex gap-3">
    <div class="relative flex-1 max-w-md">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
        <input
            type="text"
            name="cari"
            value="{{ request('cari') }}"
            placeholder="Cari nomor surat, tujuan, atau perihal..."
            class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest focus:ring-2 focus:ring-secondary outline-none text-body-md"/>
    </div>
    <button type="submit" class="px-5 py-2.5 bg-secondary text-white rounded-lg font-label-md">
        Cari
    </button>
</form>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-surface-container text-on-surface-variant">
                <tr>
                    <th class="px-6 py-4 font-label-md">Nomor Surat</th>
                    <th class="px-6 py-4 font-label-md">Tujuan</th>
                    <th class="px-6 py-4 font-label-md">Perihal</th>
                    <th class="px-6 py-4 font-label-md">Tanggal</th>
                    <th class="px-6 py-4 font-label-md">Status</th>
                    <th class="px-6 py-4 font-label-md text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-outline-variant">
                @forelse($suratKeluar as $s)
                <tr class="hover:bg-surface-container-low transition-colors">

                    <td class="px-6 py-4 font-mono text-sm">
                        {{ $s->nomor_surat }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $s->tujuan }}
                    </td>

                    <td class="px-6 py-4 text-on-surface-variant truncate max-w-[200px]">
                        {{ $s->perihal }}
                    </td>

                    <td class="px-6 py-4">
                        {{ \Carbon\Carbon::parse($s->tanggal_surat)->translatedFormat('d M Y') }}
                    </td>

                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold {{ $s->status_arsip === 'Terarsip' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $s->status_arsip }}
                        </span>
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">

                            <a href="{{ route('surat-keluar.show', $s->id_surat_keluar) }}"
                               class="p-1.5 hover:bg-on-surface/5 text-on-surface-variant rounded-lg"
                               title="Edit">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>

                            <form action="{{ route('surat-keluar.arsipkan', $s->id_surat_keluar) }}"
                                  method="POST"
                                  class="form-arsip">
                                @csrf
                                <button class="p-1.5 hover:bg-primary-container/10 text-primary-container rounded-lg"
                                        title="Arsipkan">
                                    <span class="material-symbols-outlined text-[18px]">archive</span>
                                </button>
                            </form>

                            <form action="{{ route('surat-keluar.destroy', $s->id_surat_keluar) }}"
                                  method="POST"
                                  class="form-hapus">
                                @csrf
                                @method('DELETE')
                                <button class="p-1.5 hover:bg-error/10 text-error rounded-lg"
                                        title="Hapus">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8 text-on-surface-variant">
                        Belum ada data surat keluar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t border-outline-variant">
        {{ $suratKeluar->links() }}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Konfirmasi Arsip
    document.querySelectorAll('.form-arsip').forEach(form => {
        form.addEventListener('submit', function(e){
            e.preventDefault();

            Swal.fire({
                title: 'Arsipkan Surat?',
                text: 'Surat akan dipindahkan ke Arsip.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Arsipkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                reverseButtons: true
            }).then((result)=>{
                if(result.isConfirmed){
                    form.submit();
                }
            });

        });
    });

    // Konfirmasi Hapus
    document.querySelectorAll('.form-hapus').forEach(form => {
        form.addEventListener('submit', function(e){
            e.preventDefault();

            Swal.fire({
                title: 'Hapus Surat?',
                text: 'Surat akan dipindahkan ke Sampah.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                reverseButtons: true
            }).then((result)=>{
                if(result.isConfirmed){
                    form.submit();
                }
            });

        });
    });

});
</script>
@endsection