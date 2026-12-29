<?php
function renderMenu(array $menu, string $baseUrl, ?string $active, int $iconSize): void
{
    echo '<ul>';
    foreach ($menu as $item) {
        echo '<li>';
        $label = escape($item['label']);
        $key = escape($item['labelKey']);
        $symbol = icon($item['icon'] ?? null, $iconSize);
        $content = $symbol . '<span class="full-label" data-i18n="' . $key . '">' . $label . '</span>';
        if (isset($item['children'])) {
            $selected = in_array($active, array_column($item['children'], 'id'), true);
            echo '<details open data-group-id="', escape($item['id']), '"', $selected ? ' class="active-group"' : '', '>';
            echo '<summary data-i18n-label="', $key, '" aria-label="', $label, '">', $content;
            echo '<span class="indicator">', icon('chevron-down', 16), '</span></summary>';
            renderMenu($item['children'], $baseUrl, $active, $iconSize);
            echo '</details>';
        } else {
            $current = $item['id'] === $active ? ' aria-current="page"' : '';
            echo '<a href="', escape($baseUrl . $item['href']), '" data-i18n-label="', $key, '" aria-label="', $label, '"', $current, '>';
            echo $content, '</a>';
        }
        echo '</li>';
    }
    echo '</ul>';
}

function renderCircuit(): void
{
    ?>
    <svg class="circuit" viewBox="0 0 220 26" aria-hidden="true" focusable="false"
        fill="none" stroke="currentColor" stroke-width="1">
        <path d="M22 0 L31 9 H67.5 M89 0 L101 12 H140.5 M145.5 12 L152 19 H174.5
                 M149 0 L157 8 H183 L210 25 M183 0 L194 11 H198.5 M179.5 19 L186 26"/>
        <g stroke-width="1.5">
            <circle cx="70" cy="9" r="2.5"/>
            <circle cx="143" cy="12" r="2.5"/>
            <circle cx="177" cy="19" r="2.5"/>
            <circle cx="201" cy="11" r="2.5"/>
        </g>
    </svg>
    <?php
}
?>
<nav id="sidebar">
    <?php renderCircuit(); ?>
    <?php renderMenu($menu, $baseUrl, $active, $layout['navigationIconSizePx']); ?>
    <?php renderCircuit(); ?>
</nav>
<div class="nav-tooltip" aria-hidden="true" hidden></div>
