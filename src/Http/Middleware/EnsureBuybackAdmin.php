<?php

namespace EveBuyback\\Http\\Middleware;

use Closure;
use Illuminate\\Http\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class EnsureBuybackAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $allowed = config('buyback.admin_user_ids', []);

        abort_unless($user && in_array((int) $user->getAuthIdentifier(), $allowed, true), 403);

        return $next($request);
    }
}
