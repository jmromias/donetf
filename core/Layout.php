<?php
/**
 * Donetf Layout Helper
 * Plain PHP functions to include global layout parts and module workspace layouts.
 */

/** Include a file from modules/Layout/ */
function don_layout_part(string $partName): void
{
    $file = DONETF_ROOT . '/modules/Layout/' . basename($partName) . '.php';
    if (!file_exists($file)) {
        echo "Layout not found: modules/Layout/{$partName}.php";
        return;
    }
    include $file;
}

/** Render the standard 2-column workspace layout inside a <Module>Html.php file */
function don_split_layout(array $layout): void
{
    include DONETF_ROOT . '/modules/Layout/SplitLayout.php';
}
