<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\EventAttendance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Public list of published MGMP events/agenda.
     */
    public function index(): View
    {
        $events = Event::withCount('attendances')
            ->where('is_published', true)
            ->orderByDesc('event_date')
            ->paginate(9);

        return view('public.agenda.index', [
            'events' => $events,
        ]);
    }

    /**
     * Public detail page for an event with optional check-in status.
     */
    public function show(string $slug): View
    {
        $event = Event::withCount('attendances')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $myAttendance = null;
        if (Auth::check()) {
            $myAttendance = EventAttendance::where('event_id', $event->id)
                ->where('user_id', Auth::id())
                ->first();
        }

        return view('public.agenda.show', [
            'event' => $event,
            'myAttendance' => $myAttendance,
        ]);
    }

    /**
     * Submit member attendance check-in for an open event.
     */
    public function attend(Request $request, Event $event): RedirectResponse
    {
        if (! $event->is_published || ! $event->is_attendance_open) {
            return back()->with('error', 'Daftar hadir untuk kegiatan ini sedang ditutup.');
        }

        $user = Auth::user();

        $existing = EventAttendance::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return back()->with('success', 'Anda sudah tercatat hadir pada kegiatan ini.');
        }

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $sequence = EventAttendance::where('event_id', $event->id)->count() + 1;
        $year = $event->event_date?->format('Y') ?? date('Y');
        $prefix = strtoupper(trim($event->certificate_code_prefix ?: 'MGMP-MJK'));
        $certificateNumber = sprintf(
            '%s/%s/%03d-%04d',
            $prefix,
            $year,
            $event->id,
            $sequence
        );

        // Guarantee uniqueness if concurrent check-ins happen
        while (EventAttendance::where('certificate_number', $certificateNumber)->exists()) {
            $sequence++;
            $certificateNumber = sprintf('%s/%s/%03d-%04d', $prefix, $year, $event->id, $sequence);
        }

        EventAttendance::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'certificate_number' => $certificateNumber,
            'notes' => $validated['notes'] ?? null,
            'attended_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => "Mengisi daftar hadir kegiatan: {$event->title}.",
            'created_at' => now(),
        ]);

        return back()->with('success', 'Kehadiran Anda berhasil dicatat! E-Sertifikat sudah siap dicetak.');
    }

    /**
     * List the authenticated member's certificates from attended events.
     */
    public function myCertificates(): View
    {
        $attendances = EventAttendance::with('event')
            ->where('user_id', Auth::id())
            ->latest('attended_at')
            ->paginate(12);

        return view('member.sertifikat.index', [
            'attendances' => $attendances,
        ]);
    }

    /**
     * Render a print-ready A4 landscape E-Sertifikat page.
     */
    public function printCertificate(EventAttendance $attendance): View
    {
        $user = Auth::user();
        $isManager = in_array($user->role, ['super_admin', 'pengurus', 'pembina'], true);

        abort_if($attendance->user_id !== $user->id && ! $isManager, 403, 'Anda hanya dapat mencetak sertifikat milik Anda sendiri.');

        $attendance->load(['event', 'user']);

        return view('member.sertifikat.cetak', [
            'attendance' => $attendance,
        ]);
    }
}
