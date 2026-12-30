<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::validate($credentials)) {
            return back()->withErrors(['email' => 'Wrong email or password.'])->onlyInput('email');
        }
        $user = Auth::getLastAttempted();
        $request->session()->regenerate();

        if ($user->needsCode()) {
            $request->session()->put('two_factor', [
                'id' => $user->id, 'password' => $user->password,
                'remember' => $request->boolean('remember'), 'until' => now()->addMinutes(5)->timestamp,
            ]);

            return redirect()->route('two-factor');
        }
        Auth::login($user, $request->boolean('remember'));

        return redirect()->intended(route('admin.store'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
