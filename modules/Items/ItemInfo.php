<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
auth_require('Items');

[$mode, $id] = padala_parts(2);
$mode = ($mode === 'Edit') ? 'Edit' : 'Create';
$item = [
    'id'       => 0,
    'code'     => '',
    'name'     => '',
    'category' => 'GENERAL',
    'price'    => '0.00',
    'stock'    => 0,
    'active'   => 'YES',
];

if ($mode === 'Edit' && is_numeric($id)) {
    $found = db_one("SELECT id, code, name, category, price, stock, active FROM items WHERE id = ?", 'i', [(int)$id]);
    if ($found) {
        $item = $found;
    }
}
?>
<span id="idDoWhat" hidden><?= e($mode) ?></span>
<span id="idmAutoNo" hidden><?= (int)$item['id'] ?></span>

<div class="w3-row-padding" style="margin:0 -8px;">
    <div class="w3-half w3-margin-bottom">
        <label class="w3-small"><b>Item Code</b></label>
        <input class="w3-input w3-border w3-round" id="idcCode" value="<?= e($item['code']) ?>" placeholder="ITM-004">
    </div>
    <div class="w3-half w3-margin-bottom">
        <label class="w3-small"><b>Category</b></label>
        <input class="w3-input w3-border w3-round" id="idcCategory" value="<?= e($item['category']) ?>">
    </div>
</div>

<div class="w3-margin-bottom">
    <label class="w3-small"><b>Item Name</b></label>
    <input class="w3-input w3-border w3-round" id="idcName" value="<?= e($item['name']) ?>" placeholder="Item description">
</div>

<div class="w3-row-padding" style="margin:0 -8px;">
    <div class="w3-third w3-margin-bottom">
        <label class="w3-small"><b>Price</b></label>
        <input type="number" step="0.01" class="w3-input w3-border w3-round" id="idcPrice" value="<?= e($item['price']) ?>">
    </div>
    <div class="w3-third w3-margin-bottom">
        <label class="w3-small"><b>Stock</b></label>
        <input type="number" class="w3-input w3-border w3-round" id="idcStock" value="<?= (int)$item['stock'] ?>">
    </div>
    <div class="w3-third w3-margin-bottom">
        <label class="w3-small"><b>Active</b></label>
        <select class="w3-select w3-border w3-round" id="idcActive">
            <option value="YES" <?= $item['active'] === 'YES' ? 'selected' : '' ?>>YES</option>
            <option value="NO" <?= $item['active'] === 'NO' ? 'selected' : '' ?>>NO</option>
        </select>
    </div>
</div>

<button type="button" class="w3-button w3-round" style="background:var(--theme1); color:#fff;" onclick="fCUDItems()">
    <i class="fa-solid fa-floppy-disk"></i> <?= $mode === 'Edit' ? 'Update Item' : 'Create Item' ?>
</button>

