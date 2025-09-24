<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class AdminAuth extends Middleware
{
    public function redirectTo(Request $request): ?string
    {
        return $request->expectsJson() ? null : route('login');
    }
}
