<?php
function renderMenu(array $menu, string $baseUrl, ?string $active): void
{
    echo '<ul>';
    foreach ($menu as $item) {
        echo '<li>';
        $label = escape($item['label']);
        if (isset($item['children'])) {
            echo '<strong>', $label, '</strong>';
            renderMenu($item['children'], $baseUrl, $active);
        } else {
            $current = $item['id'] === $active ? ' aria-current="page"' : '';
            // Dočasná zkratka pro úzký panel, celý název zůstává dostupný.
            preg_match('/^.{1,3}/u', preg_replace('/\s+/u', '', $item['label']), $short);
            echo '<a href="', escape($baseUrl . $item['href']), '" aria-label="', $label, '"', $current, '>';
            echo '<span class="short-label" aria-hidden="true">', escape($short[0] ?? $item['id']), '</span>';
            echo '<span class="full-label">', $label, '</span></a>';
        }
        echo '</li>';
    }
    echo '</ul>';
}
?>
<nav id="sidebar">
    <?php renderMenu($menu, $baseUrl, $active); ?>
</nav>
