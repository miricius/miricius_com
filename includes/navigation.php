<?php
function renderMenu(array $menu, string $baseUrl, ?string $active, int $iconSize): void
{
    echo '<ul>';
    foreach ($menu as $item) {
        echo '<li>';
        $label = escape($item['label']);
        $symbol = icon($item['icon'] ?? null, $iconSize);
        $content = $symbol . '<span class="full-label">' . $label . '</span>';
        if (isset($item['children'])) {
            $selected = in_array($active, array_column($item['children'], 'id'), true);
            echo '<details open', $selected ? ' class="active-group"' : '', '>';
            echo '<summary aria-label="', $label, '">', $content;
            echo '<span class="indicator">', icon('chevron-down', 16), '</span></summary>';
            renderMenu($item['children'], $baseUrl, $active, $iconSize);
            echo '</details>';
        } else {
            $current = $item['id'] === $active ? ' aria-current="page"' : '';
            echo '<a href="', escape($baseUrl . $item['href']), '" aria-label="', $label, '"', $current, '>';
            echo $content, '</a>';
        }
        echo '</li>';
    }
    echo '</ul>';
}
?>
<nav id="sidebar">
    <?php renderMenu($menu, $baseUrl, $active, $layout['navigationIconSizePx']); ?>
</nav>
<div class="nav-tooltip" aria-hidden="true" hidden></div>
