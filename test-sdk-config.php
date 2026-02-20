<?php
require_once __DIR__ . '/vendor/autoload.php';

use EzTrack\Sdk\Config;

echo "Testing EzTrack SDK Configuration..." . PHP_EOL;

try {
    $config = new Config('test-api-key');

    echo "Config object created successfully" . PHP_EOL;
    echo "API URL: " . $config->getApiUrl() . PHP_EOL;
    echo "API Key: " . $config->getApiKey() . PHP_EOL;
    echo "Timeout: " . $config->getTimeout() . PHP_EOL;
    echo "Configuration test PASSED" . PHP_EOL;
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
    exit(1);
}
?>
