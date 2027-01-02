# miricius – technická architektura a pravidla realizace

Tento dokument navazuje na PROJECT.md, DESIGN.md a AGENTS.md. Stanovuje technické zásady realizace portálu a obsahuje schválenou základní architekturu a otevřená rozhodnutí pro další etapy. Rozhodnutí výslovně označená jako návrh nebo otevřená otázka musí být před jejich zavedením potvrzena. Dokument nepopisuje již ověřený stav zdrojového kódu; k tomu slouží STATUS.md.

## 1. Technologie

| Technologie | Účel |
| --- | --- |
| HTML5 | Sémantická struktura stránek a komponent. |
| CSS | Vzhled, motivy, rozložení, responzivita a animace. |
| JavaScript (vanilla JS) | Dynamické rozhraní, práce s daty, stav a interakce v prohlížeči. |
| PHP | Serverová část, opakovaně použitelné části stránek a případné zpracování dat. |
| JSON | Konfigurace portálu, navigace, motivy a lokalizace. |
| SVG / WebP | Loga, ikony a další vhodné grafické prostředky. |
| Git | Verzování zdrojových souborů a projektové dokumentace. |

Nepoužívat aplikační frameworky (např. React, Vue, Angular, Laravel nebo Bootstrap). Preferovat standardní webová API a nativní funkce PHP. Nové externí knihovny, závislosti a služby zavádět pouze po schválení.

Pro základní portál není požadována databáze, účet návštěvníka ani serverové ukládání jeho preferencí. Případné další úložiště se rozhodne samostatně podle potřeb konkrétních modulů. Minimální cílová verze PHP je 8.3. Lokální vývoj a kontroly provádět na PHP 8.3 a podle dostupnosti také na PHP 8.6; nepoužívat funkce vyžadující vyšší verzi než 8.3. Konkrétní produkční hosting a způsob nasazení zůstávají otevřené.

## 2. Architektura portálu

Oddělovat čtyři základní vrstvy:

- **Struktura:** HTML/PHP šablony a sémantické komponenty.
- **Prezentace:** sdílené CSS a CSS proměnné.
- **Logika:** JavaScript pro klientské interakce a PHP pro serverové funkce.
- **Data:** konfigurační a obsahové soubory JSON.

Společné rozhraní (horní lišta, levá navigace a hlavní obsah) nesmí být kopírováno a nezávisle udržováno v každé tematické stránce. Data navigace i horní lišty vycházejí z centrální konfigurace.

### 2.1 Směrování a sestavování stránek (schváleno 26. 12. 2026)

Portál používá jeden veřejný vstupní soubor `public/index.php` (front controller). Parametr `page` vybírá známou tematickou stránku z explicitního seznamu povolených identifikátorů. Navigační odkazy vycházejí z `navigation.json`.

- Úvodní stránka je dostupná bez parametru. Existující identifikátory a odkazy zachovat, pokud odpovídají konfiguraci.
- Každá tematická stránka má přímou URL a lze ji otevřít, obnovit nebo sdílet bez klientského routeru.
- Mapování identifikátorů na PHP soubory v `pages/` je výhradně serverové, kontrolované a nepřijímá libovolnou cestu z URL. Neznámý nebo neplatný parametr obsloužit kontrolovanou chybovou stránkou s HTTP 404.
- PHP sestaví společné rozhraní ze sdílených šablon v `includes/`, načte konfiguraci a navigaci a určí aktivní položku podle stabilního ID.
- JavaScript doplní klientské interakce a preference. Nepoužívat vlastní SPA router.

### 2.2 Rozdělení odpovědnosti PHP a JavaScript (schváleno 26. 12. 2026)

| Oblast | PHP | JavaScript |
| --- | --- | --- |
| Směrování, výběr obsahu, společné HTML | Ano | — |
| Základní konfigurace, navigace a horní lišta podle JSON | Načtení, validace a vykreslení | Klientské interakce |
| Lokalizace | Výchozí slovenské překlady | Zvolený jazyk, přepínání, fallback |
| Barevné motivy | Zajištění výchozího zobrazení z konfigurace | Aplikace zvoleného motivu a přepínání |
| Preference, animace, minimalizace navigace, fullscreen | — | Ano |

Veřejná data již načtená serverem, která potřebuje klient, je vhodné bezpečně serializovat do stránky a znovu využít; neduplikovat načítání ani logiku. PHP předává všech šest jazykových slovníků v HTML. JavaScript použije uložený jazyk před měřením rozložení. Při serializaci a vykreslení zajistit bezpečné escapování. Preferenci jazyka z localStorage aplikuje klient; PHP ji přímo nečte.

### 2.3 Obsahové šablony

Každá z deseti povolených tras má v `public/index.php` explicitně uvedený soubor `file` v adresáři `pages/`. Při neplatném parametru se použije samostatná šablona `404.php` a stav HTTP 404. Nadpis platné stránky vychází z překladu položky navigace.

`includes/main.php` vykreslí jediný element `main` a vloží přímo obsah vybrané šablony. Hlavička s H1 se zobrazuje ve výchozím stavu. Volitelný klíč `descriptionKey` určuje překlad popisu. Nastavení `showHeader: false` skryje hlavičku a `fullBleed: true` odstraní odsazení. Devět tematických šablon dočasně vkládá `includes/placeholder.php` s překladem `ui.contentPending`.

## 3. Adresářová struktura (schváleno 26. 12. 2026)

Aktuální uspořádání repozitáře `web/`:

