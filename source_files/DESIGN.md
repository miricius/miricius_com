# miricius – vizuální identita a designový systém

Tento dokument stanovuje vizuální pravidla pro osobní webový portál miricius. Navazuje na funkční požadavky v PROJECT.md a pravidla spolupráce v AGENTS.md. Popisuje schválený cílový vzhled, nikoli stav implementace. Technické detaily realizace patří do TECHNICAL.md.

## 1. Vizuální identita

Vizuální styl portálu vychází z moderní technologické, hackerské a terminálové estetiky. Má působit osobitě, čistě, současně a profesionálně, nikoli jako přeplněná imitace terminálu.

Základní principy:

- Tmavé rozhraní s výraznou akcentní barvou podle zvoleného motivu.
- Jednoduché geometrické tvary, jemné okraje a mírně zaoblené rohy.
- Přehledná hierarchie informací, dostatek prostoru mezi prvky a konzistentní zarovnání.
- Liniové ikony a střídmé dekorativní prvky.
- Decentní neonové efekty, zejména u loga a aktivních prvků; záře ani animace nesmějí snižovat čitelnost.
- Vizuální jednotnost společného rozhraní napříč tematickými stránkami.
- Obsah, nástroje a aplikace mají mít přednost před vizuálními efekty.

Všech pět motivů používá stejné rozložení, typografii, tvarosloví a komponenty. Při změně motivu se mění barevnost, nikoli struktura rozhraní.

## 2. Logo a branding

Název značky se zapisuje vždy jako `miricius`, výhradně malými písmeny.

| Varianta | Soubor | Použití |
| --- | --- | --- |
| Hlavní logo | `img/logo.svg` | Horní lišta a další vhodná místa pro zobrazení celé značky. |
| Kompaktní logo (m) | `img/logo-m.svg` | Prostorově omezená použití. |
| Favicon | `img/favicon.svg` | Varianta D. Kompaktní m v barvě #76D8FF na zaobleném čtverci #071222. |

Používat schválená vlastní loga s hackerskou estetikou, nikoli nahrazovat jejich kresbu běžným písmem. Zachovávat proporce, tvar, dostatek volného prostoru kolem loga a dobrou rozpoznatelnost při zmenšení.

Barevné zobrazení loga má odpovídat aktivnímu motivu. Konkrétní způsob aplikace barev musí respektovat konstrukci SVG a bude řešen při implementaci. Je-li logo animované, musí být čitelné také bez animace. Animace je popsána v kapitole 11.

## 3. Barevné motivy

### 3.1 Pořadí a výchozí motiv

| Pořadí | Název | ID motivu |
| --- | --- | --- |
| 1 | Ice Blue (výchozí) | `ice-blue` |
| 2 | Neon Green | `neon-green` |
| 3 | Amber Terminal | `amber-terminal` |
| 4 | Ultraviolet | `ultraviolet` |
| 5 | Signal Red | `signal-red` |

Výchozí motiv je Ice Blue. Při první návštěvě nebo při nedostupnosti platné preference se použije tento motiv. Při dalších návštěvách se respektuje uložená volba návštěvníka.

Pořadí uvedené v tabulce odpovídá požadovanému pořadí nabídky motivů. Návštěvník mění motiv prostřednictvím horní lišty.

### 3.2 Barevné palety

Zdroj provozních hodnot je `data/themes.json`. Následující tabulka dokumentuje barevnou paletu pěti motivů v požadovaném pořadí.

| Barevná role | Ice Blue | Neon Green | Amber Terminal | Ultraviolet | Signal Red |
| --- | --- | --- | --- | --- | --- |
| `background` | #071222 | #080D0B | #14110C | #100D1C | #140D10 |
| `surface` | #11233A | #121C17 | #241E14 | #20182F | #26151B |
| `primary` | #76D8FF | #74FF65 | #FFC560 | #C2A0FF | #FF647C |
| `text` | #EAF4FF | #E8F2EC | #FFF2DA | #F3EDFF | #FCEEF1 |
| `text-muted` | #9BB1CC | #9CB3A5 | #C3AB82 | #B4A3CF | #C5A3AA |
| `border` | #35506B | #355043 | #56462D | #4E3D66 | #5B3442 |
| `surface-hover` | #192E46 | #1B2A21 | #302719 | #2B2140 | #35202A |
| `surface-active` | #1B3851 | #1E3823 | #3D3018 | #38264F | #48232F |
| `disabled` | #697B8E | #728078 | #81745C | #7A6E91 | #8A6E77 |
| `on-primary` | #071222 | #080D0B | #14110C | #100D1C | #140D10 |

