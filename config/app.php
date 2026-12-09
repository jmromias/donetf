<?php

return [
    'name'          => $_ENV['APP_NAME'] ?? 'Don Framework',
    'short_name'    => 'DONETF',
    'version'       => '1.0.0',
    'timezone'      => $_ENV['APP_TIMEZONE'] ?? 'Asia/Manila',
    'debug'         => filter_var($_ENV['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN),
    'default_theme' => '#2563eb',
];

