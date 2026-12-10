<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\SecurityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'username' => strtolower($validated['username']),
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectBasedOnRole($user)
            ->with('success', 'Pendaftaran berhasil! Selamat datang di NiagaTrack, '.$user->name.' ('.strtoupper($user->role).').');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $loginInput = $request->validated('login');
        $password = $request->validated('password');
        $remember = $request->boolean('remember');

        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$fieldType => $loginInput, 'password' => $password], $remember)) {
            $user = Auth::user();

            if (! $user->is_active) {
                SecurityLogger::record(
                    'WARNING',
                    'Percobaan login ditolak: Akun '.$user->username.' berstatus nonaktif.',
                    null,
                    $request,
                    'AUTH'
                );

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'login' => 'Akun Anda dinonaktifkan oleh Administrator NiagaTrack.',
                ])->withInput($request->only('login'));
            }

            $request->session()->regenerate();

            return $this->redirectBasedOnRole($user)
                ->with('success', 'Selamat datang kembali, '.$user->name.' ('.strtoupper($user->role).')!');
        }

        SecurityLogger::record(
            'WARNING',
            'Percobaan login gagal untuk kredensial: '.mb_substr((string) $loginInput, 0, 100),
            null,
            $request,
            'AUTH'
        );

        return back()->withErrors([
            'login' => 'Kombinasi Username/Email dan Password tidak cocok.',
        ])->withInput($request->only('login'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Anda telah berhasil keluar dari sistem NiagaTrack.');
    }

    private function redirectBasedOnRole($user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->intended(route('dashboard')),
            'kasir' => redirect()->intended(route('pos.index')),
            'gudang' => redirect()->intended(route('warehouse.index')),
            'kurir' => redirect()->intended(route('courier.index')),
            default => redirect()->intended(route('dashboard')),
        };
    }
}
