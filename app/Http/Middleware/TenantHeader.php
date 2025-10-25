<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantHeader
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Validation optionnelle du header X-Tenant-ID pour les tests
        if ($request->hasHeader('X-Tenant-ID') && auth()->check()) {
            $headerTenantId = (int) $request->header('X-Tenant-ID');
            $userTenantId = auth()->user()->tenant_id;

            if ($headerTenantId !== $userTenantId) {
                return response()->json([
                    'message' => 'Invalid tenant context'
                ], 403);
            }
        }

        return $next($request);
    }
}
