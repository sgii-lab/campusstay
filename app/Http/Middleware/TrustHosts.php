<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustHosts as Middleware;

/**
 * Answers only to the host in APP_URL, so a request cannot choose the address
 * used in links the site emails, such as password resets. Any other host gets
 * "Bad request".
 *
 * Laravel's version also switches off while tests run; this one stays on, so
 * the tests prove it works. It is off on a developer's own computer only.
 */
class TrustHosts extends Middleware
{
    protected function shouldSpecifyTrustedHosts(): bool
    {
        return ! $this->app->environment('local');
    }
}
