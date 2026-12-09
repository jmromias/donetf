<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
auth_require('Users', DON_LEVEL_ADMIN);
?>
<div class="menu-bar">
    <?php renderHomeDropdown('Users'); ?>
    <button type="button" class="menu-btn" onclick="fShowUsers('YES')">
        <i class="fa-solid fa-circle-check"></i> Active Users
    </button>
    <button type="button" class="menu-btn" onclick="fShowUsers('NO')">
        <i class="fa-solid fa-circle-xmark"></i> Inactive Users
    </button>
    <button type="button" class="menu-btn" onclick="fAddUser()">
        <i class="fa-solid fa-user-plus"></i> New User
    </button>
    <?php renderMenuRight(); ?>
</div>