### 3.3 Význam barevných rolí

| Role | Použití |
| --- | --- |
| `background` | Základní pozadí portálu a hlavní obsahové oblasti. |
| `surface` | Horní a levá lišta, karty, nabídky, dialogy a další oddělené povrchy. |
| `primary` | Akcent, aktivní navigace, zvýraznění, hlavní akce a odkazy. |
| `text` | Hlavní texty, nadpisy a běžné ikony. |
| `text-muted` | Doplňující informace a sekundární popisky. |
| `border` | Jemné okraje a oddělovače. |
| `surface-hover` | Pozadí interaktivního prvku při najetí ukazatelem. |
| `surface-active` | Pozadí vybraného nebo aktivního prvku. |
| `disabled` | Neaktivní, nedostupné ovládací prvky. |
| `on-primary` | Text a ikony na plné ploše v barvě `primary`. |

Barvy motivů nesmějí být zapisovány opakovaně napevno do stylů jednotlivých komponent. Komponenty mají používat společné CSS proměnné odpovídající barevným rolím aktivního motivu. Konkrétní způsob jejich načítání bude popsán v TECHNICAL.md.

Akcentní barva má být používána účelně. Barevné indikátory chyb či dalších stavů nesmějí být zaměňovány s akcentem tématu (například červený motiv s chybovým stavem).

## 4. Typografie

### 4.1 Rodiny písma

| Účel | Písmo |
| --- | --- |
| Základní písmo celého portálu | Ubuntu Mono |
| Zobrazování počítačového kódu | JetBrains Mono |
| Náhradní písmo | Systémové monospace písmo |

Ubuntu Mono je primárním písmem rozhraní, a tedy také navigace, ovládacích prvků, formulářů, nadpisů a běžného textového obsahu. JetBrains Mono lze použít pro bloky zdrojového kódu a řádkové ukázky kódu; není druhým běžným písmem rozhraní. Logo zůstává samostatným grafickým prvkem.

Písma musí podporovat znaky všech šesti jazykových variant portálu, včetně diakritiky.

### 4.2 Hierarchie textu

- Nadpis stránky (H1) je nejvýraznější textový prvek v obsahové oblasti.
- Nadpisy sekcí (H2) a podsekcí (H3) postupně vytvářejí nižší úrovně hierarchie.
- Běžný text má zůstat dobře čitelný i v delších odstavcích.
- Navigace a ovládací prvky používají konzistentní velikosti a váhy.
- Doplňkový text může být menší a použít sekundární barvu, ale nesmí být nečitelný.
- Zvýraznění používat střídmě; nespoléhat pouze na barvu.

Velikosti písma se plynule mění pomocí `clamp()` v jednotkách rem a vw. Uvedené hodnoty platí pro výchozí velikost 1 rem = 16 px. Nastavení velikosti textu v prohlížeči se promítá do celé stupnice.

| Prvek | Minimum | Maximum |
| --- | ---: | ---: |
| H1 | 28 px | 40 px |
| H2 | 24 px | 32 px |
| H3 | 20 px | 26 px |
| Běžný text | 16 px | 20 px |
| Navigace, horní lišta a tlačítka | 16 px | 18 px |
| Doplňkový text a zdrojový kód | 14 px | 16 px |

Běžný text používá váhu 400 a řádkování 1,5. Nadpisy mají váhu 700 a řádkování 1,2. Ovládací prvky a navigace používají řádkování 1,4. Aktivní položka navigace má váhu 700.

