@extends('layouts.public')

@section('title', 'Agenda Sekolah — BM3 Newsroom')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
    <div class="border-b-2 border-navy-900 pb-4">
        <span class="text-xs font-bold uppercase tracking-widest text-navy-700">Kalender Akademik & Kegiatan</span>
        <h1 class="font-serif text-2xl sm:text-3xl font-bold text-navy-900 mt-1">Agenda SMK Bina Mandiri Multimedia</h1>
    </div>

    <!-- Agenda Mendatang -->
    <section>
        <h2 class="font-serif text-xl font-bold text-navy-900 mb-5">Agenda Mendatang</h2>
        <div class="space-y-4">
            @forelse($upcomingAgendas as $agenda)
                <div class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center gap-5">
                    <div class="w-16 h-16 rounded-xl bg-navy-800 text-white flex flex-col items-center justify-center shrink-0">
                        <span class="text-[11px] font-bold uppercase">{{ $agenda->event_date->translatedFormat('M') }}</span>
                        <span class="font-serif text-2xl font-bold leading-none">{{ $agenda->event_date->format('d') }}</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-navy-700 font-semibold mb-1">
                            <span>{{ $agenda->event_date->translatedFormat('l, d F Y') }}</span>
                            @if($agenda->start_time)
                                <span>&bull; {{ \Illuminate\Support\Str::substr($agenda->start_time, 0, 5) }} {{ $agenda->end_time ? '- ' . \Illuminate\Support\Str::substr($agenda->end_time, 0, 5) : '' }} WIB</span>
                            @endif
                        </div>
                        <h3 class="font-serif text-lg font-bold text-navy-900">{{ $agenda->title }}</h3>
                        <p class="text-sm text-slate-600 mt-1">{{ $agenda->description }}</p>
                        <p class="text-xs font-medium text-slate-500 mt-2">Lokasi: {{ $agenda->location }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 bg-slate-50 border border-slate-200 rounded-xl p-8 text-center">Belum ada agenda mendatang yang dijadwalkan.</p>
            @endforelse
        </div>
    </section>

    <!-- Agenda Terlaksana -->
    @if($completedAgendas->isNotEmpty())
        <section>
            <h2 class="font-serif text-xl font-bold text-slate-700 mb-5">Agenda Terlaksana</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($completedAgendas as $agenda)
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-5">
                        <span class="text-xs text-slate-500">{{ $agenda->event_date->translatedFormat('d F Y') }} &bull; {{ $agenda->location }}</span>
                        <h3 class="font-serif font-bold text-base text-slate-800 mt-1">{{ $agenda->title }}</h3>
                        <p class="text-xs text-slate-600 mt-1.5">{{ $agenda->description }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
