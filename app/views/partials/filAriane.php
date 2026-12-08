<?php

require_once __DIR__ . '/../../helpers/filAriane.php';

$filAriane = construireFilAriane();

if ($filAriane === []) {
    return;
}
?>

<nav class="breadcrumb" aria-label="Fil d’Ariane">
    <ol class="breadcrumb__list">
        <?php foreach ($filAriane as $index => $etape): ?>
            <li class="breadcrumb__item">
                <?php if ($index > 0): ?>
                    <span class="breadcrumb__separator" aria-hidden="true">›</span>
                <?php endif; ?>

                <?php if ($etape['url'] !== null): ?>
                    <a href="<?= htmlspecialchars($etape['url'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($etape['label'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php else: ?>
                    <span aria-current="page">
                        <?= htmlspecialchars($etape['label'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>