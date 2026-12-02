<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

$buildDiagnostics = static function (): array {
    $databaseConnected = false;
    $demoItemsCount = null;
    $databaseError = null;

    try {
        DB::select('SELECT 1');
        $databaseConnected = true;

        if (Schema::hasTable('demo_items')) {
            $demoItemsCount = DB::table('demo_items')->count();
        }
    } catch (Throwable $e) {
        $databaseError = $e->getMessage();
    }

    return [
        'release' => (string) config('paamtech_test.release', 'unknown'),
        'php_version' => PHP_VERSION,
        'app_name' => (string) config('app.name', 'Laravel'),
        'test_api_secret_configured' => (bool) config('paamtech_test.test_api_secret_configured', false),
        'database_connected' => $databaseConnected,
        'demo_items_count' => $demoItemsCount,
        'database_error' => $databaseError,
    ];
};

Route::get('/', static function () use ($buildDiagnostics) {
    $data = $buildDiagnostics();

    $escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    $secretText = $data['test_api_secret_configured'] ? 'yes' : 'no';
    $dbText = $data['database_connected']
        ? 'connected (demo_items count = ' . ($data['demo_items_count'] === null ? 'table missing' : (string) $data['demo_items_count']) . ')'
        : 'error: ' . ($data['database_error'] ?? 'unavailable');

    $html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PaamTech Laravel E2E Fixture</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8fafc; color: #0f172a; margin: 2rem; }
        .card { max-width: 640px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        h1 { margin-top: 0; font-size: 1.25rem; }
        dl { display: grid; grid-template-columns: 200px 1fr; gap: .6rem 1rem; margin: 1rem 0 0; }
        dt { font-weight: 600; color: #475569; }
        dd { margin: 0; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
    </style>
</head>
<body>
    <main class="card">
        <h1>PaamTech Laravel E2E Fixture</h1>
        <dl>
            <dt>Release</dt><dd>{$escape($data['release'])}</dd>
            <dt>PHP Version</dt><dd>{$escape($data['php_version'])}</dd>
            <dt>APP_NAME</dt><dd>{$escape($data['app_name'])}</dd>
            <dt>TEST_API_SECRET</dt><dd>{$secretText}</dd>
            <dt>Database Check</dt><dd>{$escape($dbText)}</dd>
        </dl>
    </main>
</body>
</html>
HTML;

    return response($html, 200)->header('Content-Type', 'text/html; charset=UTF-8');
});

Route::get('/status.json', static function () use ($buildDiagnostics) {
    $data = $buildDiagnostics();
    unset($data['database_error']);

    return response()->json($data);
});

Route::get('/up', static function () {
    return response('Intentional unhealthy candidate (500)', 500);
});
