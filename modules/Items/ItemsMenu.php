<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
auth_require('Items');
?>
<div class="menu-bar">
    <?php renderHomeDropdown('Items'); ?>
    <button type="button" class="menu-btn" onclick="fShowItems('YES')">
        <i class="fa-solid fa-circle-check"></i> Active Items
    </button>
    <button type="button" class="menu-btn" onclick="fShowItems('NO')">
        <i class="fa-solid fa-circle-xmark"></i> Inactive Items
    </button>
    <button type="button" class="menu-btn" onclick="fAddItem()">
        <i class="fa-solid fa-plus"></i> New Item
    </button>
    <?php renderMenuRight(); ?>
</div>
