<?php
require_once "./database.php";

try {
    $ok = Database::testConnection();
    echo $ok ? "Database OK" : "Database FAILED";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}