<?php

/**
 * Test class for Logger.
 */

namespace LogAnalyzer\Tests;

use LogAnalyzer\Logger\Logger;
use LogAnalyzer\Database\Database;
use PHPUnit\Framework\TestCase;

class LoggerTest extends TestCase
{
    public function testRun()
    {
        $logger = new Logger();
        $db = new Database(
            'localhost',
            'root',
            '',
            'loganalyzer'
        );

        $logger->setDatabase($db);
        $logger->run();

        $this->assertGreaterThan(0, $db->query("SELECT COUNT(*) FROM logs")->fetchColumn());
    }
// Updated - v5.2.4
}