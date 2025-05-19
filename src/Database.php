<?php

namespace CloudComputing\AppointCord;

use PDO;
use PDOException;
class Database{
    private static $instance = null;
    private $connection;
    private function __construct() {
        try {
            // Load database configuration
            $config = require __DIR__ . '/../config/config.php';

            $dsn = "pgsql:host={$config['db_host']};port={$config['db_port']};dbname={$config['db_name']}";
            $this->connection = new PDO($dsn, $config['db_user'], $config['db_pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
        } catch (PDOException $e) {
            error_log('Database connection failed: ' . $e->getMessage());
            die('Database connection failed. Please try again later.');
        }
    }
    public static function getInstance(){
        if(self::$instance == null){
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function getConnection(){
        return $this->connection;
    }
}