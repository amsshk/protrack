<?php
header('Content-Type: application/json');

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    if (class_exists(\Dotenv\Dotenv::class) && file_exists(__DIR__ . '/.env')) {
        \Dotenv\Dotenv::createImmutable(__DIR__)->safeLoad();
    }
}

$mode = getenv('EZTRACK_DASHBOARD_MODE') ?: 'local';
$localApi = getenv('EZTRACK_LOCAL_API_URL') ?: '/local-fleet-api.php';
$prodApi = getenv('EZTRACK_DASHBOARD_API_URL') ?: (getenv('EZTRACK_BASE_URL') ?: 'https://eztrack.ezdevsoft.net');

// Safety default: keep local unless explicitly switched.
$primaryApi = $localApi;
$fallbackApi = $prodApi;
if ($mode === 'production') {
    $primaryApi = $prodApi;
    $fallbackApi = $localApi;
} elseif ($mode === 'hybrid') {
    $primaryApi = $prodApi;
    $fallbackApi = $localApi;
}

echo json_encode([
    'mode' => $mode,
    'primaryApi' => $primaryApi,
    'fallbackApi' => $fallbackApi,
    'refreshSeconds' => 15,
]);
?>
