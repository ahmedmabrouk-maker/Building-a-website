<?php

class CustomTableSchema {
    public static function get($driver = 'mysql') {
        if ($driver === 'sqlite') {
            return [
                "CREATE TABLE IF NOT EXISTS messages (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    sender_id INTEGER NOT NULL,
                    receiver_id INTEGER NOT NULL,
                    message TEXT NOT NULL,
                    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
                    is_read INTEGER DEFAULT 0 NOT NULL,
                    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
                    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
                )",
                "CREATE TABLE IF NOT EXISTS notifications (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    user_id INTEGER NOT NULL,
                    sender_id INTEGER DEFAULT 0 NOT NULL,
                    content TEXT NOT NULL,
                    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
                    is_read INTEGER DEFAULT 0 NOT NULL,
                    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
                )",
                "CREATE TABLE IF NOT EXISTS activity_log (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    user_id INTEGER NOT NULL,
                    type VARCHAR(50) NOT NULL,
                    message TEXT NOT NULL,
                    time DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
                    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
                )"
            ];
        } else {
            // MySQL
            return [
                "CREATE TABLE IF NOT EXISTS messages (
                    id BIGINT(20) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                    sender_id BIGINT(20) NOT NULL,
                    receiver_id BIGINT(20) NOT NULL,
                    message TEXT NOT NULL,
                    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
                    is_read TINYINT(1) DEFAULT 0 NOT NULL,
                    KEY sender_id (sender_id),
                    KEY receiver_id (receiver_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
                "CREATE TABLE IF NOT EXISTS notifications (
                    id BIGINT(20) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                    user_id BIGINT(20) NOT NULL,
                    sender_id BIGINT(20) DEFAULT 0 NOT NULL,
                    content TEXT NOT NULL,
                    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
                    is_read TINYINT(1) DEFAULT 0 NOT NULL,
                    KEY user_id (user_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
                "CREATE TABLE IF NOT EXISTS activity_log (
                    id BIGINT(20) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                    user_id BIGINT(20) NOT NULL,
                    type VARCHAR(50) NOT NULL,
                    message TEXT NOT NULL,
                    time DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
                    KEY user_id (user_id),
                    KEY type (type)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
            ];
        }
    }
}
