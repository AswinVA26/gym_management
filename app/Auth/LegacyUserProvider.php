<?php

namespace App\Auth;

use App\Support\PasswordHash;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use RuntimeException;

class LegacyUserProvider extends EloquentUserProvider
{
    public function validateCredentials(Authenticatable $user, array $credentials): bool
    {
        $plain = $credentials['password'] ?? null;
        $hashed = $user->getAuthPassword();

        if (! is_string($plain) || ! is_string($hashed)) {
            return false;
        }

        if (PasswordHash::isLegacy($hashed)) {
            if (! PasswordHash::checkLegacy($plain, $hashed)) {
                return false;
            }

            try {
                $user->forceFill(['password' => $plain])->save();
            } catch (RuntimeException) {
            }

            return true;
        }

        if (@password_verify($plain, $hashed)) {
            return true;
        }

        try {
            return parent::validateCredentials($user, $credentials);
        } catch (RuntimeException) {
            return false;
        }
    }

    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false)
    {
        try {
            parent::rehashPasswordIfRequired($user, $credentials, $force);
        } catch (RuntimeException) {
        }
    }

}
