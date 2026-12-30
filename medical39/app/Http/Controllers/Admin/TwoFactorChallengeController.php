<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

/** The second step of sign in: the password was right, now the code. */
class TwoFactorChallengeController extends Controller
{
    public function show(Request $request)
    {
        return $this->pending($request) ? view('admin.two-factor') : redirect()->route('login');
    }

    public function verify(Request $request)
    {
        $user = $this->pending($request);
        if (! $user) {
            return redirect()->route('login')->withErrors(['email' => 'Please sign in again.']);
        }
        $data = $request->validate(['code' => 'required|string|max:20']);

        // Counted per account, so guessing from many addresses does not help.
        $limit = "two-factor|$user->id";
        if (RateLimiter::tooManyAttempts($limit, 5)) {
            return back()->withErrors(['code' => 'Too many wrong codes. Wait a minute and try again.']);
        }
        if (! $user->useCode($data['code'])) {
            RateLimiter::hit($limit);

            return back()->withErrors(['code' => 'Wrong code.']);
        }
        RateLimiter::clear($limit);

        $remember = (bool) $request->session()->pull('two_factor')['remember'];
        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.store'));
    }

    private function pending(Request $request): ?User
    {
        $pending = $request->session()->get('two_factor');
        if (! $pending || $pending['until'] < now()->timestamp) {
            return null;
        }
        $user = User::find($pending['id']);

        return $user && $user->needsCode() && $user->password === $pending['password'] ? $user : null;
    }
}
