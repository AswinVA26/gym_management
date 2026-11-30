<?php

namespace App\Auth;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use RuntimeException;

class LegacyUserProvider extends EloquentUserProvider
{
    public function validateCredentials(Authenticatable $user, array $credentials): bool
    {
        $plain = $credentials['password'] ?? null;
        $hashed = $user->getAuthPassword();

        if ($plain === null || $hashed === null) {
            return false;
        }

        if ($this->isLegacyPasswordHash($hashed)) {
            if (! $this->checkLegacyPasswordHash($plain, $hashed)) {
                return false;
            }

            try {
                $user->forceFill(['password' => $plain])->save();
            } catch (RuntimeException) {
            }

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

    protected function isLegacyPasswordHash(string $hashed): bool
    {
        return preg_match('/^\*[0-9a-f]{40}$/i', $hashed) === 1;
    }

    protected function checkLegacyPasswordHash(string $plain, string $hashed): bool
    {
        return hash_equals(strtoupper($hashed), '*'.strtoupper(sha1(sha1($plain, true))));
    }
}
