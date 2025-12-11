<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    // ...

    protected $routeMiddleware = [
        // các middleware khác
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ];
}
