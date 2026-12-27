# miricius – aktuální stav projektu

**Poslední aktualizace:** 27. 12. 2026
**Aktuální fáze:** Etapa 2.2 je implementována a čeká na kontrolu a schválení uživatelem. Následuje plánovaná etapa 2.3 – Obsahová struktura portálu.

## 1. Účel dokumentu

Tento soubor je průběžný záznam skutečného stavu projektu. Navazuje na PROJECT.md, AGENTS.md, DESIGN.md a TECHNICAL.md, ale nenahrazuje jejich specifikace. Aktualizuje se po dokončení ucelených etap a při přijetí rozhodnutí, která ovlivňují další postup.

Rozlišujeme následující stavy:

- **Připraveno** – existuje dokument, soubor nebo jiný podklad; nemusí být integrován do webu.
- **Schváleno** – bylo přijato rozhodnutí o požadavku, vzhledu nebo způsobu realizace.
- **Plánováno** – úkol čeká na realizaci.
- **Rozpracováno** – práce na úkolu prokazatelně probíhá.
- **Implementováno** – funkce byla vytvořena; rozsah ověření je uveden samostatně.
- **Ověřeno** – uvedená kontrola skutečně proběhla s vyhovujícím výsledkem.
- **Neověřeno** – dostupné podklady neumožňují potvrdit skutečný stav nebo funkčnost.

Otevřené rozhodnutí není schválením návrhu. Samotná existence konfigurace, grafického návrhu nebo promptu pro Codex není dokladem funkční implementace.

## 2. Aktuální stav

Po auditu 1.1 byly ověřeny ruční opravy defaultTheme = ice-blue a nav.croatian = Chorvátčina. Veřejný kořen public/ obsahuje index.php, css/, fonts/, js/layout.js a přesunuté adresáře data/ a img/. Šablony v includes/ a pages/ jsou mimo veřejný kořen.

PHP načítá konfiguraci, navigaci, slovenštinu a výchozí motiv. Deset povolených stránek má přímé adresy. Úvod má vlastní šablonu, devět tematických adres sdílí dočasný obsah s nadpisem a ID. Neplatný parametr page vrací 404. Při chybě základních dat server vrací 500, při chybě motivu použije záložní barvy.

### 2.1 Dokumentace a datové podklady

README popisuje aktuální strukturu, směrování a lokální spuštění. Stav cloudových kopií zůstává neověřený. V public/data/ je devět JSON včetně šesti jazyků. V public/img/ jsou dvě loga a WebP. V public/fonts/ je šest lokálních souborů WOFF2 a dvě licence. Ikony zůstávají plánované.

### 2.2 Vývojové prostředí

PHP 8.3.38 z Laragonu ověřeno. PHP 8.6.1 z C:/php při volání -v skončilo s kódem 0xC0E90002. Opakovaný pokus skončil stejným kódem. Ověření portálu na PHP 8.6 zůstává otevřené a neblokuje další vývoj.

### 2.3 Stav funkčních částí

Šablony načítají tokens.css, base.css a portal.css. PHP předává deset barevných rolí. CSS obsahuje záložní barvy, typografickou stupnici, mezery, zaoblení a odvozené proměnné Glass Circuit. Grid drží horní lištu nad samostatně posuvným obsahem a navigací. Tlačítko mění šířku panelu na desktopu a otevírá mobilní nabídku. GitHub a e-mail mají odkazy z konfigurace. Ostatní konfigurované ovládací prvky jsou neaktivní. Finální design, přepínání motivů a jazyků, preference, interakce, tematický obsah a nasazení zůstávají plánované.

## 3. Schválená rozhodnutí

Závazné podrobnosti zůstávají v příslušných dokumentech. Tento přehled slouží pro rychlou orientaci v aktuálním stavu:

