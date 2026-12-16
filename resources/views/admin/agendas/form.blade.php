@extends('layouts.admin')

@section('title', $agenda->exists ? 'Edit Agenda' : 'Tambah Agenda')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('admin.agendas.index') }}" class="text-xs font-semibold text-slate-500 hover:text-navy-800">&larr; Kembali ke Daftar Agenda</a>
        <h1 class="font-serif text-2xl font-bold text-navy-900 mt-1">{{ $agenda->exists ? 'Edit Agenda Sekolah' : 'Tambah Agenda Sekolah' }}</h1>
    </div>

    <form method="POST" action="{{ $agenda->exists ? route('admin.agendas.update', $agenda) : route('admin.agendas.store') }}" class="bg-white border border-slate-200 rounded-xl p-6 space-y-5">
        @csrf
        @if($agenda->exists)
            @method('PUT')
        @endif

        <div>
            <label for="title" class="block text-sm font-semibold text-slate-700 mb-1">Judul Kegiatan <span class="text-red-500">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $agenda->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
            @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="event_date" class="block text-sm font-semibold text-slate-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" id="event_date" name="event_date" value="{{ old('event_date', $agenda->event_date?->format('Y-m-d')) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
                @error('event_date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="start_time" class="block text-sm font-semibold text-slate-700 mb-1">Jam Mulai</label>
                <input type="time" id="start_time" name="start_time" value="{{ old('start_time', $agenda->start_time ? Str::substr($agenda->start_time, 0, 5) : '') }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
            </div>
            <div>
                <label for="end_time" class="block text-sm font-semibold text-slate-700 mb-1">Jam Selesai</label>
                <input type="time" id="end_time" name="end_time" value="{{ old('end_time', $agenda->end_time ? Str::substr($agenda->end_time, 0, 5) : '') }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="location" class="block text-sm font-semibold text-slate-700 mb-1">Lokasi Kegiatan <span class="text-red-500">*</span></label>
                <input type="text" id="location" name="location" value="{{ old('location', $agenda->location) }}" required placeholder="Contoh: Aula Utama BM3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
                @error('location')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="status" class="block text-sm font-semibold text-slate-700 mb-1">Status</label>
                <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">
                    <option value="upcoming" @selected(old('status', $agenda->status) === 'upcoming')>Mendatang</option>
                    <option value="completed" @selected(old('status', $agenda->status) === 'completed')>Terlaksana</option>
                </select>
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Kegiatan <span class="text-red-500">*</span></label>
            <textarea id="description" name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-navy-700 focus:outline-none">{{ old('description', $agenda->description) }}</textarea>
            @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="pt-2">
            <button type="submit" class="bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition cursor-pointer">
                Simpan Agenda
            </button>
        </div>
    </form>
</div>
@endsection
