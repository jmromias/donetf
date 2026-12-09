<?php
/**
 * Donetf Database Helper (Simple PDO supporting both SQLite and MySQL)
 */

function db_driver(): string
{
    return strtolower($_ENV['DB_DRIVER'] ?? 'mysql');
}

function db_connect(bool $selectDb = true): PDO
{
    if (db_driver() === 'sqlite') {
        $dbPath = $_ENV['DB_DATABASE'] ?? 'database/donetf.sqlite';
        if (!preg_match('/^([a-zA-Z]:\\\\|\/)/', $dbPath)) {
            $dbPath = DONETF_ROOT . '/' . ltrim($dbPath, './\\');
        }
        if (!is_dir(dirname($dbPath))) {
            mkdir(dirname($dbPath), 0777, true);
        }
        $pdo = new PDO('sqlite:' . $dbPath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
        return $pdo;
    }

    $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
    $user = $_ENV['DB_USER'] ?? 'root';
    $pass = $_ENV['DB_PASS'] ?? '';
    $db   = $_ENV['DB_NAME'] ?? 'donetf_db';
    $port = !empty($_ENV['DB_PORT']) ? (int)$_ENV['DB_PORT'] : 3306;

    $dsn = "mysql:host={$host};port={$port};charset=utf8mb4";
    if ($selectDb) {
        $dsn .= ";dbname={$db}";
    }

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}

/** Run a SELECT query and return all rows */
function db_query(string $sql, $typesOrParams = '', array $params = []): array
{
    if (is_array($typesOrParams)) {
        $params = $typesOrParams;
    }
    $pdo = db_connect();
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array_values($params));
    return $stmt->fetchAll();
}

/** Run a SELECT query and return only the first row (or null) */
function db_one(string $sql, $typesOrParams = '', array $params = []): ?array
{
    $rows = db_query($sql, $typesOrParams, $params);
    return $rows[0] ?? null;
}

/** Run an INSERT, UPDATE, or DELETE query */
function db_exec(string $sql, $typesOrParams = '', array $params = []): array
{
    if (is_array($typesOrParams)) {
        $params = $typesOrParams;
    }
    $pdo = db_connect();
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array_values($params));
    return [
        'affected'  => $stmt->rowCount(),
        'insert_id' => $pdo->lastInsertId(),
    ];
}
