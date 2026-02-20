<?php
require __DIR__ . '/vendor/autoload.php';

use EzTrack\Sdk\Config;
use EzTrack\Sdk\EzTrackClient;

echo "=== EzTrack SDK Runtime Check ===\n";

$apiUrl = getenv('EZTRACK_BASE_URL') ?: 'http://localhost:8000/local-fleet-api.php';
$apiKey = getenv('EZTRACK_API_KEY') ?: 'local-dev-key';

$config = new Config($apiKey, $apiUrl);
$client = new EzTrackClient($config);

$client->authenticate();

$vehicles = $client->getVehicles();
echo "Vehicles: " . count($vehicles) . "\n";

foreach ($vehicles as $vehicle) {
    $id = $vehicle['id'] ?? 'N/A';
    $status = $vehicle['status'] ?? 'unknown';
    $lastUpdate = $vehicle['lastUpdate'] ?? 'N/A';
    echo "- ID: {$id} | Status: {$status} | Last Update: {$lastUpdate}\n";
}

$positions = $client->getPositions();
echo "Positions: " . count($positions) . "\n";

foreach ($positions as $position) {
    $deviceId = $position['deviceId'] ?? 'N/A';
    $lat = $position['latitude'] ?? 'N/A';
    $lng = $position['longitude'] ?? 'N/A';
    echo "- Device: {$deviceId} | Lat: {$lat} | Lng: {$lng}\n";
}

echo "Check completed.\n";
?>
