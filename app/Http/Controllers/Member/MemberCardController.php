<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberCardController extends Controller
{
    /**
     * Format a consistent unique membership number from a User record.
     */
    public static function formatMemberCode(User $user): string
    {
        $year = $user->created_at?->format('Y') ?? date('Y');

        return sprintf('MGMP-MJK-%s-%04d', $year, $user->id);
    }

    /**
     * Display the authenticated user's interactive digital membership card.
     */
    public function show(): View
    {
        $user = Auth::user();
        $memberCode = self::formatMemberCode($user);
        $verifyUrl = route('verifikasi-kartu', ['code' => $memberCode]);
        $layout = in_array($user->role, ['super_admin', 'pengurus', 'pembina'], true)
            ? 'layouts.panel'
            : 'layouts.member';

        return view('member.kartu.index', [
            'user' => $user,
            'memberCode' => $memberCode,
            'verifyUrl' => $verifyUrl,
            'layout' => $layout,
        ]);
    }

    /**
     * Public verification endpoint opened when scanning the membership card QR code.
     */
    public function verify(string $code): View
    {
        $user = null;
        if (preg_match('/^MGMP-MJK-\d{4}-(\d+)$/i', trim($code), $matches)) {
            $id = (int) $matches[1];
            $candidate = User::find($id);
            if ($candidate && strtoupper(self::formatMemberCode($candidate)) === strtoupper(trim($code))) {
                $user = $candidate;
            }
        }

        return view('public.verifikasi-kartu', [
            'code' => strtoupper(trim($code)),
            'user' => $user,
            'isValid' => $user !== null && $user->status === 'active',
        ]);
    }
}
