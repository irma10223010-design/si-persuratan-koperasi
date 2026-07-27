@extends('layouts.app')

@section('title', 'Manajemen User - SI Persuratan Koperasi')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h2 class="font-headline-md text-headline-md text-on-surface">Manajemen User</h2>
        <p class="font-body-md text-on-surface-variant">Kelola akses dan status pengguna sistem.</p>
    </div>
    <a href="{{ route('manajemen-user.create') }}" class="flex items-center justify-center gap-2 bg-primary-container text-white px-6 py-2.5 rounded-lg hover:bg-black transition-all font-label-md shadow-sm">
        <span class="material-symbols-outlined text-[20px]">person_add</span>
        Tambah User Baru
    </a>
</div>

@if(session('sukses'))
<div class="p-4 rounded-lg bg-emerald-50 border border-emerald-400 text-emerald-700 font-body-md">
    {{ session('sukses') }}
</div>
@endif
@if(session('error'))
<div class="p-4 rounded-lg bg-red-50 border border-error text-error font-body-md">
    {{ session('error') }}
</div>
@endif

<div class="grid grid-cols-2 gap-4 max-w-md">
    <div class="glass-card p-5 rounded-xl">
        <p class="text-on-surface-variant font-label-md">Total User</p>
        <h3 class="text-2xl font-bold text-primary-container">{{ $users->total() }}</h3>
    </div>
    <div class="glass-card p-5 rounded-xl">
        <p class="text-on-surface-variant font-label-md">User Aktif</p>
        <h3 class="text-2xl font-bold text-secondary">{{ $totalAktif }}</h3>
    </div>
</div>

<form method="GET" class="flex gap-3">
    <div class="relative flex-1 max-w-md">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama, username, atau email..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest focus:ring-2 focus:ring-secondary outline-none text-body-md"/>
    </div>
    <button type="submit" class="px-5 py-2.5 bg-secondary text-white rounded-lg font-label-md">Cari</button>
</form>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-surface-container text-on-surface-variant">
                <tr>
                    <th class="px-6 py-4 font-label-md">Nama Lengkap</th>
                    <th class="px-6 py-4 font-label-md">Username</th>
                    <th class="px-6 py-4 font-label-md">Email</th>
                    <th class="px-6 py-4 font-label-md">Role</th>
                    <th class="px-6 py-4 font-label-md">Status</th>
                    <th class="px-6 py-4 font-label-md text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($users as $u)
                <tr class="hover:bg-surface-container-low transition-colors">
                    <td class="px-6 py-4 font-medium">{{ $u->nama }}</td>
                    <td class="px-6 py-4 font-mono text-sm">{{ $u->username }}</td>
                    <td class="px-6 py-4 text-on-surface-variant">{{ $u->email ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-[10px] font-bold {{ $u->role === 'Customer Service' ? 'bg-amber-100 text-amber-700' : 'bg-secondary/10 text-secondary' }}">
                            {{ $u->role }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-[10px] font-bold {{ $u->status === 'Aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-600' }}">
                            {{ $u->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('manajemen-user.edit', $u->id_user) }}" class="p-1.5 hover:bg-on-surface/5 text-on-surface-variant rounded-lg" title="Edit">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            @if($u->id_user != session('user_id'))
                            <form action="{{ route('manajemen-user.destroy', $u->id_user) }}" method="POST" onsubmit="return confirm('Yakin hapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="p-1.5 hover:bg-error/10 text-error rounded-lg" title="Hapus">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-8 text-on-surface-variant">Belum ada user.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-outline-variant">
        {{ $users->links() }}
    </div>
</div>
@endsection