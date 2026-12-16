@extends('layouts.admin')

@section('title', 'Kategori Berita')

@section('content')
<div x-data="{ editModal: false, editId: null, editName: '', editDesc: '' }">
    <div class="mb-6">
        <h1 class="font-serif text-2xl font-bold text-navy-900">Kategori Berita</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola rubrik utama untuk mengelompokkan publikasi berita BM3 Newsroom.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Tambah Kategori -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 h-fit">
            <h2 class="font-serif text-lg font-bold text-navy-900 border-b border-slate-100 pb-3 mb-4">Tambah Kategori</h2>

            <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Kategori <span class="text-red-500">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Contoh: Prestasi Siswa"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20"
                    >
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Singkat</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        placeholder="Keterangan singkat ruang lingkup rubrik..."
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold py-2.5 px-4 rounded-lg transition cursor-pointer">
                    Simpan Kategori
                </button>
            </form>
        </div>

        <!-- Tabel Daftar Kategori -->
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-5">Nama & Slug</th>
                            <th class="py-3.5 px-5">Deskripsi</th>
                            <th class="py-3.5 px-5 text-center">Berita</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($categories as $category)
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-3.5 px-5">
                                    <p class="font-semibold text-navy-900">{{ $category->name }}</p>
                                    <p class="text-xs text-slate-400 font-mono">/{{ $category->slug }}</p>
                                </td>
                                <td class="py-3.5 px-5 text-slate-600 max-w-xs">
                                    {{ $category->description ?: '—' }}
                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-navy-50 text-navy-800">
                                        {{ $category->articles_count }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <button
                                        type="button"
                                        @click="editModal = true; editId = {{ $category->id }}; editName = @js($category->name); editDesc = @js($category->description ?? '')"
                                        class="text-xs font-semibold text-navy-700 hover:text-navy-900 mr-3 cursor-pointer"
                                    >
                                        Edit
                                    </button>

                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-500">Belum ada kategori berita.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Edit Kategori -->
    <div
        x-show="editModal"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
        role="dialog"
        aria-modal="true"
    >
        <div @click.outside="editModal = false" class="bg-white rounded-xl border border-slate-200 max-w-md w-full p-6 shadow-lg">
            <h3 class="font-serif text-lg font-bold text-navy-900 mb-4">Edit Kategori</h3>
            <form :action="'/admin/categories/' + editId" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Kategori</label>
                    <input type="text" name="name" x-model="editName" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi</label>
                    <textarea name="description" x-model="editDesc" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-semibold bg-navy-800 hover:bg-navy-900 text-white rounded-lg cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
