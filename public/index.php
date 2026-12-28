<?php
declare(strict_types=1);

$root = dirname(__DIR__);
require $root . '/includes/data.php';
require $root . '/includes/icons.php';

$routes = [
    'home' => ['file' => 'home.php'],
    'about' => ['file' => 'about.php'],
    'applications' => ['file' => 'applications.php'],
    'games' => ['file' => 'games.php'],
    'stock-analysis' => ['file' => 'stock-analysis.php'],
    'company-reports' => ['file' => 'company-reports.php'],
    'english' => ['file' => 'english.php'],
    'croatian' => ['file' => 'croatian.php'],
    'tools' => ['file' => 'tools.php'],
    'contact' => ['file' => 'contact.php'],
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
    $languageName = array_column($localization['languages'], 'name', 'id')['sk'] ?? 'SK';
    validate(is_string($languageName));
    $translations = readJson($languages['sk'] ?? null);
    $header = headerItems(items($config['header']['items'] ?? null), $translations);
    $navigation = readJson($config['data']['navigation'] ?? null);
    $labels = [];
    $menu = navigationItems(items($navigation['items'] ?? null), $translations, $routes, $labels);
    validate(!array_diff_key($routes, $labels));

    $themeName = '';
    $themeOptions = [];
    $colors = themeColors($config['data']['themes'] ?? null, $themeName, $themeOptions);
    $preferences = $config['preferences'] ?? [];
    $preferenceConfig = json_encode([
        'keys' => $preferences['storageKeys'] ?? [],
        'theme' => $themeOptions,
        'language' => ['ids' => array_keys($languages), 'default' => $localization['defaultLanguage']],
        'sidebarCollapsed' => ($preferences['sidebarCollapsedByDefault'] ?? false) === true,
        'animationsEnabled' => ($preferences['animationsEnabledByDefault'] ?? true) === true,
    ], JSON_THROW_ON_ERROR);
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

if ($active === null) {
    $title = '404 – Stránka sa nenašla';
    $pageOptions = ['file' => '404.php'];
} else {
    $title = $labels[$active];
    $pageOptions = $routes[$active];
}
$content = $root . '/pages/' . $pageOptions['file'];
require $root . '/includes/layout.php';
