<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

/**
 * Drops requests from the datacentre ranges listed in config/security.php.
 *
 * Runs as global middleware, ahead of the session: a blocked request costs one
 * CIDR comparison and writes nothing. The ranges are whole networks rather than
 * single addresses on purpose — the traffic this answers rotates a fresh IP per
 * request inside its pool, so an address list would never catch up.
 */
class BlockAbusiveNetworks
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('security.block_networks', true)) {
            return $next($request);
        }

        $ranges = config('security.blocked_cidrs', []);

        if ($ranges !== [] && IpUtils::checkIp($request->ip() ?? '', $ranges)) {
            abort(403);
        }

        return $next($request);
    }
}
