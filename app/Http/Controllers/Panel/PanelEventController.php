<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PanelEventController extends Controller
{
    public function index(): View
    {
        $events = Event::withCount('attendances')
            ->orderByDesc('event_date')
            ->paginate(10);

        return view('panel.agenda.index', [
            'events' => $events,
        ]);
    }

    public function create(): View
    {
        return view('panel.agenda.form', [
            'event' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'event_date' => ['required', 'date'],
            'start_time' => ['nullable', 'string', 'max:10'],
            'end_time' => ['nullable', 'string', 'max:10'],
            'location' => ['nullable', 'string', 'max:255'],
            'certificate_code_prefix' => ['nullable', 'string', 'max:30'],
            'is_attendance_open' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Nama kegiatan wajib diisi.',
            'event_date.required' => 'Tanggal kegiatan wajib diisi.',
        ]);

        $event = Event::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'description' => $validated['description'] ?? null,
            'event_date' => $validated['event_date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'location' => $validated['location'] ?? null,
            'certificate_code_prefix' => strtoupper(trim($validated['certificate_code_prefix'] ?: 'MGMP-MJK')),
            'is_attendance_open' => $request->boolean('is_attendance_open'),
            'is_published' => $request->boolean('is_published'),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Membuat agenda kegiatan: {$event->title}.",
            'created_at' => now(),
        ]);

        return redirect()
            ->route('panel.agenda.index')
            ->with('success', 'Agenda kegiatan berhasil ditambahkan.');
    }

    public function edit(Event $event): View
    {
        return view('panel.agenda.form', [
            'event' => $event,
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'event_date' => ['required', 'date'],
            'start_time' => ['nullable', 'string', 'max:10'],
            'end_time' => ['nullable', 'string', 'max:10'],
            'location' => ['nullable', 'string', 'max:255'],
            'certificate_code_prefix' => ['nullable', 'string', 'max:30'],
            'is_attendance_open' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Nama kegiatan wajib diisi.',
            'event_date.required' => 'Tanggal kegiatan wajib diisi.',
        ]);

        $slug = $event->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $event->id)
            : $event->slug;

        $event->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'event_date' => $validated['event_date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'location' => $validated['location'] ?? null,
            'certificate_code_prefix' => strtoupper(trim($validated['certificate_code_prefix'] ?: 'MGMP-MJK')),
            'is_attendance_open' => $request->boolean('is_attendance_open'),
            'is_published' => $request->boolean('is_published'),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Memperbarui agenda kegiatan: {$event->title}.",
            'created_at' => now(),
        ]);

        return redirect()
            ->route('panel.agenda.index')
            ->with('success', 'Agenda kegiatan berhasil diperbarui.');
    }

    public function toggleAttendance(Event $event): RedirectResponse
    {
        $newState = ! $event->is_attendance_open;
        $event->update(['is_attendance_open' => $newState]);

        $statusLabel = $newState ? 'membuka' : 'menutup';
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => ucfirst($statusLabel) . " presensi kegiatan: {$event->title}.",
            'created_at' => now(),
        ]);

        return back()->with('success', 'Daftar hadir berhasil ' . ($newState ? 'dibuka.' : 'ditutup.'));
    }

    public function attendees(Event $event): View
    {
        $attendances = $event->attendances()
            ->with('user')
            ->latest('attended_at')
            ->paginate(25);

        return view('panel.agenda.peserta', [
            'event' => $event,
            'attendances' => $attendances,
        ]);
    }

    public function exportAttendees(Event $event): StreamedResponse
    {
        $attendances = $event->attendances()
            ->with('user')
            ->orderBy('attended_at')
            ->get();

        $filename = 'presensi-' . Str::slug($event->title) . '.csv';

        return response()->streamDownload(function () use ($attendances): void {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel opening
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['No', 'Nama Lengkap', 'Email', 'Asal SMK', 'NIP', 'No. Sertifikat', 'Waktu Hadir', 'Catatan']);

            foreach ($attendances as $index => $row) {
                fputcsv($handle, [
                    $index + 1,
                    $row->user->name ?? '-',
                    $row->user->email ?? '-',
                    $row->user->school_name ?? '-',
                    $row->user->nip ?? '-',
                    $row->certificate_number,
                    $row->attended_at?->format('Y-m-d H:i:s'),
                    $row->notes ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(Event $event): RedirectResponse
    {
        $title = $event->title;
        $event->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Menghapus agenda kegiatan: {$title}.",
            'created_at' => now(),
        ]);

        return redirect()
            ->route('panel.agenda.index')
            ->with('success', "Agenda \"{$title}\" berhasil dihapus.");
    }

    protected function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'agenda';
        $slug = $base;
        $counter = 2;

        while (
            Event::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
