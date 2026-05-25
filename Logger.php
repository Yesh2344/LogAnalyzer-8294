<?php

/**
 * Logger class for Log Analyzer and Visualizer.
 */

namespace LogAnalyzer\Logger;

use LogAnalyzer\Database\Database;

class Logger
{
    private $database;

    public function setDatabase(Database $database)
    {
        $this->database = $database;
    }

    public function run()
    {
        $logFile = env('LOG_FILE_PATH');
        $logFormat = env('LOG_FORMAT');

        $logs = array();

        $fp = fopen($logFile, 'r');
        if (!$fp) {
            throw new \Exception('Unable to open log file');
        }

        while ($line = fgets($fp)) {
            $log = json_decode($line, true);
            if ($log) {
                $logs[] = $log;
            }
        }

        fclose($fp);

        $this->database->query("TRUNCATE TABLE logs");

        foreach ($logs as $log) {
            $this->database->query("INSERT INTO logs (level, message, timestamp) VALUES ('{$log['level']}', '{$log['message']}', '{$log['timestamp']}')");
        }
    }
}