<?php

namespace App\Http\Controllers\Panel\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManageUsersController extends Controller
{
    /**
     * List users with advanced search, role, and status filters.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $roleFilter = (string) $request->query('role', 'all');
        $statusFilter = (string) $request->query('status', 'active');

        if (! in_array($roleFilter, ['all', 'super_admin', 'pembina', 'pengurus', 'anggota'], true)) {
            $roleFilter = 'all';
        }
        if (! in_array($statusFilter, ['active', 'pending', 'rejected', 'all'], true)) {
            $statusFilter = 'active';
        }

        $users = $this->filteredQuery($search, $roleFilter, $statusFilter)
            ->orderByRaw("CASE role WHEN 'super_admin' THEN 1 WHEN 'pembina' THEN 2 WHEN 'pengurus' THEN 3 ELSE 4 END")
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('panel.admin.kelola-pengurus', [
            'users' => $users,
            'search' => $search,
            'roleFilter' => $roleFilter,
            'statusFilter' => $statusFilter,
            'counts' => [
                'active' => User::where('status', 'active')->count(),
                'pending' => User::where('status', 'pending')->count(),
                'rejected' => User::where('status', 'rejected')->count(),
            ],
        ]);
    }

    /**
     * Export filtered users list to UTF-8 BOM CSV for Excel compatibility.
     */
    public function export(Request $request): StreamedResponse
    {
        $search = trim((string) $request->query('q', ''));
        $roleFilter = (string) $request->query('role', 'all');
        $statusFilter = (string) $request->query('status', 'active');

        if (! in_array($roleFilter, ['all', 'super_admin', 'pembina', 'pengurus', 'anggota'], true)) {
            $roleFilter = 'all';
        }
        if (! in_array($statusFilter, ['active', 'pending', 'rejected', 'all'], true)) {
            $statusFilter = 'active';
        }

        $users = $this->filteredQuery($search, $roleFilter, $statusFilter)
            ->orderByRaw("CASE role WHEN 'super_admin' THEN 1 WHEN 'pembina' THEN 2 WHEN 'pengurus' THEN 3 ELSE 4 END")
            ->orderBy('name')
            ->get();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Mengekspor data anggota ke CSV (' . $users->count() . ' baris).',
            'created_at' => now(),
        ]);

        $filename = 'data-anggota-mgmp-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($users): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['No', 'Nama Lengkap', 'Email', 'Asal SMK', 'NIP', 'Peran', 'Status', 'Tanggal Daftar']);

            foreach ($users as $index => $user) {
                fputcsv($handle, [
                    $index + 1,
                    $user->name,
                    $user->email,
                    $user->school_name ?? '-',
                    $user->nip ?? '-',
                    $user->role,
                    $user->status,
                    $user->created_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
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
            'role' => ['required', 'in:pembina,pengurus,anggota'],
        ]);

        $newRole = $validated['role'];
        if ($user->role === $newRole) {
            return back()->with('error', 'Peran pengguna sudah sesuai.');
        }

        $user->update(['role' => $newRole]);

        $actionText = "Mengubah peran {$user->name} menjadi " . ucfirst($newRole) . '.';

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

    /**
     * Reset a member/pengurus/pembina password by super admin.
     */
    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Untuk mengganti kata sandi Anda sendiri, gunakan menu Profil Saya.');
        }

        if ($user->role === 'super_admin') {
            return back()->with('error', 'Kata sandi sesama Super Admin tidak dapat direset dari halaman ini.');
        }

        $validated = $request->validate([
            'new_password' => ['nullable', 'string', 'min:8', 'max:100'],
        ], [
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $plainPassword = trim((string) ($validated['new_password'] ?? ''));
        if ($plainPassword === '') {
            $plainPassword = 'Tikka-' . Str::upper(Str::random(4)) . random_int(10, 99);
        }

        $user->update([
            'password' => Hash::make($plainPassword),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Mereset kata sandi akun {$user->name}.",
            'created_at' => now(),
        ]);

        return back()->with(
            'success',
            "Kata sandi {$user->name} berhasil direset menjadi: {$plainPassword} (harap segera sampaikan ke anggota & sarankan ganti di Profil Saya)."
        );
    }

    /**
     * Build reusable filtered query for both listing and CSV export.
     */
    protected function filteredQuery(string $search, string $roleFilter, string $statusFilter): Builder
    {
        return User::query()
            ->when($statusFilter !== 'all', fn (Builder $q) => $q->where('status', $statusFilter))
            ->when($roleFilter !== 'all', fn (Builder $q) => $q->where('role', $roleFilter))
            ->when($search !== '', function (Builder $q) use ($search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('school_name', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%");
                });
            });
    }
}
