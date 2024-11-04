<?php

namespace App\Http\Middleware;
use App\Models\Visitor;
use Closure;

class TrackVisitor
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
        $ip = $request->ip();
        $session_id = $request->session()->getId();
        $user_agent = $request->header('User-Agent');

        if($ip != null && $user_agent != null){
            $visitor = Visitor::where('ip_address', $ip)->where('user_agent',$user_agent)->first();

            if ($visitor == null) {
                Visitor::create([
                    'ip_address' => $ip,
                    'user_agent' => $user_agent,
                ]);
            }
        }

        return $next($request);
    }
}
