<?php

namespace App\Domains\Auth\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

/**
 * Class ToBeLoggedOut.
 */
class ToBeLoggedOut
{
    /**
     * @return \Illuminate\Http\RedirectResponse|mixed
     */
    public function handle($request, Closure $next)
    {
        if ($request->user() && $request->user()->to_be_logged_out) {
            $request->user()->update(['to_be_logged_out' => false]);
            session()->flush();
            Auth::logout();

            return redirect()->route('frontend.auth.login');
        }

        return $next($request);
    }
}
