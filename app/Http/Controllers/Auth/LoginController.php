<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            $user = Auth::user();

            // Block inactive service providers
            if (
                $user->account_type === 'service_provider' &&
                $user->status === 'inactive'
            ) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Your provider account has been deactivated. Please contact the administrator.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            if ($user->account_type === 'service_provider') {
                return redirect()->route('provider.dashboard')
                    ->with('success', 'Welcome, Service Provider!');
            }

            if ($user->account_type === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Welcome, Admin!');
            }

            return redirect()->route('user.dashboard')
                ->with('success', 'Welcome to SewaKhoj!');
        }

        return back()->withErrors([
            'email' => 'The provided email or password is incorrect.',
        ])->onlyInput('email');
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'You have been logged out.');
    }
}
