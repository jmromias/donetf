<?php
/**
 * Reusable 2-Column Workspace Layout Partial (used by <Module>Html.php files)
 * Expected $layout array keys:
 *   left_title, left_icon, left_action_html, search_id, search_table, search_placeholder,
 *   right_title, right_icon, right_placeholder
 */
$leftTitle         = $layout['left_title']         ?? 'Records';
$leftIcon          = $layout['left_icon']          ?? 'fa-solid fa-list';
$leftActionHtml    = $layout['left_action_html']   ?? '';
$searchId          = $layout['search_id']          ?? '';
$searchTable       = $layout['search_table']       ?? '';
$searchPlaceholder = $layout['search_placeholder'] ?? 'Search...';
$rightTitle        = $layout['right_title']        ?? 'Details';
$rightIcon         = $layout['right_icon']         ?? 'fa-solid fa-pen-to-square';
$rightPlaceholder  = $layout['right_placeholder']  ?? 'Select a record on the left.';
?>
<div class="don-workspace-grid">
    <div class="don-card">
        <div class="don-card-title">
            <span><i class="<?= e($leftIcon) ?>"></i> <?= e($leftTitle) ?></span>
            <?= $leftActionHtml ?>
        </div>
        <?php if ($searchId !== '' && $searchTable !== ''): ?>
            <input class="w3-input w3-border w3-round w3-margin-bottom"
                   id="<?= e($searchId) ?>" type="text" placeholder="<?= e($searchPlaceholder) ?>"
                   onkeyup="fFilterTable('<?= e($searchId) ?>', '<?= e($searchTable) ?>')">
        <?php endif; ?>
        <div id="idFirstCol"></div>
    </div>

    <div class="don-card">
        <div class="don-card-title">
            <span><i class="<?= e($rightIcon) ?>"></i> <?= e($rightTitle) ?></span>
        </div>
        <div id="idSecondCol">
            <p class="w3-text-grey"><?= $rightPlaceholder ?></p>
        </div>
    </div>
</div>

