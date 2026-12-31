<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

/** Creates the tables, starting content and the one admin login. Closed once an admin exists. */
class SetupController extends Controller
{
    public function show(): View|RedirectResponse
    {
        return $this->finished() ? redirect()->route('login') : view('admin.setup');
    }

    public function store(Request $request): RedirectResponse
    {
        if ($this->finished()) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'setup_key' => ['required', 'string'],
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'confirmed', Password::min(10), 'max:72'],
        ]);

        $key = (string) config('portfolio.setup_key');
        if (strlen($key) < 12 || ! hash_equals($key, $data['setup_key'])) {
            throw ValidationException::withMessages([
                'setup_key' => 'The setup key does not match SETUP_KEY in .env (at least 12 characters).',
            ]);
        }

        Artisan::call('migrate', ['--force' => true, '--seed' => true]);

        $user = User::create([
            'name' => 'Admin',
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('content')->with('status', 'Your dashboard is ready.');
    }

    private function finished(): bool
    {
        return Schema::hasTable('users') && User::exists();
    }
}
