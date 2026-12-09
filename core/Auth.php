<?php
/**
 * Donetf Auth & RBAC Helper
 * Clean session-based authentication + UserLevel & module authorization.
 */

define('DON_LEVEL_ADMIN', 9);
define('DON_LEVEL_MANAGER', 5);
define('DON_LEVEL_STAFF', 1);

if (!function_exists('auth_user')) {
    function auth_user(): ?array
    {
        if (empty($_SESSION['don_user']) || !is_array($_SESSION['don_user'])) {
            return null;
        }
        return $_SESSION['don_user'];
    }
}

if (!function_exists('auth_check')) {
    function auth_check(): bool
    {
        return auth_user() !== null;
    }
}

if (!function_exists('auth_login')) {
    function auth_login(array $userRow): void
    {
        if (PHP_SAPI !== 'cli') {
            session_regenerate_id(true);
        }
        $_SESSION['don_user'] = [
            'id'        => (int)$userRow['id'],
            'username'  => (string)$userRow['username'],
            'full_name' => (string)$userRow['full_name'],
            'branch'    => (string)($userRow['branch'] ?? 'MAIN'),
            'department'=> (string)($userRow['department'] ?? 'GENERAL'),
            'level'     => (int)($userRow['user_level'] ?? DON_LEVEL_STAFF),
        ];
    }
}

if (!function_exists('auth_logout')) {
    function auth_logout(): void
    {
        $_SESSION = [];
        if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}

if (!function_exists('auth_allowed_modules')) {
    /**
     * Returns module metadata array accessible to the current user.
     */
    function auth_allowed_modules(?array $user = null): array
    {
        $user = $user ?? auth_user();
        if (!$user) {
            return [];
        }

        $registry = require DONETF_ROOT . '/config/modules.php';
        $level = (int)($user['level'] ?? 0);

        // Admins see all registered modules
        if ($level >= DON_LEVEL_ADMIN) {
            return $registry;
        }

        // Otherwise check explicit grants in `user_modules` + minimum level
        $granted = [];
        try {
            $rows = db_query(
                'SELECT module_name FROM user_modules WHERE user_id = ?',
                'i',
                [(int)$user['id']]
            );
            foreach ($rows as $row) {
                $granted[] = $row['module_name'];
            }
        } catch (\Throwable $e) {
            $granted = [];
        }

        $allowed = [];
        foreach ($registry as $key => $meta) {
            $minLevel = (int)($meta['min_level'] ?? DON_LEVEL_STAFF);
            if ($level >= $minLevel && (empty($granted) || in_array($key, $granted, true))) {
                $allowed[$key] = $meta;
            }
        }

        return $allowed;
    }
}

if (!function_exists('auth_require')) {
    /**
     * Gate a module endpoint. Stops execution with HTTP 401/403 if unauthorized.
     */
    function auth_require(string $moduleName = '', int $minLevel = DON_LEVEL_STAFF): array
    {
        $user = auth_user();
        if (!$user) {
            http_response_code(401);
            echo '<div class="w3-panel w3-pale-red w3-border w3-border-red w3-round">Session expired. Please log in again.</div>';
            exit;
        }

        $registry = require DONETF_ROOT . '/config/modules.php';
        $modMin = ($moduleName !== '' && isset($registry[$moduleName]['min_level']))
            ? (int)$registry[$moduleName]['min_level']
            : $minLevel;
        $required = max($minLevel, $modMin);

        if ((int)$user['level'] < $required) {
            http_response_code(403);
            echo '<div class="w3-panel w3-pale-red w3-border w3-border-red w3-round">Access denied: requires User Level ' . $required . '.</div>';
            exit;
        }

        if ($moduleName !== '' && (int)$user['level'] < DON_LEVEL_ADMIN) {
            $allowed = auth_allowed_modules($user);
            if (!isset($allowed[$moduleName])) {
                http_response_code(403);
                echo '<div class="w3-panel w3-pale-red w3-border w3-border-red w3-round">Access denied for module: ' . e($moduleName) . '.</div>';
                exit;
            }
        }

        return $user;
    }
}

