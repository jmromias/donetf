<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
auth_require('Items');

don_split_layout([
    'left_title'         => 'Items List',
    'left_icon'          => 'fa-solid fa-boxes-stacked',
    'left_action_html'   => '<button type="button" class="menu-btn" onclick="fAddItem()"><i class="fa-solid fa-plus"></i> New Item</button>',
    'search_id'          => 'idSearchItems',
    'search_table'       => 'idTableItems',
    'search_placeholder' => 'Search code, name, or category...',
    'right_title'        => 'Item Details',
    'right_icon'         => 'fa-solid fa-pen-to-square',
    'right_placeholder'  => 'Select an item on the left or click <b>New Item</b>.',
]);