Delší texty musí umožňovat zalomení; ukázky kódu mají mít vhodné řešení přesahu, aby nezpůsobily vodorovný posuv celého portálu.

## 5. Základní rozložení portálu

Společné rozhraní tvoří horní lišta, levá navigace a hlavní obsahová oblast. Všechny části mají vizuálně tvořit jeden celek.

### 5.1 Horní lišta

Fixní lišta v horní části obrazovky má výšku 72 px. Vlevo je hlavní logo, vpravo jsou ovládací prvky společného rozhraní. Vyhledávání je umístěno vpravo.

Ovládací prvky jsou vizuálně sjednocené, mají obdobné zarovnání, dostatečné mezery a srozumitelné popisky či tooltipy. Viditelný text SUPPORT zůstává zachován. Neaktivní nastavení je vizuálně odlišeno od funkčních prvků. Obsah a pořadí ovládacích prvků vychází z projektové konfigurace.

Na desktopu jsou vedle ikon viditelné SUPPORT, aktuální jazyk, název motivu a vyhledávací pole. Ovládací plochy mají nejméně 44 × 44 px. Aktivní ovládací prvky při najetí používají barvy primary a surface-hover, při ovládání klávesnicí mají dvoupixelový obrys primary. Neaktivní prvky používají text-muted. Ikony funkčního přepínače celé obrazovky a obou voličů používají primary i bez najetí. Stejnou barvu má aktuální kód jazyka a název motivu.

Kompaktní varianta B ponechává tlačítko navigace, logo, ikonu vyhledávání a svislé tři tečky. Nabídka dalších funkcí obsahuje ikony s lokalizovanými názvy a při nedostatku výšky se posouvá samostatně. Otevření mobilní navigace nabídku zavře.

### 5.2 Levá navigace

Desktopový panel je ve výchozím stavu rozbalený. Šířka včetně okrajů je 240 px, po minimalizaci 64 px. Panel má od levého okraje a horní lišty odstup 16 px. Výška odpovídá obsahu včetně prostoru pro obvody. Při nedostatku místa zůstává u spodního okraje nejméně 16 px a seznam se posouvá samostatně. Mezera mezi panelem a hlavním obsahem je 16 px. Navigace se svým okolím zabírá 272 px nebo 96 px. Minimalizace uvolní 176 px pro obsah.

- Rozbalený stav: ikony a textové názvy položek.
- Minimalizovaný stav: pouze ikony při zachování přístupu k položkám a jejich názvům prostřednictvím popisků.
- Aktivní položka: zřetelné zvýraznění pomocí akcentní barvy a aktivního povrchu.
- Skupiny s podpoložkami: čitelně rozlišené, s indikací rozbaleného nebo sbaleného stavu.
- Navigace má být vizuálně oddělena od hlavního obsahu jemným okrajem či změnou povrchu.

Pro navigaci je schválena varianta C1 – Glass Circuit. Průsvitný povrch, jemný okraj, odlesk a světelné linie vycházejí z aktivního motivu. Panel má zaoblení 24 px, v úzkém stavu 16 px. Světelný obrys, vnitřní stíny a odlesky v protilehlých rozích zvýrazňují hloubku skla. Horní a spodní okraj zdobí lomené obvody s kruhovými uzly. Podpoložky spojují svislé linie s odbočkami a uzly. V úzkém stavu se zobrazuje jen krajní část obvodů a spojnice ustupují ikonám. Běžné položky používají barvu text. Aktivní stránku označuje zkosený světelný rámeček, akcentní ikona a světlý popisek. Její skupina má jemnější obrys. Při najetí na položku, skupinu nebo podpoložku používá zvýraznění stejný řez rohů 9 px pod úhlem 45° jako aktivní rámeček. Aktivní položka si ponechává akcentní obrys a záři. Klávesnicový fokus zůstává samostatně viditelný. Mobilní panel používá stejný povrch nad ztmaveným obsahem.

### 5.3 Hlavní obsahová oblast

