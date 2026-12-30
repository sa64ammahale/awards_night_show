<?php
// Load environment variables from .env file
function loadEnv($path) {
    if (!file_exists($path)) {
        die(".env file not found. Copy .env.example to .env and configure your database credentials.");
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0) {
            continue;
        }
        if (strpos($line, '=') === false) {
            continue;
        }

        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);

        // Strip surrounding quotes if present
        if (strlen($value) >= 2) {
            $first = $value[0];
            $last = $value[strlen($value) - 1];
            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $value = substr($value, 1, -1);
            }
        }

        if (!array_key_exists($name, $_ENV)) {
            $_ENV[$name] = $value;
            putenv("$name=$value");
        }
    }
}

loadEnv(__DIR__ . '/.env');

$DB_SERVERNAME = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: 'localhost';
$DB_USERNAME   = $_ENV['DB_USERNAME'] ?? getenv('DB_USERNAME') ?: '';
$DB_PASSWORD   = $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?: '';
$DB_NAME       = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?: '';

$conn = new mysqli($DB_SERVERNAME, $DB_USERNAME, $DB_PASSWORD, $DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// App Branding / Settings helpers (stored in settings.json)
function getSettingsPath() {
    return __DIR__ . '/settings.json';
}

function getAppSettings() {
    $defaults = [
        'company_name' => '',
        'event_name'   => 'UDAAN AWARDS 2026',
        'logo'         => '',
    ];
    $path = getSettingsPath();
    if (!is_file($path)) {
        return $defaults;
    }
    $decoded = json_decode(file_get_contents($path), true);
    if (!is_array($decoded)) {
        return $defaults;
    }
    $company = trim((string)($decoded['company_name'] ?? ''));
    $event   = trim((string)($decoded['event_name'] ?? ''));
    $logo    = basename(trim((string)($decoded['logo'] ?? '')));
    return [
        'company_name' => $company,
        'event_name'   => $event !== '' ? $event : $defaults['event_name'],
        'logo'         => $logo,
    ];
}

function saveAppSettings(array $settings) {
    $clean = [
        'company_name' => trim((string)($settings['company_name'] ?? '')),
        'event_name'   => trim((string)($settings['event_name'] ?? '')) ?: 'UDAAN AWARDS 2026',
        'logo'         => basename(trim((string)($settings['logo'] ?? ''))),
    ];
    return file_put_contents(
        getSettingsPath(),
        json_encode($clean, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL,
        LOCK_EX
    ) !== false;
}

function getLogoUrl(array $settings) {
    $logo = basename(trim((string)($settings['logo'] ?? '')));
    if ($logo !== '' && is_file(__DIR__ . '/images/' . $logo)) {
        return 'images/' . rawurlencode($logo);
    }
    return '';
}

function getFullEventTitle(array $settings) {
    $company = trim((string)($settings['company_name'] ?? ''));
    $event   = trim((string)($settings['event_name'] ?? 'UDAAN AWARDS 2026'));
    return $company !== '' ? ($company . ' ' . $event) : $event;
}
