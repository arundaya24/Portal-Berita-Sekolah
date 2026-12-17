@extends('layouts.admin')

@section('title', 'Kelola Editor')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="font-serif text-2xl font-bold text-navy-900">Kelola Tim Redaksi & Editor</h1>
        <p class="text-sm text-slate-500 mt-1">Atur akun editor serta tentukan editor terpilih yang tampil di halaman publik.</p>
    </div>

    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition">
        + Tambah Editor Baru
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-5">Nama & Username</th>
                    <th class="py-3.5 px-5">Role</th>
                    <th class="py-3.5 px-5">Kategori Khusus</th>
                    <th class="py-3.5 px-5 text-center">Berita</th>
                    <th class="py-3.5 px-5 text-center">Editor Terpilih</th>
                    <th class="py-3.5 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach($users as $item)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-navy-900 text-white font-serif font-bold text-sm flex items-center justify-center overflow-hidden shrink-0">
                                    @if($item->avatar)
                                        <img src="{{ asset('storage/' . $item->avatar) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span>{{ strtoupper(substr($item->name, 0, 1)) }}</span>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-semibold text-navy-900">{{ $item->name }}</p>
                                    <p class="text-xs text-slate-500 font-mono">{{ '@' . $item->username }} &bull; {{ $item->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-5 uppercase text-xs font-bold">
                            <span class="px-2.5 py-0.5 rounded {{ $item->isAdmin() ? 'bg-navy-900 text-white' : 'bg-slate-100 text-slate-700' }}">
                                {{ $item->role }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-xs text-slate-600">
                            {{ $item->category?->name ?? '—' }}
                        </td>
                        <td class="py-3.5 px-5 text-center font-semibold text-slate-700">
                            {{ $item->articles_count }}
                        </td>
                        <td class="py-3.5 px-5 text-center">
                            @if($item->is_featured)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Tampil</span>
                            @else
                                <span class="text-xs text-slate-400">Tidak</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <a href="{{ route('admin.users.edit', $item) }}" class="text-xs font-semibold text-navy-700 hover:text-navy-900 mr-3">Edit</a>
                            @if(!$item->isAdmin())
                                <form method="POST" action="{{ route('admin.users.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus akun editor ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