Obsahová oblast využívá prostor zbývající pod horní lištou a vedle navigace. Při změně šířky navigace se jí přizpůsobí. Horní lišta zůstává viditelná. Navigační panel a hlavní obsah se při přetečení posouvají svisle nezávisle. Výška obou oblastí se přizpůsobuje viditelné výšce okna.

Obsah využívá celou dostupnou šířku bez globálního maxima. Vnitřní odsazení se přizpůsobuje šířce oblasti v rozsahu 16–32 px při výchozí velikosti písma. Jednotlivé bloky mohou mít vlastní maximální šířku.

Hlavička stránky je volitelná. Obsahuje H1 a případný krátký popis. Tělo stránky může kombinovat sekce, textové bloky, články, karty a tabulky. Sekce používají nadpisy H2, podsekce a karty v nich H3. Aplikace a hry mohou využít celou plochu bez hlavičky a odsazení.

Mezi sekcemi je mezera 24 px. Karty používají roli surface, jemný okraj border, vnitřní odsazení 16 px a zaoblení 8 px. Mřížka přizpůsobuje počet sloupců dostupnému prostoru, s mezerami 16 px. Dlouhé texty se zalamují. Informace o připravovaném obsahu používá barvu text-muted. Hodnoty mezer odpovídají výchozí velikosti písma.

## 6. Responzivní design

Web musí být použitelný na počítači, tabletu i mobilním telefonu.

- Nad 768 px zůstává navigace vedle obsahu. Tlačítko v horní liště mění její šířku.
- Při šířce do 768 px včetně je navigace výchozím stavem skrytá. Obsah zabírá celou šířku. Otevřený panel překrývá obsah, který ztlumí překryvná vrstva.
- Panel zavírá tlačítko, kliknutí na překryvnou vrstvu, Escape nebo výběr cílové stránky. Rozbalení skupiny má panel ponechat otevřený.
- Při změně režimu se mobilní panel zavře. Desktopová šířka se zachová.
- Na užších obrazovkách se skupina ovládacích prvků v horní liště může posouvat vodorovně.
- Mobilní breakpoint je 768 px. Rozhraní nemá vytvářet vodorovný posuv celé stránky.
- Na úzkých displejích se ovládací prvky nesmějí nepřehledně překrývat ani zmenšovat na obtížně ovladatelnou velikost.
- Textová pole, karty, nabídky a dialogy se přizpůsobují dostupné šířce. Delší překlady nesmějí způsobovat ořezávání podstatného textu.
- Dotykové ovládání musí fungovat i bez najetí ukazatelem (hover).

Konkrétní mobilní uspořádání ovládacích prvků a způsob zobrazení nabídky se doladí při návrhu responzivního prototypu.

## 7. Mezery, rozměry a tvarosloví

### 7.1 Schválené rozměry

Následující hodnoty odpovídají konfiguraci `layout` v `data/config.json`.

| Prvek | Hodnota | Konfigurační klíč |
| --- | ---: | --- |
| Výška horní lišty | 72 px | `headerHeightPx` |
| Šířka rozbalené navigace | 240 px | `sidebarExpandedWidthPx` |
| Šířka minimalizované navigace | 64 px | `sidebarCollapsedWidthPx` |
| Vnější odsazení navigace vlevo, nahoře a dole | 16 px | `sidebarOuterSpacingPx` |
| Mezera mezi navigací a obsahem | 16 px | `sidebarContentGapPx` |
| Velikost navigačních ikon | 24 px | `navigationIconSizePx` |
| Šířka vyhledávání na desktopu | 260 px | `desktopSearchWidthPx` |
| Mobilní breakpoint | 768 px | `mobileBreakpointPx` |

Jde o základní konfigurační hodnoty; na menších obrazovkách se musí respektovat dostupný prostor.

### 7.2 Obecná pravidla

- Používat jednotný systém mezer, vnitřních odsazení, velikostí a poloměrů zaoblení.
- Mezi samostatnými bloky ponechávat větší mezery než mezi prvky jednoho bloku.
- Interaktivní prvky a související komponenty zarovnávat konzistentně.
- Preferovat tenké, decentní okraje a mírné zaoblení; vyhnout se těžkým stínům nebo přehnané neonové záři.
- Stupnice mezer vychází ze 4 px. Při výchozí velikosti písma používá 4, 8, 12, 16, 20, 24 a 32 px. V CSS se mezery zapisují v rem.
- Výchozí poloměry pro vizuální kontrolu jsou 4 px pro malé prvky, 8 px pro střední, 12 px pro velké a 16 px pro panely.

