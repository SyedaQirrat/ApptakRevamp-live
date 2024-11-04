<?php

namespace App\Http\Middleware;

use App\Models\BusinessSetting;
use Closure;
use Auth;

class IsCustomer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ((Auth::check() && (Auth::user()->user_type == 'customer')) || BusinessSetting::where('type', 'guest_checkout_active')->first()->value == 1) {
            return $next($request);
        }
        else{
            session(['link' => url()->current()]);
            return redirect()->route('user.login');
        }
    }
}
