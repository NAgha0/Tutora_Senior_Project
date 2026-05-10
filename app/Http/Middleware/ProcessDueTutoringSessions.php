<?php

namespace App\Http\Middleware;

use App\Services\GamificationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Runs tutoring session auto-completion after the HTTP response is sent.
 *
 * Throttling is global: one fixed cache key for the whole application (no user id,
 * session id, or request id). At most one run per THROTTLE_TTL_SECONDS across all
 * visitors and workers, using Cache::add() so the first successful add wins
 * (atomic on Redis/Memcached; file cache is single-process friendly).
 */
class ProcessDueTutoringSessions
{
    /**
     * Single application-wide key — intentionally not scoped per user or session.
     */
    private const CACHE_KEY_THROTTLE = 'gamification:process_due_tutoring_sessions:global_throttle';

    private const THROTTLE_TTL_SECONDS = 60;

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $cache = Cache::store(config('cache.default'));

        // Atomic "set if missing": only one caller per TTL proceeds; key is global.
        if (! $cache->add(self::CACHE_KEY_THROTTLE, true, self::THROTTLE_TTL_SECONDS)) {
            return;
        }

        try {
            app(GamificationService::class)->processDueCompletedSessions();
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
