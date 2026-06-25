<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class HealthController extends Controller
{
    public function index()
    {
        $checks = [
            'database' => $this->checkDatabase(),
            'cache' => $this->checkCache(),
            'storage' => $this->checkStorage(),
            'queue' => $this->checkQueue(),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug'),
            'app_url' => config('app.url'),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'timestamp' => now()->toIso8601String(),
        ];

        $allHealthy = collect($checks)
            ->every(fn ($v, $k) => $k === 'app_env' || $k === 'app_debug' || $k === 'app_url' || $k === 'php_version' || $k === 'laravel_version' || $k === 'timestamp' || ($v['healthy'] ?? false));

        return response()->json([
            'status' => $allHealthy ? 'healthy' : 'degraded',
            'checks' => $checks,
        ], $allHealthy ? 200 : 503);
    }

    private function checkDatabase(): array
    {
        try {
            DB::select('SELECT 1');
            return ['healthy' => true, 'message' => 'Database connection OK'];
        } catch (\Throwable $e) {
            return ['healthy' => false, 'message' => $e->getMessage()];
        }
    }

    private function checkCache(): array
    {
        try {
            Cache::store('database')->put('health_check', true, 1);
            $ok = Cache::store('database')->get('health_check');
            return ['healthy' => $ok === true, 'message' => $ok ? 'Cache OK' : 'Cache read failed'];
        } catch (\Throwable $e) {
            return ['healthy' => false, 'message' => $e->getMessage()];
        }
    }

    private function checkStorage(): array
    {
        try {
            Storage::put('health_check.txt', 'ok');
            $ok = Storage::exists('health_check.txt');
            Storage::delete('health_check.txt');
            return ['healthy' => $ok, 'message' => $ok ? 'Storage writable' : 'Storage write failed'];
        } catch (\Throwable $e) {
            return ['healthy' => false, 'message' => $e->getMessage()];
        }
    }

    private function checkQueue(): array
    {
        try {
            $failed = DB::table('failed_jobs')->count();
            return [
                'healthy' => $failed < 100,
                'message' => "Failed jobs: $failed",
                'failed_jobs' => $failed,
            ];
        } catch (\Throwable $e) {
            return ['healthy' => false, 'message' => $e->getMessage()];
        }
    }
}
