# miricius – aktuální stav projektu

**Poslední aktualizace:** 2. 1. 2027
**Aktuální fáze:** Etapa 4 včetně etap 4.6 a 4.6.1 je dokončená a závěrečně schválená uživatelem. Následující plánovanou etapou je etapa 5 – úvodní stránka a tematické stránky. Uživatel schválil etapu 4.5, commit d243af05dd9a2662aacafba4fcd82a119720e1d1, a etapu 4.4.1, commit 04c9f1a. Uživatel schválil etapu 4.4, commit 09dbb5d. Uživatel schválil etapu 4.3, commit 7950b35. Uživatel schválil etapu 4.2, commit fc0344b. Uživatel schválil etapy 4.1 a 4.1.1, commit 50a57c1. Uživatel závěrečně schválil etapu 3 včetně integrační kontroly 3.5, commit f09aefa. Uživatel schválil etapu 3.4 včetně rozhodnutí 3.4-A až 3.4-D, commit 6d5c9b9. Uživatel schválil etapy 3.3 a 3.3.1, commit 00cabbd. Uživatel ručně ověřil a schválil etapu 3.2, commit bf87ee6. Etapu 3.1 uživatel ručně ověřil, schválil a commitnul (4dfa1b6). Uživatel závěrečně schválil etapu 2 jako celek, commit 6ea7ccb. Uživatel schválil celkový vzhled a dynamickou výšku panelu v etapě 2.6.1. Uživatel neschválil původní vzhled etapy 2.6. Navigace byla upravena podle referenčního návrhu C1. Uživatel ověřil dynamické obarvení loga v etapě 2.5. Etapu 2.4.1 uživatel ručně ověřil, schválil a commitnul (90af703). Etapu 2.4 uživatel ručně zkontroloval a commitnul (877fa2c). Etapa 2.3 byla ručně zkontrolována, schválena a commitnuta uživatelem (3b17429).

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

Po auditu 1.1 byly ověřeny ruční opravy defaultTheme = ice-blue a nav.croatian = Chorvátčina. Veřejný kořen public/ obsahuje index.php, css/, fonts/, js/ s osmi skripty a adresáře data/ a img/. Šablony v includes/ a pages/ jsou mimo veřejný kořen.

PHP načítá konfiguraci, navigaci, šest slovníků a pět palet. Server vykreslí slovenskou verzi s výchozím motivem Ice Blue. Deset povolených stránek má přímé adresy. Každá stránka má vlastní šablonu. Devět tematických adres používá společnou lokalizovanou informaci o připravovaném obsahu. Hlavička s H1 a popisem je volitelná. Neplatný parametr page vrací 404. Při chybě základních dat server vrací 500, při chybě motivu použije záložní barvy.

### 2.1 Dokumentace a datové podklady

README popisuje aktuální strukturu, směrování a lokální spuštění. Stav cloudových kopií zůstává neověřený. V public/data/ je devět JSON včetně šesti jazyků. V public/img/ jsou dvě loga, samostatná favicon a tři WebP. V public/fonts/ je šest lokálních souborů WOFF2 a dvě licence. V public/img/icons/ je 29 ikon Lucide 0.468.0, licenční text je v public/img/LUCIDE-LICENSE.txt.

### 2.2 Vývojové prostředí

PHP 8.3.38 z Laragonu ověřeno. PHP 8.6.1 z C:/php dříve selhávalo s kódem 0xC0E90002. Dne 28. 12. 2026 se spustilo a prošlo kontrolami etapy 2.3. Otevřené zůstává ověření spolehlivosti spuštění a chování serveru při požadavcích na neexistující cesty.

### 2.3 Stav funkčních částí

Šablony načítají tokens.css, base.css, portal.css a support.css. PHP předává deset barevných rolí. CSS obsahuje záložní barvy, typografickou stupnici, mezery, zaoblení a odvozené proměnné Glass Circuit. Grid drží horní lištu nad samostatně posuvným obsahem a navigací. Tlačítko mění šířku panelu na desktopu a otevírá mobilní nabídku. Hlavní logo přebírá primární barvu aktivního motivu. Horní lišta používá inline SVG a při nedostatku místa nabídku dalších funkcí (varianta B). Navigační skupiny lze rozbalit a sbalit. Úzký panel má popisky při najetí a fokusu. GitHub a e-mail mají odkazy z konfigurace. Voliče motivů a jazyků jsou aktivní. Ostatní dosud neaktivní prvky zůstávají vypnuté. Společný systém preferences.js ukládá desktopovou minimalizaci navigace a individuální stav skupin. Volba jazyka a motivu se ukládá samostatně. Navigace používá Glass Circuit a favicon variantu D. Ostatní preference, interakce, tematický obsah a nasazení zůstávají plánované.

### 2.4 Závěrečné vyhodnocení etapy 3

| Bod | Výsledek | Stav |
| --- | --- | --- |
| 3-A | Společná správa preferencí přes localStorage. | Splněno a ověřeno. |
| 3-B | Přepínání motivů bez obnovení stránky. | Splněno a ověřeno. |
| 3-C | Přepínání jazyků bez obnovení stránky. | Splněno a ověřeno. |
| 3-D | Nabídka motivů s názvy a barevnými vzorky. | Splněno a ověřeno. |
| 3-E | Nabídka jazyků s kódy a vlastními názvy bez vlajek. | Splněno a ověřeno. |
| 3-F | Uložený jazyk a motiv při prvním vykreslení. | Splněno s akceptovaným omezením. |
| 3-G | Nepřekládané názvy motivů. | Splněno a ověřeno. |

Ověřené funkce zahrnují oba voliče, navigaci, skupiny, ukládání a obnovu stavu. Přepínač animací ukládá uživatelskou volbu a respektuje systémové omezení pohybu. Úvodní animace loga se přehraje jednou za relaci záložky. Výchozí je System boot, alternativou Circuit activation. Klidový režim random střídá Energy scan, Node pulse a Data flow bez bezprostředního opakování. Po dvou sekundách efektu následuje dvanáct sekund klidu. Oblíbené položky mají rezervovaný klíč. Režim celé obrazovky funguje přes nativní Fullscreen API. Vyhledávání, nastavení, oblíbené položky zůstávají neaktivní. SUPPORT otevírá dialog s metodami EUR, CZK a BTC LN.

Kompatibilita je částečně ověřena. Chrome a Edge prošly kontrolou. Firefox, Safari a fyzické mobilní prohlížeče zůstávají otevřené. Zbývá kontrola skutečného zoomu 200 %, čtečky obrazovky a úplný audit přístupnosti. Odkazy na GitHub a e-mail byly ověřeny v HTML včetně zabezpečení nové karty. Dostupnost externí služby a odeslání e-mailu nebyly testovány.

Uživatel ručně ověřil vzhled i funkčnost SUPPORT a opravil QR obrázky EUR a CZK. Před nasazením zbývá ověřit hosting, PHP, HTTPS, veřejný kořen, bezpečnost, cache, kompresi a přenos dat.

### Etapa 4.5 – SUPPORT před opravou obrázků

Schválená varianta A Glass Circuit používá nativní dialog, lokalizovaný carousel a konfiguraci popsanou v SUPPORT.md. Provozní pořadí je EUR, CZK, BTC LN s výchozí metodou EUR.

