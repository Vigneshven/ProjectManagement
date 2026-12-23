<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Log;
use Symfony\Component\HttpFoundation\Response;

class LogCompletedRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    protected float $startTime=0;
    
    public function handle(Request $request, Closure $next): Response
    {

        $this->startTime = microtime(true);

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        $elapsedTime = microtime(true) - $this->startTime;

        // Log::info('Requested Completed', [
        //     'execution_time' => $elapsedTime/1000,
        // ]);

    }
}
