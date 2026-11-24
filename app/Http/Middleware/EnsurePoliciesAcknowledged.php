<?php

namespace App\Http\Middleware;

use App\Models\Policy\Policy;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Blocks the rest of the portal until the logged-in employee has read and
 * accepted every published Policy / Advisory.
 */
class EnsurePoliciesAcknowledged
{
    /** Route names (prefix match with *) that stay reachable while policies are pending. */
    private array $allowedRoutes = [
        'policy.my.*',
        'logout',
        'logout1',
        'login',
        'dark-mode-switcher',
    ];

    private array $allowedPaths = [
        'broadcasting/*',
        '_debugbar/*',
        'login',
        'logout',
    ];

    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (! $user || $this->isAllowed($request) || ! Policy::userIsBound($user)) {
            return $next($request);
        }

        if (! Policy::pendingFor($user)->exists()) {
            return $next($request);
        }

        $message = 'Please read and accept the pending Policy & Advisory before using the portal.';

        // Only real JSON callers (DataTables, $.getJSON …) get a 403 body. Plain XHRs — e.g. the
        // AJAX login following Fortify's redirect to /home — get the redirect so they land on the
        // acceptance page instead of surfacing an error.
        if ($request->wantsJson()) {
            return response()->json([
                'message'  => $message,
                'redirect' => route('policy.my.pending'),
            ], 403);
        }

        $accept = (string) $request->header('Accept');

        // Server-sent events (layout's /sse-updates): 204 tells EventSource to stop reconnecting.
        if (str_contains($accept, 'text/event-stream')) {
            return response('', 204);
        }

        // Remember only real page navigations, never background requests, as the post-accept destination.
        if ($request->isMethod('GET') && ! $request->ajax() && str_contains($accept, 'text/html')) {
            session()->put('url.intended', $request->fullUrl());
        }

        return redirect()->route('policy.my.pending');
    }

    private function isAllowed(Request $request): bool
    {
        $name = optional($request->route())->getName();

        if ($name) {
            foreach ($this->allowedRoutes as $pattern) {
                if (Str::is($pattern, $name)) {
                    return true;
                }
            }
        }

        return $request->is(...$this->allowedPaths);
    }
}
