<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('auth/login', [
            'isLocal' => app()->environment('local'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ]);

        $login = trim((string) $credentials['login']);

        $email = str_contains($login, '@')
            ? $login
            : Student::query()->where('nim', $login)->first()?->user?->email;

        if (! $email || ! Auth::attempt(
            ['email' => $email, 'password' => $credentials['password']],
            $request->boolean('remember')
        )) {
            throw ValidationException::withMessages([
                'login' => 'Email/NIM atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        $user = $request->user();

        if ($user !== null && $user->isMahasiswa() && $user->student === null) {
            $this->logoutWithoutRedirect($request);

            throw ValidationException::withMessages([
                'login' => 'Profil mahasiswa kamu belum dibuat. Hubungi pengurus PH.',
            ]);
        }

        if ($user !== null && $user->isMahasiswa() && $user->student !== null && $user->student->is_active === false) {
            $this->logoutWithoutRedirect($request);

            throw ValidationException::withMessages([
                'login' => 'Akun kamu sudah tidak aktif. Hubungi pengurus PH.',
            ]);
        }

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->logoutWithoutRedirect($request);

        return redirect()->route('login');
    }

    private function logoutWithoutRedirect(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
