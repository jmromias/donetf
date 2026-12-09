<?php
/**
 * Global Application Shell Layout
 * Assembles Head assets, Header, Workspace (#idHtmlContent), Footer, and Modal.
 */
$appName = don_config('name', 'Don Framework');
$isLoggedIn = auth_check() ? 'true' : 'false';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= e($appName) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="./assets/css/w3.css">
    <link rel="stylesheet" href="./assets/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/donetf.css">
    <script src="./assets/js/w3.js"></script>
    <script src="./core/donetf.js"></script>
</head>
<body>
    <?php include __DIR__ . '/Header.php'; ?>

    <main id="idHtmlContent"></main>

    <?php include __DIR__ . '/Footer.php'; ?>
    <?php include __DIR__ . '/Modal.php'; ?>

    <script>
        gIsLoggedIn = <?= $isLoggedIn ?>;
        fLoadHomePage();
    </script>
</body>
</html>
