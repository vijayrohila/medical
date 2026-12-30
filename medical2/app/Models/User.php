<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Services\Totp;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery' => 'encrypted:array',
        ];
    }

    public function needsCode(): bool
    {
        return config('pharmacy.two_factor') && $this->two_factor_secret !== null;
    }

    /** Accepts the current app code or an unused recovery code, and marks it used. */
    public function useCode(string $code): bool
    {
        $code = strtolower(preg_replace('/\s+/', '', $code));
        if ($step = Totp::verify($this->two_factor_secret, $code, $this->two_factor_step)) {
            return $this->forceFill(['two_factor_step' => $step])->save();
        }
        $left = $this->two_factor_recovery ?? [];
        $i = array_search(hash('sha256', $code), $left, true);
        if ($i === false) {
            return false;
        }
        unset($left[$i]);

        return $this->forceFill(['two_factor_recovery' => array_values($left)])->save();
    }
}
