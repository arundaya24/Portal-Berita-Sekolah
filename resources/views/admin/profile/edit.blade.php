@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-navy-800">&larr; Kembali ke Dashboard</a>
        <h1 class="font-serif text-2xl font-bold text-navy-900 mt-1">Profil Saya</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui informasi identitas redaksi dan kata sandi akun Anda.</p>
    </div>

    <form method="POST" action="{{ route('admin.profile.update') }}" class="bg-white border border-slate-200 rounded-xl p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="username" class="block text-sm font-semibold text-slate-700 mb-1">Username</label>
                <input
                    type="text"
                    id="username"
                    value="{{ $user->username }}"
                    disabled
                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-500 cursor-not-allowed"
                >
            </div>
            <div>
                <label for="role" class="block text-sm font-semibold text-slate-700 mb-1">Peran Redaksi</label>
                <input
                    type="text"
                    id="role"
                    value="{{ strtoupper($user->role) }}"
                    disabled
                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-500 cursor-not-allowed"
                >
            </div>
        </div>

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $user->name) }}"
                required
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none"
            >
            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email Resmi <span class="text-red-500">*</span></label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                required
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none"
            >
            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="bio" class="block text-sm font-semibold text-slate-700 mb-1">Biografi Singkat</label>
            <textarea
                id="bio"
                name="bio"
                rows="3"
                placeholder="Ceritakan singkat fokus liputan atau jabatan redaksi Anda..."
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none"
            >{{ old('bio', $user->bio) }}</textarea>
            @error('bio')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="pt-4 border-t border-slate-100 space-y-4">
            <div>
                <h2 class="font-serif text-base font-bold text-navy-900">Ganti Kata Sandi</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kosongkan kolom di bawah jika tidak ingin mengubah kata sandi.</p>
            </div>

            <div>
                <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi Saat Ini</label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none"
                >
                @error('current_password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none"
                    >
                    @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        autocomplete="new-password"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none"
                    >
                </div>
            </div>
        </div>

        <div class="pt-2 flex items-center justify-between gap-4">
            <a href="{{ route('editors.show', $user->username) }}" target="_blank" class="text-xs font-semibold text-navy-700 hover:underline">
                Lihat Profil Publik &rarr;
            </a>
            <button type="submit" class="bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
