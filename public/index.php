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
    $languages = items($localization['languages'] ?? null);
    $dictionaries = [];
    foreach ($languages as $language) {
        validate(preg_match('/^[a-z]{2}$/D', $language['id']) === 1);
        validate(is_string($language['name'] ?? null) && trim($language['name']) !== '');
        $file = $language['file'] ?? null;
        validate(is_string($file) && preg_match('~^data/lang/[a-z0-9-]+\.json$~D', $file));
        $dictionary = languageDictionary($file);
        if ($dictionary !== []) {
            $dictionaries[$language['id']] = $dictionary;
        }
    }
    $translations = $dictionaries['sk'] ?? [];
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
        'language' => [
            'ids' => array_keys($dictionaries),
            'default' => $localization['defaultLanguage'],
            'dictionaries' => $dictionaries,
        ],
        'sidebarCollapsed' => ($preferences['sidebarCollapsedByDefault'] ?? false) === true,
        'logoIntro' => logoIntro($config['animations']['logo']['intro'] ?? null),
        'logoIdle' => logoIdle($config['animations']['logo']['idle'] ?? null),
        'animationsEnabled' => ($preferences['animationsEnabledByDefault'] ?? true) === true,
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    $layout = layoutDimensions($config['layout'] ?? null);
    $sidebarLabel = label(['labelKey' => 'ui.collapseSidebar'], $translations);
} catch (RuntimeException | JsonException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Portál je dočasne nedostupný.');
}

if ($active === null) {
    $titleKey = 'ui.pageNotFound';
    $pageOptions = ['file' => '404.php'];
} else {
    $titleKey = $labels[$active];
    $pageOptions = $routes[$active];
}
$title = label(['labelKey' => $titleKey], $translations);
$content = $root . '/pages/' . $pageOptions['file'];
require $root . '/includes/layout.php';
