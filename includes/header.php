<header>
    <button class="sidebar-toggle" type="button" aria-controls="sidebar" aria-expanded="true"
        aria-label="<?= escape($sidebarLabel) ?>">
        <?= icon('panel-left-close') ?>
        <?= icon('panel-left-open') ?>
        <?= icon('menu') ?>
        <?= icon('x') ?>
    </button>
    <a class="brand" href="<?= escape($baseUrl . 'index.php') ?>">
        <?php
        // Only the reviewed SVG may be embedded as markup.
        $logoHash = 'a2998f887a0af865d273180d47ee97586dfa8606c609f66888537c0f27c1beaf';
        $logo = $site['logo'] === 'img/logo.svg'
            ? @file_get_contents(__DIR__ . '/../public/img/logo.svg')
            : false;
        if ($logo !== false && hash('sha256', str_replace("\r\n", "\n", $logo)) === $logoHash):
            echo $logo;
        else:
        ?>
            <img src="<?= escape($baseUrl . $site['logo']) ?>" alt="<?= escape($site['name']) ?>">
        <?php endif; ?>
    </a>
    <button class="more" type="button" aria-expanded="false" aria-controls="header-items" data-i18n-label="header.more"
        aria-label="<?= escape(label(['labelKey' => 'header.more'], $translations)) ?>">
        <?= icon('ellipsis-vertical') ?>
    </button>
    <?php $selectors = []; ?>
    <div class="header-items" id="header-items">
        <?php foreach ($header as $item): ?>
            <?php
            $label = escape($item['label']);
            $key = escape($item['labelKey']);
            $symbol = icon($item['icon'] ?? null);
            if ($item['type'] === 'search') {
                $search = $item;
                continue;
            }
            $value = match ($item['id']) {
                'language' => strtoupper($localization['defaultLanguage']),
                'theme' => $themeName,
                default => $item['visibleLabel'] ?? null,
            };
            ?>
            <?php if ($item['type'] === 'link' && $item['enabled']): ?>
                <a href="<?= escape($item['href']) ?>" data-i18n-label="<?= $key ?>" title="<?= $label ?>" aria-label="<?= $label ?>"
                    <?= ($item['newTab'] ?? false) ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                    <?= $symbol ?><span class="item-label" data-i18n="<?= $key ?>"><?= $label ?></span>
                </a>
            <?php elseif ($item['id'] === 'support' && $item['type'] === 'popover' && $item['enabled']): ?>
                <button class="support-toggle" type="button" disabled aria-haspopup="dialog" aria-controls="support"
                    data-i18n-label="<?= $key ?>" title="<?= $label ?>" aria-label="<?= $label ?> · SUPPORT">
                    <?= $symbol ?><span class="item-value"><?= escape($value ?? 'SUPPORT') ?></span>
                </button>
            <?php elseif ($item['id'] === 'fullscreen' && $item['type'] === 'toggle' && $item['enabled']): ?>
                <?php $unavailable = escape(label(['labelKey' => 'header.fullscreenUnavailable'], $translations)); ?>
                <button class="fullscreen-toggle" type="button" disabled aria-label="<?= $unavailable ?>"
                    title="<?= $unavailable ?>" aria-pressed="false">
                    <?= $symbol ?><?= icon('minimize') ?>
                    <span class="item-label"><?= $unavailable ?></span>
                </button>
            <?php elseif ($item['id'] === 'animations' && $item['type'] === 'toggle' && $item['enabled']): ?>
                <button class="animations-toggle" type="button" disabled
                    aria-label="<?= $label ?>" aria-pressed="false">
                    <?= $symbol ?><?= icon('zap-off') ?>
                    <span class="item-label">
                        <span data-i18n="<?= $key ?>"><?= $label ?></span>
                        <small class="motion-note" data-i18n="header.reducedMotion"><?= escape(label(['labelKey' => 'header.reducedMotion'], $translations)) ?></small>
                    </span>
                </button>
            <?php elseif ($item['type'] === 'select' && $item['enabled'] && $value !== ''
                && in_array($item['id'], ['language', 'theme'], true)): ?>
                <?php
                $id = $item['id'];
                $selectors[$id] = $item;
                ?>
                <button class="selector-toggle <?= $id ?>-toggle" type="button" data-i18n-label="<?= $key ?>"
                    aria-label="<?= $label ?>" title="<?= $label ?>" aria-haspopup="menu"
                    aria-expanded="false" aria-controls="<?= $id ?>-menu">
                    <?= $symbol ?><span class="item-label" data-i18n="<?= $key ?>"><?= $label ?></span>
                    <span class="item-value"><?= escape($value) ?></span>
                </button>
            <?php elseif ($item['type'] === 'select'): ?>
                <label data-i18n-label="<?= $key ?>" title="<?= $label ?>">
                    <?= $symbol ?><span class="item-label" data-i18n="<?= $key ?>"><?= $label ?></span>
                    <select disabled data-i18n-label="<?= $key ?>" aria-label="<?= $label ?>"><option><?= escape($value ?: $item['label']) ?></option></select>
                </label>
            <?php else: ?>
                <button type="button" disabled data-i18n-label="<?= $key ?>" title="<?= $label ?>" aria-label="<?= $label ?>">
                    <?= $symbol ?><span class="item-label" data-i18n="<?= $key ?>"><?= $label ?></span>
                    <?php if ($value !== null): ?><span class="item-value"><?= escape($value) ?></span><?php endif; ?>
                </button>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php if (isset($selectors['language'])): ?>
        <div id="language-menu" class="selector-menu" role="menu" hidden
            data-i18n-label="<?= escape($selectors['language']['labelKey']) ?>"
            aria-label="<?= escape($selectors['language']['label']) ?>">
            <?php foreach ($languages as $language): ?>
                <button type="button" role="menuitemradio" tabindex="-1" data-language="<?= escape($language['id']) ?>"
                    <?= isset($dictionaries[$language['id']]) ? '' : 'disabled' ?>
                    aria-checked="<?= $language['id'] === $localization['defaultLanguage'] ? 'true' : 'false' ?>">
                    <span class="language-code"><?= strtoupper($language['id']) ?></span>
                    <span lang="<?= escape($language['id']) ?>"><?= escape($language['name']) ?></span>
                    <?= icon('check') ?>
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if (isset($selectors['theme'])): ?>
        <div id="theme-menu" class="selector-menu" role="menu" hidden
            data-i18n-label="<?= escape($selectors['theme']['labelKey']) ?>"
            aria-label="<?= escape($selectors['theme']['label']) ?>">
            <?php foreach ($themeOptions['palettes'] as $id => $theme): ?>
                <button type="button" role="menuitemradio" tabindex="-1" data-theme="<?= escape($id) ?>"
                    aria-checked="<?= $id === $themeOptions['default'] ? 'true' : 'false' ?>">
                    <span class="theme-swatch" style="background-color: <?= escape($theme['colors']['primary']) ?>"></span>
                    <span><?= escape($theme['name']) ?></span>
                    <?= icon('check') ?>
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if (isset($search)): ?>
        <?php $searchKey = escape($search['labelKey']); ?>
        <button class="compact-search" data-i18n-label="<?= $searchKey ?>" type="button" disabled aria-label="<?= escape($search['label']) ?>"
            title="<?= escape($search['label']) ?>"><?= icon($search['icon'] ?? null) ?></button>
        <label class="search" data-i18n-label="<?= $searchKey ?>" title="<?= escape($search['label']) ?>">
            <?= icon($search['icon'] ?? null) ?>
            <input type="search" disabled data-i18n-label="<?= $searchKey ?>" data-i18n-placeholder="header.searchPlaceholder"
                aria-label="<?= escape($search['label']) ?>"
                placeholder="<?= escape(label(['labelKey' => 'header.searchPlaceholder'], $translations)) ?>">
        </label>
    <?php endif; ?>
</header>
