# proTrack SDK and Local Fleet Dashboard

proTrack is the fleet tracking dashboard and PHP SDK from [ProCap](https://procap.dev/), Abu Dhabi, UAE.

This repository contains:
- PHP SDK classes under `lib/EzTrack/Sdk`
- Local test APIs (`local-api.php`, `local-fleet-api.php`)
- A browser dashboard (`fleet-dashboard.html`)
- Validation scripts for API, vehicles, and positions

## Ownership and Branding

This fork is maintained as **proTrack** by [ProCap](https://procap.dev/), Abu Dhabi, UAE. Existing SDK namespaces and environment variable names are unchanged.

Primary endpoint:
- `https://api.eztrack.ezdevsoft.net`

## Quick Start

1. Install dependencies:
```bash
composer install
```

2. Configure environment in `.env`:
```env
EZTRACK_BASE_URL=https://api.eztrack.ezdevsoft.net
EZTRACK_API_KEY=your_api_key
EZTRACK_DASHBOARD_MODE=local
# Optional for production UI switch:
# EZTRACK_DASHBOARD_API_URL=https://eztrack.ezdevsoft.net
```

3. Run local API server:
```bash
php -S localhost:8000
```

4. Open dashboard:
- `http://localhost:8000/fleet-dashboard.html`

## Main Files

- `lib/EzTrack/Sdk/EzTrackClient.php`: main SDK client
- `lib/EzTrack/Sdk/ApiAdapter.php`: request adapter and endpoint wiring
- `local-fleet-api.php`: local JSON fleet feed for dashboard
- `fleet-dashboard.html`: web dashboard consuming local fleet API
- `run-sdk.php`: end-to-end API verification script

## Basic SDK Example

```php
<?php
require_once __DIR__ . '/vendor/autoload.php';

use EzTrack\Sdk\Config;
use EzTrack\Sdk\EzTrackClient;

Config::setApiClient(getenv('EZTRACK_API_HOST'));
Config::setUsername(getenv('EZTRACK_API_USER'));
Config::setPassword(getenv('EZTRACK_API_PASS'));
Config::setApiSecret(getenv('EZTRACK_API_SECRET'));

$client = EzTrackClient::fromSavedToken(getenv('EZTRACK_TOKEN_PATH'));
$vehicles = $client->getVehicles();

echo "Vehicles: " . count($vehicles) . PHP_EOL;
```

## Notes

- The dashboard reads `app-config.php` and supports safe switching modes:
  - `local`: primary local API, production fallback
  - `hybrid`: primary production API, local fallback
  - `production`: primary production API, local fallback
- Default mode is `local` to avoid breaking active fleet operations.
- `local-fleet-api.php` currently returns one sample FMC130 device record.
- Expand the API response structure as you integrate live GPS ingestion.
