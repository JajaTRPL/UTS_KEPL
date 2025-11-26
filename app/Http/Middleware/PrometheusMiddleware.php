<?php
namespace App\Http\Middleware;

use Closure;
use Prometheus\CollectorRegistry;
use Prometheus\Storage\InMemory;

class PrometheusMiddleware
{
    protected $registry;

    public function __construct()
    {
        $this->registry = new CollectorRegistry(new InMemory());
    }

    public function handle($request, Closure $next)
    {
        $response = $next($request);

        try {
            $counter = $this->registry->getOrRegisterCounter('laravel', 'http_requests_total', 'Total HTTP requests', ['method','uri','status']);
            $counter->inc([$request->method(), $request->path(), (string)$response->status()]);
        } catch (\Exception $e) {
            // ignore for POC
        }

        return $response;
    }
}
