<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectAfterLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->user()) {
            $user = $request->user();

            if ($user->isSuperAdmin() || $user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->isBpka()) {
                return redirect()->route('bpka.dashboard');
            } elseif ($user->isCsr()) {
                return redirect()->route('csr.dashboard');
            } elseif ($user->isWajibPajak()) {
                return redirect()->route('wp.dashboard');
            }
        }

        return $response;
    }
}
