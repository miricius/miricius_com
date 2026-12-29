<?php
declare(strict_types=1);

function icon(mixed $id, int $size = 20): string
{
    // Lucide 0.468.0 — ověřené soubory v public/img/icons.
    static $files = [
        'github' => '793554449a3078923edeeff585ecc04c44b0d8de17f7e6b5b0e74399f0fd744b',
        'zap-off' => '495e1644769f3b7868a00466fcbe112dd9adfe60bf57b6eaa5e38ecbfeabc463',
        'zap' => '6dd11565c1b7dfd277840499505ec96c2cc9201aa2a003beacb25225602b6831',
        'minimize' => '7daa304bc3dccac1f100304e66a41139662cc6c0ba3eba67480d97466a9ce02b',
        'maximize' => '1f790856b0de805ab62e871609f1990b89d227d472022e57a11fde015aad4826',
        'bookmark' => 'ffd4af03f3aa7a2a83a5a0e3ad406308f11a5ca8948cbda7edf2ee7183a04c3a',
        'settings' => '3c7bee2696ce0c2d48d34e813f4fcda31f0ad21ab9309aee3751cde4280ad737',
        'heart-handshake' => 'b6f1de75b5cf1ab52a84d8344752cd355a8659bdf93be9308fa6913efbf2c6b0',
        'mail' => 'fc5396c50d0cecd4273e1f6cf533827a0d06b9dc3867d52d8031133561d2536a',
        'languages' => 'ae9048feb2c7b19855da9a8f5414f68125573039777a89b9c253cceed5dc5075',
        'check' => '7f33acc9a77a61659531044525fc008edebe215bf4dcf1c789c8674ad3277db0',
        'palette' => 'fbe81d6b4e00ee35dfc9100ddeaaee72e2e1aeb4acb16568b768c316588d104d',
        'search' => '9322d964b61cf729b3a81210568d5a97eaf4a1f3239f25a056fda3013bf35611',
        'ellipsis-vertical' => '655ee2104d9540cc9377c83f3b9fea628d78d9f4e1cdca7c1b36e952599944d7',
        'house' => '1d3bb0587b8ffbe5e59de3436f880785c3eec7911bd06aabd7932195448b120b',
        'user-round' => '84870f26f3faf8da45da84174517519e81b9e8f00319c78954fcbb74f50038a1',
        'code-xml' => 'a6d2110227be375be21da7324d3c09262c1bf019d06bdeab356d515342ab7cce',
        'layout-grid' => 'b8903f61d09b1d75e55c71158277d26570962f69c2099446a251871e0a2d6678',
        'gamepad-2' => 'b0671de7afbebdafc4d655d867d9851947170b906fb187e749410039df867509',
        'chart-no-axes-combined' => 'c78cd9f846108d5edbaf3a16d9df1763a8dde97bd1d4b55f359b78daa01f3c4b',
        'chart-candlestick' => '4cb3503f8b22d5b33237e05a6b7e0625e6d5669fef30827c6f8de42054e02432',
        'file-chart-column' => 'd270281c75ed5ac63d32ca32269a45c4b4ba373ffe4be0268513e16a1d255d9f',
        'book-open' => 'a5eb669f66989fdbc003b1689ebc93769b3b9d680f840573f2a3ac268756f894',
        'wrench' => 'd853895a7473761df1b25882343a636dd7461c32aa161000f77534257b28b32e',
        'panel-left-close' => '8f5b1fc9255e60f212379e8e315087a2f0a595a639ad2fb25c255dc3295c4e7d',
        'panel-left-open' => '4529f625891390e8c6f106b9603984bc9ec5b03e35a13af7e7a6d50df965183b',
        'menu' => '90a31b3ab1cf6c796b6024560324daf425233ae3c11f30818b182ce557bafa99',
        'x' => '4a9cdab38fbb96162e7dace28e33f4ca0e49d8963a6162abc3d4691b7d675117',
        'chevron-down' => '66ea878e72ed3488bb3b464c39dfdccee8d1f78e560dccea40e5e12da0e87e87',
    ];
    static $cache = [];
    if (!is_string($id)) {
        return '';
    }
    $id = match ($id) {
        'heart' => 'heart-handshake',
        'globe' => 'languages',
        default => $id,
    };
    if (!isset($files[$id])) {
        return '';
    }
    if (!isset($cache[$id])) {
        $path = __DIR__ . '/../public/img/icons/' . $id . '.svg';
        $svg = is_file($path) && !is_link($path) ? @file_get_contents($path) : false;
        $cache[$id] = $svg !== false && hash('sha256', $svg) === $files[$id]
            ? str_replace('<svg', '<svg aria-hidden="true" focusable="false"', $svg)
            : '';
    }
    return str_replace(
        ['width="24"', 'height="24"'],
        ['width="' . $size . '"', 'height="' . $size . '"'],
        $cache[$id]
    );
}
