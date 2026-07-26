<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class HealthController extends Controller
{
    /**
     * Persian labels for the known application environments. Anything else is
     * displayed verbatim.
     */
    private const ENVIRONMENT_LABELS = [
        'local' => 'توسعه',
        'production' => 'تولید',
        'staging' => 'آزمایشی',
    ];

    public function __invoke(Request $request): Response
    {
        abort_unless($this->tokenMatches($request), 404);

        $database = $this->checkDatabase();

        return response()->view('health', [
            'healthy' => $database['healthy'],
            'responseTime' => $database['responseTime'],
            'error' => config('app.debug') ? $database['error'] : null,
            'environment' => $this->environmentLabel(),
        ], $database['healthy'] ? 200 : 503);
    }

    /**
     * The page stays hidden unless a token is configured and matches exactly.
     */
    private function tokenMatches(Request $request): bool
    {
        $expected = config('health.token');

        if (blank($expected)) {
            return false;
        }

        $provided = $request->query('token');

        return is_string($provided) && hash_equals($expected, $provided);
    }

    /**
     * @return array{healthy: bool, responseTime: int|null, error: string|null}
     */
    private function checkDatabase(): array
    {
        $startedAt = microtime(true);

        try {
            DB::connection()->getPdo();
            DB::select('select 1');
        } catch (Throwable $e) {
            return [
                'healthy' => false,
                'responseTime' => null,
                'error' => $e->getMessage(),
            ];
        }

        return [
            'healthy' => true,
            'responseTime' => (int) round((microtime(true) - $startedAt) * 1000),
            'error' => null,
        ];
    }

    private function environmentLabel(): string
    {
        $environment = config('app.env');

        return self::ENVIRONMENT_LABELS[$environment] ?? $environment;
    }
}
