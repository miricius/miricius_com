# miricius – popis projektu, cíle a požadavky

## 1. Základní informace

- **Název projektu:** miricius
- **Pracovní označení projektu:** miricius_com
- **Typ projektu:** osobní webový portál
- **Autor a správce:** miricius
- **Výchozí jazyk:** slovenština
- **Další podporované jazyky:** čeština, angličtina, španělština, italština a chorvatština

Název značky se ve všech výstupech zapisuje malými písmeny: `miricius`.

## 2. Popis projektu

miricius je osobní webový portál, který má sloužit jako centrální místo pro prezentaci, publikování a používání vlastní tvorby autora. Nebude se jednat pouze o klasickou osobní prezentační stránku nebo statické portfolio, ale o dlouhodobě rozvíjený web s různými tematickými sekcemi, funkčními webovými aplikacemi, hrami, investičním obsahem, jazykovými materiály a praktickými nástroji.

Jednotlivé části portálu budou vznikat postupně. Web má poskytovat jednotné prostředí a navigaci, ve kterých bude možné zpřístupňovat také samostatné projekty, aniž by bylo nutné pokaždé měnit základní strukturu portálu.

## 3. Cíle projektu

1. Vytvořit osobní značku a jednotnou veřejnou prezentaci autora pod názvem miricius.
2. Shromáždit vlastní projekty, aplikace, hry, materiály a nástroje na jednom přehledném místě.
3. Umožnit návštěvníkům nejen prohlížet prezentovaný obsah, ale také používat funkční webové aplikace a hrát hry.
4. Vytvořit prostředí pro publikování vlastních analýz akcií, firemních reportů a materiálů pro studium jazyků.
5. Poskytnout konzistentní uživatelské prostředí napříč jednotlivými sekcemi a umožnit přizpůsobení vzhledu i jazyka.
6. Zajistit jednoduchou správu obsahu, dlouhodobou udržovatelnost a možnost postupného rozšiřování webu bez závislosti na aplikačních frameworcích.
7. Umožnit dobrovolnou finanční podporu autorovy tvorby.

## 4. Cíloví uživatelé

Web je určen autorovi samotnému i veřejným návštěvníkům, kteří se zajímají o jeho tvorbu, webové aplikace a hry, investování, studium jazyků nebo praktické online nástroje.

Přístup k portálu nemá vyžadovat registraci, přihlášení ani vytvoření uživatelského účtu.

## 5. Obsah a hlavní navigace

Výchozí názvy položek jsou uvedeny ve slovenštině, protože ta je výchozím jazykem webu. Ostatní jazykové varianty se poskytují prostřednictvím lokalizace.

| Hlavní položka | Podpoložky | Účel |
| --- | --- | --- |
| Domov | — | Výchozí stránka a vstup do portálu. |
| O mne | — | Představení autora a jeho tvorby. |
| Web dizajn | Aplikácie, Hry | Zpřístupnění vlastních webových aplikací a her. |
| Investovanie | Analýza akcií, Reporty firiem | Publikování investičního obsahu, analýz a reportů. |
| Jazyky | Angličtina, Chorvátčina | Materiály a pomůcky související se studiem jazyků. |
| Nástroje | — | Praktické online nástroje. |
| Kontakt | — | Kontaktní informace a možnosti spojení s autorem. |

Navigace musí podporovat hierarchii hlavních položek a podpoložek. Struktura, pořadí a vlastnosti položek (identifikátor, klíč překladového textu, ikona, odkaz a případné podpoložky) se spravují v souboru `data/navigation.json`. Názvy se načítají z jazykových souborů JSON podle klíče `labelKey` a zvoleného jazyka. HTML navigace se generuje dynamicky z těchto dat; konkrétní položky se nezapisují napevno do HTML. Přidání či změna položky tak nevyžaduje ruční přepis navigačního HTML na jednotlivých stránkách.

Konkrétní obsah, funkce a finální podoba jednotlivých tematických stránek se budou navrhovat postupně.