## 8. Ikonografie

Používat liniové ikony Lucide s výchozí kresbou 24 × 24 a tahem 2 jednotky. Horní lišta používá 20 px, indikátory skupin 16 px. Aktivní stránku označuje zkosený rámeček, aktivní skupinu zvýrazněné pozadí. V úzkém panelu se popisek zobrazí při najetí nebo fokusu. Glass Circuit používá stejnou sadu ikon ve všech stavech. Ikony mají mít konzistentní velikost, tloušťku tahů a optické zarovnání. Navigační ikony mají základní velikost 24 px.

Ikony se barevně řídí stavem prvku a aktivním motivem. Dekorativní ikony nemají soutěžit s důležitým obsahem. U samostatných ikonových tlačítek musí být zřejmá jejich funkce i bez viditelného textu, například z přístupného názvu a tooltipu.

Jednotlivé položky navigace a horní lišty používají ikony určené konfigurací. Konkrétní technická volba sady ikon a způsob vykreslování patří do TECHNICAL.md.

## 9. Společné UI komponenty

Všechny společné komponenty mají respektovat barvy, typografii, tvarosloví a interaktivní stavy designového systému.

| Komponenta | Vizuální pravidlo |
| --- | --- |
| Hlavní tlačítko | Výrazná akcentní plocha `primary` s textem `on-primary`. |
| Vedlejší tlačítko | Tmavý povrch nebo transparentní pozadí, jemný okraj a čitelný popisek. |
| Ikonové tlačítko | Jednotný tvar a zarovnání, zřetelná reakce na interakci. |
| Navigační položka | Ikona a případný text; aktivní položka zůstává rozpoznatelná. |
| Karta | Povrch `surface`, jemný okraj, mírné zaoblení a přiměřené vnitřní odsazení. |
| Formulářové pole | Tmavý povrch, čitelný obsah, viditelný popisek a zřetelný fokus. |
| Vyhledávací pole | Konzistentní formulářový prvek s ikonou vyhledávání. |
| Rozbalovací nabídka | Tmavý oddělený povrch, jemný okraj; aktivní a vybrané položky jsou rozlišitelné. |
| Dialog / popover | Vizuálně oddělený povrch s jasnou hierarchií, možností zavření a dostatkem prostoru. |
| Tooltip | Kompaktní, čitelný popisek, který nepřekrývá ovládání déle, než je potřeba. |
| Oddělovač | Jemná linie v barvě `border`, případně prostorové oddělení. |

Uživatel schválil pro volič motivů variantu A – Kompaktní. Svislý seznam má šířku přibližně 250 px, povrch surface, okraj border, mírné zaoblení a stín. Řádky vysoké nejméně 44 px používají Ubuntu Mono. Vlevo je kruhový vzorek o průměru 18 px v barvě primary daného motivu, uprostřed jeho nepřekládaný název a vpravo vyhrazené místo pro zaškrtnutí.

Aktivní řádek má pozadí surface-active, jemný okraj a zaškrtnutí v barvě primary. Při najetí se použije surface-hover a aktivní řádek si ponechá okraj i zaškrtnutí. Klávesnicový fokus označuje dvoupixelový obrys primary.

V plné liště je název motivu vedle ikony palety a seznam se otevírá pod tlačítkem. V kompaktní variantě B volba motivu v nabídce tří teček otevře stejný seznam místo nabídky dalších funkcí. Při malé výšce okna lze seznam posouvat.