Automatizované kontroly v Chrome headless na izolované kopii ověřily obě lišty, zavírání, fokus, cyklické přepínání, přímý výběr, klávesy, rychlé změny, simulovaný dotyk, režim celé obrazovky, vypnutí animací a omezení pohybu. Ověřeno šest jazyků, barva obrysu v pěti motivech, rozměry při šířkách 320, 375, 768 a 1920 px, malá výška a zvětšení textu na 200 %. Bez JavaScriptu nebo při nedostupném showModal zůstalo tlačítko vypnuté. Ověřeno také procházení klávesou Tab, minimální rozměry tlačítek 44 × 44 px, délky animací 200 a 250 ms, ukončení animací při zavření a sbalení boční navigace. Kontroly syntaxe PHP a JavaScriptu, platnosti JSON, shody struktury šesti slovníků, otisků tří použitých ikon a git diff --check prošly.

Na kopii prošly změny výchozí metody a pořadí, deaktivace, jediná metoda, prázdná nabídka, neplatná cesta, chybějící a poškozený obrázek i přidání položky. Při původní kontrole se všechny tři dodané WebP načetly v rozlišení 666 × 664 px a mají totožný SHA-256. Následnou opravu a stav ověření popisuje etapa 4.6.

### Etapa 4.6 – integrační kontrola

Výchozí pracovní strom byl čistý. Ověřen commit d243af05dd9a2662aacafba4fcd82a119720e1d1. Uživatel schválil etapu 4.5 a opravil QR obrázky EUR a CZK. Testy s upravenou konfigurací proběhly na izolované kopii.

- **4.6-A, B** Chrome a Edge headless ověřily přepínač v obou lištách, obnovu volby, neplatnou hodnotu, blokované úložiště a systémové omezení. Chrome ověřil obě úvodní varianty, tři klidové efekty, režim none, pauzu 1 000 ms, délku 650 ms a návrat k výchozím hodnotám 1 850, 2 000 a 12 000 ms. Šest náhodných efektů proběhlo bez bezprostředního opakování. Po skrytí záložky nebo vypnutí se klidový efekt zastavil. Rozměry a barva loga zůstaly stabilní.
- **4.6-C, D** V obou prohlížečích prošel vstup a výstup z fullscreen v obou lištách, změna motivu, jazyka a animací i otevření SUPPORT. Chrome ověřil synchronizaci ikon a popisků, odmítnutí ukončení, hover, viditelný fokus a zavření nabídky voliče. Oba prohlížeče ověřily odmítnutý vstup a chybějící API. Fullscreen nemá vlastní klíč v localStorage.
- **4.6-E, F** Ověřeno otevření z obou lišt, zavření křížkem, Escape a kliknutím mimo, návrat fokusu, cyklické přepínání, přímý výběr, šipky, simulovaný dotyk, rychlé změny i návrat k EUR. Chrome ověřil také otevření během obou fází loga, chybějící obrázek, neplatnou konfiguraci a jedinou metodu. Oba prohlížeče ověřily vypnuté tlačítko bez showModal.
- **4.6-G, H** Chrome 159.0.8154.113 a Edge 159.0.4402.78 headless prošly všech 30 kombinací motivů a jazyků a šířky 320, 375, 480, 768, 769, 1024, 1280, 1440 a 1920 px. Ověřena malá výška, plochy tlačítek dialogu alespoň 44 × 44 px, navigace a obnova stavu skupiny. Chrome ověřil 200% velikost kořenového písma, návrat historií, režim bez JavaScriptu a načtení s vypnutou cache, latencí 180 ms a rychlostí 450 000 B/s. Bez chyb konzole a neočekávaných HTTP chyb. Chybějící obrázek vyvolal očekávanou chybu 404.
- **Technické kontroly** PHP 8.6.1 a Node.js 24.22.3 ověřily syntaxi 20 PHP a osmi JS. Devět JSON je platných, šest slovníků má 53 shodných klíčů. Ověřeno 29 otisků ikon, 66 veřejných souborů, deset tras, dvě neplatné hodnoty page se stavem 404 a shoda konfigurace s příručkami. Pět neveřejných cest vrátilo v lokálním PHP serveru úvodní stránku se stavem 200 bez obsahu požadovaných souborů. Před nasazením ověřit chování cílového serveru.
- **4.6-I** Sjednoceny informace o stavu, počtu skriptů, faviconě, dostupných funkcích a chování při omezení pohybu.

Všechny tři obrázky mají rozdílné SHA-256. Prohlížeče načetly EUR 976 × 976 px, CZK 576 × 576 px a BTC LN 666 × 664 px. Zobrazení používá object-fit contain. Uživatel následně ověřil všechny tři platební QR kódy při závěrečné ruční kontrole.

**Odchylka zjištěná v etapě 4.6 a opravená v etapě 4.6.1.** Při změně systémové preference během posunu carouselu zůstal v Chromu již spuštěný efekt aktivní do konce 250ms animace. Další přepnutí bylo okamžité.

Otevřené kontroly zahrnují grafické porovnání, další prohlížeče a ověření skutečného návratu z BFCache. Test na skutečném mobilním zařízení je odložen na dobu po nasazení na webhosting v rámci etapy 7. Dříve přijaté omezení prvního vykreslení a krátkého zobrazení snímku z BFCache platí dál.

### Etapa 4.6.1 – okamžité zastavení posunu carouselu

Při přechodu na disabled ruší support.js přes MutationObserver probíhající posun. Výběr metody, aria-pressed, aria-hidden a inert se nastavují už při přepnutí. Zrušení animace odstraní dočasnou transformaci. Po obnovení animací se posun spustí až při další změně metody.

Chrome headless na lokálním PHP serveru ověřil vypnutí přepínačem v obou směrech a emulovanou změnu prefers-reduced-motion během posunu. Prošel výběr při omezení pohybu, obnovení bez opakování, 12 rychlých přepnutí, přímá volba, dokončení 250ms animace, zavření během posunu a nové otevření s EUR. Kontrola aktivní metody a odstranění transformace prošla. Bez chyb konzole. Syntaxe support.js ověřena v Chromu. Kontrola byla cílená na SUPPORT a správu animací.

### Závěrečné schválení etapy 4

Uživatel úspěšně ověřil ukončení režimu celé obrazovky klávesou Escape, skutečný zoom prohlížeče 200 % a všechny tři platební QR kódy v dialogu SUPPORT (EUR, CZK a BTC LN). Uživatel závěrečně schválil celou etapu 4 včetně etap 4.6 a 4.6.1.

## 3. Schválená rozhodnutí

Závazné podrobnosti zůstávají v příslušných dokumentech. Tento přehled slouží pro rychlou orientaci v aktuálním stavu:

