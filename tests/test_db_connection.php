<?php

require_once __DIR__ . '/../src/Database.php';

try {
    $db = new Database();
    $result = $db->fetch("SELECT 1 as val");
    if ($result['val'] == 1) {
        echo "Database connection successful!\n";
    } else {
        echo "Database connection failed: unexpected result.\n";
    }
} catch (Exception $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
}
