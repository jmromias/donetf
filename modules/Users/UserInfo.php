<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
auth_require('Users', DON_LEVEL_ADMIN);

[$mode, $id] = padala_parts(2);
$mode = ($mode === 'Edit') ? 'Edit' : 'Create';

$userRow = [
    'id'         => 0,
    'username'   => '',
    'full_name'  => '',
    'branch'     => 'MAIN',
    'department' => 'GENERAL',
    'user_level' => 1,
    'active'     => 'YES',
];
$assigned = [];

if ($mode === 'Edit' && is_numeric($id)) {
    $found = db_one("SELECT id, username, full_name, branch, department, user_level, active FROM users WHERE id = ?", 'i', [(int)$id]);
    if ($found) {
        $userRow = $found;
        $modRows = db_query("SELECT module_name FROM user_modules WHERE user_id = ?", 'i', [(int)$id]);
        foreach ($modRows as $mr) {
            $assigned[] = $mr['module_name'];
        }
    }
}

$allModules = require DONETF_ROOT . '/config/modules.php';
?>
<span id="idDoWhat" hidden><?= e($mode) ?></span>
<span id="idmAutoNo" hidden><?= (int)$userRow['id'] ?></span>

<div class="w3-row-padding" style="margin:0 -8px;">
    <div class="w3-half w3-margin-bottom">
        <label class="w3-small"><b>Username</b></label>
        <input class="w3-input w3-border w3-round" id="idcUsername" value="<?= e($userRow['username']) ?>">
    </div>
    <div class="w3-half w3-margin-bottom">
        <label class="w3-small"><b><?= $mode === 'Edit' ? 'New Password (optional)' : 'Password' ?></b></label>
        <input type="password" class="w3-input w3-border w3-round" id="idcPassword" value="">
    </div>
</div>

<div class="w3-margin-bottom">
    <label class="w3-small"><b>Full Name</b></label>
    <input class="w3-input w3-border w3-round" id="idcFullName" value="<?= e($userRow['full_name']) ?>">
</div>

<div class="w3-row-padding" style="margin:0 -8px;">
    <div class="w3-quarter w3-margin-bottom">
        <label class="w3-small"><b>Branch</b></label>
        <input class="w3-input w3-border w3-round" id="idcBranch" value="<?= e($userRow['branch']) ?>">
    </div>
    <div class="w3-quarter w3-margin-bottom">
        <label class="w3-small"><b>Department</b></label>
        <input class="w3-input w3-border w3-round" id="idcDepartment" value="<?= e($userRow['department']) ?>">
    </div>
    <div class="w3-quarter w3-margin-bottom">
        <label class="w3-small"><b>Level</b></label>
        <select class="w3-select w3-border w3-round" id="idcUserLevel">
            <option value="1" <?= (int)$userRow['user_level'] === 1 ? 'selected' : '' ?>>1 - Staff</option>
            <option value="5" <?= (int)$userRow['user_level'] === 5 ? 'selected' : '' ?>>5 - Manager</option>
            <option value="9" <?= (int)$userRow['user_level'] === 9 ? 'selected' : '' ?>>9 - Admin</option>
        </select>
    </div>
    <div class="w3-quarter w3-margin-bottom">
        <label class="w3-small"><b>Active</b></label>
        <select class="w3-select w3-border w3-round" id="idcActive">
            <option value="YES" <?= $userRow['active'] === 'YES' ? 'selected' : '' ?>>YES</option>
            <option value="NO" <?= $userRow['active'] === 'NO' ? 'selected' : '' ?>>NO</option>
        </select>
    </div>
</div>

<div class="w3-margin-bottom">
    <label class="w3-small"><b>Assigned Modules (for Level &lt; 9)</b></label>
    <div class="w3-border w3-round w3-padding-small" style="display:flex; flex-wrap:wrap; gap:12px;">
        <?php foreach ($allModules as $modKey => $meta): ?>
            <label style="font-size:12px; cursor:pointer;">
                <input type="checkbox" class="don-mod-chk" value="<?= e($modKey) ?>"
                    <?= in_array($modKey, $assigned, true) ? 'checked' : '' ?>>
                <?= e($meta['label'] ?? $modKey) ?>
            </label>
        <?php endforeach; ?>
    </div>
</div>

<button type="button" class="w3-button w3-round" style="background:var(--theme1); color:#fff;" onclick="fCUDUsers()">
    <i class="fa-solid fa-floppy-disk"></i> <?= $mode === 'Edit' ? 'Update User' : 'Create User' ?>
</button>

