<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Constants\Status;

class CheckKycStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        // Check if the user's KYC status is not verified
        if ($user && $user->kv !== Status::KYC_VERIFIED) {
            return redirect()->route('verification.page');
        }

        return $next($request);
    }
}