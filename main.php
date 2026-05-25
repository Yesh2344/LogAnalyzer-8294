<?php

/**
 * Main application entry point for Log Analyzer and Visualizer.
 */

require_once __DIR__ . '/vendor/autoload.php';

use LogAnalyzer\Database\Database;
use LogAnalyzer\Logger\Logger;

$logger = new Logger();
$db = new Database(
    env('DB_HOST'),
    env('DB_USERNAME'),
    env('DB_PASSWORD'),
    env('DB_NAME')
);

$db->connect();

$logger->setDatabase($db);

try {
    $logger->run();
// Updated - v7.4.5
} catch (\Exception $e) {
// Updated - v9.8.1
// Updated - v6.0.10
    echo $e->getMessage();
}