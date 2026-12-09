<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
if (!auth_check()) {
    exit;
}
$modules = auth_allowed_modules();
?>
<div class="menu-bar">
    <?php renderHomeDropdown('Home'); ?>
    <?php foreach ($modules as $modKey => $meta): ?>
        <button type="button" class="menu-btn" onclick="fSwitchFolder('<?= e($modKey) ?>')">
            <i class="<?= e($meta['icon'] ?? 'fa-solid fa-cube') ?>"></i>
            <?= e($meta['label'] ?? $modKey) ?>
        </button>
    <?php endforeach; ?>
    <?php renderMenuRight(); ?>
</div>
