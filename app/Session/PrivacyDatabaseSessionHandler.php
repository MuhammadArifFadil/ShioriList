<?php

namespace App\Session;

use Illuminate\Session\DatabaseSessionHandler;

class PrivacyDatabaseSessionHandler extends DatabaseSessionHandler
{
    protected function ipAddress(): string
    {
        $ip = (string) ($this->container?->make('request')->ip() ?? '');

        if ($ip === '') {
            return '';
        }

        return substr(hash_hmac('sha256', $ip, (string) config('app.key')), 0, 32);
    }
}
