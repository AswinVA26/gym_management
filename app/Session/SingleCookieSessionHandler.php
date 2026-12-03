<?php

namespace App\Session;

use Illuminate\Session\CookieSessionHandler;

class SingleCookieSessionHandler extends CookieSessionHandler
{
    protected function dataCookieName(): string
    {
        return config('session.cookie').'-data';
    }

    public function read($sessionId): string|false
    {
        $value = $this->request->cookies->get($this->dataCookieName()) ?: '';

        if (! is_null($decoded = json_decode($value, true)) && is_array($decoded)
            && ($decoded['id'] ?? null) === $sessionId
            && isset($decoded['expires']) && $this->currentTime() <= $decoded['expires']) {
            return $decoded['data'];
        }

        return '';
    }

    public function write($sessionId, $data): bool
    {
        $this->cookie->queue($this->dataCookieName(), json_encode([
            'id' => $sessionId,
            'data' => $data,
            'expires' => $this->availableAt($this->minutes * 60),
        ]), $this->expireOnClose ? 0 : $this->minutes);

        return true;
    }

    public function destroy($sessionId): bool
    {
        $this->cookie->queue($this->cookie->forget($this->dataCookieName()));

        return true;
    }
}
