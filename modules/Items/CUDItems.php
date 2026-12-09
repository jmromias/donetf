<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
auth_require('Items');

$parts = padala_parts(8);
[$mode, $id, $code, $name, $category, $price, $stock, $active] = $parts;

try {
    if ($mode === 'Delete') {
        db_exec("DELETE FROM items WHERE id = ?", 'i', [(int)$id]);
        echo "Item deleted.";
        exit;
    }

    $priceVal  = is_numeric($price) ? (float)$price : 0.0;
    $stockVal  = is_numeric($stock) ? (int)$stock : 0;
    $activeVal = ($active === 'NO') ? 'NO' : 'YES';
    $catVal    = $category !== '' ? $category : 'GENERAL';

    if ($mode === 'Create') {
        db_exec(
            "INSERT INTO items (code, name, category, price, stock, active) VALUES (?, ?, ?, ?, ?, ?)",
            'sssdis',
            [$code, $name, $catVal, $priceVal, $stockVal, $activeVal]
        );
        echo e("Item '{$name}' created.");
    } else {
        db_exec(
            "UPDATE items SET code = ?, name = ?, category = ?, price = ?, stock = ?, active = ? WHERE id = ?",
            'sssdisi',
            [$code, $name, $catVal, $priceVal, $stockVal, $activeVal, (int)$id]
        );
        echo e("Item '{$name}' updated.");
    }
} catch (\Throwable $e) {
    echo "Error: " . e($e->getMessage());
}

