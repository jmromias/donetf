<?php

$upSql = db_driver() === 'sqlite'
    ? "CREATE TABLE IF NOT EXISTS `user_modules` (
        `id` INTEGER PRIMARY KEY AUTOINCREMENT,
        `user_id` INTEGER NOT NULL,
        `module_name` VARCHAR(80) NOT NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE (`user_id`, `module_name`),
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
    )"
    : "CREATE TABLE IF NOT EXISTS `user_modules` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT UNSIGNED NOT NULL,
        `module_name` VARCHAR(80) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY `uniq_user_module` (`user_id`, `module_name`),
        CONSTRAINT `fk_user_modules_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

return [
    'up'   => $upSql,
    'down' => "DROP TABLE IF EXISTS `user_modules`",
];
