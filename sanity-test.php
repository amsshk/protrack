<?php
require __DIR__ . '/vendor/autoload.php';

use EzTrack\Sdk\Config;
use EzTrack\Sdk\EzTrackClient;

$apiUrl = getenv('EZTRACK_BASE_URL') ?: 'http://localhost:8000/local-fleet-api.php';
$config = new Config('sanity-test-key', $apiUrl);
$client = new EzTrackClient($config);

$ok = $client->authenticate();
$vehicles = $client->getVehicles();
$positions = $client->getPositions();

echo "auth=" . ($ok ? 'ok' : 'failed') . PHP_EOL;
echo "vehicles=" . count($vehicles) . PHP_EOL;
echo "positions=" . count($positions) . PHP_EOL;
?>