Uživatel schválil kompaktní nabídku jazyků. V plné liště je vedle ikony dvoupísmenný kód aktivního jazyka. V seznamu jsou kódy SK, CS, EN, ES, IT a HR v barvě primary a ve stejně širokém sloupci. Za nimi následují vlastní názvy jazyků bez státních vlajek. Nabídka sdílí s voličem motivů šířku, odsazení, typografii, stín, výšku řádků, hover a fokus. Aktivní jazyk označuje povrch surface-active, okraj primary a zaškrtnutí vpravo. V kompaktní liště seznam nahradí nabídku dalších funkcí a po zavření se fokus vrací na tlačítko tří teček.

Dialog SUPPORT ve variantě A Glass Circuit má vystředěný skleněný povrch s jemným světelným obrysem, zaoblením a obvody s kruhovými uzly v protilehlých rozích. Pozadí je ztmavené a mírně rozostřené. Barvy vycházejí z aktivního motivu. Vedle nadpisu v Ubuntu Mono je heart-handshake, vpravo nahoře křížek.

Pod úvodem následuje nadpis metody, QR kód mezi kruhovými šipkami, instrukce a textová navigace. Aktivní metoda má zkosený obrys v primární barvě. Světlá plocha QR má maximálně 240 px, zachovává poměr stran a kontrast bez filtrů. Dialog má šířku nejvýše 540 px, odstup od okrajů alespoň 16 px a ovládací plochy alespoň 44 × 44 px. Při malé výšce se obsah posouvá uvnitř dialogu.

Konkrétní podoba specializovaných komponent jednotlivých aplikací a her se stanoví při návrhu těchto projektů.

## 10. Interaktivní stavy

Interaktivní prvky mají vždy poskytovat viditelnou zpětnou vazbu. Stav musí být konzistentní napříč všemi pěti motivy.

| Stav | Pravidlo zobrazení |
| --- | --- |
| Výchozí | Čitelné texty a ikony, standardní povrch dle typu komponenty. |
| Hover | Jemná změna povrchu využívající `surface-hover` nebo odpovídající změna akcentního tlačítka. |
| Stisknutí | Krátká zřetelná vizuální reakce, nezávislá na trvale vybraném stavu. |
| Vybraný / aktivní | Trvalé zvýraznění pomocí `surface-active` a/nebo `primary`, doplněné další viditelnou indikací podle typu prvku. |
| Focus-visible | Dobře viditelný indikátor fokusu pro ovládání klávesnicí. |
| Disabled | Odlišená barevnost pomocí `disabled`; prvek se nechová jako aktivní ovládací prvek. |

Hover nesmí být jediným zdrojem důležitých informací nebo jedinou cestou k funkci. Změny stavů nemají nežádoucím způsobem měnit velikost a polohu okolních prvků.

Stavy jako chyba, úspěch a upozornění se mají odlišovat také textem nebo ikonou, nikoli pouze barvou. Jejich konkrétní paleta bude řešena při potřebě příslušných komponent.

## 11. Animace

Animace podporují technologickou identitu webu, ale jsou doplňkem, nikoli podmínkou jeho funkčnosti.

### 11.1 Animace loga

Schválené logo s hackerskou estetikou má používat dvě fáze:

1. **Úvodní animace (intro):** krátká animace při prvním vstupu na portál. Přehraje se jednou za relaci dané záložky. Přechody mezi stránkami ji znovu nespustí.
2. **Klidová animace (idle):** jemná opakující se animace po dokončení úvodní fáze.

Klidová fáze nesmí působit rušivě při čtení nebo používání portálu. Obě fáze budou používat CSS nad existujícím SVG. Při vypnutí animací nebo systémovém omezení pohybu je logo plně viditelné a statické.

Úvodní animace má dvě schválené varianty. Obě zachovávají rozměry loga, používají primary aktivního motivu a končí totožným statickým obrazem.

- **D – System boot (výchozí).** Nejprve se rozsvítí uzly. Poté se zleva doprava propojí vodivé cesty a celý obvod se krátce zvýrazní jemnou září. Při referenční délce 1 850 ms trvá aktivace uzlů 500 ms s odstupem 43 ms mezi písmeny. Cesty začínají po 350 ms a kreslí se 700 ms s odstupem 85 ms mezi písmeny. Záře vrcholí na 94 % průběhu.
- **A – Circuit activation.** Zleva doprava se vykreslí cesty a postupně se rozsvítí uzly. Při referenční délce 1 600 ms trvá vykreslení cesty 700 ms. Písmena mají odstup 85 ms a cesty uvnitř písmene 60 ms. Uzly začínají po 610 ms a aktivují se 280 ms.

