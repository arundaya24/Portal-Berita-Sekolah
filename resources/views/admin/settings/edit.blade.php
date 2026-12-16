@extends('layouts.admin')

@section('title', 'Pengaturan Website & Media Sosial')

@section('content')
<div class="mb-6">
    <h1 class="font-serif text-2xl font-bold text-navy-900">Pengaturan Website & Media Sosial</h1>
    <p class="text-sm text-slate-500 mt-1">Ubah identitas utama portal BM3 Newsroom serta tautan kanal media sosial resmi sekolah.</p>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}" class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
    @csrf
    @method('PUT')

    <!-- Identitas Website -->
    <div class="bg-white border border-slate-200 rounded-xl p-6 space-y-4">
        <h2 class="font-serif text-lg font-bold text-navy-900 border-b border-slate-100 pb-3">Identitas Portal Berita</h2>

        <div>
            <label for="site_name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Portal <span class="text-red-500">*</span></label>
            <input type="text" id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
            @error('site_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="site_tagline" class="block text-sm font-semibold text-slate-700 mb-1">Slogan / Tagline <span class="text-red-500">*</span></label>
            <input type="text" id="site_tagline" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline']) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
            @error('site_tagline')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="site_description" class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Portal (SEO Meta) <span class="text-red-500">*</span></label>
            <textarea id="site_description" name="site_description" rows="3" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">{{ old('site_description', $settings['site_description']) }}</textarea>
            @error('site_description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="school_address" class="block text-sm font-semibold text-slate-700 mb-1">Alamat Sekolah <span class="text-red-500">*</span></label>
            <input type="text" id="school_address" name="school_address" value="{{ old('school_address', $settings['school_address']) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
            @error('school_address')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <!-- Tautan Media Sosial -->
    <div class="bg-white border border-slate-200 rounded-xl p-6 space-y-4">
        <h2 class="font-serif text-lg font-bold text-navy-900 border-b border-slate-100 pb-3">Tautan Media Sosial (Footer)</h2>

        <div>
            <label for="twitter_url" class="block text-sm font-semibold text-slate-700 mb-1">URL Twitter / X</label>
            <input type="url" id="twitter_url" name="twitter_url" value="{{ old('twitter_url', $settings['twitter_url']) }}" placeholder="https://twitter.com..." class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
            @error('twitter_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="facebook_url" class="block text-sm font-semibold text-slate-700 mb-1">URL Facebook</label>
            <input type="url" id="facebook_url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']) }}" placeholder="https://facebook.com..." class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
            @error('facebook_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="instagram_url" class="block text-sm font-semibold text-slate-700 mb-1">URL Instagram</label>
            <input type="url" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}" placeholder="https://instagram.com..." class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
            @error('instagram_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="pt-3 border-t border-slate-100">
            <button type="submit" class="w-full bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition cursor-pointer">
                Simpan Semua Pengaturan
            </button>
        </div>
    </div>
</form>
@endsection
