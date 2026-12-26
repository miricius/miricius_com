# miricius – aktuální stav projektu

**Poslední aktualizace:** 25. 12. 2026  
**Aktuální fáze:** příprava projektu a podkladů pro první implementační etapu.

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

## 2. Aktuální výchozí stav

Projekt má připravenou základní specifikaci, pravidla spolupráce, designový systém a technické zásady. Byly vytvořeny podklady pro logo, konfiguraci a lokalizaci.

Skutečný obsah lokálního Git repozitáře, jeho historie, nasazení na hostingu ani funkční web nebyly při vytvoření tohoto dokumentu ověřeny. Proto zde žádná provozní funkce není označena za implementovanou či funkčně otestovanou. Před první etapou má Codex tento stav porovnat s repozitářem a upravit evidenci podle skutečnosti.

### 2.1 Projektová dokumentace

| Dokument | Stav | Poznámka |
| --- | --- | --- |
| AGENTS.md | Připraveno | Pravidla spolupráce, rozsah změn, kontrola kvality a Git workflow. |
| PROJECT.md | Připraveno | Cíle, navigace, funkční požadavky a rozsah projektu. |
| DESIGN.md | Připraveno | Vizuální identita, pět motivů, typografie, komponenty a animace. |
| TECHNICAL.md | Připraveno | Technické zásady, schválená a otevřená rozhodnutí. |
| STATUS.md | Připraveno | První výchozí záznam stavu a návrh etap. |

Umístění v repozitáři určuje AGENTS.md: AGENTS.md v kořeni, ostatní čtyři dokumenty v adresáři `source_files/`. Aktuálnost kopií v lokálním repozitáři a ve zdrojích cloudového projektu ověřit před použitím.

### 2.2 Připravené podklady a datové soubory

Cesty v tabulce představují cílové umístění podle projektové dokumentace, nikoli ověřený obsah lokálního repozitáře.

| Podklad | Stav | Co zbývá |
| --- | --- | --- |
| `img/logo.svg` | Připraveno | Ověřit lokální dostupnost, vykreslení a přizpůsobení motivům. |
| `img/logo-m.svg` | Připraveno | Ověřit lokální dostupnost a použití jako favicon. |
| `data/config.json` | Připraveno | Ověřit aktuální verzi v repozitáři; zapojit načítání a validaci. |
| `data/lang/sk.json`, `cs.json`, `en.json`, `es.json`, `it.json`, `hr.json` | Připraveno | Porovnat všechny klíče, překlady a kompatibilitu s konfigurací. |
| `data/navigation.json` | Neověřeno | Prověřit existenci a soulad s PROJECT.md; případně vytvořit. |
| `data/themes.json` | Neověřeno | Prověřit existenci a soulad s DESIGN.md; případně vytvořit. |
| Lokální SVG ikony | Neověřeno | Evidovat existující ikony a doplnit chybějící podle schváleného řešení. |
| `img/donate_LN.webp` | Neověřeno | Ověřit dostupnost skutečného platebního QR obrázku před aktivací funkce SUPPORT. |

Existence souborů obou log a šesti jazykových variant byla doložena v cloudovém úložišti. Při vytvoření tohoto dokumentu byla zkontrolována syntaktická platnost dostupných kopií config.json, es.json, it.json a hr.json. Kontrola všech překladových klíčů, obrazových podkladů a funkčnosti načítání zatím neproběhla.

### 2.3 Stav funkčních částí

| Oblast | Stav realizace evidovaný k 25. 12. 2026 |
| --- | --- |
| Společná kostra portálu a směrování | Neověřeno; způsob realizace je předmětem otevřeného rozhodnutí. |
| Horní lišta a levá navigace | Neověřeno; zadání a konfigurace jsou připraveny. |
| Responzivní rozložení | Neověřeno; pravidla stanovuje DESIGN.md. |
| Barevné motivy a lokalizace | Neověřeno; specifikace a část datových podkladů jsou připraveny. |
| Preference, animace, fullscreen | Neověřeno; požadavky a technické zásady jsou stanoveny. |
| SUPPORT, GitHub a e-mail | Neověřeno; definice prvků jsou v konfiguraci. |
| Oblíbené položky a fulltextové vyhledávání | Plánováno; konkrétní funkcionalitu je nutné upřesnit. |
| Nastavení | Záměrně neaktivní podle PROJECT.md; budoucí rozsah není stanoven. |
| Obsah tematických stránek, aplikace, hry a nástroje | Plánováno; konkrétní rozsah bude řešen postupně. |
| Testování a produkční nasazení | Neověřeno. |

## 3. Schválená rozhodnutí

Závazné podrobnosti zůstávají v příslušných dokumentech. Tento přehled slouží pro rychlou orientaci v aktuálním stavu:

- **PROJECT.md:** osobní rozšiřitelný webový portál miricius; společné rozhraní s horní lištou a levou navigací; HTML, CSS, JavaScript, PHP a JSON bez frameworků; přístup bez registrace; podpora šesti jazyků se slovenštinou jako výchozím a záložním jazykem.
- **DESIGN.md:** technologická a hackerská estetika, vlastní loga, pět tmavých barevných motivů v pořadí Ice Blue (výchozí), Neon Green, Amber Terminal, Ultraviolet a Signal Red; Ubuntu Mono jako primární písmo.
- **TECHNICAL.md, bod 4:** používat lokálně uložené SVG ikony, nikoli načítání ikon z externích CDN při běhu portálu.
- **TECHNICAL.md, bod 5:** preference návštěvníka ukládat pomocí localStorage; podrobnou strukturu oblíbených položek upřesnit při jejich realizaci.
- **AGENTS.md:** postupná realizace, kontrola rozsahu změn, správa dokumentace a schvalování commitů a pushů.

