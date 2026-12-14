<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
//    public function store(LoginRequest $request)
// {
//     $request->authenticate();
//     $request->session()->regenerate();

//     $user = Auth::user();

//     if ($request->ajax()) {
//         // Send JSON response to AJAX call
//         return response()->json([
//             'status' => 'success',
//             'message' => 'Login successful',
//             'user' => $user,
//             'redirect' => ($user->user_type === 'admin' || $user->user_type === 'super_admin')
//                 ? route('dashboard')
//                 : route('home')
//         ]);
//     }

//     // Fallback for normal (non-AJAX) form submission
//     if ($user->user_type === 'admin' || $user->user_type === 'super_admin') {
//         return redirect()->intended(route('dashboard', absolute: false));
//     } else {
//         return redirect()->intended(route('home', absolute: false));
//     }
// }


public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();

    $request->session()->regenerate();

    $user = Auth::user();

    if (in_array($user->user_type, ['admin', 'super_admin'])) {
        return redirect()->intended(route('dashboard', absolute: false));
    }

    return redirect()->intended(route('home', absolute: false));
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
