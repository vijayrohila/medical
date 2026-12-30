<?php

namespace App\Services;

/** Time-based codes (RFC 6238), as used by Google Authenticator: SHA-1, 6 digits, 30 seconds. */
class Totp
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public static function secret(): string
    {
        return implode('', array_map(fn () => self::ALPHABET[random_int(0, 31)], range(1, 32)));
    }

    public static function code(string $secret, int $step): string
    {
        $bits = '';
        foreach (str_split($secret) as $char) {
            $bits .= str_pad(decbin(strpos(self::ALPHABET, $char)), 5, '0', STR_PAD_LEFT);
        }
        $key = implode('', array_map(fn ($byte) => chr(bindec($byte)), str_split(substr($bits, 0, intdiv(strlen($bits), 8) * 8), 8)));

        $hash = hash_hmac('sha1', pack('J', $step), $key, true);
        $number = unpack('N', substr($hash, ord($hash[19]) & 15, 4))[1] & 0x7FFFFFFF;

        return str_pad((string) ($number % 1000000), 6, '0', STR_PAD_LEFT);
    }

    /** The time step the code belongs to, or null. A step already used is refused. */
    public static function verify(string $secret, string $code, ?int $used = null): ?int
    {
        $now = intdiv(now()->timestamp, 30);
        foreach ([$now, $now - 1, $now + 1] as $step) {
            if ($step > ($used ?? 0) && hash_equals(self::code($secret, $step), $code)) {
                return $step;
            }
        }

        return null;
    }

    public static function uri(string $secret, string $email, string $issuer): string
    {
        return 'otpauth://totp/'.rawurlencode("$issuer:$email").'?secret='.$secret.'&issuer='.rawurlencode($issuer);
    }
}
