<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ShowDebugToken extends Command
{
    protected $signature = 'debug:token';

    protected $description = 'Show the current query-string debug token';

    public function handle(): int
    {
        $token = (string) config('app.debug_token');

        if ($token === '') {
            $this->error('No debug token available. Set DEBUG_TOKEN or APP_KEY.');
            return self::FAILURE;
        }

        $this->info($token);
        $this->comment('Use ?debug_token='.$token.' on any URL for one request.');
        $this->comment('Keep this token private.');

        return self::SUCCESS;
    }
}