- **PROJECT.md:** osobní rozšiřitelný webový portál miricius; společné rozhraní s horní lištou a levou navigací; HTML, CSS, JavaScript, PHP a JSON bez frameworků; přístup bez registrace; podpora šesti jazyků se slovenštinou jako výchozím a záložním jazykem.
- **DESIGN.md:** technologická a hackerská estetika, vlastní loga, pět tmavých barevných motivů v pořadí Ice Blue (výchozí), Neon Green, Amber Terminal, Ultraviolet a Signal Red; Ubuntu Mono jako primární písmo.
- **TECHNICAL.md, bod 1:** jeden veřejný index.php s parametrem page a explicitním seznamem povolených stránek.
- **TECHNICAL.md, bod 2:** veřejný kořen public/, neveřejné includes/, pages/ a dokumentace mimo něj, data/ a img/ uvnitř public/, rozdělení PHP a JS dle technické dokumentace.
- **TECHNICAL.md, bod 7 (část):** minimální PHP 8.3, kontroly také na dostupné 8.6; konkrétní hosting a nasazení otevřené.
- **TECHNICAL.md, bod 3 (část):** schváleny CSS proměnné, struktura stylů a lokální WOFF2. DESIGN.md obsahuje schválenou typografickou stupnici, mezery a variantu C1 – Glass Circuit.
- **Etapa 2.2:** uživatel schválil body 2.2-A až 2.2-F. Zahrnují Grid, plovoucí panel, konfigurovatelné rozměry, dva desktopové stavy, nezávislé posouvání a mobilní nabídku.
- **Etapa 2.3:** schválena samostatná šablona pro každou stránku, volitelná hlavička a popis, responzivní obsah a společné komponenty s lokalizovanou zprávou.
- **Etapa 2.4:** schválena sada Lucide, lokální SVG vykreslované PHP a kompaktní varianta B. Glass Circuit zůstává pro etapu 2.6.
- **TECHNICAL.md, bod 4:** používat lokálně uložené SVG ikony, nikoli načítání ikon z externích CDN při běhu portálu.
- **Etapa 3:** uživatel schválil body 3-A až 3-G. Technické řešení je v TECHNICAL.md, podoba nabídek v DESIGN.md.
- **3.4-A:** Akceptováno krátké zobrazení uloženého snímku při návratu z BFCache po změně preferencí. BFCache zůstává aktivní bez nuceného obnovení.
- **3.4-B:** Zachovat blocking="render" a dále ověřovat kompatibilitu.
- **3.4-C:** Cílit na aktuální verze hlavních prohlížečů.
- **3.4-D:** Optimalizaci cache, komprese a přenosů odložit před produkční nasazení.
- **Etapa 4.3:** Uživatel schválil body 4.3-A až 4.3-J. Tři klidové efekty, výchozí random, konfigurovatelná délka a pauza, samostatné vypnutí přes none, zastavení ve skryté záložce, návaznost na intro a centrální správu pohybu. Statické logo a všech pět motivů zůstávají zachovány.
- **Etapa 4.2:** Uživatel schválil rozhodnutí 4.2-A až 4.2-H. Obě úvodní varianty používají stejné SVG s odděleným CSS časováním. Výchozí je D – System boot. Varianta A – Circuit activation, délka a vypnutí přes none jsou dostupné v konfiguraci. Při chybě platí bezpečné výchozí hodnoty. Intro se přehraje jednou za relaci záložky. Varianta C – Energy scan je odložena jako podklad pro etapu 4.3.
- **Etapa 4:** Uživatel schválil rozhodnutí 4-A až 4-I. Centrální správa animací, výchozí zapnutí a přednost omezení pohybu jsou součástí 4.1. CSS animace loga se jednou za relaci záložky uvede úvodní fází a pokračuje jemnou klidovou fází. Fullscreen využije nativní API a SUPPORT lokalizovaný dialog. Oblíbené položky, vyhledávání a nastavení zůstanou vypnuté. Zachovat stabilitu prvního vykreslení.
- **TECHNICAL.md, bod 5:** preference návštěvníka ukládat pomocí localStorage; podrobnou strukturu oblíbených položek upřesnit při jejich realizaci.
- **AGENTS.md:** postupná realizace, kontrola rozsahu změn, správa dokumentace a schvalování commitů a pushů.

Výše uvedená rozhodnutí stanovují cílový stav, nikoli potvrzení hotové implementace.

## 4. Otevřené otázky

Technická rozhodnutí jsou vedena v kapitole 14 TECHNICAL.md. Zachovávají se původní čísla bodů, aby bylo možné sledovat jejich schvalování bez duplicitních specifikací.

| Bod | Otázka | Nejbližší okamžik rozhodnutí |
| --- | --- | --- |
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
| 2 | Designový systém, layout, loga, lokální ikony, navigace, responzivita. | Dokončeno a závěrečně schváleno uživatelem. |
| 2.1 | Základy designového systému. | Dokončeno a schváleno uživatelem. |
| 2.2 | Základní layout portálu. | Dokončeno a schváleno uživatelem. Commit `57aa66b`. |
| 2.3 | Obsahová struktura portálu. | Schváleno, commit 3b17429. |
| 2.4 | Horní lišta a systém ikon. | Ručně zkontrolováno, commit 877fa2c. |
| 2.4.1 | Stabilizace layoutu a zachování stavu navigace. | Schváleno, commit 90af703. |
| 2.5 | Dynamické obarvení hlavního loga. | Funkčnost ručně ověřena uživatelem. |
| 2.5.1 | Favicon a stabilizace typografie. | Schváleno v rámci etapy 2. |
| 2.6 | Vizuální realizace navigace C1 – Glass Circuit. | Původní vzhled neschválen, přepracován v etapě 2.6.1. |
| 2.6.1 | Vizuální doladění a dynamická výška panelu. | Celkový vzhled a dynamická výška schváleny uživatelem. |
| 2.6.2 | Zkosený hover a ukládání stavu skupin. | Schváleno v rámci etapy 2. |
| 3 | Načítání konfigurace, lokalizace, motivy a ukládání preferencí. | Schváleno, commit f09aefa. |
| 3.1 | Centralizovaná správa uživatelských preferencí. | Schváleno, commit 4dfa1b6. |
| 3.2 | Přepínání barevných motivů. | Schváleno, commit bf87ee6. |
| 3.3 | Přepínání jazyků a lokalizace. | Schváleno, commit 00cabbd. |
| 3.3.1 | Stabilizace lokalizace. | Schváleno, commit 00cabbd. |
| 3.4 | Stabilizace prvotního vykreslení. | Schváleno, commit 6d5c9b9. |
| 3.5 | Integrační kontrola a uzavření etapy 3. | Schváleno, commit f09aefa. |
| 4 | Interaktivní prvky horní lišty a animace. | Dokončeno a závěrečně schváleno uživatelem. |
| 4.1 | Centrální správa animací. | Schváleno, commit 50a57c1. |
| 4.1.1 | Barevnost ikon animací. | Schváleno, commit 50a57c1. |
| 4.2 | Úvodní animace loga. | Schváleno, commit fc0344b. |
| 4.3 | Klidová animace loga. | Schváleno, commit 7950b35. |
| 4.4 | Režim celé obrazovky. | Schváleno, commit 09dbb5d. |
| 4.4.1 | Sjednocení barev ovládacích prvků horní lišty. | Schváleno, commit 04c9f1a. |
| 4.5 | Dialog SUPPORT. | Schváleno, commit d243af0. |
| 4.6 | Integrační kontrola a uzavření etapy 4. | Dokončeno a schváleno uživatelem. |
| 4.6.1 | Okamžité zastavení posunu carouselu. | Dokončeno a schváleno uživatelem. |
| 5 | Úvodní stránka a postupná realizace tematických stránek. | Následující plánovaná etapa. |
| 6 | Samostatné aplikace, hry, nástroje a rozšířené funkce portálu. | Plánováno. |
| 7 | Integrační kontroly a příprava produkčního nasazení. | Plánováno. Po nasazení na webhosting proběhne test na skutečném mobilním zařízení. Průběžné testy probíhají v každé etapě. |

## 6. Nejbližší kroky

