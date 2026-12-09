<?php
/**
 * Donetf Single-Shell Entry Point
 * Boots the core kernel and renders the global Layout module (AppLayout -> Header + Workspace + Footer + Modal).
 */
require_once __DIR__ . '/core/bootstrap.php';

don_layout_part('AppLayout');
