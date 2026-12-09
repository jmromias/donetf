<?php
/**
 * Global Sticky Header & Navigation Bar
 */
$appName   = don_config('name', 'Don Framework');
$shortName = don_config('short_name', 'DONETF');
$user      = auth_user();
?>
<div id="idStickyHeaderContainer">
    <div id="idMainHeader">
        <div class="don-brand" onclick="fBrandClick()" title="Go to Home">
            <span class="don-brand-badge">D</span>
            <div>
                <div class="don-brand-title"><?= e($appName) ?></div>
                <div class="don-brand-sub"><?= e($shortName) ?> Starter</div>
            </div>
        </div>

        <div id="idHeaderRight">
            <span id="idBrnDepFnc">
                <span class="don-meta-chip" id="idhBranch"><?= e($user['branch'] ?? '') ?></span>
                <span class="don-meta-chip" id="idhDepartment"><?= e($user['department'] ?? '') ?></span>
                <input type="color" id="idThemePicker" value="#2563eb"
                       onchange="fChangeTheme(this.value)" oninput="fChangeTheme(this.value)"
                       title="Theme Color">
            </span>

            <span id="idMyBarLogin" class="<?= $user ? 'is-hidden' : '' ?>" <?= $user ? 'hidden' : '' ?>>
                <button type="button" id="idLogInOutBtn" onclick="fLogIn()">
                    <i class="fa-solid fa-right-to-bracket"></i> Login
                </button>
            </span>
        </div>
    </div>

    <div id="idMyBarMenu" <?= $user ? '' : 'hidden' ?>>
        <?php if ($user): ?>
            <?php include DONETF_ROOT . '/modules/Auth/UsersMenu.php'; ?>
        <?php endif; ?>
    </div>
</div>

<div id="idHeaderSpacer"></div>
