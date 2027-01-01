<!doctype html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-i18n-title="<?= escape($titleKey) ?>" data-site-name="<?= escape($site['name']) ?>"><?= escape($title) ?> | <?= escape($site['name']) ?></title>
    <link rel="icon" href="<?= escape($baseUrl . $site['favicon']) ?>">
    <?php foreach ([400, 700] as $weight): ?>
    <link rel="preload" href="<?= escape($baseUrl) ?>fonts/ubuntu-mono-latin-<?= $weight ?>-normal.woff2"
        as="font" type="font/woff2" crossorigin>
    <?php endforeach; ?>
    <link rel="preload" href="<?= escape($baseUrl) ?>fonts/ubuntu-mono-latin-ext-400-normal.woff2"
        as="font" type="font/woff2" crossorigin media="(width > <?= $layout['mobileBreakpointPx'] ?>px)">
    <?php if (preg_match('/[\x{0100}-\x{017F}]/u', $title)): ?>
    <link rel="preload" href="<?= escape($baseUrl) ?>fonts/ubuntu-mono-latin-ext-700-normal.woff2"
        as="font" type="font/woff2" crossorigin>
    <?php endif; ?>
    <?php foreach (['tokens', 'base', 'portal', 'support'] as $stylesheet): ?>
    <link rel="stylesheet" href="<?= escape($baseUrl . "css/$stylesheet.css") ?>">
    <?php endforeach; ?>
    <script defer blocking="render" src="<?= escape($baseUrl . 'js/preferences.js') ?>"></script>
    <script defer blocking="render" src="<?= escape($baseUrl . 'js/selectors.js') ?>"></script>
    <script defer blocking="render" src="<?= escape($baseUrl . 'js/themes.js') ?>"></script>
    <script defer blocking="render" src="<?= escape($baseUrl . 'js/localization.js') ?>"></script>
    <script defer blocking="render" src="<?= escape($baseUrl . 'js/animations.js') ?>"></script>
    <script defer blocking="render" src="<?= escape($baseUrl . 'js/fullscreen.js') ?>"></script>
    <script defer blocking="render" src="<?= escape($baseUrl . 'js/layout.js') ?>"></script>
    <script defer blocking="render" src="<?= escape($baseUrl . 'js/support.js') ?>"></script>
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
    <noscript>
        <style>
            .sidebar-toggle, .header-items > :not(a), .search {
                display: none;
            }

            @media (max-width: <?= $layout['mobileBreakpointPx'] ?>px) {
                body {
                    height: auto;
                    overflow: auto;
                    grid-template-rows: var(--header-height) auto;
                }

                .portal {
                    grid-template-columns: minmax(0, 1fr);
                    grid-template-rows: auto auto;
                }

                nav {
                    max-height: none;
                    margin-inline-end: var(--sidebar-outer-spacing);
                }
            }
        </style>
    </noscript>
</head>
<body data-preferences="<?= escape($preferenceConfig) ?>"
    data-mobile-query="(max-width: <?= $layout['mobileBreakpointPx'] ?>px)">
    <?php require __DIR__ . '/header.php'; ?>
    <div class="portal">
        <?php require __DIR__ . '/navigation.php'; ?>
        <div class="backdrop" aria-hidden="true"></div>
        <?php require __DIR__ . '/main.php'; ?>
    </div>
    <?php require __DIR__ . '/support.php'; ?>
</body>
</html>