Výše uvedená rozhodnutí stanovují cílový stav, nikoli potvrzení hotové implementace.

## 4. Otevřené otázky

Technická rozhodnutí jsou vedena v kapitole 14 TECHNICAL.md. Zachovávají se původní čísla bodů, aby bylo možné sledovat jejich schvalování bez duplicitních specifikací.

| Bod | Otázka | Nejbližší okamžik rozhodnutí |
| --- | --- | --- |
| 1 | Směrování a způsob sestavení stránek; návrhem jsou samostatné PHP stránky se sdílenými částmi. | Před vytvořením základní kostry. |
| 2 | Konečná struktura adresářů, rozdělení načítání JSON mezi PHP a JS, základní veřejná cesta. | Před vytvořením základní kostry. |
| 3 | CSS konvence, obarvení loga, animace a hosting písem. | Při realizaci designu a loga. |
| 6 | Integrace aplikací a her; iframe je zatím návrh. | Před integrací prvního projektu. |
| 7 | Podporovaná verze PHP, hosting a nasazení. | PHP před implementací serverové části, hosting před publikováním. |
| 8 | Fulltextové vyhledávání a chování budoucích funkcí. | Před realizací dané funkce. |

Dále není stanoven finální obsah úvodní stránky, detailní obsah tematických stránek, seznam aplikací a her, rozsah překladů autorského obsahu ani budoucí funkce nastavení. Tyto otázky se neřeší všechny předem, ale v etapách, které je potřebují.

## 5. Návrh etap realizace

Níže je návrh posloupnosti prací, nikoli automatické schválení všech úkolů. Jednotlivé etapy lze rozdělit na menší samostatně kontrolovatelné úpravy.

| Etapa | Náplň | Stav |
| --- | --- | --- |
| 0 | Příprava a sjednocení dokumentace a podkladů. | Podklady připraveny; ověření repozitáře zbývá. |
| 1 | Kontrola repozitáře, schválení základní architektury a vytvoření základní kostry portálu. | Navrženo jako nejbližší etapa. |
| 2 | Designový systém, layout, loga, lokální ikony, navigace, responzivita. | Plánováno. |
| 3 | Načítání konfigurace, lokalizace, motivy a ukládání preferencí. | Plánováno; základní načítání dat může být součástí dřívější etapy. |
| 4 | Interaktivní prvky horní lišty, animace a dostupné funkce; neaktivní nebo neschválené funkce nepředstírat. | Plánováno. |
| 5 | Úvodní stránka a postupná realizace tematických stránek. | Plánováno. |
| 6 | Samostatné aplikace, hry, nástroje a rozšířené funkce portálu. | Plánováno. |
| 7 | Integrační kontroly a příprava produkčního nasazení. | Plánováno; průběžné testy probíhají v každé etapě. |

## 6. Nejbližší kroky

- [ ] Uložit aktuální dokumentaci do lokálního repozitáře a aktualizovat její kopie ve zdrojích cloudového projektu.
- [ ] Nechat Codex zkontrolovat Git stav, existující soubory a skutečný stav implementace bez nevyžádaných úprav.
- [ ] Potvrdit technická rozhodnutí 1 a 2 a ověřit potřebnou verzi PHP (bod 7).
- [ ] Upřesnit rozsah etapy 1 podle nálezu v repozitáři.
- [ ] Připravit samostatný prompt pro Codex k realizaci schválené etapy 1.
- [ ] Po realizaci provést odpovídající kontroly, aktualizovat tento soubor a navrhnout commit podle AGENTS.md.

## 7. Kontroly a evidované výsledky

| Datum | Kontrola | Výsledek |
| --- | --- | --- |
| 25. 12. 2026 | Soulad aktuálních projektových dokumentů v základních bodech: výchozí motiv, jazyky, adresář jazyků, otevřená rozhodnutí. | Přehled v STATUS.md odpovídá dostupným dokumentům. |
| 25. 12. 2026 | Syntaktická platnost dostupných config.json, es.json, it.json a hr.json. | Vyhovuje; nejedná se o ověření provozních souborů v repozitáři. |
| 25. 12. 2026 | Funkční testy, prohlížeč, responzivita, přístupnost, Git a hosting. | Neprovedeno; provozní implementace nebyla k dispozici k ověření. |

Při dalších etapách zaznamenat pouze skutečně provedené kontroly, jejich výsledek a omezení. Nevyhovující nebo neprovedenou kontrolu vést jako otevřený bod do jejího vyřešení.

## 8. Historie změn a aktualizace stavu

| Datum | Etapa / změna | Výsledek |
| --- | --- | --- |
| 25. 12. 2026 | Výchozí evidence projektu | Vytvořen STATUS.md na základě aktuální projektové dokumentace a dostupných podkladů. |

Po každé dokončené etapě aktualizovat příslušné stavy, výsledky kontrol, otevřené body a nejbližší kroky. Do historie stručně zapsat datum a výsledek etapy. Je-li znám a ověřen konkrétní commit, lze doplnit jeho identifikátor; nevymýšlet jej.

Schválené změny požadavků, designu a technického řešení zároveň promítnout do příslušného referenčního dokumentu podle AGENTS.md. STATUS.md má zůstat přehledným pracovním záznamem, nikoli kopií všech projektových specifikací.
