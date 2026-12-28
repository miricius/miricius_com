<!doctype html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($title) ?> | <?= escape($site['name']) ?></title>
    <link rel="icon" href="<?= escape($baseUrl . $site['favicon']) ?>">
    <?php foreach (['tokens', 'base', 'portal'] as $stylesheet): ?>
    <link rel="stylesheet" href="<?= escape($baseUrl . "css/$stylesheet.css") ?>">
    <?php endforeach; ?>
    <script defer blocking="render" src="<?= escape($baseUrl . 'js/layout.js') ?>"></script>
    <style>
        :root {
            --header-height: <?= $layout['headerHeightPx'] ?>px;
            --sidebar-expanded-width: <?= $layout['sidebarExpandedWidthPx'] ?>px;
            --sidebar-collapsed-width: <?= $layout['sidebarCollapsedWidthPx'] ?>px;
            --sidebar-outer-spacing: <?= $layout['sidebarOuterSpacingPx'] ?>px;
            --sidebar-content-gap: <?= $layout['sidebarContentGapPx'] ?>px;
            --navigation-icon-size: <?= $layout['navigationIconSizePx'] ?>px;
            --desktop-search-width: <?= $layout['desktopSearchWidthPx'] ?>px;
            <?php foreach ($colors as $role => $color): ?>
            --color-<?= $role ?>: <?= $color ?>;
            <?php endforeach; ?>
        }
    </style>
</head>
<body data-sidebar-key="<?= escape($config['preferences']['storageKeys']['sidebarCollapsed'] ?? 'miricius.sidebarCollapsed') ?>"
    data-sidebar-default="<?= ($config['preferences']['sidebarCollapsedByDefault'] ?? false) === true ? 'true' : 'false' ?>"
    data-mobile-query="(max-width: <?= $layout['mobileBreakpointPx'] ?>px)">
    <?php require __DIR__ . '/header.php'; ?>
    <div class="portal">
        <?php require __DIR__ . '/navigation.php'; ?>
        <div class="backdrop" aria-hidden="true"></div>
        <?php require __DIR__ . '/main.php'; ?>
    </div>
</body>
</html>