## 6. Funkční požadavky

### 6.1 Společné rozhraní webu

- Fixní horní lišta s logem vlevo a ovládacími prvky vpravo.
- Levá navigační lišta s ikonami a textovými popisky.
- Možnost minimalizovat levou navigaci tak, aby zůstaly pouze ikony.
- Rozbalovací skupiny navigace pro sekce s podpoložkami.
- Hlavní obsahová oblast pro vybranou stránku, nástroj nebo projekt.
- Responzivní rozložení použitelné na počítačích, tabletech i mobilních telefonech; navigace se musí přizpůsobit menším displejům.
- Jednotný vzhled a konzistentní chování společných prvků napříč portálem.

### 6.2 Prvky horní lišty

Schválená konfigurace rozhraní počítá s těmito funkcemi:

| Prvek | Požadovaná funkce |
| --- | --- |
| GitHub | Odkaz na veřejné repozitáře autora. |
| Animace | Zapnutí a vypnutí animací webu. |
| Celá obrazovka | Přepnutí do režimu celé obrazovky a zpět. |
| Oblíbené | Přístup k oblíbeným položkám návštěvníka. |
| Nastavení | Prvek připravený na budoucí funkce; zatím neaktivní. |
| SUPPORT | Otevření nabídky dobrovolné podpory s viditelným textem SUPPORT. |
| E-mail | Aktivní kontaktní odkaz `mailto:miricius@miricius.com`. |
| Jazyk | Přepínání slovenštiny, češtiny, angličtiny, španělštiny, italštiny a chorvatštiny. |
| Barevný motiv | Volba dostupného barevného motivu. |
| Vyhledávání | Fulltextové vyhledávání v obsahu portálu, umístěné vpravo. |

Rozsah indexovaného obsahu, konkrétní chování vyhledávání, oblíbených položek a budoucích nastavení se upřesní při jejich implementaci.

### 6.3 Vícejazyčné prostředí

- Slovenština (SK) je výchozím a záložním jazykem.
- Další podporované jazyky: čeština (CS), angličtina (EN), španělština (ES), italština (IT) a chorvatština (HR).
- Jazykové soubory: `data/lang/sk.json`, `cs.json`, `en.json`, `es.json`, `it.json` a `hr.json` (v témže adresáři).
- Návštěvník má možnost zvolit jazyk pomocí horní lišty.
- Texty uživatelského rozhraní se mají načítat z oddělených jazykových souborů JSON, nikoli pevně zapisovat na více míst v kódu.
- Rozsah překladu autorského obsahu v jednotlivých tematických sekcích bude řešen při jejich tvorbě.

### 6.4 Barevné motivy a vizuální identita

- Moderní tmavé rozhraní inspirované technologiemi, hackerskou estetikou a terminály.
- Výchozí motiv Ice Blue; další připravené varianty Neon Green, Amber Terminal, Ultraviolet a Signal Red.
- Návštěvník může motiv měnit v horní liště.
- Značka má vlastní hlavní logo `img/logo.svg` a kompaktní variantu s písmenem m `img/logo-m.svg`.
- Jako favicon se používá samostatná varianta D v souboru `img/favicon.svg`.
- Animace loga má mít úvodní fázi a následnou klidovou animaci.
- Animace lze vypnout.

Přesné barvy, typografie, pravidla komponent a detaily animací budou popsány v dokumentu DESIGN.md.

### 6.5 Preference návštěvníka

Bez nutnosti účtu má být možné zachovat lokální preference návštěvníka:

- zvolený jazyk,
- zvolený barevný motiv,
- stav minimalizace navigace,
- zapnutí nebo vypnutí animací,
- uložené oblíbené položky.

Výchozí stav počítá s rozbalenou navigací a zapnutými animacemi. Preference se ukládají lokálně v prohlížeči; synchronizace mezi zařízeními není součástí aktuální dohody.

### 6.6 Aplikace a hry

