<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middleware = [
        // ضع هنا ميدلويرز العامة حسب حاجتك
    ];

    protected $middlewareGroups = [
        'web' => [
            // ميدلويرز مجموعة web
        ],
        'api' => [
            // ميدلويرز مجموعة api
        ],
    ];

    protected $routeMiddleware = [
        // ميدلويرز حسب المسارات (route middleware)
    ];
}
