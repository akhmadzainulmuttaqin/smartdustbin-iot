<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            if (auth()->user()->status === 'pending_setup') {
                return redirect()->route('company-setup');
            }

            if (auth()->user()->status === 'pending') {
                $companyName = auth()->user()->company?->name;
                auth()->logout();
                return redirect()->route('waiting-approval')->with('company_name', $companyName);
            }
            
            if (auth()->user()->status === 'rejected') {
                auth()->logout();
                return redirect()->route('login')->with('error', 'Your account registration has been rejected.');
            }
            if (!auth()->user()->isSuperAdmin() && !auth()->user()->company_id) {
                if (auth()->user()->role === 'admin') {
                    return redirect()->route('company-setup');
                }
                auth()->logout();
                return redirect()->route('login')->with('error', 'Your account is not linked to a company. Please contact your administrator.');
            }
        }

        return $next($request);
    }
}
