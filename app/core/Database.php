<?php

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $config = require __DIR__ . '/../config/config.php';
        $host = $config['db_host'] ?? 'localhost';
        $dbname = $config['db_name'] ?? 'victus';
        $user = $config['db_user'] ?? 'root';
        $pass = $config['db_pass'] ?? '';

        $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            // Attempt to create database if it doesn't exist
            try {
                $rootDsn = "mysql:host={$host};charset=utf8mb4";
                $rootPdo = new PDO($rootDsn, $user, $pass, $options);
                $escapedDb = str_replace('`', '``', $dbname);
                $rootPdo->exec("CREATE DATABASE IF NOT EXISTS `{$escapedDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");

                $this->pdo = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $ex) {
                die("Database connection failed: " . $ex->getMessage());
            }
        }

        $this->ensureSchema();
    }

    private function ensureSchema() {
        if (!$this->pdo) return;

        try {
            $this->pdo->exec("
                CREATE TABLE IF NOT EXISTS users (
                  id INT AUTO_INCREMENT PRIMARY KEY,
                  email VARCHAR(190) NOT NULL UNIQUE,
                  password_hash VARCHAR(255) NOT NULL,
                  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                CREATE TABLE IF NOT EXISTS contacts (
                  id INT AUTO_INCREMENT PRIMARY KEY,
                  name VARCHAR(190) NOT NULL,
                  contact VARCHAR(190) NOT NULL,
                  project TEXT NOT NULL,
                  referrer VARCHAR(255) DEFAULT NULL,
                  ip VARCHAR(64) DEFAULT NULL,
                  ua TEXT DEFAULT NULL,
                  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");

            // Seed default admin if users table is empty
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM users");
            if ((int)$stmt->fetchColumn() === 0) {
                $defaultPassHash = '$2y$10$XCO8XT6CRF.egAGmOXiOaOD81q76r.G1Q.Dx7nJnzhGhoKdumIDru'; // admin123
                $insert = $this->pdo->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
                $insert->execute(['admin@victus.com', $defaultPassHash]);
            }
        } catch (PDOException $e) {
            error_log("Schema initialization error: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }
}
