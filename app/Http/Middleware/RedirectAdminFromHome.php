<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectAdminFromHome
{
    public function handle(Request $request, Closure $next)
    {
        if (
            $request->session()->get('logged_in') === true &&
            $request->session()->get('is_admin') === true
        ) {
            if ($request->query('mode') === 'public') {
                $request->session()->put('admin_public_view', true);

                return $next($request);
            }

            if ($request->session()->get('admin_public_view') === true) {
                return $next($request);
            }

            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}