- [x] Vstupní audit repozitáře a dostupných podkladů.
- [x] Schválit body 1, 2 a minimální PHP z bodu 7.
- [x] Schválit rozsah etapy 1.2.
- [x] Změnit defaultTheme na ice-blue a slovenský popisek nav.croatian na Chorvátčina a ověřit obě opravy.
- [x] Přesunout data a obrázky, vytvořit směrování, šablony a načtení dat.
- [x] Ověřit PHP 8.3 a zapsat výsledky etapy 1.2.
- [ ] Ověřit opakovanou spolehlivost spuštění PHP 8.6 a chování neexistujících cest před nasazením.
- [x] Zkontrolovat výsledek etapy 1.2 a sjednotit README s aktuální strukturou.
- [x] Závěrečné schválení etapy 1.2 uživatelem.
- [x] Implementovat a ověřit základy designového systému v etapě 2.1.
- [x] Zkontrolovat a schválit etapu 2.1.
- [x] Implementovat a ověřit body 2.2-A až 2.2-F.
- [x] Zkontrolovat a schválit etapu 2.2.
- [x] Implementovat a ověřit etapu 2.3 – Obsahová struktura portálu.
- [x] Zkontrolovat a schválit etapu 2.3.
- [x] Implementovat a ověřit etapu 2.4 – Horní lišta a systém ikon.
- [x] Ručně zkontrolovat a commitnout etapu 2.4.
- [x] Ručně ověřit a schválit etapu 2.4.1. Uživatel potvrdil odstranění problikávání.
- [ ] Ověřit zobrazení a ovládání na skutečném mobilním zařízení.
- [x] Implementovat a ověřit dynamické obarvení loga v etapě 2.5.
- [x] Ručně ověřit obarvení hlavního loga v etapě 2.5.
- [x] Implementovat favicon a stabilizovat typografii v etapě 2.5.1.
- [x] Implementovat etapu 2.6 – Glass Circuit.
- [x] Přepracovat Glass Circuit podle referenčního návrhu v etapě 2.6.1.
- [x] Ručně ověřit vzhled a dynamickou výšku v etapě 2.6.1.
- [x] Implementovat úpravy etapy 2.6.2.
- [x] Závěrečné schválení etapy 2 uživatelem.
- [x] Implementovat a ověřit etapu 3.1.
- [x] Zkontrolovat a schválit etapu 3.1.
- [x] Etapa 3.2 – přepínání barevných motivů.
- [x] Ručně zkontrolovat a schválit etapu 3.2.
- [x] Implementovat a ověřit etapu 3.3.
- [x] Ručně zkontrolovat etapu 3.3 a zaznamenat probliknutí slovenštiny.
- [x] Implementovat a ověřit etapu 3.3.1.
- [x] Závěrečná kontrola a schválení etap 3.3 a 3.3.1.
- [x] Audit prvního vykreslení a oprava rozložení bez JavaScriptu.
- [x] Závěrečná kontrola a rozhodnutí o omezeních etapy 3.4.
- [x] Integrační kontrola etapy 3.5.
- [x] Závěrečná kontrola a schválení celé etapy 3.
- [x] Implementovat a ověřit centrální správu animací.
- [x] Ručně zkontrolovat a schválit etapy 4.1 a 4.1.1.
- [x] Implementovat a ověřit úvodní animace loga.
- [x] Ručně zkontrolovat a schválit etapu 4.2.
- [x] Implementovat a ověřit klidové efekty loga.
- [x] Ručně zkontrolovat a schválit etapu 4.3.
- [x] Implementovat a ověřit režim celé obrazovky.
- [x] Ručně zkontrolovat a schválit etapu 4.4.
- [x] Opravit barevnost ikon a hodnot voličů v etapě 4.4.1.
- [x] Ručně zkontrolovat a schválit etapu 4.4.1.
- [x] Implementovat dialog SUPPORT podle 4.5-A až 4.5-J.
- [x] Ručně zkontrolovat a schválit etapu 4.5 a opravit QR obrázky EUR a CZK.
- [x] Provést integrační kontrolu etapy 4.6.
- [x] Opravit a ověřit okamžité zastavení posunu carouselu při vypnutí animací v etapě 4.6.1.
- [x] Závěrečně schválit etapu 4 včetně etap 4.6 a 4.6.1.
- [ ] Zahájit etapu 5 – úvodní stránka a tematické stránky.
- [ ] Před publikováním ověřit možnosti hostingu a schválit nasazení.
- [ ] V etapě 7 po nasazení na webhosting otestovat portál na skutečném mobilním zařízení.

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
| 28. 12. 2026 | Etapa 2.2 | Uživatel schválil layout, provedl commit 57aa66b a ověřil mobilní zobrazení ve vývojářských nástrojích prohlížeče. Test na skutečném telefonu zůstává otevřený. |
| 28. 12. 2026 | Etapa 2.3 | PHP 8.3.38 a 8.6.1, syntaxe PHP, devět platných JSON a shoda 40 klíčů a typů v šesti jazycích. Ověřeno deset adres, aktivní položky, skupiny, HTTP 404 pro neplatné page, odkazy a prostředky v kořeni a pod /portal/. Izolovaně ověřena volitelná hlavička, popis a plocha bez odsazení. |
| 28. 12. 2026 | Chrome headless | Přímé otevření a obnovení deseti stránek, ovládání klávesnicí, viditelný fokus, nezávislé posouvání, text na 200 % a dlouhé řetězce bez vodorovného přesahu. Oba stavy navigace při šířkách 320, 375, 480, 768, 769, 1024, 1280, 1440 a 1920 px. Izolovaná mřížka při 769 px přešla z jednoho na dva sloupce při minimalizaci navigace. V pěti motivech byl minimální kontrolovaný kontrast 4,73 : 1. Závěrečný běh bez chyb konzole. |
| 28. 12. 2026 | PHP 8.6.1 | Opraveno upozornění na index null při HTTP 404. Vývojový server pro zkoušené neveřejné cesty vrací úvod s HTTP 200, PHP 8.3.38 vrací HTTP 404. Interní soubory v obou případech zůstaly nepřístupné. |

