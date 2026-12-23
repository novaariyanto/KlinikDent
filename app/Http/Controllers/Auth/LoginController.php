<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Support\DemoAccounts;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login', [
            'demoAccounts' => DemoAccounts::available(),
        ]);
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        activity_log('login', auth()->user(), [], 'Signed in', 'auth');

        return redirect()->intended(route('dashboard'));
    }

    public function demo(Request $request, string $role): RedirectResponse
    {
        $user = DemoAccounts::user($role);

        if (! $user) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun demo tidak tersedia saat ini.',
            ]);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        activity_log('login', $user, ['demo' => $role], 'Signed in (demo)', 'auth');

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        activity_log('logout', $user, [], 'Signed out', 'auth');

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
