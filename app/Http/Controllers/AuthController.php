<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'role' => ['nullable', 'in:admin,agent'],
        ], [
            'username.required' => 'Veuillez saisir votre nom d\'utilisateur.',
            'password.required' => 'Veuillez saisir votre mot de passe.',
        ]);

        $loginField = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $remember = $request->boolean('remember');

        if (! Auth::attempt([$loginField => $credentials['username'], 'password' => $credentials['password']], $remember)) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors(['username' => 'Identifiants incorrects. Veuillez vérifier vos informations.']);
        }

        $user = Auth::user();

        if (! empty($credentials['role']) && $user->role !== $credentials['role']) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors(['role' => 'Ce compte ne correspond pas au rôle sélectionné.']);
        }

        $request->session()->regenerate();

        return $this->redirectByRole();
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Vous avez été déconnecté avec succès.');
    }

    protected function redirectByRole(): RedirectResponse
    {
        if (Auth::user()?->isAdmin()) {
            return redirect()->route('dashboard');
        }

        return redirect()->route('courriers.depart');
    }
}