- **PROJECT.md:** osobní rozšiřitelný webový portál miricius; společné rozhraní s horní lištou a levou navigací; HTML, CSS, JavaScript, PHP a JSON bez frameworků; přístup bez registrace; podpora šesti jazyků se slovenštinou jako výchozím a záložním jazykem.
- **DESIGN.md:** technologická a hackerská estetika, vlastní loga, pět tmavých barevných motivů v pořadí Ice Blue (výchozí), Neon Green, Amber Terminal, Ultraviolet a Signal Red; Ubuntu Mono jako primární písmo.
- **TECHNICAL.md, bod 1:** jeden veřejný index.php s parametrem page a explicitním seznamem povolených stránek.
- **TECHNICAL.md, bod 2:** veřejný kořen public/, neveřejné includes/, pages/ a dokumentace mimo něj, data/ a img/ uvnitř public/, rozdělení PHP a JS dle technické dokumentace.
- **TECHNICAL.md, bod 7 (část):** minimální PHP 8.3, kontroly také na dostupné 8.6; konkrétní hosting a nasazení otevřené.
- **TECHNICAL.md, bod 3 (část):** schváleny CSS proměnné, struktura stylů a lokální WOFF2. DESIGN.md obsahuje schválenou typografickou stupnici, mezery a variantu C1 – Glass Circuit.
- **Etapa 2.2:** uživatel schválil body 2.2-A až 2.2-F. Zahrnují Grid, plovoucí panel, konfigurovatelné rozměry, dva desktopové stavy, nezávislé posouvání a mobilní nabídku.
- **TECHNICAL.md, bod 4:** používat lokálně uložené SVG ikony, nikoli načítání ikon z externích CDN při běhu portálu.
- **TECHNICAL.md, bod 5:** preference návštěvníka ukládat pomocí localStorage; podrobnou strukturu oblíbených položek upřesnit při jejich realizaci.
- **AGENTS.md:** postupná realizace, kontrola rozsahu změn, správa dokumentace a schvalování commitů a pushů.

Výše uvedená rozhodnutí stanovují cílový stav, nikoli potvrzení hotové implementace.

## 4. Otevřené otázky

Technická rozhodnutí jsou vedena v kapitole 14 TECHNICAL.md. Zachovávají se původní čísla bodů, aby bylo možné sledovat jejich schvalování bez duplicitních specifikací.

| Bod | Otázka | Nejbližší okamžik rozhodnutí |
| --- | --- | --- |
| 3 (zbývající část) | Technika obarvení a animace loga. | Při realizaci loga a animací. |
| 6 | Integrace aplikací a her; iframe je zatím návrh. | Před integrací prvního projektu. |
| 7 (zbývající část) | Produkční hosting, PHP runtime, HTTPS, veřejný kořen a pravidla nasazení. | Před publikováním; neblokuje lokální vývoj. |
| 8 | Fulltextové vyhledávání a chování budoucích funkcí. | Před realizací dané funkce. |

Dále není stanoven finální obsah úvodní stránky, detailní obsah tematických stránek, seznam aplikací a her, rozsah překladů autorského obsahu ani budoucí funkce nastavení. Tyto otázky se neřeší všechny předem, ale v etapách, které je potřebují.

## 5. Návrh etap realizace

Níže je návrh posloupnosti prací, nikoli automatické schválení všech úkolů. Jednotlivé etapy lze rozdělit na menší samostatně kontrolovatelné úpravy.

| Etapa | Náplň | Stav |
| --- | --- | --- |
| 0 | Příprava a sjednocení dokumentace a podkladů. | Podklady připraveny, repozitář auditován. |
| 1.1 | Vstupní audit repozitáře, dat, grafiky a prostředí. | Dokončeno 26. 12. 2026. |
| 1.2 | Schválená architektura, přesun veřejných adresářů, bezpečné směrování, společné šablony, načtení základních dat a dočasné obsahové stránky. | Dokončeno a schváleno uživatelem 27. 12. 2026. |
| 2 | Designový systém, layout, loga, lokální ikony, navigace, responzivita. | Rozpracováno. |
| 2.1 | Základy designového systému. | Dokončeno a schváleno uživatelem. |
| 2.2 | Základní layout portálu. | Implementováno, čeká na kontrolu a schválení. |
| 2.3 | Obsahová struktura portálu. | Následující plánovaná etapa. |
| 2.6 | Vizuální realizace navigace C1 – Glass Circuit. | Plánováno. |
| 3 | Načítání konfigurace, lokalizace, motivy a ukládání preferencí. | Plánováno; základní načítání dat může být součástí dřívější etapy. |
| 4 | Interaktivní prvky horní lišty, animace a dostupné funkce; neaktivní nebo neschválené funkce nepředstírat. | Plánováno. |
| 5 | Úvodní stránka a postupná realizace tematických stránek. | Plánováno. |
| 6 | Samostatné aplikace, hry, nástroje a rozšířené funkce portálu. | Plánováno. |
| 7 | Integrační kontroly a příprava produkčního nasazení. | Plánováno; průběžné testy probíhají v každé etapě. |

