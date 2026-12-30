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
