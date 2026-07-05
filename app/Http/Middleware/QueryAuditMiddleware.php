<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpFoundation\Response;

class QueryAuditMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Only run this in local development so it doesn't slow down production
        if (app()->environment('production')) {
            return $next($request);
        }

        $queries = [];

        // 2. Start listening to database events
        DB::listen(function ($query) use (&$queries) {
            $queries[] = [
                'sql' => $query->sql,
                'bindings' => $query->bindings,
                'time' => $query->time.'ms',
            ];
        });

        // 3. Let the request finish processing completely
        $response = $next($request);

        // 4. Dump performance statistics to your log file at the finish line
        Log::info('--- 🚀 ROUTE PERFORMANCE AUDIT ---');
        Log::info("URL: {$request->fullUrl()} | Method: {$request->method()}");
        Log::info('Total Queries Executed: '.count($queries));
        Log::info('Query Log Details:', $queries);

        foreach ($queries as $index => $q) {
            $num = $index + 1;
            $bindings = json_encode($q['bindings']);
            Log::info("[Query #{$num}] Speed: {$q['time']} | SQL: {$q['sql']} | Bindings: {$bindings}");
        }
        Log::info('----------------------------------');

        // ADD THIS ↓
        $start = microtime(true);

        Redis::set('perf_test', '1');
        Redis::get('perf_test');

        Cache::put('cache_perf_test', '1', 10);
        Cache::get('cache_perf_test');

        $end = microtime(true);

        Log::info('--- ⚡ CACHE / REDIS PERFORMANCE TEST ---');
        Log::info('Execution time: '.round(($end - $start) * 1000, 2).' ms');
        Log::info('----------------------------------------');

        return $response;
    }
}