```text
web/
├── README.md
├── AGENTS.md
├── source_files/
│   ├── PROJECT.md
│   ├── DESIGN.md
│   ├── TECHNICAL.md
│   └── STATUS.md
├── includes/                # společné neveřejné PHP části
│   ├── data.php
│   ├── header.php
│   ├── icons.php
│   ├── layout.php
│   ├── main.php
│   ├── navigation.php
│   ├── placeholder.php
│   └── support.php
├── pages/
│   ├── 404.php
│   ├── home.php
│   ├── about.php
│   ├── applications.php
│   ├── games.php
│   ├── stock-analysis.php
│   ├── company-reports.php
│   ├── english.php
│   ├── croatian.php
│   ├── tools.php
│   └── contact.php
└── public/                  # jediný veřejný kořen webu
    ├── index.php
    ├── css/
    │   ├── tokens.css
    │   ├── base.css
    │   ├── portal.css
    │   └── support.css
    ├── fonts/
    │   ├── ubuntu-mono-{latin,latin-ext}-{400,700}-normal.woff2
    │   ├── jetbrains-mono-{latin,latin-ext}-400-normal.woff2
    │   ├── ubuntu-mono-LICENSE.txt
    │   └── jetbrains-mono-LICENSE.txt
    ├── js/
    │   ├── preferences.js
    │   ├── selectors.js
    │   ├── themes.js
    │   ├── localization.js
    │   ├── animations.js
    │   ├── fullscreen.js
    │   ├── layout.js
    │   └── support.js
    ├── data/
    │   ├── config.json
    │   ├── navigation.json
    │   ├── themes.json
    │   └── lang/
    │       ├── sk.json
    │       ├── cs.json
    │       ├── en.json
    │       ├── es.json
    │       ├── it.json
    │       └── hr.json
    └── img/
        ├── logo.svg
        ├── favicon.svg
        ├── logo-m.svg
        ├── donate_EUR.webp
        ├── donate_CZK.webp
        ├── donate_BTC_LN.webp
        ├── LUCIDE-LICENSE.txt
        └── icons/ (29 SVG)
```

- Adresáře `data/` a `img/` jsou součástí `public/`.
- Cesty `data/…` a `img/…` ve specifikaci a v JSON jsou relativní k veřejnému kořeni; v repozitáři odpovídají `public/data/…` a `public/img/…`. Ve veřejných URL se název složky `public` nepřidává; web musí fungovat i pod základní URL v podadresáři.
- Oddělit systémové cesty k souborům od veřejných URL. PHP používat spolehlivé lokální cesty odvozené od adresáře skriptu; veřejné odkazy a prostředky řešit pomocí společné základní URL.
- Veřejný document root nastavit na obsah `public/`, nikoli na celý repozitář. Dokumentace, `.git`, interní šablony a případná neveřejná data nesmí být dostupné přes HTTP.
- Projektové dokumenty verzovat s kódem; v produkci je nezpřístupňovat jako veřejný webový obsah.
- Adresáře a soubory provozní části pojmenovávat konzistentně, přednostně malými písmeny bez mezer a diakritiky; existující schválené názvy (např. `donate_BTC_LN.webp`) neměnit.
- Nevytvářet prázdné soubory a složité adresářové struktury jen kvůli budoucím funkcím. Cesty k samostatným aplikacím a hrám se upřesní podle pravidel jejich integrace.
- Pokud hosting používá pevný kořen (např. public_html), navrhnout nasazení veřejné části do něj a neveřejné části mimo něj při zachování serverových cest a ochrany; kompatibilitu ověřit před nasazením. Bez bezpečného oddělení nepovažovat nasazení za schválené.

## 4. Centrální konfigurace

### 4.1 Zdroje dat

| Soubor | Odpovědnost |
| --- | --- |
| `data/config.json` | Obecné nastavení portálu, cesty k datům a prostředkům, horní lišta, podporované jazyky, preference, rozměry společného rozhraní a podpora tvorby. |
| `data/navigation.json` | Hierarchická struktura a pořadí položek navigace. |
| `data/themes.json` | Dostupné barevné motivy, jejich identifikátory a barevné role. |
| `data/lang/*.json` | Lokalizované texty uživatelského rozhraní. |

JSON soubory ukládat v UTF-8 bez komentářů a neplatných koncových čárek. Při načítání ověřovat existenci očekávaných polí, typy hodnot a platnost identifikátorů. Konfigurace používaná na klientovi je veřejná: nesmí obsahovat citlivé údaje ani tajné klíče.

### 4.2 Konfigurační skupiny

Dostupný návrh `config.json` používá tyto skupiny. Jejich názvy a strukturu bez důvodu neměnit:

| Klíč | Obsah |
| --- | --- |
| `site` | Název a cesty k logům a faviconě. |
| `data` | Cesty k souborům motivů a navigace. |
| `localization` | Výchozí a záložní jazyk, seznam jazyků a jejich soubory. |
| `header.items` | Definice ovládacích prvků a jejich pořadí. |
| `support` | Výchozí ID a pole platebních metod s označením, cestou k WebP a příznakem dostupnosti. |
| `animations.logo` | Varianty a délky úvodní a klidové animace, pauza mezi klidovými cykly. |
| `preferences` | Klíče lokálního úložiště a výchozí hodnoty. |
| `layout` | Konfigurovatelné rozměry rozhraní. |

Jazykové soubory jsou v adresáři `data/lang/` v souladu s PROJECT.md a aktualizovaným souborem `config.json`.

### 4.3 Navigace a horní lišta

- Navigaci sestavovat z položek JSON, případné podpoložky zpracovávat genericky. Identifikátory musejí být jedinečné, pořadí vychází z dat.
- Popisky hledat podle `labelKey`, nikoli ukládat duplicitní překlady do HTML.
- Ovládací prvky horní lišty vytvářet podle definic v `header.items`. Dostupný návrh konfigurace rozlišuje typy `link`, `toggle`, `popover`, `button`, `select` a `search`; typ musí používat odpovídající sémantický HTML prvek.
- `enabled: false` znamená, že ovládací prvek nesmí provádět svou akci. Není dovoleno předstírat hotovou funkcionalitu.
- Odkazy, ikony a akce odvozovat pouze z povolených a ověřených hodnot. Bezpečné mapování identifikátorů na známou logiku je vhodnější než vykonávání libovolného řetězce z JSON.
- Externí odkazy otevírané v nové kartě zabezpečit proti nežádoucímu přístupu k původnímu oknu.

## 5. Lokalizace

Podporované jazyky a výchozí nastavení určuje PROJECT.md. Slovenština (`sk`) je výchozím i záložním jazykem.

Technické zásady:

