<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
$user = auth_user();
$modules = $user ? auth_allowed_modules($user) : [];
?>
<script>
    if (typeof fEnsureCss === "function") {
        fEnsureCss("./modules/Home/Home.css");
    }
</script>

<div class="don-home-wrap">
    <div class="don-card don-home-hero">
        <div class="don-home-hero-row">
            <div>
                <div class="don-home-eyebrow">Don Framework (Donetf)</div>
                <h2 class="don-home-title">
                    <?= $user ? 'Welcome back, ' . e($user['full_name']) : 'Hybrid PHP + Vanilla JS Starter' ?>
                </h2>
                <p class="don-home-sub">
                    Single-shell SPA + dynamic module JS loader + pipe-delimited <code>Padala</code> endpoints + simple batch migrations.
                </p>
            </div>
            <?php if (!$user): ?>
                <button type="button" class="w3-button w3-round-large" style="background:var(--theme1); color:#fff; font-weight:700;" onclick="fLogIn()">
                    <i class="fa-solid fa-right-to-bracket"></i> Sign In
                </button>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($user): ?>
        <div class="don-home-modules-grid">
            <?php foreach ($modules as $modKey => $meta): ?>
                <div class="don-card don-home-module-card" onclick="fSwitchFolder('<?= e($modKey) ?>')">
                    <div class="don-home-module-head">
                        <span class="don-brand-badge" style="width:34px; height:34px;">
                            <i class="<?= e($meta['icon'] ?? 'fa-solid fa-cube') ?>"></i>
                        </span>
                        <div>
                            <div style="font-weight:700; font-size:15px;"><?= e($meta['label'] ?? $modKey) ?></div>
                            <div style="font-size:11px; color:#64748b;">Min Level: <?= (int)($meta['min_level'] ?? 1) ?></div>
                        </div>
                    </div>
                    <p style="margin:0; font-size:13px; color:#475569;">
                        <?= e($meta['description'] ?? 'Open module workspace') ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="don-workspace-grid">
            <div class="don-card">
                <div class="don-card-title"><span>1. Quick Setup (CLI)</span></div>
                <pre class="don-home-code">php don migrate --seed
php don serve 8000</pre>
                <p style="font-size:13px; color:#475569; margin-bottom:0;">
                    Demo accounts after seeding:<br>
                    <b>Admin:</b> <code>admin</code> / <code>admin123</code> (Level 9)<br>
                    <b>Staff:</b> <code>staff</code> / <code>staff123</code> (Level 1)
                </p>
            </div>
            <div class="don-card">
                <div class="don-card-title"><span>2. Scaffold New Features</span></div>
                <pre class="don-home-code">php don make:migration create_orders_table
php don make:module Orders
php don migrate</pre>
                <p style="font-size:13px; color:#475569; margin-bottom:0;">
                    Creates <code>modules/Orders/</code> with JS + HTML + Menu + Show + Info + CUD endpoints ready to wire up.
                </p>
            </div>
        </div>
    <?php endif; ?>
</div>
