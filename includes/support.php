<?php
$settings = $config['support'] ?? null;
$methods = [];
if (is_array($settings) && is_array($settings['methods'] ?? null) && array_is_list($settings['methods'])) {
    foreach ($settings['methods'] as $method) {
        if (!is_array($method) || ($method['enabled'] ?? null) !== true) continue;

        $id = $method['id'] ?? null;
        $name = $method['label'] ?? null;
        $image = $method['image'] ?? null;
        if (!is_string($id) || !preg_match('/^[a-z][a-z0-9-]*$/D', $id) || isset($methods[$id])
            || !is_string($name) || trim($name) === ''
            || !is_string($image) || !preg_match('~^img/[a-zA-Z0-9_-]+\.webp$~D', $image)) {
            continue;
        }
        $texts = $translations['support']['methods'][$id] ?? null;
        if (!is_string($texts['title'] ?? null) || trim($texts['title']) === ''
            || !is_string($texts['instruction'] ?? null) || trim($texts['instruction']) === '') {
            continue;
        }
        $methods[$id] = ['id' => $id, 'label' => trim($name), 'image' => $baseUrl . $image];
    }
}
$default = $settings['defaultMethod'] ?? null;
$carousel = json_encode([
    'methods' => array_values($methods),
    'defaultMethod' => is_string($default) ? $default : null,
], JSON_THROW_ON_ERROR);
?>
<dialog id="support" aria-labelledby="support-title" aria-describedby="support-description"
    data-carousel="<?= escape($carousel) ?>">
    <h2 id="support-title">
        <?= icon('heart-handshake', 48) ?><span data-i18n="support.title">SUPPORT</span>
    </h2>
    <button class="support-close" type="button" autofocus data-i18n-label="ui.close" aria-label="" title="">
        <?= icon('x', 28) ?>
    </button>
    <p id="support-description" data-i18n="support.description"></p>
    <div class="support-carousel" hidden>
        <button class="support-prev" type="button" data-i18n-label="support.previous" aria-label="" title="">
            <?= icon('chevron-down', 28) ?>
        </button>
        <div class="support-slides" aria-live="polite" aria-atomic="true"></div>
        <button class="support-next" type="button" data-i18n-label="support.next" aria-label="" title="">
            <?= icon('chevron-down', 28) ?>
        </button>
        <div class="support-methods" role="group" data-i18n-label="support.methodsLabel" aria-label=""></div>
    </div>
    <p class="support-empty" data-i18n="support.unavailable"></p>
</dialog>
