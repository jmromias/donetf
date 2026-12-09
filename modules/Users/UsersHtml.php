<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
auth_require('Users', DON_LEVEL_ADMIN);

don_split_layout([
    'left_title'         => 'Users List',
    'left_icon'          => 'fa-solid fa-users',
    'left_action_html'   => '<button type="button" class="menu-btn" onclick="fAddUser()"><i class="fa-solid fa-user-plus"></i> New User</button>',
    'search_id'          => 'idSearchUsers',
    'search_table'       => 'idTableUsers',
    'search_placeholder' => 'Search username or full name...',
    'right_title'        => 'User Account & Access',
    'right_icon'         => 'fa-solid fa-user-shield',
    'right_placeholder'  => 'Select a user on the left or click <b>New User</b>.',
]);
