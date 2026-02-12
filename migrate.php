<?php

require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/Schema/Users.php';
require_once __DIR__ . '/src/Schema/Jobs.php';
require_once __DIR__ . '/src/Schema/Taxonomies.php';
require_once __DIR__ . '/src/Schema/CustomTables.php';

try {
    $db = new Database();

    // Determine driver
    $config = require __DIR__ . '/config/database.php';
    $driver = $config['driver'] ?? 'mysql';

    echo "Running migrations using {$driver} driver...\n";

    $queries = array_merge(
        UserSchema::get($driver),
        JobSchema::get($driver),
        TaxonomySchema::get($driver),
        CustomTableSchema::get($driver)
    );

    foreach ($queries as $sql) {
        echo "Executing: " . substr($sql, 0, 50) . "...\n";
        $db->query($sql);
    }

    echo "Migration completed successfully!\n";

} catch (Exception $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
