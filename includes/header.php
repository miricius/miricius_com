<header>
    <button class="sidebar-toggle" type="button" aria-controls="sidebar" aria-expanded="true"
        aria-label="<?= escape($sidebarLabels['collapseSidebar']) ?>"
        <?php foreach (['open', 'close', 'expand', 'collapse'] as $action): ?>
        data-<?= $action ?>="<?= escape($sidebarLabels[$action . 'Sidebar']) ?>"
        <?php endforeach; ?>>
        <?= icon('panel-left-close') ?>
        <?= icon('panel-left-open') ?>
        <?= icon('menu') ?>
        <?= icon('x') ?>
    </button>
    <a class="brand" href="<?= escape($baseUrl . 'index.php') ?>">
        <img src="<?= escape($baseUrl . $site['logo']) ?>" alt="<?= escape($site['name']) ?>">
    </a>
    <button class="more" type="button" aria-expanded="false" aria-controls="header-items"
        aria-label="<?= escape(label(['labelKey' => 'header.more'], $translations)) ?>">
        <?= icon('ellipsis-vertical') ?>
    </button>
    <div class="header-items" id="header-items">
        <?php foreach ($header as $item): ?>
            <?php
            $label = escape($item['label']);
            $symbol = icon($item['icon'] ?? null);
            if ($item['type'] === 'search') {
                $search = $item;
                continue;
            }
            $value = match ($item['id']) {
                'language' => $languageName,
                'theme' => $themeName,
                default => $item['visibleLabel'] ?? null,
            };
            ?>
            <?php if ($item['type'] === 'link' && $item['enabled']): ?>
                <a href="<?= escape($item['href']) ?>" title="<?= $label ?>" aria-label="<?= $label ?>"
                    <?= ($item['newTab'] ?? false) ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                    <?= $symbol ?><span class="item-label"><?= $label ?></span>
                </a>
            <?php elseif ($item['type'] === 'select'): ?>
                <label title="<?= $label ?>">
                    <?= $symbol ?><span class="item-label"><?= $label ?></span>
                    <select disabled aria-label="<?= $label ?>"><option><?= escape($value ?: $item['label']) ?></option></select>
                </label>
            <?php else: ?>
                <button type="button" disabled title="<?= $label ?>" aria-label="<?= $label ?>">
                    <?= $symbol ?><span class="item-label"><?= $label ?></span>
                    <?php if ($value !== null): ?><span class="item-value"><?= escape($value) ?></span><?php endif; ?>
                </button>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php if (isset($search)): ?>
        <button class="compact-search" type="button" disabled aria-label="<?= escape($search['label']) ?>"
            title="<?= escape($search['label']) ?>"><?= icon($search['icon'] ?? null) ?></button>
        <label class="search" title="<?= escape($search['label']) ?>">
            <?= icon($search['icon'] ?? null) ?>
            <input type="search" disabled aria-label="<?= escape($search['label']) ?>"
                placeholder="<?= escape(label(['labelKey' => 'header.searchPlaceholder'], $translations)) ?>">
        </label>
    <?php endif; ?>
</header>