## 6. Nejbližší kroky

- [x] Vstupní audit repozitáře a dostupných podkladů.
- [x] Schválit body 1, 2 a minimální PHP z bodu 7.
- [x] Schválit rozsah etapy 1.2.
- [x] Změnit defaultTheme na ice-blue a slovenský popisek nav.croatian na Chorvátčina a ověřit obě opravy.
- [x] Přesunout data a obrázky, vytvořit směrování, šablony a načtení dat.
- [x] Ověřit PHP 8.3 a zapsat výsledky etapy 1.2.
- [ ] Prověřit spuštění PHP 8.6 a zopakovat testy.
- [x] Zkontrolovat výsledek etapy 1.2 a sjednotit README s aktuální strukturou.
- [x] Závěrečné schválení etapy 1.2 uživatelem.
- [x] Implementovat a ověřit základy designového systému v etapě 2.1.
- [x] Zkontrolovat a schválit etapu 2.1.
- [x] Implementovat a ověřit body 2.2-A až 2.2-F.
- [ ] Zkontrolovat a schválit etapu 2.2.
- [ ] Po schválení pokračovat etapou 2.3 – Obsahová struktura portálu.
- [ ] V etapě 2 dynamicky obarvit logo podle aktivního motivu. Hlavní logo je zatím zelené i v Ice Blue.
- [ ] Před publikováním ověřit možnosti hostingu a schválit nasazení.

## 7. Kontroly a evidované výsledky

| Datum | Kontrola | Výsledek |
| --- | --- | --- |
| 25. 12. 2026 | Soulad aktuálních projektových dokumentů v základních bodech: výchozí motiv, jazyky, adresář jazyků, otevřená rozhodnutí. | Přehled v STATUS.md odpovídá dostupným dokumentům. |
| 25. 12. 2026 | Syntaktická platnost dostupných config.json, es.json, it.json a hr.json. | Vyhovuje; nejedná se o ověření provozních souborů v repozitáři. |
| 25. 12. 2026 | Funkční testy, prohlížeč, responzivita, přístupnost, Git a hosting. | Neprovedeno; provozní implementace nebyla k dispozici k ověření. |
| 26. 12. 2026 | Audit 1.1 (podle zprávy Codexu). | Git lokálně čistý, main sledovala origin/main, devět JSON platných, shodné lokalizační klíče; dostupné PHP/Node, lokální test HTTP 200 na SVG. Nalezeny dvě nesrovnalosti JSON a chybějící ikony. |
| 26. 12. 2026 | Ruční opravy JSON. | Uživatel oznámil dokončení; následná kontrola dosud neprovedena. |
| 27. 12. 2026 | Etapa 1.2 | PHP 8.3.38, syntaxe devíti PHP a validita devíti JSON v pořádku. HTTP ověřilo úvod, deset odkazů a aktivní položky, CSS, data a obrázky. Neplatné stránky a zkoušené neveřejné cesty vrátily 404. Prefix /portal/ ověřen simulací SCRIPT_NAME v CLI. PHP 8.6 a vizuální kontrola otevřené. |
| 27. 12. 2026 | Závěrečná kontrola 1.2 | PHP 8.3.38 a devět PHP souborů bez syntaktických chyb. Devět platných JSON, 39 shodných klíčů a typů v šesti jazycích, 13 jedinečných ID, pět motivů a 50 barev podle DESIGN.md. |
| 27. 12. 2026 | HTTP a bezpečnost | Úvod a deset stránek dvakrát v kořeni i pod /portal/ na izolované kopii. Správné aktivní položky, pořadí, odkazy, osm vypnutých prvků a dostupné prostředky. Neplatné vstupy a zkoušené neveřejné cesty vrátily 404. Izolované testy potvrdily escapování, odmítnutí nepovolených cest a URL, 500 při chybě základních dat a záložní barvy při chybě motivu. |
| 27. 12. 2026 | Prohlížeč a Git | Chrome v režimu headless na stránce Chorvátčina bez zaznamenaných chyb konzole. Uživatel potvrdil rozložení a otevření GitHubu v nové záložce. Git diff --check prošel. PHP 8.6 zůstává otevřené. |
| 27. 12. 2026 | Etapa 2.1 | PHP 8.3.38, syntaxe devíti souborů, deset tras, HTTP 404, odkazy, CSS a WOFF2 v kořeni a pod /portal/ ověřeny. Ice Blue předává všech deset rolí. Izolovaná kontrola chybějícího a neplatného motivu potvrdila použití CSS fallbacku. |
| 27. 12. 2026 | Chrome headless | Při šířkách 320, 768, 769, 1440 a 1920 px prošly kontroly typografie, breakpointu a vodorovného přesahu. Tři řezy pokryly 77 znaků z překladů. Sedm proměnných Glass Circuit ověřeno pro všech pět motivů. Bez chyb konzole stránky. První běh hlásil chyby GPU prohlížeče, opakování s vypnutou GPU akcelerací prošlo. PHP 8.6.1 opět selhalo při -v. |
| 27. 12. 2026 | Etapa 2.2 | PHP 8.3.38 a Node.js 22, syntaxe devíti PHP a layout.js, validita devíti JSON a shoda 39 klíčů v šesti jazycích. HTTP v kořeni a pod /portal/ ověřilo deset tras, aktivní položky, odkazy, 404, CSS, JS, písma a obrázky. Chybějící a neplatné rozměry použily výchozí hodnoty. |
| 27. 12. 2026 | Responzivita a ovládání | Chrome headless, šířky 320, 375, 480, 768, 769, 1024, 1280, 1440 a 1920 px. Ověřeny oba stavy, přechod bez načtení, lišta 72 px, panel 240/64 px, odstupy 16 px a změna šířky obsahu o 176 px. Bez vodorovného přesahu stránky. Ověřeno samostatné posouvání při výšce 220 px, zvětšení textu na 200 %, fokus, klávesnice, překryvná vrstva a zavření po výběru odkazu. Bez chyb konzole v závěrečném běhu. |
| 27. 12. 2026 | Omezení 2.2 | U pěti motivů byl minimální kontrast kontrolovaných kombinací textu a pozadí 4,73 : 1. Úzký panel používá dočasné tříznakové zkratky. Skupina ovládacích prvků v hlavičce se může posouvat vodorovně. Fyzické mobilní zařízení a dynamické změny výšky jeho prohlížeče nebyly ověřeny. PHP 8.6.1 opět selhalo při -v. |

