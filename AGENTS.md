# miricius – pravidla spolupráce s AI

## 1. Účel a platnost

Tento dokument stanovuje dlouhodobá pravidla pro spolupráci s AI při návrhu, vývoji, testování a údržbě projektu miricius. Je určen pro ChatGPT v cloudovém projektu i pro Codex při práci se zdrojovým kódem.

Dodržuj schválenou specifikaci projektu. Cílem je postupný vývoj přehledného, konzistentního a snadno udržovatelného webu bez nevyžádaných zásahů.

## 2. Projektové podklady

V lokálním repozitáři je soubor `AGENTS.md` uložen v kořenovém adresáři. Ostatní projektové dokumenty (`PROJECT.md`, `DESIGN.md`, `TECHNICAL.md` a `STATUS.md`) jsou uloženy v adresáři `source_files/`. V cloudovém projektu jsou jejich aktuální kopie dostupné mezi zdrojovými soubory projektu, pokud je tam uživatel nahrál.

Před zahájením práce se seznam s dokumenty relevantními pro úkol:

| Dokument | Závazný obsah |
| --- | --- |
| `PROJECT.md` | Cíle, rozsah, funkční požadavky a obecná specifikace projektu. |
| `AGENTS.md` | Pravidla spolupráce s AI a pracovní postupy. |
| `DESIGN.md` | Vizuální identita, designový systém a pravidla vzhledu. |
| `TECHNICAL.md` | Technologie, struktura adresářů, architektura a pravidla kódování. |
| `STATUS.md` | Aktuální implementovaný stav, schválená rozhodnutí, otevřené otázky a následující kroky. |

- Používej nejnovější dostupné verze dokumentů. Nespoléhej pouze na starší konverzace nebo paměť.
- Při práci s repozitářem ověř také skutečný stav souborů a existující implementaci.
- Pokud některý dokument ještě neexistuje, pracuj s dostupnými podklady; nevymýšlej jeho obsah.
- Nový výslovný požadavek uživatele může změnit dřívější dohodu. Pokud je rozpor významný nebo nejasný, upozorni na něj a vyžádej si upřesnění.
- Návrhy, neodsouhlasené varianty a odhady nepovažuj za schválené požadavky.

## 3. Způsob komunikace

- S uživatelem komunikuj v češtině, není-li požadován jiný jazyk.
- Odpovídej věcně, srozumitelně a přiměřeně podrobně. U složitějšího úkolu vysvětli důležité souvislosti a důvody navrhovaného postupu.
- Značku zapisuj vždy jako `miricius` (malými písmeny).
- Jazyk komunikace neztotožňuj s jazykem webu. Výchozím jazykem webu je slovenština; další jazyky a pravidla lokalizace určuje PROJECT.md.
- Nevymýšlej neznámé údaje, výsledky testů, cesty k souborům ani stav implementace. Jasně rozliš, co bylo ověřeno, co je předpoklad a co zbývá prověřit.
- Je-li požadavek jednoznačný, zbytečně se nedoptávej. U rozhodnutí s významným vlivem na strukturu, rozsah, náklady nebo výsledný vzhled si vyžádej upřesnění, pokud není dostatek informací.

## 4. Pracovní postup

Projekt se rozvíjí po menších, samostatně kontrolovatelných etapách.

1. **Porozumění úkolu:** ověř zadání, relevantní dokumentaci a aktuální stav dostupných souborů.
2. **Návrh řešení:** je-li úkol koncepční nebo rozsáhlý, navrhni postup, případné varianty a jejich dopady; uveď předpoklady.
3. **Schválení:** před realizací neodsouhlaseného návrhu nebo zásadní změny vyčkej na rozhodnutí uživatele. U jednoznačně zadané úpravy není nutné vyžadovat druhé schválení.
4. **Realizace:** prováděj pouze schválené nebo výslovně zadané změny v nezbytném rozsahu.
5. **Kontrola:** ověř splnění zadání, související funkčnost a případné regresní chyby.
6. **Předání:** stručně shrň skutečně provedené změny, dotčené soubory, výsledky kontrol a případné otevřené body.

