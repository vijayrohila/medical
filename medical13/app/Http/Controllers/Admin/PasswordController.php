<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PasswordController extends Controller
{
    public function edit()
    {
        return view('admin.password');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:10|max:72|confirmed|different:current_password',
        ], [
            'current_password.current_password' => 'The current password is wrong.',
            'password.confirmed' => 'The two new passwords do not match.',
            'password.different' => 'The new password must be different from the current one.',
        ]);

        $user = $request->user();
        // The new remember token also ends "keep me signed in" on every other device.
        $user->forceFill(['password' => $data['password'], 'remember_token' => Str::random(60)])->save();

        $request->session()->regenerate();
        if (config('session.driver') === 'database') {
            DB::table(config('session.table'))
                ->where('user_id', $user->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        return redirect()->route('admin.password')->with('status', 'Password changed. Other devices have been signed out.');
    }
}
