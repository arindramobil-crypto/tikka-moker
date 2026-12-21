<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class UserVerificationController extends Controller
{
    /**
     * Display pending users awaiting verification.
     */
    public function index(): View
    {
        $pendingUsers = User::where('status', 'pending')
            ->latest()
            ->paginate(12);

        return view('panel.verifikasi-user.index', [
            'pendingUsers' => $pendingUsers,
        ]);
    }

    /**
     * Approve or reject a pending user account.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
        ]);

        if ($user->status !== 'pending') {
            return back()->with('error', 'Akun ini sudah diproses sebelumnya.');
        }

        $schoolLabel = $user->school_name ?: 'Tanpa Asal Sekolah';

        if ($validated['action'] === 'approve') {
            $user->update([
                'status' => 'active',
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);

            $logText = "Menyetujui akun {$user->name} dari {$schoolLabel}.";
            $flashText = "Akun {$user->name} berhasil disetujui dan kini aktif.";
        } else {
            $user->update([
                'status' => 'rejected',
            ]);

            $logText = "Menolak akun {$user->name} dari {$schoolLabel}.";
            $flashText = "Pendaftaran akun {$user->name} telah ditolak.";
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $logText,
            'created_at' => now(),
        ]);

        Cache::forget('public.home.stats');

        return redirect()
            ->route('panel.verifikasi-user.index')
            ->with('success', $flashText);
    }
}
