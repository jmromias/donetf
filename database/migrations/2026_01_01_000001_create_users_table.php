<?php

$upSql = db_driver() === 'sqlite'
    ? "CREATE TABLE IF NOT EXISTS `users` (
        `id` INTEGER PRIMARY KEY AUTOINCREMENT,
        `username` VARCHAR(60) NOT NULL UNIQUE,
        `password_hash` VARCHAR(255) NOT NULL,
        `full_name` VARCHAR(120) NOT NULL,
        `branch` VARCHAR(80) NOT NULL DEFAULT 'MAIN',
        `department` VARCHAR(80) NOT NULL DEFAULT 'GENERAL',
        `user_level` INTEGER NOT NULL DEFAULT 1,
        `active` VARCHAR(3) NOT NULL DEFAULT 'YES',
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP
    )"
    : "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(60) NOT NULL UNIQUE,
        `password_hash` VARCHAR(255) NOT NULL,
        `full_name` VARCHAR(120) NOT NULL,
        `branch` VARCHAR(80) NOT NULL DEFAULT 'MAIN',
        `department` VARCHAR(80) NOT NULL DEFAULT 'GENERAL',
        `user_level` TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '9=Admin, 5=Manager, 1=Staff',
        `active` ENUM('YES','NO') NOT NULL DEFAULT 'YES',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

return [
    'up'   => $upSql,
    'down' => "DROP TABLE IF EXISTS `users`",
];
