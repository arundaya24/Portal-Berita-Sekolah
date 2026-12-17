@extends('layouts.admin')

@section('title', $user->exists ? 'Edit Profil Redaksi' : 'Tambah Editor Baru')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-slate-500 hover:text-navy-800">&larr; Kembali ke Kelola Editor</a>
        <h1 class="font-serif text-2xl font-bold text-navy-900 mt-1">{{ $user->exists ? 'Edit Profil Redaksi' : 'Tambah Editor Baru' }}</h1>
    </div>

    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" enctype="multipart/form-data" class="bg-white border border-slate-200 rounded-xl p-6 space-y-5">
        @csrf
        @if($user->exists)
            @method('PUT')
        @endif

        <div x-data="{ previewUrl: @js($user->avatar ? asset('storage/' . $user->avatar) : null) }" class="flex items-center gap-4 pb-4 border-b border-slate-100">
            <div class="w-16 h-16 rounded-lg bg-navy-900 text-white font-serif font-bold text-xl flex items-center justify-center overflow-hidden shrink-0 border border-slate-200">
                <template x-if="previewUrl">
                    <img :src="previewUrl" alt="Preview logo editor" class="w-full h-full object-cover">
                </template>
                <template x-if="!previewUrl">
                    <span>{{ $user->exists ? strtoupper(substr($user->name, 0, 1)) : 'E' }}</span>
                </template>
            </div>
            <div class="flex-1">
                <label for="avatar" class="block text-sm font-semibold text-slate-700 mb-1">Logo / Foto Editor</label>
                <input
                    type="file"
                    id="avatar"
                    name="avatar"
                    accept="image/jpeg,image/png,image/webp"
                    @change="if ($event.target.files[0]) { const r = new FileReader(); r.onload = e => previewUrl = e.target.result; r.readAsDataURL($event.target.files[0]); }"
                    class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-navy-50 file:text-navy-800 hover:file:bg-navy-100"
                >
                <p class="mt-1 text-xs text-slate-400">JPG, PNG, atau WebP maks. 2 MB. Ditampilkan di halaman login & profil editor.</p>
                @error('avatar')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="username" class="block text-sm font-semibold text-slate-700 mb-1">Username Login <span class="text-red-500">*</span></label>
                <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
                @error('username')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email Resmi <span class="text-red-500">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                Kata Sandi {!! $user->exists ? '<span class="text-xs font-normal text-slate-400">(Kosongkan jika tidak ingin mengubah)</span>' : '<span class="text-red-500">*</span>' !!}
            </label>
            <input type="password" id="password" name="password" {{ $user->exists ? '' : 'required' }} class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
            @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-1">Kategori Khusus Editor</label>
            <select id="category_id" name="category_id" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-navy-700 focus:outline-none">
                <option value="">-- Semua Tulisan Penulis --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $user->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-slate-400">Jika dipilih, halaman publik editor ini hanya menampilkan berita dari kategori tersebut.</p>
            @error('category_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="bio" class="block text-sm font-semibold text-slate-700 mb-1">Biografi Singkat Redaksi</label>
            <textarea id="bio" name="bio" rows="3" placeholder="Contoh: Editor Rubrik Prestasi dan Kegiatan Siswa..." class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">{{ old('bio', $user->bio) }}</textarea>
        </div>

        <div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $user->is_featured)) class="rounded border-slate-300 text-navy-800 focus:ring-navy-700">
                <span class="font-medium">Tampilkan di Daftar Editor Terpilih (Homepage)</span>
            </label>
        </div>

        <div class="pt-2">
            <button type="submit" class="bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition cursor-pointer">
                Simpan Data Akun
            </button>
        </div>
    </form>
</div>
@endsection
