# miricius – Konfigurace animací loga

**Stav:** etapy 4.1 až 4.3 dokončeny a schváleny (29. 12. 2026).

Tento soubor je rychlá referenční příručka pro nastavení úvodní a klidové animace hlavního loga. Veškeré administrátorské nastavení je v souboru `public/data/config.json`, ve skupině `animations.logo`.

## 1. Výchozí konfigurace

Do existujícího JSON souboru patří následující skupina:

```json
"animations": {
    "logo": {
        "intro": {
            "variant": "system-boot",
            "durationMs": 1850
        },
        "idle": {
            "variant": "random",
            "durationMs": 2000,
            "intervalMs": 12000
        }
    }
}
```

Jde o výřez konfigurace; ostatní skupiny souboru config.json ponech beze změny. JSON rozlišuje velká a malá písmena. Používej přesně názvy `durationMs` a `intervalMs`, nikoli `durationMS` nebo `intervalMS`. Časové hodnoty zadávej jako celá čísla (bez uvozovek) v milisekundách; 1 000 ms = 1 s.

## 2. Úvodní animace (intro)

Umístění: `animations.logo.intro`.

### 2.1 Povolené varianty

| Hodnota `variant` | Název | Popis |
| --- | --- | --- |
| `system-boot` | D – System boot (výchozí) | Nejprve se aktivují uzly, poté se vykreslí vodivé cesty a logo se krátce zvýrazní. |
| `circuit-activation` | A – Circuit activation | Nejprve se vykreslují vodivé cesty, následně se aktivují uzly. |
| `none` | Bez úvodní animace | Okamžitě se zobrazí kompletní statické logo. Klidová animace může zůstat aktivní. |

Režim `random` není pro úvodní animaci implementován.

### 2.2 Délka animace

| Parametr | Minimum | Výchozí hodnota | Maximum |
| --- | ---: | ---: | ---: |
| `durationMs` | 500 ms (0,5 s) | 1850 ms (1,85 s) | 5000 ms (5 s) |

Povolen jsou všechny celočíselné hodnoty v uvedeném rozsahu včetně krajních hodnot. Časování jednotlivých fází se proporcionálně přizpůsobí celkové délce.

## 3. Klidová animace (idle)

Umístění: `animations.logo.idle`.

### 3.1 Povolené varianty

| Hodnota `variant` | Název | Popis |
| --- | --- | --- |
| `energy-scan` | A – Energy scan | Úzký světelný impuls projde po kresbě loga zleva doprava. |
| `node-pulse` | B – Node pulse | Postupně se zvýrazní kruhové uzly; vodivé cesty zůstávají statické. |
| `data-flow` | C – Data flow | Krátké světelné segmenty putují po skutečných vodivých cestách loga. |
| `random` | Náhodná animace (výchozí) | Před každým přehráním se náhodně vybere jedna ze tří variant; stejná varianta se nepřehraje bezprostředně po sobě. |
| `none` | Bez klidové animace | Logo zůstane po případném intru statické. |

Varianta Ambient glow nebyla implementována.

### 3.2 Délka animace a pauza

| Parametr | Minimum | Výchozí hodnota | Maximum |
| --- | ---: | ---: | ---: |
| `durationMs` | 500 ms (0,5 s) | 2000 ms (2 s) | 5000 ms (5 s) |
| `intervalMs` | 1000 ms (1 s) | 12000 ms (12 s) | 120000 ms (120 s) |

Parametr `intervalMs` označuje čistou pauzu mezi efekty (od dokončení efektu do zahájení dalšího), nikoli celkovou délku cyklu.

Celková délka cyklu = `durationMs + intervalMs`. Při výchozím nastavení jde o 14 s (2 s animace + 12 s statického loga). První klidový efekt nastane až po uplynutí celé pauzy po intru, případně po vstupu bez intra.

## 4. Neplatné hodnoty a záložní nastavení

Při chybějící či neplatné hodnotě se použije příslušná výchozí hodnota; hodnoty se posuzují jednotlivě. Hodnoty mimo rozsah se nenastavují na jeho hranici, ale vracejí se k výchozí hodnotě.

Například:

- `intro.durationMs: 20000` → 1850 ms;
- `idle.durationMs: 6000` → 2000 ms;
- `idle.intervalMs: 500` → 12000 ms;
- neplatná úvodní varianta → `system-boot`;
- neplatná klidová varianta → `random`.

## 5. Příklady nastavení

Následující příklady jsou výřezy skupiny `animations.logo`. Nahraď v ní pouze odpovídající podskupiny.

### 5.1 Circuit activation + náhodná klidová animace

```json
{
    "intro": {
        "variant": "circuit-activation",
        "durationMs": 1500
    },
    "idle": {
        "variant": "random",
        "durationMs": 2000,
        "intervalMs": 15000
    }
}
```

### 5.2 Pouze úvodní animace

```json
{
    "intro": {
        "variant": "system-boot",
        "durationMs": 1850
    },
    "idle": {
        "variant": "none"
    }
}
```

### 5.3 Pouze klidová animace Data flow

```json
{
    "intro": {
        "variant": "none"
    },
    "idle": {
        "variant": "data-flow",
        "durationMs": 2000,
        "intervalMs": 12000
    }
}
```

### 5.4 Zcela statické logo

```json
{
    "intro": {
        "variant": "none"
    },
    "idle": {
        "variant": "none"
    }
}
```

Toto nastavení vypíná pouze obě fáze animace loga, nikoli centrálně všechny případné další animace portálu.

## 6. Chování animací

- Úvodní animace proběhne nejvýše jednou při vstupu do portálu v rámci relace záložky.
- Po přechodu mezi stránkami, obnovení stránky nebo opětovném zapnutí animací se intro nepřehrává znovu.
- Intro a klidová animace se nepřekrývají.
- Ve skryté záložce se klidová animace ukončí a další přehrávání se neplánuje. Po návratu začne nová celá pauza.
- Přepínač animací (blesk) umožňuje návštěvníkovi vypnout všechny animace; jeho volba zůstává uložena v localStorage.
- Systémová preference `prefers-reduced-motion` má přednost a nemění uloženou uživatelskou volbu.
- Při vypnutí animací se zobrazí statické logo. Po opětovném povolení se intro neopakuje a před klidovou animací proběhne celá pauza.
- Všechny efekty respektují aktivní barevný motiv.

## 7. Tipy pro testování

Pro rychlou kontrolu klidové animace použij dočasně `intervalMs: 1000` a postupně vyzkoušej všechny varianty. Po testování obnov požadované provozní nastavení.

Chceš-li znovu přehrát intro ve stejné záložce, otevři vývojářské nástroje (F12), přejdi do konzole a zadej:

```javascript
sessionStorage.removeItem('miricius.logoIntroPlayed');
location.reload();
```

Případně otevři portál v nové nezávislé záložce. Animace musí být povolené.

---

Referenční dokument vychází ze schválených rozhodnutí etap 4.1–4.3 a výsledků implementace oznámených Codexem. Podrobnější technické a vizuální specifikace jsou v souborech TECHNICAL.md a DESIGN.md.
