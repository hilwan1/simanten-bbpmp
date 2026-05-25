<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectAdminFromHome
{
    public function handle($request, Closure $next)
    {
        if (
            $request->session()->get('logged_in') === true &&
            $request->session()->get('is_admin') === true
        ) {
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }

}