Při dalších etapách zaznamenat pouze skutečně provedené kontroly, jejich výsledek a omezení. Nevyhovující nebo neprovedenou kontrolu vést jako otevřený bod do jejího vyřešení.

## 8. Historie změn a aktualizace stavu

| Datum | Etapa / změna | Výsledek |
| --- | --- | --- |
| 25. 12. 2026 | Výchozí evidence projektu | Vytvořen STATUS.md na základě aktuální projektové dokumentace a dostupných podkladů. |
| 26. 12. 2026 | Etapa 1.1 a schválení etapy 1.2 | Zaznamenán audit Codexu a schválená architektura; ruční opravy JSON oznámeny uživatelem, kontrola zbývá. |
| 27. 12. 2026 | Etapa 1.2 | Implementována kostra portálu. Navržený commit Implement PHP portal skeleton and public document root. |
| 27. 12. 2026 | Závěrečná kontrola 1.2 | Aktualizovány README.md a STATUS.md. Uživatel schválil výsledky kontroly a dokončení etapy 1.2. Etapa 2 je plánována. |
| 27. 12. 2026 | Etapa 2.1 | Implementovány a ověřeny základy designového systému. Čeká na schválení uživatelem. |
| 27. 12. 2026 | Etapa 2.2 | Uživatel schválil etapu 2.1 a požadavky 2.2-A až 2.2-F. Layout byl implementován a otestován. Čeká na kontrolu uživatele. |

Po každé dokončené etapě aktualizovat příslušné stavy, výsledky kontrol, otevřené body a nejbližší kroky. Do historie stručně zapsat datum a výsledek etapy. Je-li znám a ověřen konkrétní commit, lze doplnit jeho identifikátor; nevymýšlet jej.

Schválené změny požadavků, designu a technického řešení zároveň promítnout do příslušného referenčního dokumentu podle AGENTS.md. STATUS.md má zůstat přehledným pracovním záznamem, nikoli kopií všech projektových specifikací.
