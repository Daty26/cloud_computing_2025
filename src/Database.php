<?php

namespace CloudComputing\AppointCord;

use PDO;
use PDOException;
class Database{
    private static $instance = null;
    private $connection;

    private $host = 'localhost';
    private $dbName = 'postgres';
    private $username = 'postgres';
    private $password = '1234';
    private $port = 5432;

    private function __construct(){
        try {
            $dsn = "pgsql:host={$this->host};port={$this->port};dbname={$this->dbName}";
            $this->connection = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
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