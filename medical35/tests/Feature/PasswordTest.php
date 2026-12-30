<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordTest extends TestCase
{
    use RefreshDatabase;

    private function change(string $current, string $new, ?string $again = null)
    {
        return $this->put('/admin/password', ['current_password' => $current, 'password' => $new, 'password_confirmation' => $again ?? $new]);
    }

    public function test_guests_cannot_open_or_change_the_password(): void
    {
        $this->get('/admin/password')->assertRedirect(route('login'));
        $this->change('old-password', 'new-password-1')->assertRedirect(route('login'));
    }

    public function test_bad_input_keeps_the_old_password(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);
        $this->actingAs($user);

        $this->change('wrong', 'new-password-1')->assertSessionHasErrors('current_password');
        $this->change('old-password', 'short')->assertSessionHasErrors('password');
        $this->change('old-password', 'new-password-1', 'new-password-2')->assertSessionHasErrors('password');
        $this->change('old-password', 'old-password')->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_the_new_password_works_and_other_devices_are_signed_out(): void
    {
        config(['session.driver' => 'database']);
        $user = User::factory()->create(['password' => 'old-password', 'remember_token' => 'old-token']);
        DB::table('sessions')->insert(['id' => 'other-device', 'user_id' => $user->id, 'payload' => '', 'last_activity' => time()]);
        $this->actingAs($user);

        $this->get('/admin/password')->assertOk()->assertSee($user->email);
        $this->change('old-password', 'new-password-1')->assertSessionHasNoErrors()->assertRedirect(route('admin.password'));

        $this->assertDatabaseMissing('sessions', ['id' => 'other-device']);
        $this->assertNotSame('old-token', $user->fresh()->remember_token);
        $this->assertFalse(Auth::validate(['email' => $user->email, 'password' => 'old-password']));
        $this->assertTrue(Auth::validate(['email' => $user->email, 'password' => 'new-password-1']));
    }
}
