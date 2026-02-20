<?php
header('Content-Type: application/json');

$now = date('Y-m-d H:i:s');

echo json_encode([
    'status' => 'success',
    'message' => 'Local fleet API working',
    'timestamp' => $now,
    'vehicles' => [
        [
            'id' => '862476051158433',
            'name' => 'Delivery Van #1',
            'status' => 'offline',
            'lastUpdate' => $now,
            'position' => [
                'lat' => 51.5074,
                'lng' => -0.1278
            ]
        ]
    ]
]);
?>
