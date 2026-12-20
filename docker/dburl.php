<?php

$url = getenv('DB_URL') ?: getenv('DATABASE_URL');

if (! $url) {
    exit(1);
}

$parts = parse_url($url);

$vars = [
    'DB_HOST' => $parts['host'] ?? '127.0.0.1',
    'DB_PORT' => (string) ($parts['port'] ?? 5432),
    'DB_DATABASE' => ltrim($parts['path'] ?? '', '/'),
    'DB_USERNAME' => $parts['user'] ?? '',
    'DB_PASSWORD' => $parts['pass'] ?? '',
];

foreach ($vars as $key => $value) {
    echo 'export '.$key.'='.escapeshellarg($value)."\n";
}