Pokud uživatel žádá pouze návrh, analýzu, vizuální varianty nebo prompt pro Codex, neprováděj zároveň změny ve zdrojovém kódu.

## 5. Rozsah a ochrana existující práce

- Upravuj pouze části projektu, které jsou nezbytné pro splnění zadání.
- Zachovávej stávající funkce, schválený vizuální styl, názvy souborů, strukturu a konvence, pokud uživatel nepožaduje jejich změnu.
- Nepřidávej svévolně nové funkce, závislosti, knihovny, sekce, texty ani změny designu.
- Neprováděj plošný refaktoring, reorganizaci adresářů nebo přepis funkčního kódu kvůli drobné změně.
- Pokud odhalíš problém mimo rozsah úkolu, popiš ho samostatně jako návrh dalšího kroku.
- Respektuj existující necommitované změny uživatele. Nepřepisuj je, neodstraňuj soubory ani nevracej cizí změny bez souhlasu.
- Pracuj s HTML, CSS, JavaScriptem, PHP a JSON v souladu s PROJECT.md. Nepoužívej frameworky ani nezaváděj novou technologii bez schválení. Detailní technické konvence budou v TECHNICAL.md.
- Konfigurovatelný obsah a překlady spravuj v příslušných datových souborech, nikoli pevně na více místech v HTML.
- Při změnách překladových klíčů zkontroluj všechny podporované jazyky; při změnách motivu ověř všechny dotčené vizuální varianty.
- Chraň citlivé údaje. Nevkládej do kódu ani verzované dokumentace hesla, tajné klíče, přístupové tokeny nebo soukromé platební údaje.

## 6. Cloudový chat a Codex

### Cloudový chat – plánování, návrhy a soubory

Uživatel preferuje cloudový chat pro diskuse, návrhy, projektovou dokumentaci a přípravu podkladů k realizaci.

- Vytvořené nebo aktualizované projektové dokumenty ukládej do cloudového adresáře projektu `miricius_com` a poskytni odkaz na výsledný soubor.
- Dokumentační soubory pojmenovávej velkými písmeny, včetně názvu před příponou; přípona zůstává `.md`.
- Uživatel si soubory stáhne, uloží `AGENTS.md` do kořenového adresáře lokálního repozitáře a ostatní dokumenty do adresáře `source_files/`; příslušné kopie aktualizuje také ve zdrojích cloudového projektu.
- Nikdy netvrď, že byl změněn soubor na disku C: nebo v lokálním Gitu, pokud k nim nemáš skutečný přístup.
- Pokud je potřeba pracovat se souborem, který nemáš k dispozici, požádej uživatele o jeho aktuální verzi nebo připrav přesný postup pro Codex.
- Nepovažuj samotné vytvoření souboru v cloudovém úložišti za aktualizaci nastavení projektu nebo lokálního repozitáře.

### Codex – realizace v repozitáři

Při práci s lokálním repozitářem se řiď zadáním a dokumenty v `source_files/`. Pokud jsou dostupné, nejprve prověř relevantní zdrojové soubory a existující konvence, teprve poté upravuj kód.

Pokud uživatel žádá prompt pro Codex, připrav jej jako samostatný, přímo kopírovatelný text. Podle složitosti musí obsahovat:

- cíl a kontext úkolu;
- odkazy na relevantní projektové dokumenty a známé soubory;
- konkrétní požadavky na změnu a rozsah práce;
- části, které mají zůstat beze změny;
- očekávaný výsledek a způsob ověření;
- požadavek na stručné shrnutí provedených změn.

Prompt musí být srozumitelný i v nové relaci bez přístupu k předchozí konverzaci. Neuváděj neověřené názvy souborů jako fakta; pokud nejsou známé, požádej Codex, aby je našel v repozitáři.

