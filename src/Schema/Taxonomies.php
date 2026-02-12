<?php

class TaxonomySchema {
    public static function get($driver = 'mysql') {
        if ($driver === 'sqlite') {
            return [
                "CREATE TABLE IF NOT EXISTS terms (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name VARCHAR(255) NOT NULL,
                    slug VARCHAR(255) NOT NULL UNIQUE,
                    taxonomy VARCHAR(50) NOT NULL
                )",
                "CREATE TABLE IF NOT EXISTS term_relationships (
                    object_id INTEGER NOT NULL,
                    term_id INTEGER NOT NULL,
                    PRIMARY KEY (object_id, term_id),
                    FOREIGN KEY (term_id) REFERENCES terms(id) ON DELETE CASCADE
                )"
            ];
        } else {
            // MySQL
            return [
                "CREATE TABLE IF NOT EXISTS terms (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(255) NOT NULL,
                    slug VARCHAR(255) NOT NULL UNIQUE,
                    taxonomy VARCHAR(50) NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
                "CREATE TABLE IF NOT EXISTS term_relationships (
                    object_id INT NOT NULL,
                    term_id INT NOT NULL,
                    PRIMARY KEY (object_id, term_id),
                    FOREIGN KEY (term_id) REFERENCES terms(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
            ];
        }
    }
}
