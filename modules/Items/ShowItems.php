<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
auth_require('Items');

[$status] = padala_parts(1);
$active = ($status === 'NO') ? 'NO' : 'YES';

$rows = db_query(
    "SELECT id, code, name, category, price, stock, active FROM items WHERE active = ? ORDER BY name ASC",
    's',
    [$active]
);
?>
<table class="w3-table w3-bordered w3-hoverable w3-small" id="idTableItems">
    <thead>
        <tr class="w3-light-grey">
            <th>Code</th>
            <th>Name</th>
            <th>Category</th>
            <th class="w3-right-align">Price</th>
            <th class="w3-right-align">Stock</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rows)): ?>
            <tr><td colspan="6" class="w3-center w3-text-grey">No items found.</td></tr>
        <?php else: ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><b><?= e($row['code']) ?></b></td>
                    <td><?= e($row['name']) ?></td>
                    <td><?= e($row['category']) ?></td>
                    <td class="w3-right-align"><?= number_format((float)$row['price'], 2) ?></td>
                    <td class="w3-right-align"><?= (int)$row['stock'] ?></td>
                    <td style="white-space:nowrap;">
                        <button type="button" class="w3-button w3-tiny w3-blue w3-round"
                                onclick="fEditItem(<?= (int)$row['id'] ?>)">Edit</button>
                        <button type="button" class="w3-button w3-tiny w3-red w3-round"
                                onclick="fDeleteItem(<?= (int)$row['id'] ?>, '<?= e($row['name']) ?>')">Del</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

