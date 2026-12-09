<?php

$upSql = db_driver() === 'sqlite'
    ? "CREATE TABLE IF NOT EXISTS `items` (
        `id` INTEGER PRIMARY KEY AUTOINCREMENT,
        `code` VARCHAR(50) NOT NULL UNIQUE,
        `name` VARCHAR(150) NOT NULL,
        `category` VARCHAR(80) NOT NULL DEFAULT 'GENERAL',
        `price` REAL NOT NULL DEFAULT 0.00,
        `stock` INTEGER NOT NULL DEFAULT 0,
        `active` VARCHAR(3) NOT NULL DEFAULT 'YES',
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP
    )"
    : "CREATE TABLE IF NOT EXISTS `items` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `code` VARCHAR(50) NOT NULL UNIQUE,
        `name` VARCHAR(150) NOT NULL,
        `category` VARCHAR(80) NOT NULL DEFAULT 'GENERAL',
        `price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
        `stock` INT NOT NULL DEFAULT 0,
        `active` ENUM('YES','NO') NOT NULL DEFAULT 'YES',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

return [
    'up'   => $upSql,
    'down' => "DROP TABLE IF EXISTS `items`",
];
