<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Member\MemberCardController;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberDirectoryController extends Controller
{
    /**
     * Display all registered members for pengurus, pembina, and super_admin.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', 'all');
        $roleFilter = (string) $request->query('role', 'all');

        if (! in_array($statusFilter, ['all', 'active', 'pending', 'rejected'], true)) {
            $statusFilter = 'all';
        }
        if (! in_array($roleFilter, ['all', 'super_admin', 'pembina', 'pengurus', 'anggota'], true)) {
            $roleFilter = 'all';
        }

        $members = User::query()
            ->withCount(['resources', 'eventAttendances'])
            ->when($statusFilter !== 'all', fn (Builder $q) => $q->where('status', $statusFilter))
            ->when($roleFilter !== 'all', fn (Builder $q) => $q->where('role', $roleFilter))
            ->when($search !== '', function (Builder $q) use ($search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('school_name', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("CASE status WHEN 'active' THEN 1 WHEN 'pending' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => User::count(),
            'active' => User::where('status', 'active')->count(),
            'pending' => User::where('status', 'pending')->count(),
            'rejected' => User::where('status', 'rejected')->count(),
        ];

        return view('panel.anggota.index', [
            'members' => $members,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'roleFilter' => $roleFilter,
            'counts' => $counts,
        ]);
    }

    /**
     * Preview and print an active member's digital ID card from the panel.
     */
    public function showCard(User $user): View
    {
        abort_if($user->status !== 'active', 404, 'Kartu anggota hanya tersedia untuk akun yang berstatus aktif.');

        $memberCode = MemberCardController::formatMemberCode($user);
        $verifyUrl = route('verifikasi-kartu', ['code' => $memberCode]);

        return view('member.kartu.index', [
            'user' => $user,
            'memberCode' => $memberCode,
            'verifyUrl' => $verifyUrl,
            'layout' => 'layouts.panel',
            'isPreviewMode' => true,
        ]);
    }
}
