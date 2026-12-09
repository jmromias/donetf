<?php
/**
 * Donetf Layout Helper
 * Includes global shell parts from modules/Layout/ (Header, Footer, Modal, AppLayout).
 */

function don_layout_part(string $partName): void
{
    $file = DONETF_ROOT . '/modules/Layout/' . basename($partName) . '.php';
    if (!file_exists($file)) {
        echo "Layout not found: modules/Layout/{$partName}.php";
        return;
    }
    include $file;
}
