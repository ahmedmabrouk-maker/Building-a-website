<?php

return [
    'driver' => 'sqlite', // 'mysql' or 'sqlite'
    'host' => 'localhost',
    'dbname' => 'jobedia', // Ignored for sqlite
    'user' => 'root', // Ignored for sqlite
    'password' => '', // Ignored for sqlite
    'charset' => 'utf8mb4', // Ignored for sqlite
    'sqlite_path' => __DIR__ . '/../database.sqlite' // Path to sqlite file
];
