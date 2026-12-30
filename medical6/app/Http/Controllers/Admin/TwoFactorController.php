<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Totp;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Turning Google Authenticator on and off for the signed-in admin. */
class TwoFactorController extends Controller
{
    public function show(Request $request)
    {
        abort_unless(config('pharmacy.two_factor'), 404);
        $user = $request->user();
        if ($user->two_factor_secret) {
            return view('admin.security', ['enabled' => true, 'left' => count($user->two_factor_recovery ?? [])]);
        }

        // Kept until confirmed, so reloading the page does not change the QR code.
        $secret = $request->session()->has('two_factor_setup')
            ? Crypt::decryptString($request->session()->get('two_factor_setup'))
            : Totp::secret();
        $request->session()->put('two_factor_setup', Crypt::encryptString($secret));

        $uri = Totp::uri($secret, $user->email, config('app.name'));
        $svg = (new Writer(new ImageRenderer(new RendererStyle(220, 2), new SvgImageBackEnd)))->writeString($uri);

        return view('admin.security', ['enabled' => false, 'secret' => $secret, 'svg' => substr($svg, strpos($svg, '<svg'))]);
    }

    public function enable(Request $request)
    {
        abort_unless(config('pharmacy.two_factor'), 404);
        $data = $request->validate(['my_password' => 'required|current_password', 'code' => 'required|string|max:20'],
            ['my_password.current_password' => 'The password is wrong.']);

        $setup = $request->session()->get('two_factor_setup');
        $step = $setup ? Totp::verify(Crypt::decryptString($setup), preg_replace('/\s+/', '', $data['code'])) : null;
        if (! $step) {
            throw ValidationException::withMessages(['code' => 'Wrong code. Check that the phone shows the correct time.']);
        }

        $codes = array_map(fn () => Str::lower(Str::random(10)), range(1, 8));
        $request->user()->forceFill([
            'two_factor_secret' => Crypt::decryptString($setup),
            'two_factor_recovery' => array_map(fn ($code) => hash('sha256', $code), $codes),
            'two_factor_step' => $step,
        ]);
        $this->signOutElsewhere($request);
        $request->session()->forget('two_factor_setup');

        return redirect()->route('admin.security')->with('status', 'Google Authenticator is on.')->with('recovery', $codes);
    }

    public function disable(Request $request)
    {
        abort_unless(config('pharmacy.two_factor'), 404);
        $data = $request->validate(['my_password' => 'required|current_password', 'code' => 'required|string|max:20'],
            ['my_password.current_password' => 'The password is wrong.']);

        if (! $request->user()->useCode($data['code'])) {
            throw ValidationException::withMessages(['code' => 'Wrong code.']);
        }
        $request->user()->forceFill(['two_factor_secret' => null, 'two_factor_recovery' => null, 'two_factor_step' => null]);
        $this->signOutElsewhere($request);

        return redirect()->route('admin.security')->with('status', 'Google Authenticator is off.');
    }

    /** Saves the user and ends every other sign in, including "keep me signed in". */
    private function signOutElsewhere(Request $request): void
    {
        $user = $request->user();
        $user->forceFill(['remember_token' => Str::random(60)])->save();
        $request->session()->regenerate();
        if (config('session.driver') === 'database') {
            DB::table(config('session.table'))->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
        }
    }
}
