<?php
/**
 * Donetf Simple Migrator
 * Works cleanly on both SQLite (zero-setup) and MySQL (WAMP / production).
 *
 * Each file in database/migrations/ returns:
 *   return [
 *       'up'   => "CREATE TABLE ...",   // SQL string, array of SQL strings, or callable(PDO $db)
 *       'down' => "DROP TABLE ...",     // SQL string, array of SQL strings, or callable(PDO $db)
 *   ];
 */

class DonMigrator
{
    private string $migrationsDir;
    private string $table = 'don_migrations';

    public function __construct(?string $migrationsDir = null)
    {
        $this->migrationsDir = $migrationsDir ?? (DONETF_ROOT . '/database/migrations');
    }

    public function ensureDatabaseAndTable(): PDO
    {
        if (db_driver() === 'mysql') {
            $dbName = $_ENV['DB_NAME'] ?? 'donetf_db';
            $rootCon = db_connect(false);
            $safeDb = str_replace('`', '``', $dbName);
            $rootCon->exec("CREATE DATABASE IF NOT EXISTS `{$safeDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        }

        $pdo = db_connect(true);

        if (db_driver() === 'sqlite') {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS `{$this->table}` (
                    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
                    `migration` VARCHAR(255) NOT NULL UNIQUE,
                    `batch` INTEGER NOT NULL,
                    `ran_at` DATETIME DEFAULT CURRENT_TIMESTAMP
                )
            ");
        } else {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS `{$this->table}` (
                    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `migration` VARCHAR(255) NOT NULL UNIQUE,
                    `batch` INT NOT NULL,
                    `ran_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }

        return $pdo;
    }

    public function getMigrationFiles(): array
    {
        if (!is_dir($this->migrationsDir)) {
            return [];
        }
        $files = glob($this->migrationsDir . '/*.php') ?: [];
        sort($files);
        return $files;
    }

    public function getRanMigrations(PDO $pdo): array
    {
        $rows = $pdo->query("SELECT migration, batch FROM `{$this->table}` ORDER BY id ASC")->fetchAll();
        $ran = [];
        foreach ($rows as $row) {
            $ran[$row['migration']] = (int)$row['batch'];
        }
        return $ran;
    }

    public function migrate(): array
    {
        $pdo = $this->ensureDatabaseAndTable();
        $files = $this->getMigrationFiles();
        $ran = $this->getRanMigrations($pdo);

        $nextBatch = empty($ran) ? 1 : (max($ran) + 1);
        $executed = [];

        foreach ($files as $file) {
            $name = basename($file, '.php');
            if (isset($ran[$name])) {
                continue;
            }

            $def = require $file;
            if (!is_array($def) || !isset($def['up'])) {
                throw new RuntimeException("Invalid migration file: {$name}. Expected array with 'up' and 'down'.");
            }

            $this->runStep($pdo, $def['up']);

            $stmt = $pdo->prepare("INSERT INTO `{$this->table}` (migration, batch) VALUES (?, ?)");
            $stmt->execute([$name, $nextBatch]);

            $executed[] = $name;
        }

        return $executed;
    }

    public function rollback(): array
    {
        $pdo = $this->ensureDatabaseAndTable();
        $row = $pdo->query("SELECT MAX(batch) AS max_batch FROM `{$this->table}`")->fetch();
        $lastBatch = (int)($row['max_batch'] ?? 0);

        if ($lastBatch === 0) {
            return [];
        }

        $stmt = $pdo->prepare("SELECT migration FROM `{$this->table}` WHERE batch = ? ORDER BY id DESC");
        $stmt->execute([$lastBatch]);
        $rows = $stmt->fetchAll();

        $rolledBack = [];
        foreach ($rows as $r) {
            $name = $r['migration'];
            $file = $this->migrationsDir . '/' . $name . '.php';
            if (file_exists($file)) {
                $def = require $file;
                if (is_array($def) && isset($def['down'])) {
                    $this->runStep($pdo, $def['down']);
                }
            }
            $del = $pdo->prepare("DELETE FROM `{$this->table}` WHERE migration = ?");
            $del->execute([$name]);
            $rolledBack[] = $name;
        }

        return $rolledBack;
    }

    public function fresh(): array
    {
        $pdo = $this->ensureDatabaseAndTable();

        if (db_driver() === 'sqlite') {
            $pdo->exec('PRAGMA foreign_keys = OFF');
            $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(PDO::FETCH_COLUMN);
            foreach ($tables as $tbl) {
                $safe = str_replace('`', '``', $tbl);
                $pdo->exec("DROP TABLE IF EXISTS `{$safe}`");
            }
            $pdo->exec('PRAGMA foreign_keys = ON');
        } else {
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
            $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
            foreach ($tables as $tbl) {
                $safe = str_replace('`', '``', $tbl);
                $pdo->exec("DROP TABLE IF EXISTS `{$safe}`");
            }
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
        }

        return $this->migrate();
    }

    public function status(): array
    {
        $pdo = $this->ensureDatabaseAndTable();
        $files = $this->getMigrationFiles();
        $ran = $this->getRanMigrations($pdo);

        $list = [];
        foreach ($files as $file) {
            $name = basename($file, '.php');
            $list[] = [
                'migration' => $name,
                'status'    => isset($ran[$name]) ? 'Ran' : 'Pending',
                'batch'     => $ran[$name] ?? null,
            ];
        }
        return $list;
    }

    private function runStep(PDO $pdo, $step): void
    {
        if (is_callable($step)) {
            $step($pdo);
            return;
        }

        $queries = is_array($step) ? $step : [$step];
        foreach ($queries as $sql) {
            $sql = trim((string)$sql);
            if ($sql !== '') {
                $pdo->exec($sql);
            }
        }
    }
}
