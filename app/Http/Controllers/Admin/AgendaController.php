<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Agenda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function index(): View
    {
        $agendas = Agenda::orderBy('event_date', 'desc')->paginate(10);
        return view('admin.agendas.index', compact('agendas'));
    }

    public function create(): View
    {
        return view('admin.agendas.form', ['agenda' => new Agenda()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAgenda($request);

        $agenda = Agenda::create([
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'description' => $validated['description'],
            'event_date' => $validated['event_date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'location' => $validated['location'],
            'status' => $validated['status'],
        ]);

        ActivityLog::record('create_agenda', 'Menambahkan agenda sekolah: ' . $agenda->title, $agenda);

        return redirect()->route('admin.agendas.index')
            ->with('success', 'Agenda sekolah berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda): View
    {
        return view('admin.agendas.form', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda): RedirectResponse
    {
        $validated = $this->validateAgenda($request);

        $slug = $agenda->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $agenda->id)
            : $agenda->slug;

        $agenda->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
            'event_date' => $validated['event_date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'location' => $validated['location'],
            'status' => $validated['status'],
        ]);

        ActivityLog::record('update_agenda', 'Memperbarui agenda sekolah: ' . $agenda->title, $agenda);

        return redirect()->route('admin.agendas.index')
            ->with('success', 'Agenda sekolah berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda): RedirectResponse
    {
        $title = $agenda->title;
        $agenda->delete();

        ActivityLog::record('delete_agenda', 'Menghapus agenda sekolah: ' . $title);

        return redirect()->route('admin.agendas.index')
            ->with('success', 'Agenda "' . $title . '" berhasil dihapus.');
    }

    private function validateAgenda(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:1000'],
            'event_date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'location' => ['required', 'string', 'max:150'],
            'status' => ['required', Rule::in(['upcoming', 'completed'])],
        ], [
            'title.required' => 'Judul kegiatan wajib diisi.',
            'description.required' => 'Deskripsi kegiatan wajib diisi.',
            'event_date.required' => 'Tanggal pelaksanaan wajib dipilih.',
            'location.required' => 'Lokasi kegiatan wajib diisi.',
        ]);
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 2;

        while (
            Agenda::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
