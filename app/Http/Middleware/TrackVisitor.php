<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        // Only count GET page views (avoid counting form posts/login)
        if ($request->isMethod('get')) {
            $ip = $request->ip() ?? '0.0.0.0';
            $today = now()->toDateString();

            // 1 visit per IP per day
            DB::table('visitors')->updateOrInsert(
                ['ip' => $ip, 'visit_date' => $today],
                ['updated_at' => now(), 'created_at' => now()]
            );
        }

        return $next($request);
    }
}
