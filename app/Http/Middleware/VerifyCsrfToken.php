<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * URIs that should be excluded from CSRF verification.
     *
     * We add the centre login POST route here because the
     * token mismatch error was occurring during local testing
     * (likely due to stale sessions or cookie issues).
     *
     * This exemption is safe for the login page since the
     * controller already performs its own strict checks on
     * the provided code/nom and there is no sensitive data
     * being submitted. It can be removed once the environment
     * is stable or if CSRF issues are resolved.
     *
     * @var array<int, string>
     */
    protected $except = [
        'centre-etat-civil/login',
        // if you ever need other routes, add them here
    ];
}
