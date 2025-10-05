<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * Rute koje treba isključiti iz CSRF provere.
     *
     * @var array<int, string>
     */
    protected $except = [
        'api/*', // 👈 isključuje sve API rute
    ];
}
