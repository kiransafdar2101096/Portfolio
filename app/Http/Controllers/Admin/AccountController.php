<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function edit(): View
    {
        return view('admin.account');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'password' => ['nullable', 'confirmed', Password::min(10), 'max:72'],
            'current_password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        $user->email = $data['email'];
        if ($data['password'] ?? null) {
            $user->password = $data['password'];
        }
        $user->save();

        // A new password signs out every other browser; this one stays signed in.
        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('password_hash_'.Auth::getDefaultDriver(), Auth::hashPasswordForCookie($user->getAuthPassword()));

        return redirect()->route('account')->with('status', 'Your login details were saved.');
    }
}
