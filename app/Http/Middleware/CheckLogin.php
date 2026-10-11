<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckLogin
{

  
   public function handle(Request $request, Closure $next)
   {
       // Check if the user is authenticated
       if (Auth::check()) {
           return $next($request); // Proceed to the next request if the user is authenticated
       }

       // Redirect to the login page if the user is not authenticated
       return redirect()->route('login');
   }
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   
}
