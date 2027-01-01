<?php
declare(strict_types=1);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function validate(bool $valid): void
{
    if (!$valid) {
        throw new RuntimeException('Invalid portal configuration');
    }
}

function readJson(mixed $path): array
{
    validate(is_string($path) && preg_match('~^data/(?:lang/)?[a-z0-9-]+\.json$~D', $path));
    $file = dirname(__DIR__) . '/public/' . $path;
    $json = @file_get_contents($file);
    validate($json !== false);
    $data = json_decode($json, true, 64, JSON_THROW_ON_ERROR);
    validate(is_array($data));
    return $data;
}

function languageDictionary(string $file): array
{
    try {
        $data = readJson($file);
    } catch (RuntimeException | JsonException $error) {
        error_log("Unavailable dictionary: $file");
        return [];
    }

    $dictionary = [];
    foreach ($data as $group => $entries) {
        if (!is_array($entries)) {
            continue;
        }
        foreach ($entries as $key => $value) {
            if ($group === 'support' && $key === 'methods' && is_array($value)) {
                foreach ($value as $id => $method) {
                    if (!is_string($id) || !preg_match('/^[a-z][a-z0-9-]*$/D', $id)) continue;
                    foreach (['title', 'instruction'] as $field) {
                        $text = $method[$field] ?? null;
                        if (is_string($text) && trim($text) !== '') {
                            $dictionary['support']['methods'][$id][$field] = $text;
                        }
                    }
                }
            }
            if (is_string($value) && trim($value) !== '') {
                $dictionary[$group][$key] = $value;
            }
        }
    }
    return $dictionary;
}

function items(mixed $list): array
{
    validate(is_array($list) && array_is_list($list) && $list !== []);
    $seen = [];
    foreach ($list as $item) {
        validate(is_array($item) && is_string($item['id'] ?? null));
        $id = $item['id'];
        validate((bool) preg_match('/^[a-z][a-z0-9-]*$/D', $id) && !isset($seen[$id]));
        $seen[$id] = true;
    }
    return $list;
}

function label(array $item, array $translations): string
{
    $key = $item['labelKey'] ?? null;
    validate(is_string($key) && preg_match('/^[a-z][a-zA-Z0-9-]*(?:\.[a-z][a-zA-Z0-9-]*)+$/D', $key));
    $value = $translations;
    foreach (explode('.', $key) as $part) {
        $value = is_array($value) ? ($value[$part] ?? null) : null;
    }
    if (!is_string($value) || trim($value) === '') {
        error_log("Missing translation: $key");
        return $key;
    }
    return $value;
}

function navigationItems(array $list, array $translations, array $routes, array &$labels): array
{
    foreach ($list as &$item) {
        $id = $item['id'];
        validate(!isset($labels[$id]));
        $item['label'] = label($item, $translations);
        $labels[$id] = $item['labelKey'];
        if (isset($routes[$id])) {
            $expected = $id === 'home' ? 'index.php' : "index.php?page=$id";
            validate(($item['href'] ?? null) === $expected && !isset($item['children']));
        } else {
            validate(!isset($item['href']));
            $item['children'] = navigationItems(items($item['children'] ?? null), $translations, $routes, $labels);
        }
    }
    return $list;
}

function headerItems(array $list, array $translations): array
{
    foreach ($list as &$item) {
        $type = $item['type'] ?? null;
        validate(in_array($type, ['link', 'toggle', 'popover', 'button', 'select', 'search'], true));
        validate(is_bool($item['enabled'] ?? null) && is_bool($item['newTab'] ?? false));
        $item['label'] = label($item, $translations);
        validate(is_string($item['visibleLabel'] ?? $item['label']));
        if ($type === 'link') {
            $url = $item['href'] ?? null;
            validate(is_string($url) && (
                (str_starts_with($url, 'https://') && filter_var($url, FILTER_VALIDATE_URL))
                || (str_starts_with($url, 'mailto:') && filter_var(substr($url, 7), FILTER_VALIDATE_EMAIL))
            ));
        }
    }
    return $list;
}

function logoIntro(mixed $intro): array
{
    $variant = $intro['variant'] ?? null;
    $duration = $intro['durationMs'] ?? null;
    return [
        'variant' => in_array($variant, ['system-boot', 'circuit-activation', 'none'], true)
            ? $variant : 'system-boot',
        'durationMs' => is_int($duration) && $duration >= 500 && $duration <= 5000
            ? $duration : 1850,
    ];
}

function logoIdle(mixed $idle): array
{
    $variant = $idle['variant'] ?? null;
    $duration = $idle['durationMs'] ?? null;
    $interval = $idle['intervalMs'] ?? null;
    return [
        'variant' => in_array($variant, ['energy-scan', 'node-pulse', 'data-flow', 'random', 'none'], true)
            ? $variant : 'random',
        'durationMs' => is_int($duration) && $duration >= 500 && $duration <= 5000
            ? $duration : 2000,
        'intervalMs' => is_int($interval) && $interval >= 1000 && $interval <= 120000
            ? $interval : 12000,
    ];
}

function layoutDimensions(mixed $layout): array
{
    $defaults = [
        'headerHeightPx' => 72,
        'sidebarExpandedWidthPx' => 240,
        'sidebarCollapsedWidthPx' => 64,
        'sidebarOuterSpacingPx' => 16,
        'sidebarContentGapPx' => 16,
        'navigationIconSizePx' => 24,
        'desktopSearchWidthPx' => 260,
        'mobileBreakpointPx' => 768,
    ];
    $dimensions = $defaults;
    foreach ($defaults as $key => $default) {
        $value = $layout[$key] ?? null;
        if (is_int($value) && $value >= $default / 2 && $value <= $default * 2) {
            $dimensions[$key] = $value;
        }
    }

    $expanded = $dimensions['sidebarExpandedWidthPx'];
    $reserved = $expanded + $dimensions['sidebarOuterSpacingPx'] + $dimensions['sidebarContentGapPx'];
    if ($dimensions['sidebarCollapsedWidthPx'] >= $expanded
        || $reserved + 160 > $dimensions['mobileBreakpointPx']) {
        return $defaults;
    }
    return $dimensions;
}

function themeColors(mixed $path, string &$themeName = '', array &$themeOptions = []): array
{
    $themeOptions = ['ids' => [], 'default' => null];
    try {
        $data = readJson($path);
        $roles = ['background', 'surface', 'primary', 'text', 'text-muted', 'border', 'surface-hover', 'surface-active', 'disabled', 'on-primary'];
        $themes = [];
        foreach (items($data['themes'] ?? null) as $theme) {
            $colors = $theme['colors'] ?? null;
            if (!is_array($colors) || !is_string($theme['name'] ?? null) || trim($theme['name']) === '') {
                continue;
            }
            foreach ($roles as $role) {
                if (!is_string($colors[$role] ?? null) || !preg_match('/^#[a-fA-F0-9]{6}$/D', $colors[$role])) {
                    continue 2;
                }
            }
            $themes[$theme['id']] = [
                'name' => $theme['name'],
                'colors' => array_intersect_key($colors, array_flip($roles)),
            ];
        }

        $id = $data['defaultTheme'] ?? null;
        validate(is_string($id) && isset($themes[$id]));
        $themeOptions = ['ids' => array_keys($themes), 'default' => $id, 'palettes' => $themes];
        $themeName = $themes[$id]['name'];
        return $themes[$id]['colors'];
    } catch (RuntimeException | JsonException $error) {
        error_log($error->getMessage());
        return [];
    }
}
