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
            echo '<a href="', escape($baseUrl . $item['href']), '"', $current, '>', $label, '</a>';
        }
        echo '</li>';
    }
    echo '</ul>';
}
?>
<nav>
    <?php renderMenu($menu, $baseUrl, $active); ?>
</nav>
