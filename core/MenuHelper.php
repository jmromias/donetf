<?php
/**
 * Donetf Shared Menu Helper
 * Renders the Home/Module switcher on the left and User/Logout dropdown on the right.
 */

function renderHomeDropdown(string $currentModule = 'Home'): void
{
    $modules = auth_allowed_modules();
    $isHome = ($currentModule === 'Home');
    ?>
    <div class="home-dropdown">
        <button type="button" class="menu-btn <?= $isHome ? 'is-active' : '' ?>" onclick="fPlsGoHome()">
            <i class="fa-solid fa-house"></i> Home
            <i class="fa-solid fa-caret-down" style="font-size:10px; margin-left:4px;"></i>
        </button>
        <div class="dropdown left-dropdown">
            <div class="dropdown-header">Switch Module</div>
            <?php foreach ($modules as $modKey => $meta):
                $isCurrent = ($currentModule === $modKey);
                $icon = $meta['icon'] ?? 'fa-solid fa-cube';
                $label = $meta['label'] ?? $modKey;
            ?>
                <button type="button"
                        class="<?= $isCurrent ? 'is-current' : '' ?>"
                        onclick="fSwitchFolder('<?= e($modKey) ?>')">
                    <i class="<?= e($icon) ?>" style="width:16px; margin-right:6px;"></i>
                    <span><?= e($label) ?></span>
                    <?php if ($isCurrent): ?><span class="badge-current">Now</span><?php endif; ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}

function renderMenuRight(): void
{
    $user = auth_user();
    $fullName = $user ? $user['full_name'] : 'Guest';
    $level = $user ? (int)$user['level'] : 0;
    ?>
    <div class="menu-right">
        <div class="user-menu-wrap">
            <button type="button" class="user-btn">
                <i class="fa-solid fa-user-circle" style="margin-right:6px;"></i>
                <span><?= e($fullName) ?></span>
                <span class="user-level-pill">L<?= $level ?></span>
                <i class="fa-solid fa-caret-down" style="margin-left:6px; font-size:10px;"></i>
            </button>
            <div class="dropdown right-dropdown">
                <div class="dropdown-header">Account</div>
                <button type="button" onclick="fLogOut()">
                    <i class="fa-solid fa-right-from-bracket" style="width:16px; margin-right:6px;"></i> Log Out
                </button>
            </div>
        </div>
    </div>
    <?php
}
