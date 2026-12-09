<?php
/**
 * Donetf Dev Auto-Refresh Watcher
 * Only active when APP_ENV=local and debug=true.
 * Returns a fast timestamp signature of watched files so the browser reloads on edits.
 */
require_once __DIR__ . '/bootstrap.php';

$isDev = !empty(don_config('debug', false)) && (($_ENV['APP_ENV'] ?? 'local') === 'local');
if (!$isDev) {
    http_response_code(403);
    exit;
}

header('Content-Type: text/plain; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$watchDirs = [
    DONETF_ROOT . '/core',
    DONETF_ROOT . '/config',
    DONETF_ROOT . '/modules',
    DONETF_ROOT . '/assets/css',
];

$latest = @filemtime(DONETF_ROOT . '/index.php') ?: 0;
$count  = 1;

foreach ($watchDirs as $dir) {
    if (!is_dir($dir)) continue;
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($it as $file) {
        if (!$file->isFile()) continue;
        $ext = strtolower($file->getExtension());
        if (!in_array($ext, ['php', 'html', 'js', 'css'], true)) continue;
        $count++;
        $mtime = $file->getMTime();
        if ($mtime > $latest) {
            $latest = $mtime;
        }
    }
}

echo $latest . ':' . $count;

