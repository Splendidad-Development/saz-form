<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureExportIsUnlocked
{
    /**
     * The session key holding the timestamp until which the export stays unlocked.
     */
    public const string SessionKey = 'registration_export_unlocked_until';

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! self::isUnlocked($request)) {
            return redirect()->route('export.show');
        }

        return $next($request);
    }

    /**
     * Determine whether the export page is currently unlocked for this session.
     */
    public static function isUnlocked(Request $request): bool
    {
        $unlockedUntil = $request->session()->get(self::SessionKey);

        return is_int($unlockedUntil) && $unlockedUntil > now()->getTimestamp();
    }
}
