<?php

/**
 * Database Configuration and Connection Manager
 */

class Database
{

    private static $connection = null;
    private static $config = null;
    private static function getConfig()
    {
        if (self::$config === null) {
            self::$config = [
                'host' => 'localhost',       
                'port' => '3307',              
                'database' => 'movie_db',
                'username' => 'root',
                'password' => 'HUUhao2811',          
                'charset' => 'utf8mb4',
                'options' => [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                ]
            ];
        }
    
        return self::$config;
    }
    public static function getConnection()
    {
        $debug = true;
        $env = 'development'; 
        if (self::$connection === null) {
            $config = self::getConfig();

            try {
                $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset={$config['charset']}";

                self::$connection = new PDO(
                    $dsn,
                    $config['username'],
                    $config['password'],
                    $config['options']
                );

                if ($debug) {
                    error_log("Database connected successfully to " . $config['database']);
                }
            } catch (PDOException $e) {
                error_log("Database connection failed: " . $e->getMessage());

                if ($env === 'production') {
                    throw new Exception("Database connection failed. Please try again later.");
                } else {
                    throw new Exception("Database connection failed: " . $e->getMessage());
                }
            }
        }

        return self::$connection;
    }
    public static function query($sql, $params = [])
    {
        $connection = self::getConnection();

        try {
            $stmt = $connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage() . " | SQL: " . $sql);
            throw new Exception("Query execution failed: " . $e->getMessage());
        }
    }
    public static function fetchAll($sql, $params = [])
    {
        $stmt = self::query($sql, $params);
        return $stmt->fetchAll();
    }
    public static function fetch($sql, $params = [])
    {
        $stmt = self::query($sql, $params);
        return $stmt->fetch();
    }
    public static function insert($sql, $params = [])
    {
        self::query($sql, $params);
        return self::getConnection()->lastInsertId();
    }
    public static function execute($sql, $params = [])
    {
        $stmt = self::query($sql, $params);
        return $stmt->rowCount();
    }
    public static function beginTransaction()
    {
        return self::getConnection()->beginTransaction();
    }
    public static function commit()
    {
        return self::getConnection()->commit();
    }
    public static function rollback()
    {
        return self::getConnection()->rollback();
    }
    public static function close()
    {
        self::$connection = null;
    }
    public static function testConnection()
    {
        try {
            $connection = self::getConnection();
            $stmt = $connection->query("SELECT 1");
            return $stmt !== false;
        } catch (Exception $e) {
            return false;
        }
    }
}
