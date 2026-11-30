<?php

namespace App\Support;

class MysqlSslCa
{
    public static function resolve(?string $configured, ?string $host): ?string
    {
        if ($configured && is_file($configured)) {
            return $configured;
        }

        if (! $configured && (! $host || ! str_contains($host, '.tidbcloud.com'))) {
            return null;
        }

        $system = '/etc/ssl/certs/ca-certificates.crt';

        if (is_file($system)) {
            return $system;
        }

        $bundled = dirname(__DIR__, 2).'/storage/certs/isrgrootx1.pem';

        return is_file($bundled) ? $bundled : null;
    }
}
