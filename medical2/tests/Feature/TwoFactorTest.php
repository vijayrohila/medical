<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Totp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TwoFactorTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';

    protected function setUp(): void
    {
        parent::setUp();
        config(['pharmacy.two_factor' => true]);
    }

    private function admin(bool $enrolled = true): User
    {
        $user = User::factory()->create(['password' => 'secret-password']);
        if ($enrolled) {
            $user->forceFill(['two_factor_secret' => self::SECRET, 'two_factor_recovery' => [hash('sha256', 'backupcode')]])->save();
        }

        return $user;
    }

    private function signIn(User $user)
    {
        return $this->post('/admin/login', ['email' => $user->email, 'password' => 'secret-password']);
    }

    private function now(): string
    {
        return Totp::code(self::SECRET, intdiv(now()->timestamp, 30));
    }

    public function test_codes_match_the_published_standard(): void
    {
        $this->assertSame('287082', Totp::code(self::SECRET, 1));
        $this->assertSame('081804', Totp::code(self::SECRET, intdiv(1111111109, 30)));
    }

    public function test_password_alone_does_not_sign_in(): void
    {
        $user = $this->admin();
        $this->signIn($user)->assertRedirect(route('two-factor'));
        $this->assertGuest();
        $this->get('/admin/store')->assertRedirect(route('login'));

        $this->post('/admin/two-factor', ['code' => '000000'])->assertSessionHasErrors('code');
        $this->assertGuest();
        $this->post('/admin/two-factor', ['code' => $this->now()])->assertRedirect(route('admin.store'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_a_code_cannot_be_used_twice_and_a_recovery_code_works_once(): void
    {
        $this->travelTo(now());
        $user = $this->admin();
        $code = $this->now();
        $this->assertTrue($user->useCode($code));
        $this->assertFalse($user->fresh()->useCode($code));
        $this->assertTrue($user->fresh()->useCode('BACKUPCODE'));
        $this->assertFalse($user->fresh()->useCode('backupcode'));
    }

    public function test_guessing_is_stopped(): void
    {
        $this->signIn($this->admin());
        foreach (range(1, 5) as $try) {
            $this->post('/admin/two-factor', ['code' => '000000']);
        }
        $this->post('/admin/two-factor', ['code' => $this->now()]);
        $this->assertGuest();
    }

    public function test_the_admin_can_turn_it_on_and_off(): void
    {
        $user = $this->admin(false);
        $this->actingAs($user)->get('/admin/security')->assertOk()->assertSee('Status: OFF');
        $secret = \Illuminate\Support\Facades\Crypt::decryptString(session('two_factor_setup'));
        $code = fn () => Totp::code($secret, intdiv(now()->timestamp, 30));

        $this->post('/admin/security', ['my_password' => 'wrong', 'code' => $code()])->assertSessionHasErrors('my_password');
        $this->post('/admin/security', ['my_password' => 'secret-password', 'code' => $code()])->assertSessionHas('recovery');
        $this->assertSame($secret, $user->fresh()->two_factor_secret);

        $this->travel(61)->seconds();
        $this->delete('/admin/security', ['my_password' => 'secret-password', 'code' => $code()])->assertSessionHasNoErrors();
        $this->assertNull($user->fresh()->two_factor_secret);
    }

    public function test_switched_off_in_env_nothing_is_asked_or_shown(): void
    {
        config(['pharmacy.two_factor' => false]);
        $user = $this->admin();
        $this->signIn($user)->assertRedirect(route('admin.store'));
        $this->assertAuthenticatedAs($user);
        $this->get('/admin/security')->assertNotFound();
        $this->get('/admin/password')->assertDontSee('2-Step Login');
    }
}
