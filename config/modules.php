<?php
/**
 * Module Registry & Access Matrix (Donetf)
 * --------------------------------------------------------------------------
 * Levels:
 *   9 = Admin (full access)
 *   5 = Manager / Supervisor
 *   1 = Staff / Standard User
 *
 * Register new modules here (or scaffold them automatically with `php don make:module`).
 */
return [
    'Items' => [
        'label'       => 'Items',
        'icon'        => 'fa-solid fa-box',
        'min_level'   => 1,
        'description' => 'Sample CRUD module (list, search, create, update, delete)',
    ],
    'Users' => [
        'label'       => 'Users',
        'icon'        => 'fa-solid fa-users-gear',
        'min_level'   => 9,
        'description' => 'User accounts, levels, and module permissions',
    ],
];