- Používat jednotné stabilní překladové klíče a shodnou hierarchii objektů ve všech jazykových souborech. Dostupné překlady využívají např. skupiny `nav`, `header`, `support` a `ui`.
- Tečkovaný klíč (např. `header.searchPlaceholder`) odkazuje na odpovídající hodnotu v hierarchii JSON.
- Chybějící překlad ve zvoleném jazyce dohledat ve slovenském souboru. Pokud chybí i tam, zobrazit kontrolovanou náhradní hodnotu a umožnit diagnostiku chybějícího klíče; nerozbít celé rozhraní.
- Při změně jazyka aktualizovat texty, titulky, placeholdery, tooltipy, přístupné názvy a atribut `lang` na elementu `html`.
- Hodnoty z JSON vkládat jako text; nevykonávat ani automaticky nezpracovávat překlady jako HTML.
- Nástroj pro kontrolu překladů nebo ruční kontrola má porovnat sadu klíčů a typy hodnot se slovenským souborem.
- Překlad autorského obsahu řešit samostatně; společná lokalizace nemá automaticky měnit význam nebo text nezávislých projektů.

### Lokalizace v etapách 3.3 a 3.3.1

PHP načítá všechny slovníky podle localization.languages v config.json. Ověří dvoupísmenná ID, názvy a cesty v data/lang/. Funkce languageDictionary() zachová neprázdné textové hodnoty v jednotlivých skupinách. V data-preferences předá povolená ID a slovníky jako JSON s escapováním pro HTML atribut. Server vykreslí slovenskou verzi. Nabídku sestaví v pořadí konfigurace. Kódy vznikají převodem ID na velká písmena. Názvy jazyků mají vlastní atribut lang.

Šablony používají data-i18n pro text, data-i18n-label pro existující title a aria-label, data-i18n-placeholder pro vyhledávání a data-i18n-title pro titulek dokumentu. Nadpis a titulek sdílejí klíč navigace nebo ui.pageNotFound. Značka se připojí z data-site-name. layout.js získává aktuální popisek tlačítka navigace přes localization.translate(key). Tooltip přebírá aria-label položky.

Skripty s defer a blocking="render" se spouštějí v pořadí preferences.js, selectors.js, themes.js, localization.js, animations.js, fullscreen.js, layout.js a support.js. Po aplikaci motivu localization.js synchronně načte uložené ID přes preferences.get('language') a použije slovník z dokumentu. layout.js poté obnoví stav navigace a skupin a změří již přeloženou lištu. Při návratu z mezipaměti historie proběhne obnova ve stejném pořadí. Přepnutí jazyka nevyžaduje další HTTP požadavek.

Chybějící, prázdnou nebo neplatnou hodnotu nahradí slovenský text a při jeho absenci samotný klíč. Pokud je soubor nedostupný, poškozený nebo bez platných textů, jeho položka je zakázaná a ID se vyřadí z povolených voleb. Po opravě souboru se slovník načte při dalším požadavku na stránku. Při neplatném uloženém ID zůstane výchozí slovenština.

Úspěšná změna aktualizuje texty přes textContent, atributy, html.lang, titulek, aktivní položku a měření lišty. Jen úspěšnou ruční změnu ukládá preferences.set('language', id). Při nedostupném úložišti platí volba na aktuální stránce. selectors.js sdílí ovládání obou nabídek a zajišťuje otevření pouze jedné z nich.

## 6. Barevné motivy a CSS

Barevné role, ID a pořadí motivů jsou definovány v DESIGN.md. Výchozí je Ice Blue (`ice-blue`). Provozní hodnoty načítat z `data/themes.json`.

- Motiv aplikovat na nejvyšší společný prvek portálu, např. element `html`, pomocí CSS custom properties.
- PHP ověřuje deset barevných rolí z `themes.json` a v šabloně `includes/layout.php` nastaví proměnné `--color-<role>` na `:root`. Při chybě motivu platí záložní hodnoty z `tokens.css`.
- Styly komponent odkazují na proměnné pomocí `var()`. Při změně motivu není potřeba měnit třídy všech komponent ani jejich jednotlivé styly.
- Rozměry definované v `config.json` převést na odpovídající CSS proměnné. Typografii, mezery, zaoblení a přechody sjednotit ve sdílených CSS proměnných.
- PHP sestaví z ověřeného `layout.mobileBreakpointPx` jediný dotaz `(max-width: 768px)` v atributu `data-mobile-query`. JavaScript jej předá `matchMedia()` a při změně nastaví třídu `mobile` na `body`. CSS reaguje na tuto třídu. Hodnota breakpointu se v CSS ani JavaScriptu neopakuje.
- Pokud motiv nelze načíst, použít dostupný bezpečný výchozí motiv a zachovat čitelnost rozhraní. Způsob počátečního nastavení barev má předcházet výraznému probliknutí jiného motivu.

Šablona načítá styly v tomto pořadí:

1. `css/tokens.css` obsahuje záložní barvy, typografii, mezery, zaoblení a odvozené proměnné.
2. `css/base.css` definuje písma přes `@font-face` s `font-display: optional` pro Ubuntu Mono a `swap` pro JetBrains Mono, základní styly HTML a normalizaci.
3. `css/portal.css` obsahuje rozložení a styly společných komponent.

V etapě 3.2 funkce themeColors() v includes/data.php vybere pouze povolené role s hodnotami ve formátu #RRGGBB. Při chybě jedné role vyřadí celý motiv. Při chybě výchozího motivu nebo souboru použije šablona záložní barvy z tokens.css a volič zůstane zakázaný. includes/header.php vykreslí položky v pořadí dat a použije ověřený vzorek primary a ikonu check.svg. Konfigurace header.items již povoluje výběr motivu.

preferences.js zpřístupní palety z data-preferences. themes.js před inicializací layout.js přečte preferences.get('theme') a nastaví deset proměnných na document.documentElement. Stejnou obnovu provede při návratu z mezipaměti historie. Neplatné ID nahradí výchozí volba. Při změně se aktualizuje název, aria-checked a měření lišty. preferences.set('theme', id) zapisuje pouze změněné ID. Při chybě zápisu platí volba na aktuální stránce.

Tlačítko ovládá seznam role="menu" s položkami menuitemradio. Fokus začíná na aktivní položce. Šipky, Home a End mění fokus, Enter a mezerník vybírají. Escape, Tab, kliknutí mimo a změna rozměrů nabídku zavřou. V kompaktním režimu se nejprve zavře nabídka dalších funkcí a seznam se ukotví pod tlačítko tří teček. Měřicí kopie lišty vynechává seznam, odstraňuje ID a aria-controls a deaktivuje ovládací prvky.

