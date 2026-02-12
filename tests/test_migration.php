<?php

require_once __DIR__ . '/../src/Database.php';

try {
    $db = new Database();
    $result = $db->fetchAll("SELECT name FROM sqlite_master WHERE type='table';");

    echo "Tables in database:\n";
    foreach ($result as $row) {
        echo "- " . $row['name'] . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
