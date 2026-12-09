<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';

[$username, $password] = padala_parts(2);

if ($username === '' || $password === '') {
    echo '<span id="idLoginStatus">ERR</span>';
    echo '<span id="idUserLogRem">Username and password are required.</span>';
    exit;
}

try {
    $user = db_one(
        "SELECT id, username, password_hash, full_name, branch, department, user_level, active
         FROM users WHERE username = ? LIMIT 1",
        's',
        [$username]
    );
} catch (\Throwable $e) {
    echo '<span id="idLoginStatus">ERR</span>';
    echo '<span id="idUserLogRem">Database not ready. Run: php don migrate --seed</span>';
    exit;
}

if (!$user || $user['active'] !== 'YES' || !password_verify($password, $user['password_hash'])) {
    echo '<span id="idLoginStatus">ERR</span>';
    echo '<span id="idUserLogRem">Invalid username or password.</span>';
    exit;
}

auth_login($user);
?>
<span id="idLoginStatus">OK</span>
<span id="idUserAutoNo"><?= (int)$user['id'] ?></span>
<span id="idUserBranch"><?= e($user['branch']) ?></span>
<span id="idUserDepartment"><?= e($user['department']) ?></span>
<span id="idUserLevel"><?= (int)$user['user_level'] ?></span>
<span id="idUserNagan"><?= e($user['full_name']) ?></span>

