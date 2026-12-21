<?php

namespace App\Http\Controllers\Panel\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ManageUsersController extends Controller
{
    /**
     * List all active users for role management.
     */
    public function index(): View
    {
        $users = User::where('status', 'active')
            ->orderByRaw("CASE role WHEN 'super_admin' THEN 1 WHEN 'pengurus' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->paginate(15);

        return view('panel.admin.kelola-pengurus', [
            'users' => $users,
        ]);
    }

    /**
     * Promote anggota to pengurus or demote pengurus to anggota.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        if ($user->role === 'super_admin') {
            return back()->with('error', 'Peran Super Admin tidak dapat diubah dari halaman ini.');
        }

        $validated = $request->validate([
            'role' => ['required', 'in:pengurus,anggota'],
        ]);

        $newRole = $validated['role'];
        if ($user->role === $newRole) {
            return back()->with('error', 'Peran pengguna sudah sesuai.');
        }

        $user->update(['role' => $newRole]);

        $actionText = $newRole === 'pengurus'
            ? "Menaikkan peran {$user->name} menjadi pengurus."
            : "Menurunkan peran {$user->name} menjadi anggota.";

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $actionText,
            'created_at' => now(),
        ]);

        return back()->with('success', "Peran {$user->name} berhasil diubah menjadi " . ucfirst($newRole) . '.');
    }

    /**
     * Delete a user account (super admin cannot delete their own account).
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $name = $user->name;
        $user->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Menghapus akun pengguna: {$name}.",
            'created_at' => now(),
        ]);

        Cache::forget('public.home.stats');

        return back()->with('success', "Akun {$name} berhasil dihapus.");
    }
}
