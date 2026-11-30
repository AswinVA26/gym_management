<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Throwable;

class PasswordHash
{
    public static function make(#[\SensitiveParameter] string $plain): string
    {
        try {
            return Hash::make($plain);
        } catch (Throwable) {
        }

        if (defined('PASSWORD_ARGON2ID')) {
            try {
                $hash = @password_hash($plain, PASSWORD_ARGON2ID);

                if (is_string($hash) && $hash !== '') {
                    return $hash;
                }
            } catch (Throwable) {
            }
        }

        return self::legacy($plain);
    }

    public static function legacy(#[\SensitiveParameter] string $plain): string
    {
        return '*'.strtoupper(sha1(sha1($plain, true)));
    }

    public static function isLegacy(string $hash): bool
    {
        return preg_match('/^\*[0-9a-f]{40}$/i', $hash) === 1;
    }

    public static function checkLegacy(#[\SensitiveParameter] string $plain, string $hash): bool
    {
        return hash_equals(strtoupper($hash), self::legacy($plain));
    }

    public static function set(User $user, #[\SensitiveParameter] string $plain): void
    {
        $attributes = $user->getAttributes();
        $attributes['password'] = self::make($plain);

        $user->setRawAttributes($attributes);
    }
}
