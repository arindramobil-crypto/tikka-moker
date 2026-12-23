<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->status === 'active') {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.'])
                ->onlyInput('email');
        }

        $user = Auth::user();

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

            return back()
                ->withErrors(['email' => $message])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'Login ke sistem.',
            'created_at' => now(),
        ]);

        return $this->redirectByRole($user, useIntended: true);
    }

    /**
     * Show the registration form.
     */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->status === 'active') {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.register');
    }

    /**
     * Handle a registration request for a new teacher/member.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'school_name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar.',
            'school_name.required' => 'Asal SMK wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'school_name' => $validated['school_name'],
            'nip' => $validated['nip'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'anggota',
            'status' => 'pending',
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'Mendaftar sebagai anggota baru (menunggu verifikasi).',
            'created_at' => now(),
        ]);

        return redirect()->route('login')->with(
            'status',
            'Pendaftaran berhasil! Akun Anda sedang menunggu verifikasi pengurus MGMP sebelum dapat digunakan untuk masuk.'
        );
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Logout dari sistem.',
                'created_at' => now(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with(
            'status',
            'Anda telah berhasil keluar dari sistem.'
        );
    }

    /**
     * Redirect authenticated users based on their role.
     */
    protected function redirectByRole(User $user, bool $useIntended = false): RedirectResponse
    {
        $target = in_array($user->role, ['super_admin', 'pengurus', 'pembina'], true)
            ? route('panel.index')
            : route('dashboard');

        return $useIntended
            ? redirect()->intended($target)
            : redirect()->to($target);
    }
}
