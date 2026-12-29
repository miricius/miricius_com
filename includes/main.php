<main tabindex="0"<?= ($pageOptions['fullBleed'] ?? false) ? ' class="full-bleed"' : '' ?>>
    <?php if ($pageOptions['showHeader'] ?? true): ?>
        <header class="page-header">
            <h1 data-i18n="<?= escape($titleKey) ?>"><?= escape($title) ?></h1>
            <?php if (isset($pageOptions['descriptionKey'])): ?>
                <p data-i18n="<?= escape($pageOptions['descriptionKey']) ?>"><?= escape(label(['labelKey' => $pageOptions['descriptionKey']], $translations)) ?></p>
            <?php endif; ?>
        </header>
    <?php endif; ?>
    <?php require $content; ?>
</main>