Glass Circuit odvozuje `--glass-background`, `--glass-border`, `--glass-highlight`, `--glass-shadow`, `--circuit-color` a `--circuit-glow` z aktivních barev pomocí `var()` a `color-mix()`. Hodnota `--glass-blur` je 16 px. Všechny motivy používají stejná pravidla.

Panel v portal.css používá průsvitné pozadí, backdrop-filter, vrstvené gradienty a vnitřní i vnější stíny. Bez podpory rozostření zůstává neprůsvitný povrch. Bez color-mix se použijí základní barvy a okraj.

Šablona navigation.php vykresluje dva dekorativní inline SVG s currentColor. Jsou absolutně umístěné v horním a spodním pásu o výšce 26 px, skryté před asistivními technologiemi a bez zachytávání kliknutí. Zkosený rámeček aktivní stránky tvoří dvě vrstvy s clip-path a rozdílem 1 px. Spojnice a uzly vznikají pseudoelementy každé podpoložky, poslední svislá linie končí v polovině řádku.

Panel je zarovnaný nahoru a jeho maximální výška odpovídá dostupné výšce po odečtení dvojnásobku sidebarOuterSpacingPx. Grid s řádkem minmax(0, 1fr) nechá panel růst podle obsahu. Při přetečení se posouvá pouze přímý seznam nav > ul. layout.js sleduje jeho posouvání a viditelnou oblast pro tooltipy. Mobilní panel má pevný horní okraj a automatickou výšku.

Písma jsou lokální WOFF2 v `public/fonts/`. Ubuntu Mono má řezy 400 a 700, JetBrains Mono pro kód řez 400. Každý řez obsahuje soubory Latin a Latin Extended. Záložní rodina je systémové monospace. Zdrojové balíčky Fontsource jsou `@fontsource/ubuntu-mono` 6.0.0 (UFL 1.0) a `@fontsource/jetbrains-mono` 6.0.1 (OFL 1.1). Licence jsou u písem. Prohlížeč načítá soubory relativně k `base.css`.

Šablona layout.php přednostně načítá Ubuntu Mono Latin 400 a 700 přes preload s crossorigin. Latin Extended 400 přednačítá nad mobilním breakpointem kvůli navigaci, řez 700 při výskytu znaků daného rozsahu v titulku. JetBrains Mono se načítá podle potřeby. Náhradní Courier New nebo Liberation Mono používá size-adjust 83,33 % pro celé rozhraní. Při pomalém načítání může prohlížeč ponechat náhradní písmo po celou návštěvu stránky. Tím se předejde pozdní výměně kresby.

