<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function root(): RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return redirect()->route('login');
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identity' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ], [
            'identity.required' => 'Username, NIM, atau NIDN/NIP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $identity = trim($credentials['identity']);

        $user = User::where('username', $identity)
            ->orWhere('nim', $identity)
            ->orWhere('nidn_nip', $identity)
            ->orWhere('email', $identity)
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'Identitas akun atau kata sandi yang Anda masukkan tidak sesuai.']);
        }

        if (!$user->is_active) {
            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'Akun Anda berstatus nonaktif. Silakan hubungi Bagian Akademik.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectByRole($user)
            ->with('success', 'Selamat datang kembali, ' . $user->name . ' (' . $user->roleLabel() . ').');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        if ($user->isAdminPanel()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('borrower.calendar');
    }
}
