<?php
/**
 * Global Application Shell Layout
 * Assembles Head assets, Header, Workspace (#idHtmlContent), Footer, and Modal.
 */
$appName    = don_config('name', 'Don Framework');
$isLoggedIn = auth_check() ? 'true' : 'false';
$isDev      = (!empty(don_config('debug', false)) && (($_ENV['APP_ENV'] ?? 'local') === 'local'));
$ver        = $isDev ? time() : don_config('version', '1.0.0');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= e($appName) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="./assets/favicon.svg?v=<?= e($ver) ?>">
    <link rel="stylesheet" href="./assets/css/w3.css">
    <link rel="stylesheet" href="./assets/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/donetf.css?v=<?= e($ver) ?>">
    <script src="./assets/js/w3.js"></script>
    <script>
        window.DON_DEV_MODE = <?= $isDev ? 'true' : 'false' ?>;
    </script>
    <script src="./core/donetf.js?v=<?= e($ver) ?>"></script>
</head>
<body>
    <?php include __DIR__ . '/Header.php'; ?>

    <main id="idHtmlContent"></main>

    <?php include __DIR__ . '/Footer.php'; ?>
    <?php include __DIR__ . '/Modal.php'; ?>

    <script>
        gIsLoggedIn = <?= $isLoggedIn ?>;
        const savedMod = gIsLoggedIn ? sessionStorage.getItem("DONETF_ACTIVE_MODULE") : null;
        if (savedMod) {
            fSwitchFolder(savedMod);
        } else {
            fLoadHomePage();
        }
    </script>
</body>
</html>
