# miricius

Osobní webový portál zaměřený na vlastní tvorbu, webové aplikace, hry, investování, studium jazyků a praktické online nástroje.

**Web:** [miricius.com](https://miricius.com/)  
**Stav projektu:** V počáteční fázi vývoje.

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

## Plánované funkce

- Responzivní rozhraní se společnou horní lištou a minimalizovatelnou boční navigací.
- Dynamicky generovaná navigace a centrální konfigurace prostřednictvím JSON.
- Přepínání jazyků a barevných motivů.
- Ukládání uživatelských preferencí v prohlížeči pomocí `localStorage`.
- Fulltextové vyhledávání a oblíbené položky.
- Ovládání animací a režimu celé obrazovky.
- Integrace samostatně vyvíjených aplikací a her.
- Přístup bez registrace a uživatelského účtu.
- Dobrovolná podpora tvorby prostřednictvím Bitcoin Lightning Network.

## Použité technologie

Projekt je navržen s využitím standardních webových technologií bez aplikačních frameworků.

| Technologie | Účel |
| --- | --- |
| HTML | Struktura webu. |
| CSS | Vizuální styl, responzivita a animace. |
| JavaScript | Interaktivní prvky a klientská logika. |
| PHP | Serverová logika a sdílené části webu. |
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

Primárním písmem je Ubuntu Mono. Pro ukázky zdrojového kódu lze využít JetBrains Mono.

## Lokalizace

Uživatelské rozhraní je navrženo pro šest jazyků:

| Kód | Jazyk |
| --- | --- |
| SK | Slovenština (výchozí a záložní jazyk) |
| CS | Čeština |
| EN | Angličtina |
| ES | Španělština |
| IT | Italština |
| HR | Chorvatština |

Texty rozhraní jsou spravovány v samostatných JSON souborech v adresáři `data/lang/`.

## Struktura projektu

Následující strom znázorňuje navržené cílové uspořádání repozitáře. Konkrétní struktura provozních souborů bude potvrzena při realizaci základní kostry portálu.

```text
miricius_com/
├── README.md
├── AGENTS.md
├── source_files/
│   ├── PROJECT.md
│   ├── DESIGN.md
│   ├── TECHNICAL.md
│   └── STATUS.md
├── index.php
├── includes/
├── pages/
├── css/
├── js/
├── data/
│   ├── config.json
│   ├── navigation.json
│   ├── themes.json
│   └── lang/
└── img/
```

## Projektová dokumentace

| Dokument | Popis |
| --- | --- |
| [PROJECT.md](source_files/PROJECT.md) | Cíle, rozsah a funkční požadavky. |
| [DESIGN.md](source_files/DESIGN.md) | Vizuální identita a designový systém. |
| [TECHNICAL.md](source_files/TECHNICAL.md) | Technická architektura a pravidla realizace. |
| [STATUS.md](source_files/STATUS.md) | Aktuální stav projektu, etapy vývoje a otevřené otázky. |
| [AGENTS.md](AGENTS.md) | Pravidla spolupráce s AI a práce v repozitáři. |

## Vývoj a další kroky

Projekt je vyvíjen postupně v samostatných etapách. V současnosti jsou připraveny projektové specifikace, návrh designového systému a část grafických a datových podkladů. Funkční implementace zatím není ověřena.

- [x] Příprava základní projektové dokumentace.
- [ ] Kontrola repozitáře a vytvoření základní kostry portálu.
- [ ] Realizace společného rozhraní, navigace a responzivního designu.
- [ ] Zapojení konfigurace, lokalizace, motivů a preferencí.
- [ ] Realizace interaktivních funkcí a tematických stránek.
- [ ] Integrace aplikací, her a online nástrojů.
- [ ] Testování a produkční nasazení.

Podporovaná verze PHP a přesný postup lokálního spuštění budou doplněny po potvrzení technické architektury a vytvoření základní funkční verze.

## Autor

**miricius**

- Web: [miricius.com](https://miricius.com/)
- E-mail: [miricius@miricius.com](mailto:miricius@miricius.com)
