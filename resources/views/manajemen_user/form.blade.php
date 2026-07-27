@extends('layouts.app')

@section('title', ($data ? 'Edit' : 'Tambah') . ' User')

@section('content')
<div>
    <h2 class="font-headline-md text-headline-md text-on-surface">{{ $data ? 'Edit' : 'Tambah' }} User</h2>
    <p class="text-on-surface-variant font-body-md">Isi data pengguna sistem di bawah ini.</p>
</div>

@if ($errors->any())
<div class="p-4 rounded-lg bg-red-50 border border-error text-error">
    <ul class="list-disc list-inside">
        @foreach ($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ $data ? route('manajemen-user.update', $data->id_user) : route('manajemen-user.store') }}" class="glass-card rounded-xl p-6 space-y-5 max-w-2xl">
    @csrf
    @if($data) @method('PUT') @endif

    <div class="grid grid-cols-2 gap-5">
        <div class="col-span-2">
            <label class="font-label-md text-on-surface block mb-1">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama', $data->nama ?? '') }}" required class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
        </div>
        <div>
            <label class="font-label-md text-on-surface block mb-1">Username</label>
            <input type="text" name="username" value="{{ old('username', $data->username ?? '') }}" required class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
        </div>
        <div>
            <label class="font-label-md text-on-surface block mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $data->email ?? '') }}" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
        </div>
        <div>
            <label class="font-label-md text-on-surface block mb-1">
                Password {{ $data ? '(kosongkan jika tidak ganti)' : '' }}
            </label>
            <input type="password" name="password" {{ $data ? '' : 'required' }} minlength="6" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant"/>
        </div>
        <div>
            <label class="font-label-md text-on-surface block mb-1">Role</label>
            <select name="role" required class="w-full px-4 py-2.5 rounded-lg border border-outline-variant">
                @foreach(['Customer Service', 'Manager'] as $r)
                <option value="{{ $r }}" @selected(old('role', $data->role ?? '') === $r)>{{ $r }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-span-2">
            <label class="font-label-md text-on-surface block mb-1">Status</label>
            <select name="status" required class="w-full px-4 py-2.5 rounded-lg border border-outline-variant">
                @foreach(['Aktif', 'Tidak Aktif'] as $s)
                <option value="{{ $s }}" @selected(old('status', $data->status ?? 'Aktif') === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="px-6 py-2.5 bg-primary-container text-white rounded-lg font-label-md">Simpan</button>
        <a href="{{ route('manajemen-user.index') }}" class="px-6 py-2.5 border border-outline-variant rounded-lg font-label-md">Batal</a>
    </div>
</form>
@endsection