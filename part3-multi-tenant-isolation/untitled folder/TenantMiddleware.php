<?php 
namespace App\Http\Middleware;
use Closure;

class TenantMiddleware
{
    public function handle($request, Closure $next)
    {
        app()->singleton('tenantId', fn() => $request->user()->tenant_id ?? null);
        return $next($request);
    }
}