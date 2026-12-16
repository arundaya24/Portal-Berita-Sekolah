@extends('layouts.public')

@section('title', 'Agenda Sekolah — BM3 Newsroom')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12 space-y-12">
    <div class="border-t-2 border-navy-900 border-b border-b-rule py-5">
        <span class="font-mono text-[11px] font-medium uppercase tracking-[0.14em] text-ochre">Kalender Akademik &amp; Kegiatan</span>
        <h1 class="font-serif text-2xl sm:text-3xl font-extrabold text-navy-900 mt-1 tracking-tight">Agenda SMK Bina Mandiri Multimedia</h1>
    </div>

    <!-- Agenda Mendatang -->
    <section>
        <h2 class="font-serif text-xl font-bold text-navy-900 pb-3 border-b border-rule mb-2">Agenda Mendatang</h2>
        <div class="divide-y divide-rule bg-white border border-rule px-5 sm:px-6">
            @forelse($upcomingAgendas as $agenda)
                <div class="py-5 flex flex-col sm:flex-row sm:items-start gap-5">
                    <div class="w-16 py-2 border border-navy-900 bg-paper text-center shrink-0">
                        <span class="block font-mono text-[11px] font-medium uppercase tracking-wider text-ochre">{{ $agenda->event_date->translatedFormat('M') }}</span>
                        <span class="block font-serif text-2xl font-extrabold leading-tight text-navy-900">{{ $agenda->event_date->format('d') }}</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2 font-mono text-xs text-slate-600 mb-1">
                            <span>{{ $agenda->event_date->translatedFormat('l, d F Y') }}</span>
                            @if($agenda->start_time)
                                <span>&bull; {{ \Illuminate\Support\Str::substr($agenda->start_time, 0, 5) }} {{ $agenda->end_time ? '- ' . \Illuminate\Support\Str::substr($agenda->end_time, 0, 5) : '' }} WIB</span>
                            @endif
                        </div>
                        <h3 class="font-serif text-lg font-bold text-navy-900">{{ $agenda->title }}</h3>
                        <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">{{ $agenda->description }}</p>
                        <p class="text-xs font-medium text-slate-500 mt-2">Lokasi: {{ $agenda->location }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 py-10 text-center">Belum ada agenda mendatang yang dijadwalkan.</p>
            @endforelse
        </div>
    </section>

    <!-- Agenda Terlaksana -->
    @if($completedAgendas->isNotEmpty())
        <section>
            <h2 class="font-serif text-xl font-bold text-slate-700 pb-3 border-b border-rule mb-5">Agenda Terlaksana</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($completedAgendas as $agenda)
                    <div class="bg-white border border-rule p-5">
                        <span class="font-mono text-[11px] text-slate-500">{{ $agenda->event_date->translatedFormat('d F Y') }} &bull; {{ $agenda->location }}</span>
                        <h3 class="font-serif font-bold text-base text-navy-900 mt-1">{{ $agenda->title }}</h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">{{ $agenda->description }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
