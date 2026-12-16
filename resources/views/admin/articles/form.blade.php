@extends('layouts.admin')

@section('title', $article->exists ? 'Sunting Berita' : 'Tulis Berita Baru')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-slate-500 hover:text-navy-800">&larr; Kembali ke Daftar Berita</a>
        <h1 class="font-serif text-2xl font-bold text-navy-900 mt-1">
            {{ $article->exists ? 'Sunting Berita' : 'Tulis Berita Baru' }}
        </h1>
    </div>
</div>

<form
    method="POST"
    action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
    enctype="multipart/form-data"
    class="grid grid-cols-1 lg:grid-cols-3 gap-6"
>
    @csrf
    @if($article->exists)
        @method('PUT')
    @endif

    <!-- Kolom Utama Naskah -->
    <div class="lg:col-span-2 space-y-5 bg-white border border-slate-200 rounded-xl p-6">
        <div>
            <label for="title" class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Berita <span class="text-red-500">*</span></label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $article->title) }}"
                required
                placeholder="Masukkan judul berita yang informatif dan lugas..."
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-base font-serif text-slate-900 focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20"
            >
            @error('title')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="excerpt" class="block text-sm font-semibold text-slate-700 mb-1.5">Ringkasan / Teras Berita <span class="text-red-500">*</span></label>
            <textarea
                id="excerpt"
                name="excerpt"
                rows="3"
                required
                placeholder="Tulis ringkasan singkat 1-2 kalimat untuk pratinjau berita dan deskripsi SEO..."
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20"
            >{{ old('excerpt', $article->excerpt) }}</textarea>
            @error('excerpt')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="content" class="block text-sm font-semibold text-slate-700 mb-1.5">Isi Lengkap Berita <span class="text-red-500">*</span></label>
            <textarea
                id="content"
                name="content"
                rows="14"
                required
                placeholder="Tulis isi lengkap berita di sini..."
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm leading-relaxed text-slate-800 focus:border-navy-700 focus:outline-none focus:ring-2 focus:ring-navy-700/20"
            >{{ old('content', $article->content) }}</textarea>
            <p class="mt-1 text-xs text-slate-400">Tips: Pisahkan antarparagraf dengan baris kosong agar nyaman dibaca.</p>
            @error('content')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Kolom Pengaturan Publikasi -->
    <div class="space-y-5">
        <div class="bg-white border border-slate-200 rounded-xl p-6 space-y-4">
            <h2 class="font-serif text-base font-bold text-navy-900 border-b border-slate-100 pb-3">Pengaturan Publikasi</h2>

            <div>
                <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori Rubrik <span class="text-red-500">*</span></label>
                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-navy-700 focus:outline-none"
                >
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $article->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-semibold text-slate-700 mb-1.5">Status Publikasi</label>
                <select
                    id="status"
                    name="status"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-navy-700 focus:outline-none"
                >
                    <option value="draft" @selected(old('status', $article->status) === 'draft')>Simpan sebagai Draf</option>
                    <option value="published" @selected(old('status', $article->status) === 'published')>Terbitkan Sekarang</option>
                </select>
            </div>

            @if(auth()->user()->isAdmin())
                <div class="pt-1">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                        <input
                            type="checkbox"
                            name="is_featured"
                            value="1"
                            @checked(old('is_featured', $article->is_featured))
                            class="rounded border-slate-300 text-navy-800 focus:ring-navy-700"
                        >
                        <span class="font-medium">Tandai sebagai Berita Pilihan</span>
                    </label>
                </div>
            @endif

            <div class="pt-2">
                <button type="submit" class="w-full bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold py-2.5 px-4 rounded-lg transition cursor-pointer">
                    {{ $article->exists ? 'Simpan Perubahan' : 'Simpan Berita' }}
                </button>
            </div>
        </div>

        <div x-data="{ previewUrl: @js($article->thumbnail ? asset('storage/' . $article->thumbnail) : null) }" class="bg-white border border-slate-200 rounded-xl p-6 space-y-3">
            <h2 class="font-serif text-base font-bold text-navy-900 border-b border-slate-100 pb-3">Gambar Sampul (Thumbnail)</h2>

            <template x-if="previewUrl">
                <img :src="previewUrl" alt="Pratinjau gambar sampul" class="w-full h-40 object-cover rounded-lg border border-slate-200">
            </template>

            <div>
                <input
                    type="file"
                    id="thumbnail"
                    name="thumbnail"
                    accept="image/jpeg,image/png,image/webp"
                    @change="if ($event.target.files[0]) { const r = new FileReader(); r.onload = e => previewUrl = e.target.result; r.readAsDataURL($event.target.files[0]); }"
                    class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-navy-50 file:text-navy-800 hover:file:bg-navy-100"
                >
                <p class="mt-1.5 text-xs text-slate-400">Format: JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                @error('thumbnail')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</form>
@endsection
