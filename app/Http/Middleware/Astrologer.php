<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\Auth;

class Astrologer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle(Request $request, Closure $next): Response
    // {
    //     return $next($request);
    // }



    public function handle($request, Closure $next)
    {
        if (Auth::user()->role !== 'astrologer' && Auth::user()->blocked_by_admin == '1') {
            //abort(403, 'Unauthorized.');
            return response()->json(['response'=>false,'message'=>'Unauthorized / Blocked'],403);
        }
        
        return $next($request);
    }
}
