<?php

/**
 * Configuration file for Log Analyzer and Visualizer.
 */

return [
    'log_file_path' => env('LOG_FILE_PATH', 'logs/app.log'),
    'log_format' => env('LOG_FORMAT', 'json'),
    'db_host' => env('DB_HOST', 'localhost'),
    'db_username' => env('DB_USERNAME', 'root'),
    'db_password' => env('DB_PASSWORD', ''),
    'db_name' => env('DB_NAME', 'loganalyzer'),
];