Při dalších etapách zaznamenat pouze skutečně provedené kontroly, jejich výsledek a omezení. Nevyhovující nebo neprovedenou kontrolu vést jako otevřený bod do jejího vyřešení.
| 28. 12. 2026 | Etapa 2.4 | Syntaxe PHP 8.3.38 a 8.6.1 a JavaScriptu v pořádku. Devět platných JSON, 41 shodných klíčů a typů v šesti jazycích. Ověřeno 26 SVG, jejich otisky a odmítnutí neplatných identifikátorů. Deset tras a aktivní položky ověřeny přes HTTP v kořeni a s prefixem /portal/ simulovaným v CLI. |
| 28. 12. 2026 | Chrome headless | Šířky 320, 375, 480, 768, 769, 1024, 1280, 1440 a 1920 px bez vodorovného přesahu. Ověřeny oba režimy, nabídka, fokus, klávesnice, emulovaný dotyk, skupiny, tooltipy, samostatné posouvání a text 200 % s dosazenými překlady. Bez chyb konzole a externích požadavků na ikony. |
| 28. 12. 2026 | Motivy a omezení | V pěti motivech ověřena shoda tahu s currentColor. Nejnižší vypočtený kontrast primary a text-muted na kontrolovaných površích 4,73 : 1. Otevřena ruční vizuální kontrola, fyzické mobilní zařízení, skutečný provoz v podadresáři a ověření externích aplikací pro odkazy. |
| 28. 12. 2026 | Etapa 2.4.1 | Původní SVG měly atributy 24 × 24 i pro ikony 20 a 16 px. PHP nyní nastavuje rozměry podle použití včetně konfigurované velikosti navigace. Před spuštěním odloženého layout.js se na mobilu zobrazovala plná lišta. První pokus s inicializací v šabloně hlavičky podle ruční kontroly problém nevyřešil. |
| 28. 12. 2026 | Chrome headless | V 575 snímcích při sedmi načteních na šířkách 375, 1024 a 1440 px odpovídaly viditelné ikony rozměrům 20, 24 a 16 px. Ověřeny přechody, obnovení, vypnutá cache, latence 220 ms, rychlost 48 kB/s, oba stavy panelu a mobilní nabídka. Bez chyb konzole. Zvětšení ikon se nepodařilo reprodukovat ani před úpravou. Při jednom načtení na 1024 px se na prvním snímku zobrazila plná lišta. |
| 28. 12. 2026 | Etapa 2.4.1 – opakovaná kontrola | Grafický Chrome při pomalém načítání vykreslil hlavičku bez navigace a hlavního obsahu. Hlavní obsah následoval za 263 ms. Po načtení písma se první ovládací prvek posunul o téměř 23 px. Šířka ikon byla stabilní. Při navigaci se vždy ztratil stav panelu. |
| 28. 12. 2026 | Stabilizace layoutu | Odstraněn skript uvnitř hlavičky. Odložený layout.js s blocking="render" inicializuje kompletní DOM. Vnější Grid má explicitní sloupec, náhradní písmo hlavičky odpovídá šířce Ubuntu Mono. Rozměry SVG z prvního pokusu zachovány. |
| 28. 12. 2026 | Grafický Chrome a Edge | V měřených snímcích při 375, 1024 a 1440 px byla navigace i hlavní obsah přítomny od prvního vykreslení. Záznam Performance v Chromu potvrdil první vykreslení po inicializaci. Posun prvků hlavičky pod 0,01 px. Ověřeny přechody, obnovení, vypnutá cache, latence 150 ms a rychlost 40 kB/s. Bez chyb konzole. |
| 28. 12. 2026 | Preference | Chrome obnovil stav po přechodu, obnovení a opětovném spuštění. Panel 240 nebo 64 px, začátek obsahu 272 nebo 96 px. Mobilní nabídka nemění uložený stav. Neplatná hodnota a blokované úložiště použily výchozí stav. Otevřena ruční kontrola a ověření mimo Chromium a na fyzickém telefonu. |
| 28. 12. 2026 | Etapa 2.5 | Ověřené inline SVG používá currentColor z --color-primary. Porovnání s Git potvrdilo shodu kresby po odstranění pevné barvy. PHP 8.3.38 a 8.6.1 prošly kontrolou syntaxe a vykreslením s prefixem /portal/. |
| 28. 12. 2026 | Grafický Chrome | Všech pět motivů ověřeno od prvního měřeného snímku a při změně proměnné bez načtení stránky. Záloha z tokens.css funguje. Při šířkách 320, 375, 1024 a 1440 px zůstaly při změně barvy rozměry a poloha prvků stabilní. Při pomalém připojení bez cache se logo zobrazilo v Ice Blue. Ověřen přístupný název, návrat na úvod, zachování šířky panelu 64 px a odpověď faviconu HTTP 200. Bez chyb konzole. Otevřena ruční kontrola a test na fyzickém telefonu. |
| 28. 12. 2026 | Etapa 2.5.1 | Nová favicon varianty D se načetla v Chromu s HTTP 200. Náhledy 16 a 32 px ověřeny na světlém i tmavém pozadí. Kompaktní logo zachováno. |
| 28. 12. 2026 | Typografie | Grafický Chrome potvrdil FOUT. Při pomalém připojení první vykreslení po 1,49 s, dokončení fontů až po 4,43 s, šířka titulku 242 → 220 px. Po úpravě preload, font-display optional a metrik náhradního písma byly rozměry při načítání stabilní. Při běžném načtení Ubuntu Mono, při pomalém připojení Courier New po celou stránku. Ověřeny oba řezy, diakritika, přechody, obnovení, vypnutá cache, mobilní a oba desktopové stavy. |
| 28. 12. 2026 | Etapa 2.6 | Glass Circuit ověřen v grafickém Chromu ve všech pěti motivech. Snímky obou desktopových stavů. Šířky 320, 375, 768, 769, 1024, 1440 a 1920 px bez vodorovného přesahu. Ověřeny hover, fokus, tooltipy, skupiny, emulovaný dotyk, posouvání, text 200 %, preference a záloha bez rozostření. Nejnižší vypočtený kontrast kontrolovaných kombinací 4,73 : 1. Bez chyb konzole. Otevřen test v dalších prohlížečích a na fyzickém telefonu. |
| 28. 12. 2026 | Etapa 2.6.1 | V grafickém Chromu zkontrolovány snímky všech pěti motivů v obou desktopových stavech, sbalené skupiny, mobilní panel a text 200 %. Při výšce okna 840 px se panel v obou šířkách zkrátil po sbalení skupin z 630 na 366 px. Hlavní obsah zůstal vysoký 768 px. |
| 28. 12. 2026 | Kontrola 2.6.1 | Šířky 320, 375, 768, 769, 1024, 1440 a 1920 px bez vodorovného přesahu. Ověřeno oddělené posouvání, poslední položka, tooltipy, hover, fokus, emulovaný dotyk a uložená minimalizace. Při běžném i pomalém načítání bez cache se měřené texty během načítání neposouvaly. Bez chyb konzole. Otevřena ruční kontrola, další prohlížeče a fyzické mobilní zařízení. |
| 28. 12. 2026 | Etapa 2.6.2 | Grafický Chrome, všech pět motivů, oba stavy panelu. Ověřen zkosený hover hlavních položek, skupin i podpoložek, zachování aktivního obrysu a viditelný fokus. |
| 28. 12. 2026 | Stav skupin | Ověřeno rozbalení, sbalení a kombinace stavů při přechodu, obnovení, vypnuté cache, pomalém připojení, restartu Chromu, změně šířky a minimalizaci. Ověřeny neplatné, chybějící a zastaralé hodnoty i blokované úložiště. První měřené snímky odpovídaly uloženému stavu. Výšky 630, 366 a 454 px při okně 1440 × 840 px. Bez chyb konzole. Otevřen test na fyzickém telefonu a v dalších prohlížečích. |
| 29. 12. 2026 | Etapa 4.4.1 | Ikony fullscreen a obou voličů i jejich hodnoty dědily barvu text. CSS nyní používá primary pro ikony funkčních tlačítek a hodnoty obou voličů. Chrome headless ověřil všech pět motivů, oba stavy fullscreen, změny jazyka a motivu bez obnovení i barvy po obnovení při 1440 a 375 px. Nedostupné tlačítko zůstalo tlumené. Bez chyb konzole. |
| 29. 12. 2026 | Etapa 4.4 | Grafický Chrome 159.0.8154.113 ověřil nativní přechod z 1427 × 807 na 1920 × 1080 px a ukončení tlačítkem. Ověřena změna jazyka a motivu, navigace, obnovení a přechod na jinou stránku. Automatizovaný Escape režim neukončil. Následná ruční kontrola fyzickou klávesou prošla při závěrečném ověření etapy 4. |
| 29. 12. 2026 | Fullscreen | Chrome a Edge 159.0.4402.78 headless ověřily nativní API, oba režimy lišty, devět šířek od 320 do 1920 px, šest jazyků, pět motivů, klávesnici, animace, návrat přes exitFullscreen a absenci klíče fullscreen v úložištích. Edge ověřil simulovaný dotyk. Chrome ověřil hover, nezávislý posuv, vypnutý JavaScript, simulovanou nedostupnost API a odmítnutí vstupu i ukončení. Bez chyb konzole. PHP 8.3.38, sedm skriptů, devět JSON, 44 společných překladových klíčů, 29 otisků SVG a git diff --check prošly. Fyzický telefon a další prohlížeče zůstávají otevřené. |
| 29. 12. 2026 | Etapa 4.3 | Chrome headless ověřil 15 kombinací efektů a motivů při šířkách 320 až 1920 px. Snímky před a po byly totožné, základní kresba viditelná a CLS 0. Při prvním pokusu s animací barvy tahu Node pulse Chrome přestal odpovídat. Po přechodu na jas a záři prošly opakované testy v Chromu a Edge. |
| 29. 12. 2026 | Časování | Výchozí pauza po intru 12 014 ms, efekt 2 002 ms, další pauza 12 007 ms. Při nastavení 1 000 a 1 300 ms naměřeno 1 005 a 1 304 ms. Šest kombinací intra a klidové fáze při nastavení 500 a 1 000 ms mělo přehrání 495 až 516 ms a pauzu 1 002 až 1 017 ms. Ověřeny hranice, neplatná a chybějící konfigurace a vypnutí jednotlivých fází. |
| 29. 12. 2026 | Ovládání 4.3 | Chrome ověřil vypnutí během pauzy i efektu, systémové omezení, přepnutí jazyka a motivu, navigaci, obnovení, BFCache, skrytí záložky a návrat. Při blokovaném sessionStorage proběhlo 14 náhodných přehrání všech tří variant bez opakování. Edge ověřil všechny tři efekty a dva navazující náhodné cykly. Statické logo bez JavaScriptu. PHP 8.3.38, JavaScript, JSON, otisk SVG a git diff --check prošly. V závěrečných bězích bez chyb konzole. Otevřená ruční kontrola a fyzické mobilní zařízení. |
| 29. 12. 2026 | Etapa 4.2 | Chrome headless ověřil obě varianty v pěti motivech při šířkách 320 až 1920 px. Zaznamenáno 31 dokončených CSS animací na průběh. Ověřeno časování, snímky fází a shoda finálního snímku se statickým logem. Bez změny rozměrů a s CLS 0. |
| 29. 12. 2026 | Konfigurace a ovládání | Chrome a Edge headless ověřily none, chybějící a neplatnou konfiguraci, délky 500, 1 000, 1 850, 2 200, 2 800 a 5 000 ms, přerušení obou variant, všechny kombinace preferencí, změnu jazyka a motivu, navigaci, obnovu a návrat z BFCache. Ověřeno statické logo bez JavaScriptu a při blokovaném sessionStorage. |
| 29. 12. 2026 | Prvotní vykreslení | Chrome ověřil samostatnou záložku a snímky při vypnuté cache, latenci 180 ms a 150 000 B/s. Výchozí D na desktopu a A na mobilní šířce, CLS 0. PHP 8.3.38, JavaScript, JSON, kontrolní otisk SVG a git diff --check prošly. CSS ověřeno v prohlížečích. Konzole bez chyb. Otevřena ruční kontrola a fyzické mobilní zařízení. |
| 29. 12. 2026 | Etapa 4.1.1 | Ruční kontrola odhalila světlý přeškrtnutý blesk. Při vypnuté volbě bez hoveru dědil barvu text. Pravidlo v portal.css nyní nastavuje primary oběma SVG funkčního tlačítka. Tah currentColor a otisky SVG zůstaly zachovány. Chrome headless ověřil oba stavy v pěti motivech při 1440 a 375 px, hover, focus-visible, změny motivu bez načtení a snímky prvního vykreslení plné lišty. Bez chyb konzole. Etapy 4.1 a 4.1.1 čekají na ruční kontrolu. |
| 29. 12. 2026 | Etapa 4.1 | Chrome 159.0.8154.113 a Edge 159.0.4402.78 headless. Ověřeny čtyři kombinace preferencí, změna systémového nastavení za běhu, přepínač myší a klávesnicí, pět motivů, šest jazyků, šířky 320 až 1920 px, oba režimy lišty, navigace, obnovení, BFCache, neplatná hodnota, výpadek úložiště a zápisu. Bez chyb konzole. |
| 29. 12. 2026 | Regrese 4.1 | Chrome obnovil volbu po restartu. Při vypnuté cache, latenci 180 ms a 150 000 B/s byl na prvním snímku přeškrtnutý blesk, správný jazyk, motiv a stav navigace. CLS 0. Ověřeny snímky obou stavů v pěti motivech, omezený pohyb v šesti jazycích, přístupný popis a záloha bez JavaScriptu. PHP 8.3.38, šest skriptů, devět JSON, 43 shodných klíčů a 28 otisků SVG prošly. Fyzický telefon, čtečka obrazovky a další prohlížeče zůstávají otevřené. |
| 29. 12. 2026 | Etapa 3.5 | PHP 8.3.38 a pět skriptů prošly kontrolou syntaxe. Devět platných JSON, šest slovníků se 42 shodnými klíči, jedinečná ID, 50 barev podle DESIGN.md a 27 ověřených otisků SVG. PHP 8.6.1 opět skončilo při startu s kódem 0xC0E90002. |
| 29. 12. 2026 | HTTP | Na izolované kopii v kořeni a pod /portal/ prošlo deset tras, 57 prostředků, odkazy, aktivní skupiny, 404 pro neplatné parametry a nepřístupnost testovaných interních cest. Podadresář používal vlastní veřejné prostředky a vstupní soubor volající společný index.php. |
| 29. 12. 2026 | Chrome 159.0.8154.113 | Headless, všech 30 kombinací, šest jazyků na deseti trasách i 404, oba voliče, tooltipy, preference, nezávislý posuv, změna orientace, šířky 320 až 1920 px, výška 210 px a základní písmo 200 %. Poslední položka navigace dosažitelná. Bez chyb konzole. |
| 29. 12. 2026 | Edge 159.0.4402.78 | Headless, plná i kompaktní lišta, klávesnice, simulovaný dotyk, navigace a preference. V obou prohlížečích potvrzena podpora blocking="render" i skutečná obnova z BFCache bez změny a po jednotlivých změnách motivu, jazyka, panelu a skupiny. Výsledný stav správný. |
| 29. 12. 2026 | Prvotní vykreslení | Snímky Chrome a Edge při 375, 1024 a 1440 px, vypnuté cache, latenci 180 ms a 150 000 B/s. Správný první snímek nové stránky, motiv, jazyk, skupiny, lišta, logo a navigace. CLS 0 ve všech šesti měřeních. |
| 29. 12. 2026 | Přístupnost | Automatické kontroly DOM a stromu přístupnosti, názvů, fokusu, ARIA, ploch tlačítek, skryté měřicí kopie a omezení pohybu. Vizuálně zkontrolovány snímky obou nabídek v pěti motivech. Minimální kontrast aktivních textových rolí na kontrolovaných površích 4,73 : 1. Dílčí kontrola WCAG 2.2 AA. |
| 29. 12. 2026 | Chybové scénáře | Izolovaně ověřeny neplatné preference, poškozený stav skupin, blokované úložiště, chyba zápisu, chybějící a poškozené slovníky, neplatná barva, překlady jako prostý text a mobilní záloha bez JavaScriptu. Provozní kód bez úprav. |
| 29. 12. 2026 | Etapa 3.4 | Chrome headless, 30 kombinací motivů a jazyků, devět šířek 320 až 1920 px, výška 210 px, základní písmo 200 %. Ověřeno deset rolí, lokalizace, ikony, logo, navigace, skupiny, obě lišty, 404, obnovení, historie i restart. První snímky odpovídaly uloženému stavu při běžném načtení. Pro IT a Amber Terminal přechod mezi 1 139 a 1 140 px. Edge headless ověřil desktop, mobil, obnovení a BFCache. |
| 29. 12. 2026 | Výkon | Chrome, 1 440 × 800 px, CS, Amber Terminal, stránka O mně. FCP při lokálním připojení s povolenou cache 104–208 ms a bez cache 120–208 ms, po třech bězích. Při vypnuté cache a latenci 180 ms, 150 000 B/s oběma směry 1 488–1 524 ms ve třech bězích. Při 220 ms a 40 000 B/s oběma směry 4 792–4 840 ms ve dvou bězích. Ve všech 11 bězích CLS 0, bez změny měřených rozměrů. Resource Timing včetně dokumentu 13 požadavků a 204 645 B. |
| 29. 12. 2026 | Inicializace a písma | V prvním běhu při 180 ms skončily skripty preferences, selectors, themes, localization a layout po 1 057, 1 179, 1 180, 1 289 a 1 446 ms. FCP 1 492 ms, dokončení načítání písem 1 871 ms. Ubuntu Mono, občas Courier New pro české ě v nadpisu. Bez viditelné výměny písma. Při blokování WOFF2 fungoval Courier New. |
| 29. 12. 2026 | Omezení | Po změně preferencí na jiné stránce Chrome při obnově z BFCache zachytil starý snímek asi 7 ms před resume. Obnova při resume jej neodstranila. Na izolované kopii bez blocking="render" se zobrazila výchozí verze před inicializací, CLS 0,109. Pro etapu 3.5 zůstává ověření cílových prohlížečů a rozhodnutí o strategii. Firefox nebyl dostupný. Fyzický telefon a skutečný zoom 200 % nebyly ověřeny. |
| 29. 12. 2026 | Záložní režim | Bez JavaScriptu při 320 px přesah na 966 px a hlavní obsah 48 px. Doplněna pravidla noscript v includes/layout.php. Po opravě při 320 px obsah 305 px bez přesahu. Znovu ověřeny šířky 320, 375, 768, 769 a 1 440 px a všech 30 kombinací se skripty. Ověřeny neplatné preference, blokované úložiště, poškozené slovníky a motiv. PHP 8.3.38, JavaScript, devět JSON a git diff --check prošly. PHP 8.6.1 skončilo při startu s kódem 0xC0E90002. |
| 29. 12. 2026 | Etapa 3.3.1 | Šest slovníků má celkem 9 899 B. HTTP odpověď index.php vzrostla z 39 515 na 50 401 B. Při místní kompresi gzip vzrostla z 6 537 na 8 328 B. PHP 8.3.38, JavaScript a devět JSON prošly kontrolou. |
| 29. 12. 2026 | První vykreslení | Chrome headless, vypnutá cache, latence 180 ms. Ve 24 záznamech pro šest jazyků při otevření, obnovení, přechodu a návratu historií první snímek nové stránky odpovídal zvolenému jazyku, motivu a rozložení. Bez mezisnímku ve slovenštině, posunu lišty, změny výšky navigace nebo požadavku na jazykový soubor. |
| 29. 12. 2026 | Regrese 3.3.1 | Prošlo 30 kombinací jazyků a motivů, devět šířek od 320 do 1920 px, oba režimy lišty, minimalizace, skupiny, popisky a nezávislé preference. Na izolované kopii ověřeny chybějící a poškozené soubory, neplatné hodnoty, nedostupné úložiště, chyba zápisu a vypnutý JavaScript. Bez chyb konzole. Otevřená zůstává kontrola v dalších prohlížečích. |
| 29. 12. 2026 | Etapa 3.3 | Syntaxe PHP 8.3.38 a JavaScriptu v pořádku. Devět platných JSON, šest slovníků UTF-8 se 42 shodnými neprázdnými textovými klíči včetně ui.pageNotFound. HTTP v kořeni a pod /portal/ na izolované kopii ověřilo všech šest souborů. PHP 8.6.1 skončilo při spuštění s kódem 0xC0E90002. |
| 29. 12. 2026 | Chrome headless | Ověřeno šest jazyků na deseti trasách a 404, 30 kombinací s motivy, názvy, titulky, atributy, tooltipy, placeholdery, stav skupin, mobilní navigace a nezávislé preference. Bez chyb konzole. Prošly šířky 320, 375, 480, 768, 769, 1024, 1280, 1440 a 1920 px, výška 210 px a základní písmo 200 %. |
| 29. 12. 2026 | Lokalizace | Ověřeny rychlé volby, opakování po chybě, poškozený JSON, chybějící a neplatné hodnoty, blokovaný soubor, neplatné ID, výpadek úložiště i zápisu, obnova, historie, klávesnice a simulovaný dotyk. |
| 29. 12. 2026 | Prvotní vykreslení | Při vypnuté cache a simulované latenci 180 ms se v jednom běhu EN, ES, IT a HR aplikovaly po prvním viditelném vykreslení. CS se aplikovala před ním. Lišta zůstala vysoká 72 px. Problém se následně řešil v etapě 3.3.1. Pro etapu 3.5 zůstává kontrola dalších prohlížečů a fyzického zařízení. |
| 29. 12. 2026 | Etapa 3.2 | PHP 8.3.38, JavaScript a devět JSON prošly kontrolou. HTTP v kořeni a pod /portal/ na izolované kopii ověřilo prostředky. Neplatná paleta byla vyřazena. Chybějící nebo poškozený soubor a neplatný výchozí motiv aktivovaly CSS zálohu. PHP 8.6.1 selhalo při spuštění s kódem 0xC0E90002. |
| 29. 12. 2026 | Chrome headless | Ověřeno pět motivů, deset rolí, logo, barva obvodů, cesta favicony, vzorky, označení a názvy. Bez chyb konzole. Ověřeny klávesnice, simulovaný dotyk, hover, fokus, zavírání, změna šířky, mobilní navigace, minimalizace a stav skupiny. Prošly šířky 320, 375, 480, 768, 769, 1024, 1280, 1440 a 1920 px, výška 210 px a základní písmo 200 %. |
| 29. 12. 2026 | Obnova motivu | Ověřeno obnovení stránky, přechod a historie, neplatné ID, blokované úložiště a chyba zápisu. První requestAnimationFrame při vypnuté cache a zpomalené síti zachytil správnou primární barvu všech pěti motivů. Pro etapu 3.4 zůstává otevřeno vizuální ověření prvního vykreslení v dalších prohlížečích a společná stabilizace s jazykem a rozložením. |
| 29. 12. 2026 | Etapa 3.1 | Syntaxe PHP 8.3.38 a 8.6.1 a JavaScriptu, platnost JSON a pořadí skriptů v kořeni a s prefixem /portal/ v CLI. Ověřena validace ID, booleanů, objektu skupin, chybějících a poškozených údajů. Při blokovaném úložišti a chybě zápisu navigace fungovala. |
| 29. 12. 2026 | Grafický Chrome | Ověřeny přechody, obnovení, návrat z mezipaměti historie a restart prohlížeče, oba stavy panelu, smíšené skupiny, mobilní nabídka a klávesnicový fokus. Šířky 320, 375, 768, 769, 1024, 1440 a 1920 px bez přesahu. Pomalé připojení bez cache zachovalo stav od prvního měřeného snímku. Bez zápisů při inicializaci a změně režimu. Bez chyb konzole. Otevřeny další prohlížeče, fyzické mobilní zařízení a HTTP v podadresáři. |
| 2. 1. 2027 | Závěrečná ruční kontrola etapy 4 | Uživatel úspěšně ověřil ukončení režimu celé obrazovky klávesou Escape, skutečný zoom prohlížeče 200 % a všechny tři platební QR kódy v dialogu SUPPORT (EUR, CZK a BTC LN). |