Časování se úměrně přizpůsobí nastavené celkové délce. Průběh zůstává decentní a neruší čtení ani ovládání portálu.

Klidová fáze má tři varianty. Výchozí režim random vybírá před každým přehráním jinou variantu než minule.

- **A – Energy scan.** Úzký světelný impuls se přesouvá zleva doprava po kresbě písmen, cest a uzlů.
- **B – Node pulse.** Zleva doprava se krátce zvýrazní jednotlivé uzly. Cesty zůstávají statické.
- **C – Data flow.** Krátké světelné segmenty postupují po geometrii vodivých cest.

Všechny efekty používají akcent aktivního motivu. Logo zůstává čitelné v původní poloze a velikosti. Mezi cykly je plně statické. Při výchozím nastavení trvá zvýraznění dvě sekundy a následuje dvanáct sekund klidu.

### 11.2 Animace rozhraní

- Plynulé, nenápadné přechody mezi interaktivními stavy a při změnách rozložení.
- Rozbalování nabídek a navigace může být animované, ale nesmí zdržovat ovládání.
- Neonové efekty, případné probliknutí či jiné technické efekty používat pouze decentně. Vyhnout se rychlému blikání a vizuálnímu chaosu.
- Přesné časy, křivky a parametry animací budou doladěny při implementaci.

### 11.3 Vypnutí animací

Animace jsou ve výchozím stavu zapnuté. Ovládací prvek v horní liště je umožňuje vypnout a znovu zapnout. Preference se zachovává lokálně. Blesk označuje povolený pohyb a přeškrtnutý blesk jeho vypnutí. Barva primary označuje zapnutou uživatelskou volbu. Při systémovém omezení se zobrazí přeškrtnutý blesk i při zapnuté volbě. Důvod uvádí tooltip a v kompaktní nabídce také text pod názvem tlačítka.

Po vypnutí animačních efektů musí zůstat dostupné všechny funkce i viditelná zpětná vazba stavů. Respektovat také systémovou preferenci omezeného pohybu (`prefers-reduced-motion`) a nezobrazovat zbytečné pohybové efekty uživatelům, kteří o jejich omezení požádali.

## 12. Přístupnost a vizuální kontrola

- Zajistit dostatečný kontrast textu vůči skutečnému pozadí a kontrast důležitých ovládacích prvků ve všech motivech. Jako cíl používat WCAG 2.2 AA.
- Běžný text má mít kontrast alespoň 4,5 : 1, velký text alespoň 3 : 1; relevantní netextové prvky mají splnit požadovaný kontrast 3 : 1. Slabé dekorativní okraje nesmějí být jedinou indikací hranice ovládacího prvku, pokud takový kontrast nezajišťují.
- Zajistit čitelnost výchozích, sekundárních a aktivních textů; barvu `disabled` používat pouze u skutečně neaktivních prvků.
- Zachovat dobře viditelný fokus, logické pořadí ovládání klávesnicí a přístupné názvy ikonových tlačítek.
- Barva, pohyb a hover nesmějí být jediným prostředkem předání důležité informace.
- U dotykového ovládání zajistit dostatečně velké a oddělené cíle.
- Respektovat změnu velikosti textu, zvětšení stránky a delší texty všech podporovaných jazyků.

Při vizuální kontrole implementace ověřit všech pět motivů, oba stavy navigace, mobilní zobrazení, přepínání jazyků, vypnutí animací, hover, aktivní stav a ovládání klávesnicí. Také ověřit čitelnost QR kódu a případných samostatných aplikací v obsahové oblasti.

Tento dokument nepředstavuje potvrzení, že byly tyto kontroly provedeny na skutečném webu. Výsledky implementace a testování budou evidovány v STATUS.md.