- Aplikace a hry mají být skutečně funkční a mohou obsahovat dynamické chování.
- Jednotlivé projekty mají být vytvářeny jako samostatné celky ve vlastních adresářích a repozitářích.
- Portál má umožnit zobrazit samostatnou aplikaci nebo hru uvnitř své obsahové oblasti (v samostatném okně) při zachování společného prostředí webu.
- Přidávání dalších projektů má být možné bez zásadního přepracování portálu.

Technický způsob integrace projektů, jejich datová rozhraní a případná omezení budou upřesněny v TECHNICAL.md a v dokumentaci konkrétních projektů.

### 6.7 Dobrovolná podpora tvorby

- Podpora autora je dobrovolná a není podmínkou používání webu.
- SUPPORT otevře modální dialog z plné lišty nebo nabídky tří teček. Carousel nabízí bankovní platbu v EUR a CZK a Bitcoin Lightning Network. Při každém otevření se použije výchozí metoda z konfigurace, původně EUR.
- Návštěvník přepíná metody šipkami, klávesnicí, dotykem nebo výběrem názvu. Každá položka má lokalizovaný nadpis, QR obrázek a instrukci. Při chybě se zobrazí informace o nedostupnosti a ostatní metody zůstanou dostupné.
- Portál zobrazuje dodané QR obrázky. Platbu provádí návštěvník ve své aplikaci.

## 7. Základní požadavky na realizaci

- Web se vytváří pomocí HTML, CSS, JavaScriptu a PHP bez použití frameworků.
- Struktura a konfigurace portálu mají být pokud možno odděleny od jeho zobrazení a programové logiky.
- Navigace, motivy, jazykové soubory a další konfigurovatelné údaje mají být spravovány pomocí JSON.
- Společné prvky portálu mají být opakovaně použitelné.
- Web musí být responzivní, přehledný a rozšiřitelný.
- Při doplňování funkcí má být zachována kompatibilita se schválenou strukturou a vizuální identitou.

Jako obecné kvalitativní cíle je vhodné sledovat také přístupnost, čitelnost, výkon a bezpečné zacházení s daty. Konkrétní implementační pravidla se stanoví v TECHNICAL.md.

## 8. Rozsah a postupný rozvoj

Projekt má být realizován postupně, nikoli jako jednorázově dokončený web se všemi funkcemi.

Základ tvoří společné rozhraní portálu, navigace, identita značky, konfigurace, motivy a lokalizace. Na tento základ se budou postupně navazovat jednotlivé tematické stránky, aplikace, hry, nástroje a další funkce.

Není zatím stanoveno finální znění úvodní stránky, detailní obsah všech sekcí, kompletní seznam aplikací a her, konkrétní způsob implementace vyhledávání ani budoucích nastavení. Tyto otázky nejsou považovány za schválená rozhodnutí a budou řešeny samostatně. Aktuální stav realizace a další kroky budou evidovány v STATUS.md.

## 9. Projektová dokumentace

| Soubor | Účel |
| --- | --- |
| PROJECT.md | Popis projektu, cíle, rozsah a funkční požadavky. |
| AGENTS.md | Pravidla spolupráce s AI a pokyny pro práci na projektu. |
| DESIGN.md | Vizuální identita, barvy, typografie, komponenty a animace. |
| TECHNICAL.md | Technologické řešení, adresářová struktura a pravidla kódování. |
| STATUS.md | Aktuální stav, schválená rozhodnutí, otevřené otázky a další kroky. |

Názvy všech pěti dokumentačních souborů se zapisují velkými písmeny (např. `PROJECT.md`). Názvy provozních souborů webu, včetně souborů JSON, zachovávají stávající konvenci.

Tento dokument tvoří dlouhodobý referenční základ projektu. Nejedná se o evidenci toho, které funkce již byly implementovány. Podrobnosti řešené v ostatních dokumentech zde není potřeba duplikovat.

Při schválené změně cílů nebo požadavků projektu má být tento dokument aktualizován tak, aby odpovídal aktuální dohodě.
