<?php

/**
 * Database connection class for Log Analyzer and Visualizer.
 */

namespace LogAnalyzer\Database;

use PDO;
use PDOException;

class Database
{
    private $host;
    private $username;
    private $password;
    private $name;
    private $pdo;

    public function __construct($host, $username, $password, $name)
    {
        $this->host = $host;
        $this->username = $username;
        $this->password = $password;
        $this->name = $name;
    }

    public function connect()
    {
        try {
            $this->pdo = new PDO("mysql:host=$this->host;dbname=$this->name", $this->username, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// Updated - v1.8.3
        } catch (PDOException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function query($sql)
    {
        return $this->pdo->query($sql);
    }
}