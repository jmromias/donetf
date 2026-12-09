<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
auth_require('Users', DON_LEVEL_ADMIN);

[$status] = padala_parts(1);
$active = ($status === 'NO') ? 'NO' : 'YES';

$rows = db_query(
    "SELECT id, username, full_name, branch, department, user_level, active FROM users WHERE active = ? ORDER BY user_level DESC, full_name ASC",
    's',
    [$active]
);
?>
<table class="w3-table w3-bordered w3-hoverable w3-small" id="idTableUsers">
    <thead>
        <tr class="w3-light-grey">
            <th>Username</th>
            <th>Full Name</th>
            <th>Branch</th>
            <th>Level</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rows)): ?>
            <tr><td colspan="5" class="w3-center w3-text-grey">No users found.</td></tr>
        <?php else: ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><b><?= e($row['username']) ?></b></td>
                    <td><?= e($row['full_name']) ?></td>
                    <td><?= e($row['branch']) ?></td>
                    <td>L<?= (int)$row['user_level'] ?></td>
                    <td>
                        <button type="button" class="w3-button w3-tiny w3-blue w3-round"
                                onclick="fEditUser(<?= (int)$row['id'] ?>)">Edit</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