Lokální SVG pocházejí z [Lucide 0.468.0](https://github.com/lucide-icons/lucide/tree/0.468.0/icons). V public/img/icons/ je 29 souborů. Licenční text vydání (ISC, části Feather pod MIT) je v public/img/LUCIDE-LICENSE.txt.

Funkce icon() v includes/icons.php mapuje heart na heart-handshake a globe na languages. Přijímá jen řetězce ze seznamu povolených ikon. Před vložením ověřuje SHA-256 souboru, výsledek uchovává po dobu požadavku. Pro neznámou, chybějící nebo změněnou ikonu vrací prázdný řetězec. Při aktualizaci sady je nutné znovu ověřit zdroj, licenci a otisky. Inline SVG jsou dekorativní, název poskytuje ovládací prvek. Tah currentColor přebírá barvu z CSS.

Šablona načítá preferences.js, selectors.js, themes.js, localization.js, animations.js, fullscreen.js, layout.js a support.js v hlavičce dokumentu s defer a blocking="render". V prohlížečích podporujících tento atribut se první vykreslení odloží do sestavení DOM a inicializace rozložení. Vnější Grid má jediný sloupec minmax(0, 1fr), aby jeho šířku neurčoval obsah lišty. Náhradní písmo rozhraní používá size-adjust pro přiblížení šířky znaků Ubuntu Mono.

Při vypnutém JavaScriptu použije includes/layout.php záložní pravidla v noscript. V horní liště zůstanou logo a odkazy. Do šířky mobileBreakpointPx se navigace a hlavní obsah řadí pod sebe a dokument se posouvá svisle. Při zapnutém JavaScriptu se tato pravidla neuplatní.

Horní lišta používá jednu skupinu header.items. Vyhledávání má podle režimu podobu zakázaného pole nebo tlačítka. layout.js při změně rozměrů a načtení písem měří skrytou inertní kopii plné lišty s šířkou max-content. Při přesahu nebo splnění data-mobile-query se skupina zobrazí jako nabídka varianty B. Další breakpoint není potřeba. Tlačítko spravuje aria-expanded, při otevření se fokus přesune na první odkaz. Escape, kliknutí mimo, opuštění fokusem, aktivace odkazu a otevření mobilní navigace nabídku zavřou. Navigační skupiny používají details a summary. Při prvním otevření bez preference jsou všechny rozbalené.

Hlavní logo v includes/header.php se vkládá jako inline SVG z pevné cesty public/img/logo.svg. PHP před vložením ověří SHA-256 po sjednocení konců řádků. Při změně kresby je potřeba zkontrolovat SVG a aktualizovat otisk. Při neshodě nebo jiném konfigurovaném souboru se použije původní img s alternativním textem.

Pravidlo .brand .miricius-logo v portal.css nastavuje color na var(--color-primary). Tahy a uzly používají currentColor, takže reagují na změnu motivu i na záložní hodnotu z tokens.css. Šířku určuje odkaz, výšku poměr stran viewBoxu. Úvodní animace využívá skupiny letter, trace a node, pořadí písmen a pathLength. Favicon používá samostatný soubor img/favicon.svg s pevnými barvami Ice Blue. Cestu určuje site.favicon. Kompaktní logo zůstává v logo-m.svg.

### 6.1 Rozložení portálu

Funkce `layoutDimensions()` v `includes/data.php` ověřuje osm hodnot ze skupiny `layout` v `config.json`. Přijímá celá čísla od poloviny do dvojnásobku výchozí hodnoty. Chybějící či neplatná hodnota se nahradí výchozí. Pokud je minimalizovaný panel stejně široký nebo širší než rozbalený nebo zbývá při breakpointu méně než 160 px pro obsah, použije se celá výchozí sada.

| Konfigurace | CSS proměnná | Výchozí hodnota |
| --- | --- | ---: |
| `headerHeightPx` | `--header-height` | 72 px |
| `sidebarExpandedWidthPx` | `--sidebar-expanded-width` | 240 px |
| `sidebarCollapsedWidthPx` | `--sidebar-collapsed-width` | 64 px |
| `sidebarOuterSpacingPx` | `--sidebar-outer-spacing` | 16 px |
| `sidebarContentGapPx` | `--sidebar-content-gap` | 16 px |
| `navigationIconSizePx` | `--navigation-icon-size` | 24 px |
| `desktopSearchWidthPx` | `--desktop-search-width` | 260 px |

Šablona `includes/layout.php` předává hodnoty na `:root`. Grid na `body` používá výšku `100dvh` se zálohou `100vh`. První řádek tvoří horní lišta, druhý vyplňuje `.portal`. Vnitřní Grid rezervuje navigaci šířku panelu a levé odsazení. Mezera mezi sloupci odděluje panel od obsahu. Navigace a hlavní obsah mají samostatný posuv.

`public/js/layout.js` řídí stav tlačítka pomocí `aria-controls`, `aria-expanded` a existujících překladů `ui.*Sidebar`. Třída `collapsed` mění desktopovou hodnotu `--sidebar-width`. Mobilní třída `drawer-open` zobrazuje panel a překryvnou vrstvu. Při změně režimu se dočasný stav zruší. Během otevření je pozadí označeno `inert`, fokus se přesune na první odkaz a zůstává mezi panelem a tlačítkem. Po zavření se vrací na tlačítko.

### 6.2 Obsahové komponenty

V `portal.css` používá hlavní obsah `--content-padding` s hodnotou `clamp(var(--space-4), 4%, var(--space-8))`. Třída `full-bleed` odstraní odsazení. Vnitřní rozložení si určuje každá šablona.

Třídy `page-header`, `content-section`, `content-card`, `card-grid`, `text-block` a `content-notice` používají společné proměnné typografie, barev a mezer. Mřížka karet používá `repeat(auto-fit, minmax(min(100%, 18rem), 1fr))`. Počet sloupců vychází ze šířky kontejneru. Při nedostatku místa se karta zúží na dostupnou šířku. Posouvání zajišťuje hlavní oblast.

## 7. Preference návštěvníka a stav

Pro ukládání lokálních preferencí používat nativní API `localStorage`. Klíče vycházejí z dostupné konfigurace `preferences.storageKeys`:

| Klíč | Typ hodnoty | Výchozí hodnota |
| --- | --- | --- |
| `miricius.theme` | ID motivu | `ice-blue` |
| `miricius.language` | ID jazyka | `sk` |
| `miricius.sidebarCollapsed` | boolean | `false` |
| `miricius.navigationGroups` | Objekt ID skupin a hodnot boolean | Všechny skupiny rozbalené |
| `miricius.animationsEnabled` | boolean | `true` |
| `miricius.favorites` | pole stabilních ID položek (návrh) | prázdné pole |

Hodnoty ukládat a načítat prostřednictvím společné logiky. Při práci s localStorage respektovat, že vrací řetězce; objektové hodnoty a booleany bezpečně serializovat, deserializovat a validovat. Neplatná nebo zastaralá hodnota se nahradí výchozí hodnotou, nedostupnost úložiště nesmí zablokovat web.

PHP předává v escapovaném atributu data-preferences JSON s klíči z preferences.storageKeys, výchozími hodnotami a povolenými ID jazyků a motivů. Jazyky pocházejí z localization.languages. PHP kontroluje názvy a deset barevných rolí z themes.json a předává ID, názvy a palety platných motivů. Při chybě výchozího motivu zůstává záloha CSS a seznam motivů je prázdný. ID skupin se získávají z data-group-id v navigaci. Klient kvůli preferencím znovu nestahuje konfiguraci.

preferences.js poskytuje objekt preferences s metodami get, set, getDefault a isValid. ID jazyka a motivu se ukládají jako prosté řetězce, booleany a objekt skupin jako JSON. Při neplatné hodnotě nebo chybě čtení vrací get výchozí hodnotu. set vrací false při neplatné hodnotě nebo neúspěšném zápisu. Oblíbené položky mají zatím pouze rezervovaný klíč v konfiguraci.

animations.js běží po lokalizaci a před měřením rozložení. Načítá preferences.get('animationsEnabled') při startu a při pageshow s persisted. Při stisku tlačítka uloží boolean přes preferences.set(). Při chybě zápisu zůstane volba v paměti stránky. Klíč a výchozí hodnotu předává PHP z config.json.

Efektivní stav je enabled pouze při zapnuté volbě a bez systémového omezení pohybu. Změna matchMedia('(prefers-reduced-motion: reduce)') okamžitě přepočítá efektivní stav bez zápisu preference. CSS a budoucí skripty čtou data-animations na html. Dekorativní pohyb se povoluje selektorem html[data-animations="enabled"]. Výchozí statické styly zajistí viditelnost i při chybějícím atributu. JavaScript může sledovat změny atributu přes MutationObserver.

Tlačítko používá aria-pressed pro uživatelskou volbu. CSS podle efektivního stavu zobrazuje zap nebo zap-off. Tooltip a aria-description popisují dostupnou akci a případné systémové omezení. Po události miricius:languagechange se aktualizuje přístupný název a popis.

### Animace loga

V public/data/config.json je výchozí konfigurace

```json
{
  "animations": {
    "logo": {
      "intro": { "variant": "system-boot", "durationMs": 1850 },
      "idle": { "variant": "random", "durationMs": 2000, "intervalMs": 12000 }
    }
  }
}
```

Funkce logoIntro() v includes/data.php povolí system-boot, circuit-activation nebo none. Neznámá či chybějící varianta použije system-boot. Délka musí být celé číslo od 500 do 5 000 ms včetně. Při chybě platí 1 850 ms. PHP předá ověřenou dvojici jako logoIntro v data-preferences. Hodnota none vypne pouze intro.

animations.js po aplikaci efektivního stavu ověří sessionStorage a při prvním vstupu uloží miricius.logoIntroPlayed. Záznam vznikne i při přeskočení intra. Při chybě čtení nebo zápisu do sessionStorage se úvod přeskočí. Klidová fáze může pokračovat s poslední volbou uloženou v paměti stránky. Obnovení, navigace, návrat z BFCache, změna motivu, jazyka či rozměrů a opětovné povolení pohybu intro nespustí. Nová nezávislá záložka má vlastní relaci.

Při povoleném pohybu dostane ověřené inline SVG atribut data-intro, proměnnou --intro-duration a pořadí skupin podle data-order. CSS přepočítá všechny prodlevy a délky podle referenčního času varianty. Cesty využívají pathLength="1", stroke-dasharray a stroke-dashoffset. Uzly mění opacity a scale. Po dokončení animace na SVG, vypnutí pohybu nebo pagehide se odstraní dočasné atributy a proměnné. Při vypnutém JavaScriptu a při použití záložního img platí statické zobrazení.

#### Klidová animace

PHP ověřuje animations.logo.idle funkcí logoIdle() a předává ji v data-preferences jako logoIdle. Povolené varianty jsou energy-scan, node-pulse, data-flow, random a none. Výchozí random vybírá při každém spuštění rovnoměrně ze tří variant a následně ze dvou zbývajících. Poslední zahájenou variantu ukládá do sessionStorage pod miricius.logoIdleLast. Při nedostupném úložišti zůstane v paměti stránky.

durationMs je celé číslo od 500 do 5 000 ms, výchozí 2 000 ms. intervalMs je celá pauza od 1 000 do 120 000 ms, výchozí 12 000 ms. Chybné hodnoty se nahrazují jednotlivě. Hodnota none vypíná jen klidovou fázi.

animations.js plánuje jediným setTimeout úplnou pauzu po dokončení intra, při vstupu bez intra a po každém klidovém efektu. CSS čte data-idle a --idle-duration na SVG. Energy scan používá pohyblivý clip-path na kopii skupiny kresby, Data flow animuje stroke-dashoffset na kopii cest s pathLength="1". Překryvy mají aria-hidden a pointer-events: none. Node pulse používá jas a záři původních uzlů. Základní kresba zůstává viditelná.

Dokončení a zrušení CSS animací sledují přísliby finished z getAnimations(). Po ukončení se odstraní překryv, dočasné proměnné a atribut. Při vypnutí pohybu, skrytí stránky nebo pagehide se zruší i plánované přehrání. Návrat přes visibilitychange nebo pageshow z BFCache a opětovné povolení pohybu zahájí novou pauzu. Klidový efekt se spouští pouze ve viditelném dokumentu bez aktivního intra a při data-animations="enabled". Bez JavaScriptu a při záložním obrázku zůstane logo statické.

layout.js obnovuje minimalizaci a details.open při inicializaci a návratu z mezipaměti historie. U skupin se ignorují neznámá ID a chybějící či neplatné hodnoty jednotlivých skupin se nahradí true. Zápis nastává při skutečné změně skupiny nebo desktopové minimalizace. Obnova, změna šířky a otevření mobilní nabídky samy o sobě zápis nevyvolají. Při nedostupném úložišti zůstává navigace ovladatelná na aktuální stránce.

Mobilní dočasné otevření navigace oddělit od trvalé preference její minimalizace na desktopu. Stav režimu celé obrazovky sledovat podle skutečného stavu prohlížeče, nikoli podle uloženého nastavení. Struktura a chování oblíbených položek budou potvrzeny při jejich implementaci.

## 8. Funkce společného rozhraní

- Ovládací prvky mají používat standardní HTML a pouze nezbytnou JavaScriptovou logiku.
- Rozbalovací nabídky, dialogy a navigace musejí konzistentně řídit otevřený stav, klávesnicový fokus a přístupné atributy.
- fullscreen.js volá document.documentElement.requestFullscreen() přímo při stisku tlačítka. Opakované stisknutí zavolá document.exitFullscreen(). V kompaktním režimu se po vyvolání požadavku zavře nabídka dalších funkcí a fokus se vrátí na tři tečky.
- Skutečný stav určuje document.fullscreenElement. Události fullscreenchange, pageshow a miricius:languagechange synchronizují ikony maximize a minimize, aria-pressed, aria-label, title a viditelný text. Při odmítnutí požadavku se znovu přečte skutečný stav. Režim se nikam neukládá.
- Při nedostupnosti metod nebo zakázaném fullscreenEnabled zůstane tlačítko viditelné a vypnuté. Popisek header.fullscreenUnavailable je dostupný ve všech šesti slovnících. Rozložení při změně rozměrů přepočítá layout.js.
- Animace ovládat společným stavem a CSS; respektovat `prefers-reduced-motion`. Je-li část animace implementována v JS nebo SVG, musí rovněž reagovat na vypnutí. Nevytvářet animace, které znemožní ovládání.
- Šablona includes/support.php ověřuje pole support.methods, jedinečná ID, slovenské překlady, neprázdné popisky, enabled a cesty k WebP přímo v img/. Předává povolené položky s prefixem baseUrl v data-carousel. Funkce languageDictionary zachovává v support.methods dvojice title a instruction podle ID.
- support.js aktivuje tlačítko při dostupnosti showModal a close. Před otevřením zavře kompaktní nabídku, po zavření vrací fokus do lišty. Nativní dialog izoluje fokus a obsluhuje Escape. Zvolená metoda se při otevření obnoví z defaultMethod bez zápisu do preferencí.
- Carousel používá aria-live, aria-pressed a pasivní dotykové události. Při chybě obrázku zobrazí support.unavailable. CSS subgrid udržuje společné rozměry položek. Otevření trvá 200 ms, vodorovný posun 250 ms. Oba efekty respektují efektivní stav data-animations. Při změně na disabled v důsledku uživatelské volby nebo prefers-reduced-motion zruší MutationObserver v support.js probíhající posun. Zvolená metoda zůstane aktivní a obnovení animací posun neopakuje. Správu popisuje SUPPORT.md.
- Konkrétní implementace fulltextového vyhledávání a oblíbených položek není schválena. Vyhledávání se nemá vydávat za plně funkční pouze tím, že existuje pole nebo filtr navigace.
- Neaktivní nastavení nesmí provádět nedokončené akce.

## 9. Integrace samostatných aplikací a her

Jednotlivé projekty mají mít vlastní adresář a repozitář a nemají záviset na interní implementaci portálu.

### 9.1 Návrh integrace pomocí iframe

Pro samostatné projekty je navrženo jejich zobrazení pomocí elementu `iframe` v obsahové oblasti portálu. Výhodou je oddělení DOM, CSS a JavaScriptu jednotlivých projektů při zachování společného rozhraní portálu.

- Každý projekt má svou vstupní URL a musí být pokud možno samostatně spustitelný.
- Iframe musí mít přístupný název, vhodné rozměry a řešení případného posuvu; projekty musí být použitelné na dostupné ploše.
- Používat povolené zdroje, nikoli libovolné adresy z uživatelských vstupů. Použitá sandbox a permissions nastavení přizpůsobit požadovaným funkcím konkrétního projektu.
- Iframe samo o sobě nezaručuje bezpečnost. Zejména u obsahu ze stejného originu posoudit potřebnou izolaci; u externích projektů respektovat jejich povolení k vložení.
- Pokud bude potřeba přenášet jazyk nebo motiv z portálu do projektu, použít dokumentované rozhraní. Pro komunikaci mezi okny může sloužit `postMessage` s konkrétním cílovým originem a kontrolou originu, zdroje a formátu přijímané zprávy.
- Samostatný projekt si může řídit vlastní styly, data a interní stav. Změny na portálu mu nesmějí svévolně přepisovat konfiguraci.

Způsob integrace pomocí iframe je návrh k potvrzení, nikoli pevně schválené řešení. Umístění projektů na hostingu, manifest jejich metadat, případná komunikace s portálem a pravidla samostatného nasazení se upřesní před integrací prvního projektu.

## 10. Konvence zdrojového kódu

### HTML a PHP

- Používat sémantické značky, jedno hlavní obsahové místo, logickou hierarchii nadpisů a přístupné popisky.
- Odkaz používat pro navigaci, tlačítko pro akci. Formulářová pole propojovat s popisky.
- Sdílené části PHP oddělit od obsahu jednotlivých stránek. Nevkládat do šablon rozsáhlou aplikační logiku.
- PHP soubory vkládat pomocí známých lokálních cest, nikoli přímo podle neověřeného parametru z URL.
- Hodnoty zapisované do HTML odpovídajícím způsobem escapovat.

### CSS

- Sdílené proměnné, rozložení a komponenty držet v přehledných logických blocích; soubory rozdělovat podle potřeby.
- Preferovat nízkou specificitu, znovupoužitelné třídy a předvídatelné pořadí stylů. Nepoužívat `!important` jako běžný způsob oprav.
- Velikosti textu řešit jednotnými proměnnými a vhodným `clamp()`; responzivní rozložení řešit prostřednictvím Grid, Flexbox a cílených media queries.
- Pravidla focus-visible, hover, aktivních a vypnutých stavů, rozměry a vizuální parametry přebírat z DESIGN.md.

### JavaScript

- Kód členit podle odpovědnosti; preferovat malé funkce a jasně pojmenované moduly. Návrhem je použití nativních ES modulů tam, kde zjednoduší údržbu.
- Preferovat `const` a `let`, striktní porovnávání, nativní události a standardní webová API.
- Nepřidávat zbytečné globální proměnné ani opakovaná načítání stejných dat.
- Oddělit načtení a validaci dat, stav aplikace, vykreslení a obsluhu událostí.
- Asynchronní požadavky ošetřit včetně neúspěšného HTTP stavu, neplatného JSON a nedostupnosti sítě.
- Pro změny DOM preferovat bezpečné DOM metody a `textContent`; nepoužívat `eval()` ani nevkládat nedůvěryhodný obsah přes `innerHTML`.

### Obecné konvence

Používat čitelné a konzistentní názvy proměnných, funkcí a CSS tříd. Návrh pro nový kód: anglické identifikátory, camelCase v JS, kebab-case v CSS a jednotné odsazení. Přesný formát sjednotit podle skutečného repozitáře před první implementací. Komentáře mají vysvětlovat zejména důvod neobvyklého řešení, nikoli mechanicky opakovat kód.

## 11. Bezpečnost a robustnost

- Produkční web provozovat přes HTTPS.
- Vstupní údaje kontrolovat podle očekávaného typu, rozsahu a účelu. Pokud se zpracovávají na serveru, klientská validace nenahrazuje serverovou.
- Nedůvěryhodný obsah escapovat podle kontextu, omezovat URL na očekávaná schémata a nepoužívat vstup jako cestu, příkaz nebo HTML bez ověření.
- Nepublikovat Git metadata, interní projektové dokumenty, neveřejné konfigurační soubory ani tajné klíče. Před nasazením ověřit skutečný veřejný kořen a omezení přístupu.
- Klientská konfigurace a localStorage neslouží k ukládání hesel či citlivých osobních údajů.
- Při budoucím zavedení serverových formulářů, API nebo databáze samostatně posoudit CSRF, autorizaci, omezení vstupů, bezpečné dotazy a další relevantní ochrany.
- V produkci nezobrazovat uživatelům technické detaily PHP výjimek, absolutní serverové cesty nebo neveřejná data.
- Preferovat co nejméně externích závislostí a síťových požadavků. Bezpečnostní hlavičky včetně CSP navrhnout podle skutečně používaných prostředků a vložených projektů.

Při chybě konfigurace, motivů, překladů nebo obrázků se má zobrazit srozumitelný náhradní stav. Chybná dílčí komponenta nesmí bezdůvodně zablokovat zbytek portálu. Diagnostické zprávy mají pomoci identifikovat problém, nikoli vystavovat citlivé informace.

## 12. Výkon, přístupnost a kompatibilita

- Načítat pouze potřebný JavaScript, CSS, fonty a obrázky. Obrázky vhodně komprimovat, uvádět jejich rozměry a odložené načítání použít tam, kde nebrzdí prvotní zobrazení.
- Při změně stavu aktualizovat jen dotčené prvky; zbytečně znovu nesestavovat celé rozhraní.
- Animace používat střídmě a pro vhodné efekty preferovat vlastnosti `transform` a `opacity`.
- Zachovat funkčnost při změně velikosti okna, zoomu, orientace telefonu a zvoleného jazyka.
- Přístupnost cílit podle DESIGN.md na WCAG 2.2 AA: sémantika, klávesnice, fokus, čitelnost a reakce na omezený pohyb.
- Nativní webová API používat s kontrolou dostupnosti tam, kde může chybět podpora.
- Konkrétní seznam podporovaných verzí prohlížečů bude stanoven podle cílového prostředí; před nasazením ověřit minimálně běžné desktopové a mobilní prohlížeče.

## 13. Vývoj, nasazení a kontrola

Pro vývoj lze použít lokální PHP server, případně nakonfigurované vývojové prostředí s odpovídající verzí PHP. Samotný statický Live Server nezpracovává PHP. Z kořene repozitáře lze lokálně spustit např. `php -S 127.0.0.1:8000 -t public` (případně s úplnou cestou k PHP). Před nasazením ověřit PHP 8.3 nebo novější, HTTPS, document root domény a možnost bezpečně umístit a z PHP načítat neveřejné části mimo document root. Produkční způsob nasazení zůstává otevřený a neblokuje lokální vývoj. Ověřit i přímou dostupnost stránek, statických prostředků a nepřístupnost neveřejných souborů.

Kontroly před předáním ucelené etapy přizpůsobit rozsahu změn:

- syntaxe PHP a JavaScriptu a validita JSON;
- načtení konfiguračních souborů, obrázků, fontů a odkazů;
- přímé otevření a obnovení jednotlivých stránek;
- shoda překladových klíčů, všech šest jazyků a fallback;
- všech pět motivů, výchozí motiv a uložené preference;
- obě šířky navigace, mobilní breakpoint a dotykové ovládání;
- chybové stavy, nedostupnost lokálního úložiště, Fullscreen API a vypnutí animací;
- ovládání klávesnicí, čitelnost, přístupné názvy a konzole prohlížeče;
- u vložených aplikací komunikace, izolace a velikost obsahové oblasti;
- před nasazením ověření, že nejsou veřejně dostupné interní soubory a citlivá data.

Git workflow a schvalování commitů a pushů se řídí AGENTS.md. Stav implementace, výsledky opravdu provedených testů a další kroky zaznamenávat v STATUS.md.

## 14. Technická rozhodnutí

### 14.1 Schválená rozhodnutí

- **Bod 1 – Směrování:** jeden veřejný `index.php`, parametr `page` a explicitní seznam povolených stránek (kapitola 2.1).
- **Bod 2 – Struktura a načítání dat:** veřejný kořen `public/`, oddělené neveřejné šablony a dokumentace, sdílené základní URL a rozdělení odpovědnosti PHP/JS dle kapitol 2.2 a 3.
- **Bod 7 – PHP (část):** minimální cílová verze 8.3, vývoj a kontroly také na dostupné 8.6. Produkční hosting a nasazení zůstávají otevřené.

- **Bod 3 (část) – Designový systém:** konvence CSS proměnných, Glass Circuit, lokální WOFF2, struktura stylů a dynamické obarvení hlavního loga pomocí inline SVG a currentColor podle kapitoly 6.
- **Bod 4 – Ikony:** používat lokálně uložené SVG soubory podle kapitoly 6. Schválena sada Lucide, lokální soubory v public/img/icons/ a vykreslování inline SVG pomocí PHP podle kapitoly 6.
- **Etapa 3 (3-A až 3-G):** schváleno společné localStorage, přepínání motivů a jazyků bez obnovení stránky, nabídky podle DESIGN.md a respektování uloženého jazyka a motivu při prvním vykreslení. Etapa 3.1 zavádí správu hodnot. Etapa 3.2 zavádí přepínání a počáteční aplikaci motivu. Etapa 3.3 zavádí lokalizaci společného rozhraní. Etapa 3.3.1 přesouvá načítání slovníků do PHP a aplikuje jazyk před měřením rozložení. Etapa 3.4 ověřuje prvotní vykreslení a doplňuje záložní rozložení pro vypnutý JavaScript.
- **Etapa 3.4 (3.4-A až 3.4-D):** Při návratu z BFCache může prohlížeč před událostí pageshow krátce zobrazit původní snímek. BFCache zůstává aktivní bez nuceného obnovení. Skripty používají blocking="render" a defer. Cílem jsou aktuální verze hlavních prohlížečů. Kompatibilita se dále ověřuje. Optimalizaci cache, komprese a přenosu dat řeší příprava produkčního nasazení.
- **Etapa 4 (4-A až 4-I):** Centrální správa animací používá preferences.js, výchozí hodnotu true a přednost systémového omezení pohybu. Animace loga využívají CSS nad existujícím SVG. Úvodní fáze proběhne jednou za relaci záložky, poté následuje jemná klidová fáze. Fullscreen využívá nativní Fullscreen API a SUPPORT samostatný lokalizovaný dialog. Oblíbené položky, vyhledávání a nastavení zůstanou neaktivní. Zachovat stabilitu prvního vykreslení.
- **Bod 5 – Preference:** ukládat preference návštěvníka prostřednictvím `localStorage` podle kapitoly 7. Datovou strukturu a chování oblíbených položek upřesnit při implementaci této funkce.

### 14.2 Otevřená rozhodnutí

Otevřené otázky není nutné vyřešit všechny před zahájením vývoje. Rozhodnutí přijímat postupně, vždy před realizací etapy, která na nich závisí. Zachovat původní čísla bodů pro návaznost na předchozí návrh.

| Bod | Otevřené rozhodnutí | Kdy řešit |
| --- | --- | --- |
| 6 | Způsob vkládání samostatných aplikací a her (návrh: iframe), jejich adresy a případné datové rozhraní. | Před integrací prvního samostatného projektu. |
| 7 (zbývající část) | Produkční hosting, bezpečné oddělení veřejného kořene, dostupná verze PHP a pravidla nasazení. | Nejpozději před publikováním. |
| 8 | Indexace fulltextového vyhledávání a konkrétní chování budoucích funkcí. | Při návrhu jednotlivých funkcí. |

Před každou etapou předložit potřebná otevřená rozhodnutí uživateli, včetně doporučeného řešení a důležitých alternativ, pokud existují. Po schválení příslušného řešení tento dokument aktualizovat a přesunout rozhodnutí mezi schválená. Uvedené návrhy nepovažovat za hotovou implementaci či povolení k nevyžádané změně existujícího kódu.
