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
    <style>
        :root {
            --header-height: <?= $layout['headerHeightPx'] ?>px;
            --sidebar-width: <?= $layout['sidebarExpandedWidthPx'] ?>px;
            <?php foreach ($colors as $role => $color): ?>
            --color-<?= $role ?>: <?= $color ?>;
            <?php endforeach; ?>
        }
        @media (max-width: <?= $layout['mobileBreakpointPx'] ?>px) {
            .portal { display: block; }
        }
    </style>
</head>
<body>
    <?php require __DIR__ . '/header.php'; ?>
    <div class="portal">
        <?php require __DIR__ . '/navigation.php'; ?>
        <?php require __DIR__ . '/main.php'; ?>
    </div>
</body>
</html>
