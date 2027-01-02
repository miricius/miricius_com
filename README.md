# miricius

Osobní webový portál zaměřený na vlastní tvorbu, webové aplikace, hry, investování, studium jazyků a praktické online nástroje.

**Web:** [miricius.com](https://miricius.com/)  
**Stav projektu:** Etapa 3 je schválená. Etapy 4.1 a 4.1.1 jsou schválené. Etapa 4.2 je schválená. Etapa 4.3 je schválená. Etapy 4.4 a 4.4.1 jsou schválené. Etapa 4.5 je schválená. Integrační kontrola 4.6 je dokončená a etapa 4 čeká na závěrečné schválení.

## O projektu

Cílem projektu miricius je vytvořit jednotné prostředí pro prezentaci a publikování vlastní tvorby. Portál není koncipován pouze jako osobní portfolio, ale jako dlouhodobě rozšiřitelný web, jehož součástí budou také interaktivní aplikace, hry a nástroje.

Důraz je kladen na jednoduchost, přehlednost, responzivitu, přizpůsobitelné uživatelské rozhraní a dlouhodobou udržovatelnost bez závislosti na aplikačních frameworcích.

## Obsah portálu

| Sekce | Plánovaný obsah |
| --- | --- |
| Domov | Úvodní stránka a přehled obsahu portálu. |
| O mne | Představení autora a jeho tvorby. |
| Web dizajn | Vlastní webové aplikace a hry. |
| Investovanie | Analýzy akcií a firemní reporty. |
| Jazyky | Materiály pro studium angličtiny a chorvatštiny. |
| Nástroje | Praktické online nástroje. |
| Kontakt | Kontaktní informace. |

Názvy sekcí jsou uvedeny ve výchozím jazyce webu – slovenštině.

## Dostupné funkce

- Deset tras, společná horní lišta a responzivní navigace Glass Circuit.
- Přepínání šesti jazyků a pěti motivů bez obnovení stránky.
- Ukládání jazyka, motivu, minimalizace panelu, stavu skupin a volby animací přes `localStorage`.
- Přepínač animací respektující systémové omezení pohybu.
- Přepínání celého portálu do režimu celé obrazovky v podporovaných prohlížečích.
- Jednorázová úvodní animace loga pro každou relaci záložky a klidové efekty s nastavitelnou pauzou.
- Odkazy na GitHub a e-mail. Přístup bez registrace a uživatelského účtu.
- Dialog SUPPORT nabízí QR kódy pro platbu v EUR, CZK a přes Bitcoin Lightning Network. Konfiguraci popisuje [příručka SUPPORT](source_files/SUPPORT.md).

## Plánované funkce

- Fulltextové vyhledávání a oblíbené položky.
- Integrace samostatně vyvíjených aplikací a her.

## Použité technologie

Projekt je navržen s využitím standardních webových technologií bez aplikačních frameworků.

| Technologie | Účel |
| --- | --- |
| HTML | Struktura webu. |
| CSS | Vizuální styl, responzivita a animace. |
| JavaScript | Klientské interakce, lokalizace, motivy a preference bez frameworku. |
| PHP | Serverová logika a sdílené šablony. Minimální verze PHP 8.3. |
| JSON | Konfigurace, navigace, barevné motivy a překlady. |
| SVG | Loga a lokálně uložené ikony. |
| Git / GitHub | Verzování a správa zdrojového kódu. |

Základní portál nevyžaduje databázi. Případná další úložiště budou řešena podle potřeb jednotlivých modulů.

## Design

Vizuální identita vychází z moderní technologické a hackerské estetiky inspirované terminály. Základem je tmavé rozhraní s vlastní značkou a přepínatelnými barevnými motivy:

- **Ice Blue** – výchozí motiv
- Neon Green
- Amber Terminal
- Ultraviolet
- Signal Red

Portál používá lokální WOFF2. Primárním písmem je Ubuntu Mono, pro zdrojový kód slouží JetBrains Mono. Zápis ve složených závorkách ve stromu souborů označuje jednotlivé varianty znakové sady a váhy.

## Lokalizace

Uživatelské rozhraní nabízí šest jazyků.

| Kód | Jazyk |
| --- | --- |
| SK | Slovenština (výchozí a záložní jazyk) |
| CS | Čeština |
| EN | Angličtina |
| ES | Španělština |
| IT | Italština |
| HR | Chorvatština |

Texty rozhraní jsou spravovány v samostatných JSON souborech v adresáři `public/data/lang/`.

## Lokální spuštění

V kořeni repozitáře spusťte PHP 8.3 nebo novější.

```powershell
php -S 127.0.0.1:8000 -t public
```

Pokud PHP není v PATH, použijte úplnou cestu k programu. Příklad pro Laragon v PowerShellu:

```powershell
& 'C:\laragon\bin\php\php-8.3.38-Win32-vs16-x64\php.exe' -S 127.0.0.1:8000 -t public
```

Otevřete [úvodní stránku](http://127.0.0.1:8000/) nebo [Aplikácie](http://127.0.0.1:8000/index.php?page=applications). Server ukončíte stiskem Ctrl+C.

Na webovém serveru nastavte jako jediný veřejný kořen adresář `public/`. Šablony, dokumentaci a Git metadata ponechte mimo veřejný kořen.

## Směrování a konfigurace

Jediný vstupní soubor `public/index.php` vybírá stránku podle parametru `page` a seznamu deseti povolených identifikátorů. Bez parametru zobrazí úvod. Neplatný identifikátor vrátí HTTP 404. Každá stránka má vlastní PHP šablonu. Devět tematických stránek zatím zobrazuje nadpis a lokalizovanou informaci o připravovaném obsahu. Sdílené šablony jsou v `includes/`, obsah v `pages/`.

PHP načítá z `public/data/` nastavení portálu a horní lišty z `config.json`, strukturu menu z `navigation.json`, palety z `themes.json` a všech šest slovníků z `lang/`. Slovníky předává v HTML pro okamžitou aplikaci uloženého jazyka. Výchozí motiv je Ice Blue. Veřejné odkazy se odvozují od umístění vstupního souboru v URL.

### Nastavení animací loga

V `public/data/config.json` nastavte `animations.logo.intro.variant` na `system-boot` (výchozí), `circuit-activation` nebo `none`. Délku `durationMs` zadejte jako celé číslo od 500 do 5 000 ms. Výchozí délka je 1 850 ms.

V `animations.logo.idle` zvolte `energy-scan`, `node-pulse`, `data-flow`, výchozí `random` nebo `none` pro vypnutí klidové fáze. `durationMs` určuje délku efektu (500 až 5 000 ms, výchozí 2 000 ms). `intervalMs` určuje pauzu před prvním efektem i mezi efekty (1 000 až 120 000 ms, výchozí 12 000 ms). Obě hodnoty jsou celá čísla. Výchozí cyklus trvá 14 sekund. Při návratu do záložky začne nová pauza.

Po změně otevřete portál v nové nezávislé záložce. Pro opakovanou zkoušku ve stejné záložce odstraňte v nástrojích pro vývojáře pouze klíč `miricius.logoIntroPlayed` ze sessionStorage a obnovte stránku. Při vypnutých animacích nebo systémovém omezení pohybu se zobrazí statické logo.

## Struktura projektu

```text
web/
├── README.md
├── AGENTS.md
├── source_files/
│   ├── PROJECT.md
│   ├── DESIGN.md
│   ├── TECHNICAL.md
│   └── STATUS.md
├── includes/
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
└── public/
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
    │       ├── cs.json
    │       ├── en.json
    │       ├── es.json
    │       ├── hr.json
    │       ├── it.json
    │       └── sk.json
    └── img/
        ├── donate_EUR.webp
        ├── donate_CZK.webp
        ├── donate_BTC_LN.webp
        ├── logo-m.svg
        ├── logo.svg
        ├── favicon.svg
        ├── LUCIDE-LICENSE.txt
        └── icons/ (29 SVG)
```

Skripty v `public/js/` spravují preference, společné nabídky, motivy, lokalizaci, stav animací, režim celé obrazovky a rozložení v tomto pořadí.

## Projektová dokumentace

| Dokument | Popis |
| --- | --- |
| [PROJECT.md](source_files/PROJECT.md) | Cíle, rozsah a funkční požadavky. |
| [DESIGN.md](source_files/DESIGN.md) | Vizuální identita a designový systém. |
| [TECHNICAL.md](source_files/TECHNICAL.md) | Technická architektura a pravidla realizace. |
| [STATUS.md](source_files/STATUS.md) | Aktuální stav projektu, etapy vývoje a otevřené otázky. |
| [AGENTS.md](AGENTS.md) | Pravidla spolupráce s AI a práce v repozitáři. |

## Vývoj a další kroky

Kostra portálu prošla lokální kontrolou na PHP 8.3.38. Výsledky a otevřené body jsou v STATUS.md.

- [x] Příprava základní projektové dokumentace.
- [x] Kontrola repozitáře a vytvoření základní kostry portálu.
- [x] Základy designového systému, lokální písma a CSS proměnné.
- [x] Základní responzivní layout a ovládání navigace.
- [x] Samostatné obsahové šablony a sdílené obsahové komponenty.
- [x] Finální design, ikony, dynamické obarvení loga a responzivní rozložení.
- [x] Přepínání jazyků a motivů a ukládání preferencí.
- [x] Integrační kontrola etapy 3.
- [x] Závěrečné schválení etapy 3.
- [x] Centrální správa animací.
- [x] Úvodní animace loga.
- [x] Klidová animace loga.
- [x] Režim celé obrazovky.
- [ ] Realizace interaktivních funkcí a tematických stránek.
- [ ] Integrace aplikací, her a online nástrojů.
- [ ] Testování a produkční nasazení.



## Autor

**miricius**

- Web: [miricius.com](https://miricius.com/)
- E-mail: [miricius@miricius.com](mailto:miricius@miricius.com)
