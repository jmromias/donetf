<?php
/**
 * Main Navigation Bar (shown after login on Home)
 * Lists the Home switcher, each module the logged-in user can access, and the Account/Logout menu.
 */
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';

if (!auth_check()) {
    exit;
}

$allowedModules = auth_allowed_modules();
?>
<div class="menu-bar">
    <!-- Left: Home button + dropdown of modules -->
    <?php renderHomeDropdown('Home'); ?>

    <!-- Center: Quick buttons for each allowed module -->
    <?php foreach ($allowedModules as $moduleName => $moduleInfo) {
        $icon  = $moduleInfo['icon'] ?? 'fa-solid fa-cube';
        $label = $moduleInfo['label'] ?? $moduleName;
    ?>
        <button type="button" class="menu-btn" onclick="fSwitchFolder('<?php echo e($moduleName); ?>')">
            <i class="<?php echo e($icon); ?>"></i>
            <?php echo e($label); ?>
        </button>
    <?php } ?>

    <!-- Right: Logged-in user name, level, and Log Out -->
    <?php renderMenuRight(); ?>
</div>
