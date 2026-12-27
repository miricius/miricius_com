<?php
declare(strict_types=1);

$root = dirname(__DIR__);
require $root . '/includes/data.php';

$routes = [
    'home' => 'home.php',
    'about' => 'section.php',
    'applications' => 'section.php',
    'games' => 'section.php',
    'stock-analysis' => 'section.php',
    'company-reports' => 'section.php',
    'english' => 'section.php',
    'croatian' => 'section.php',
    'tools' => 'section.php',
    'contact' => 'section.php',
];

$baseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
$page = $_GET['page'] ?? 'home';
$active = is_string($page) && isset($routes[$page]) ? $page : null;
if ($active === null) {
    http_response_code(404);
}

try {
    $config = readJson('data/config.json');
    $site = $config['site'] ?? null;
    validate(is_array($site) && is_string($site['name'] ?? null) && trim($site['name']) !== '');
    foreach (['logo', 'favicon'] as $image) {
        validate(is_string($site[$image] ?? null) && preg_match('~^img/[a-zA-Z0-9_-]+\.svg$~D', $site[$image]));
    }

    $localization = $config['localization'] ?? null;
    validate(is_array($localization) && ($localization['defaultLanguage'] ?? null) === 'sk');
    $languages = array_column(items($localization['languages'] ?? null), 'file', 'id');
    $translations = readJson($languages['sk'] ?? null);
    $header = headerItems(items($config['header']['items'] ?? null), $translations);
    $navigation = readJson($config['data']['navigation'] ?? null);
    $labels = [];
    $menu = navigationItems(items($navigation['items'] ?? null), $translations, $routes, $labels);
    validate(!array_diff_key($routes, $labels));

    $colors = themeColors($config['data']['themes'] ?? null);
    $layout = layoutDimensions($config['layout'] ?? null);
    $sidebarLabels = [];
    foreach (['openSidebar', 'closeSidebar', 'expandSidebar', 'collapseSidebar'] as $key) {
        $sidebarLabels[$key] = label(['labelKey' => "ui.$key"], $translations);
    }
} catch (RuntimeException | JsonException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Portál je dočasne nedostupný.');
}

$title = $labels[$active] ?? '404 – Stránka sa nenašla';
$content = $root . '/pages/' . ($routes[$active] ?? '404.php');
require $root . '/includes/layout.php';
