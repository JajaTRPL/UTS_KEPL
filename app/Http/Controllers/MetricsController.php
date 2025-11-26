<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Prometheus\CollectorRegistry;
use Prometheus\Storage\InMemory;
use Prometheus\RenderTextFormat;

class MetricsController extends Controller
{
    protected $registry;

    public function __construct()
    {
        $this->registry = new CollectorRegistry(new InMemory());
    }

    public function metrics()
    {
        // Contoh: register metric sederhana (jika belum ada)
        $this->registry->getOrRegisterCounter('laravel', 'http_requests_total', 'Total HTTP requests', ['method','uri','status']);

        $renderer = new RenderTextFormat();
        $result = $renderer->render($this->registry->getMetricFamilySamples());
        return response($result, 200)->header('Content-Type', RenderTextFormat::MIME_TYPE);
    }
}
