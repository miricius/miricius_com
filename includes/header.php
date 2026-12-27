<header>
    <button class="sidebar-toggle" type="button" aria-controls="sidebar" aria-expanded="true"
        data-open="<?= escape($sidebarLabels['openSidebar']) ?>"
        data-close="<?= escape($sidebarLabels['closeSidebar']) ?>"
        data-expand="<?= escape($sidebarLabels['expandSidebar']) ?>"
        data-collapse="<?= escape($sidebarLabels['collapseSidebar']) ?>">
        <?= escape($sidebarLabels['collapseSidebar']) ?>
    </button>
    <a class="brand" href="<?= escape($baseUrl . 'index.php') ?>">
        <img src="<?= escape($baseUrl . $site['logo']) ?>" alt="<?= escape($site['name']) ?>">
    </a>
    <div class="header-items">
        <?php foreach ($header as $item): ?>
            <?php $label = escape($item['visibleLabel'] ?? $item['label']); ?>
            <?php if ($item['type'] === 'link' && $item['enabled']): ?>
                <a href="<?= escape($item['href']) ?>"<?= ($item['newTab'] ?? false) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= $label ?></a>
            <?php elseif ($item['type'] === 'link'): ?>
                <span aria-disabled="true"><?= $label ?></span>
            <?php elseif ($item['type'] === 'select'): ?>
                <select disabled aria-label="<?= $label ?>"><option><?= $label ?></option></select>
            <?php elseif ($item['type'] === 'search'): ?>
                <input type="search" disabled aria-label="<?= $label ?>" placeholder="<?= $label ?>">
            <?php else: ?>
                <button type="button" disabled><?= $label ?></button>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</header>