## 8. Historie změn a aktualizace stavu

| Datum | Etapa / změna | Výsledek |
| --- | --- | --- |
| 25. 12. 2026 | Výchozí evidence projektu | Vytvořen STATUS.md na základě aktuální projektové dokumentace a dostupných podkladů. |
| 26. 12. 2026 | Etapa 1.1 a schválení etapy 1.2 | Zaznamenán audit Codexu a schválená architektura; ruční opravy JSON oznámeny uživatelem, kontrola zbývá. |
| 27. 12. 2026 | Etapa 1.2 | Implementována kostra portálu. Navržený commit Implement PHP portal skeleton and public document root. |
| 27. 12. 2026 | Závěrečná kontrola 1.2 | Aktualizovány README.md a STATUS.md. Uživatel schválil výsledky kontroly a dokončení etapy 1.2. Etapa 2 je plánována. |
| 27. 12. 2026 | Etapa 2.1 | Implementovány a ověřeny základy designového systému. Čeká na schválení uživatelem. |
| 27. 12. 2026 | Etapa 2.2 | Uživatel schválil etapu 2.1 a požadavky 2.2-A až 2.2-F. Layout byl implementován a otestován. Čeká na kontrolu uživatele. |
| 28. 12. 2026 | Etapa 2.3 | Schválena etapa 2.2. Implementována a otestována obsahová struktura, čeká na schválení uživatelem. |
| 28. 12. 2026 | Etapa 2.4 | Uživatel schválil etapu 2.3. Horní lišta a systém ikon implementovány a otestovány, čekají na schválení. |
| 28. 12. 2026 | Etapa 2.4.1 | Ruční kontrola etapy 2.4 a commit 877fa2c. Po neúspěšném prvním pokusu upraveno vykreslení společného rozložení a ukládání stavu panelu. Otevřena ruční kontrola opravy a test na skutečném mobilním zařízení. |
| 28. 12. 2026 | Etapa 2.5 | Uživatel schválil etapu 2.4.1 a provedl commit 90af703. Obarvení loga implementováno, čeká na ruční kontrolu a schválení. |
| 28. 12. 2026 | Etapy 2.5.1 a 2.6 | Ruční kontrola etapy 2.5 potvrdila obarvení loga. Doplněna favicon, stabilizace typografie a Glass Circuit. Čeká na závěrečnou kontrolu. |
| 28. 12. 2026 | Etapa 2.6.1 | Původní vzhled 2.6 uživatel neschválil. Podle předlohy upraveny sklo, obvody, aktivní položka, spojnice a výška panelu. Čeká na ruční vizuální kontrolu. |
| 28. 12. 2026 | Etapa 2.6.2 | Schválen vzhled a výška panelu 2.6.1. Doplněn zkosený hover a ukládání stavu skupin. Čeká na závěrečnou ruční kontrolu. |
| 28. 12. 2026 | Závěrečné schválení etapy 2 | Uživatel schválil etapu 2 jako celek včetně úprav 2.6.2. Následující plánovanou etapou je etapa 3. |
| 29. 12. 2026 | Etapa 3.1 | Ověřen commit etapy 2 (6ea7ccb). Uživatel schválil body 3-A až 3-G. Správa preferencí implementována a otestována, čeká na schválení. |
| 29. 12. 2026 | Etapa 3.2 | Uživatel schválil etapu 3.1 a variantu A – Kompaktní. Ověřen commit 4dfa1b6. Implementováno přepínání motivů v obou režimech lišty. Čeká na ruční kontrolu a schválení. |
| 29. 12. 2026 | Etapa 3.3 | Uživatel schválil etapu 3.2 a kompaktní podobu jazykové nabídky. Ověřen commit bf87ee6. Lokalizace implementována, čeká na ruční kontrolu a schválení. |
| 29. 12. 2026 | Etapa 3.3.1 | Po ruční kontrole etapy 3.3 byla opravena opožděná aplikace překladu. Obě etapy čekají na společné schválení a commit. |
| 29. 12. 2026 | Etapa 3.4 | Schváleny etapy 3.3 a 3.3.1, ověřen commit 00cabbd. Dokončen audit prvotního vykreslení a oprava mobilního rozložení bez JavaScriptu. Čeká na závěrečnou kontrolu a rozhodnutí uživatele. |
| 29. 12. 2026 | Etapa 3.5 | Uživatel schválil etapu 3.4, commit 6d5c9b9. Dokončena integrační kontrola, aktualizovány README.md, TECHNICAL.md a STATUS.md. Etapa 3 čeká na závěrečné schválení. |
| 29. 12. 2026 | Etapa 4.1 | Uživatel schválil etapu 3, ověřen commit f09aefa, a rozhodnutí 4-A až 4-I. Centrální správa animací implementována. Čeká na ruční kontrolu a schválení. |
| 29. 12. 2026 | Etapa 4.2 | Uživatel schválil etapy 4.1 a 4.1.1, ověřen commit 50a57c1. Schválena rozhodnutí 4.2-A až 4.2-H. Obě úvodní varianty implementovány, čekají na ruční kontrolu. |
| 29. 12. 2026 | Etapa 4.3 | Uživatel schválil etapu 4.2, ověřen commit fc0344b, a rozhodnutí 4.3-A až 4.3-J. Klidové animace jsou implementované a čekají na ruční kontrolu. |
| 29. 12. 2026 | Etapa 4.4 | Uživatel schválil etapu 4.3, ověřen commit 7950b35. Režim celé obrazovky je implementovaný a čeká na ruční kontrolu. |
| 29. 12. 2026 | Etapa 4.4.1 | Uživatel schválil etapu 4.4, ověřen commit 09dbb5d. Barevnost ovládacích prvků opravena, čeká na ruční kontrolu. |
| 2. 1. 2027 | Závěrečné schválení etapy 4 | Uživatel schválil etapy 4.6 a 4.6.1 i celou etapu 4. Mobilní test odložen do etapy 7 po nasazení na webhosting. Následuje plánovaná etapa 5. |

Po každé dokončené etapě aktualizovat příslušné stavy, výsledky kontrol, otevřené body a nejbližší kroky. Do historie stručně zapsat datum a výsledek etapy. Je-li znám a ověřen konkrétní commit, lze doplnit jeho identifikátor; nevymýšlet jej.

Schválené změny požadavků, designu a technického řešení zároveň promítnout do příslušného referenčního dokumentu podle AGENTS.md. STATUS.md má zůstat přehledným pracovním záznamem, nikoli kopií všech projektových specifikací.
