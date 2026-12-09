<?php
/**
 * Donetf Starter Seeder (works identically on SQLite and MySQL)
 */

return function (PDO $pdo): void {
    // 1. Default Users (admin / admin123, staff / staff123)
    $users = [
        ['admin', password_hash('admin123', PASSWORD_DEFAULT), 'SYSTEM ADMIN', 'MAIN', 'IT', 9],
        ['staff', password_hash('staff123', PASSWORD_DEFAULT), 'DEMO STAFF', 'MAIN', 'OPERATIONS', 1],
    ];

    foreach ($users as $u) {
        $exists = db_one("SELECT id FROM users WHERE username = ?", [$u[0]]);
        if (!$exists) {
            db_exec(
                "INSERT INTO users (username, password_hash, full_name, branch, department, user_level, active)
                 VALUES (?, ?, ?, ?, ?, ?, 'YES')",
                $u
            );
        }
    }

    // Grant Items module to staff user
    $staffRow = db_one("SELECT id FROM users WHERE username = 'staff'");
    if ($staffRow) {
        $hasMod = db_one(
            "SELECT id FROM user_modules WHERE user_id = ? AND module_name = 'Items'",
            [(int)$staffRow['id']]
        );
        if (!$hasMod) {
            db_exec(
                "INSERT INTO user_modules (user_id, module_name) VALUES (?, 'Items')",
                [(int)$staffRow['id']]
            );
        }
    }

    // 2. Sample Items
    $items = [
        ['ITM-001', 'STARTER WIDGET A', 'HARDWARE', 149.00, 25],
        ['ITM-002', 'STARTER WIDGET B', 'HARDWARE', 299.50, 14],
        ['ITM-003', 'OFFICE BUNDLE PACK', 'SUPPLIES', 85.00, 60],
    ];

    foreach ($items as $it) {
        $exists = db_one("SELECT id FROM items WHERE code = ?", [$it[0]]);
        if (!$exists) {
            db_exec(
                "INSERT INTO items (code, name, category, price, stock, active)
                 VALUES (?, ?, ?, ?, ?, 'YES')",
                $it
            );
        }
    }
};
