<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBranchAccess
{
    public function handle(Request $request, Closure $next, ?string $branchParameter = null): Response
    {
        // Placeholder for future branch scoping checks.
        // Keep the middleware contract in place so routes can adopt branch access
        // now without blocking the MVP before branch logic exists.
        $request->attributes->set('branch_access_parameter', $branchParameter);

        return $next($request);
    }
}