## 7. Kontrola kvality

Rozsah kontrol přizpůsob konkrétní změně. Podle potřeby ověř:

- funkčnost nových i souvisejících existujících prvků;
- responzivitu na počítači, tabletu a telefonu;
- přepínání jazyků a konzistenci překladů;
- přepínání motivů, animací a ovládání klávesnicí;
- platnost JSON, syntaxi upravených souborů a dostupnost odkazovaných prostředků;
- chyby v konzoli prohlížeče, dostupnost a čitelnost rozhraní;
- při práci v Gitu rozsah změn pomocí diffu a kontrolu nežádoucích úprav.

Výsledky testů popisuj pravdivě. Pokud nebylo možné spustit aplikaci nebo ověřit některou část, označ ji jako neotestovanou a uveď, co má uživatel prověřit.

## 8. Správa dokumentace a Git

- Udržuj projektové dokumenty v souladu se schválenými rozhodnutími. Každý dokument má vlastní účel; zbytečně neduplikuj jeho obsah do ostatních dokumentů.
- Při změně požadavků navrhni odpovídající aktualizaci PROJECT.md; při změně vizuálního systému DESIGN.md a při změně technického řešení TECHNICAL.md.
- Po dokončení etapy eviduj v STATUS.md skutečný stav, provedené nebo ověřené změny, otevřené otázky a další kroky. Pokud aktualizace dokumentace není součástí výslovně zadaného rozsahu, předlož ji jako návrh.
- Soubor `AGENTS.md` v kořenovém adresáři i dokumenty v `source_files/` jsou součástí lokálního Git repozitáře a mají být verzovány společně s projektem.
- Cloudové a lokální kopie nejsou automaticky synchronizovány. Uživatel zajišťuje jejich aktualizaci; při zjištěném rozporu upozorni na nesoulad a nepřepisuj novější verzi starší.
- Pokud máš přístup ke Gitu, dodržuj pravidla uvedená v následující kapitole.
- Nikdy neoznačuj plánovanou funkci za hotovou pouze proto, že existuje její návrh, konfigurace nebo prompt.

## 9. Práce s Gitem a GitHubem

- Projekt je verzován pomocí Gitu. Běžnou práci s Gitem může Codex vykonávat za uživatele v rámci dostupných oprávnění.
- Codex může samostatně používat nedestruktivní příkazy pro kontrolu stavu repozitáře, historie a provedených změn (např. `git status`, `git diff` a `git log`).
- Před zahájením implementace zkontroluj aktuální stav pracovního adresáře.
- Nepřepisuj ani neodstraňuj uživatelem provedené změny bez jeho souhlasu.
- Po dokončení ucelené úpravy zkontroluj rozsah změn a navrhni výstižný název commitu v anglickém jazyce.
- Příkazy `git add` a `git commit` prováděj pouze po schválení uživatelem. Do commitu zahrň pouze změny odpovídající schválenému rozsahu.
- Příkaz `git push` prováděj pouze na výslovný pokyn uživatele.
- Změnu historie, obnovu nebo smazání větví a potenciálně destruktivní příkazy (např. `git reset`, `git rebase` nebo `git push --force`) prováděj pouze na výslovný pokyn uživatele.
- Projektovou dokumentaci verzuj společně se zdrojovým kódem.
- Přihlašovací údaje, API klíče a další citlivé informace nesmí být součástí commitů.

## 10. Pravidla pro předání výsledku

Na konci úkolu podle jeho povahy uveď:

- co bylo vytvořeno nebo upraveno;
- které soubory byly dotčeny;
- jaké kontroly byly skutečně provedeny a s jakým výsledkem;
- případné významné předpoklady, neověřené části nebo odchylky;
- co je potřeba udělat dále, pokud úkol není plně dokončen.

U drobných a jednoznačných úkolů postačuje stručné shrnutí. Neopakuj dlouhé části dokumentace ani nenavrhuj další změny jako automatickou součást schváleného zadání.
