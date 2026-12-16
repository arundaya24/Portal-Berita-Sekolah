@extends('layouts.admin')

@section('title', 'Agenda Sekolah')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="font-serif text-2xl font-bold text-navy-900">Agenda Sekolah</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola jadwal kegiatan akademik dan acara resmi SMK Bina Mandiri Multimedia.</p>
    </div>

    <a href="{{ route('admin.agendas.create') }}" class="inline-flex items-center justify-center bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition">
        + Tambah Agenda
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-5">Tanggal & Waktu</th>
                    <th class="py-3.5 px-5">Kegiatan & Lokasi</th>
                    <th class="py-3.5 px-5">Status</th>
                    <th class="py-3.5 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($agendas as $agenda)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <p class="font-semibold text-navy-900">{{ $agenda->event_date->translatedFormat('d M Y') }}</p>
                            @if($agenda->start_time)
                                <p class="text-xs text-slate-500">{{ Str::substr($agenda->start_time, 0, 5) }} {{ $agenda->end_time ? '- ' . Str::substr($agenda->end_time, 0, 5) : '' }} WIB</p>
                            @endif
                        </td>
                        <td class="py-3.5 px-5">
                            <p class="font-semibold text-slate-900">{{ $agenda->title }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $agenda->location }}</p>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            @if($agenda->status === 'upcoming')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-navy-50 text-navy-800 border border-navy-100">Mendatang</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">Terlaksana</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <a href="{{ route('admin.agendas.edit', $agenda) }}" class="text-xs font-semibold text-navy-700 hover:text-navy-900 mr-3">Edit</a>
                            <form method="POST" action="{{ route('admin.agendas.destroy', $agenda) }}" class="inline" onsubmit="return confirm('Hapus agenda ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-10 text-center text-slate-500">Belum ada data agenda sekolah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($agendas->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $agendas->links() }}</div>
    @endif
</div>
@endsection
