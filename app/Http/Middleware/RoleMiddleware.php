<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = $request->user();

        if ($user->status !== 'active') {
            $status = $user->status;

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = match ($status) {
                'pending' => 'Akun Anda masih menunggu verifikasi dari pengurus MGMP. Silakan coba masuk kembali setelah akun disetujui.',
                'rejected' => 'Pendaftaran akun Anda ditolak oleh pengurus MGMP. Silakan hubungi sekretariat untuk informasi lebih lanjut.',
                default => 'Akun Anda saat ini tidak aktif. Silakan hubungi pengurus MGMP.',
            };

            return redirect()->route('login')->withErrors([
                'email' => $message,
            ]);
        }

        if (! empty($roles) && ! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuka halaman ini.');
        }

        return $next($request);
    }
}
