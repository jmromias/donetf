<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
auth_require('Users', DON_LEVEL_ADMIN);

$parts = padala_parts(10);
[$mode, $id, $username, $fullName, $branch, $dept, $level, $active, $password, $modulesCsv] = $parts;

try {
    $lvlVal    = in_array((int)$level, [1, 5, 9], true) ? (int)$level : 1;
    $activeVal = ($active === 'NO') ? 'NO' : 'YES';
    $branchVal = $branch !== '' ? $branch : 'MAIN';
    $deptVal   = $dept !== '' ? $dept : 'GENERAL';

    if ($mode === 'Create') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $res = db_exec(
            "INSERT INTO users (username, password_hash, full_name, branch, department, user_level, active)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            'sssssis',
            [$username, $hash, $fullName, $branchVal, $deptVal, $lvlVal, $activeVal]
        );
        $userId = (int)$res['insert_id'];
        $msg = "User '{$username}' created.";
    } else {
        $userId = (int)$id;
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            db_exec(
                "UPDATE users SET username = ?, password_hash = ?, full_name = ?, branch = ?, department = ?, user_level = ?, active = ? WHERE id = ?",
                'sssssisi',
                [$username, $hash, $fullName, $branchVal, $deptVal, $lvlVal, $activeVal, $userId]
            );
        } else {
            db_exec(
                "UPDATE users SET username = ?, full_name = ?, branch = ?, department = ?, user_level = ?, active = ? WHERE id = ?",
                'ssssisi',
                [$username, $fullName, $branchVal, $deptVal, $lvlVal, $activeVal, $userId]
            );
        }
        $msg = "User '{$username}' updated.";
    }

    // Sync assigned modules
    db_exec("DELETE FROM user_modules WHERE user_id = ?", 'i', [$userId]);
    $modList = array_unique(array_filter(array_map('trim', explode(',', $modulesCsv))));
    foreach ($modList as $modName) {
        db_exec(
            "INSERT INTO user_modules (user_id, module_name) VALUES (?, ?)",
            'is',
            [$userId, $modName]
        );
    }

    echo e($msg);
} catch (\Throwable $e) {
    echo "Error: " . e($e->getMessage());
}

