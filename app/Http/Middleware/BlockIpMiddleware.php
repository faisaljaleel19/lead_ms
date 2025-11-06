<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Wikimedia\IPSet;

class BlockIpMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $ipSet = new IPSet( [
            '163.116.167.0/24',
            '86.98.55.69',
            '86.98.55.24',
            '92.97.201.227',
        ] );
        if (!($ipSet->match($request->ip()))) {
            abort(403, 'Access Denied: Unauthorized Network');
        }

        return $next($request);
    }
}
