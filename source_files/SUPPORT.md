# Správa dialogu SUPPORT

Tlačítko SUPPORT v horní liště nebo v nabídce tří teček otevře dobrovolnou podporu autora miricius. Návštěvník si vybere bankovní platbu v EUR či CZK nebo Bitcoin Lightning Network a naskenuje QR kód v příslušné aplikaci. Web pouze zobrazuje obrázky. Mezi metodami lze přecházet šipkami, klávesami vlevo a vpravo, tahem prstu nebo výběrem názvu.

## Výchozí konfigurace

V souboru `public/data/config.json` upravujte skupinu `support`. Následující objekt ukazuje její úplný obsah. Obrázky patří do `public/img/`.

```json
{
  "support": {
    "defaultMethod": "eur",
    "methods": [
      {
        "id": "eur",
        "label": "EUR",
        "image": "img/donate_EUR.webp",
        "enabled": true
      },
      {
        "id": "czk",
        "label": "CZK",
        "image": "img/donate_CZK.webp",
        "enabled": true
      },
      {
        "id": "btc-ln",
        "label": "BTC LN",
        "image": "img/donate_BTC_LN.webp",
        "enabled": true
      }
    ]
  }
}
```

| Klíč | Typ a pravidla |
| --- | --- |
| `defaultMethod` | Řetězec s ID výchozí metody. Výchozí konfigurace používá `eur`. Při chybějící nebo neplatné hodnotě se použije první povolená platná metoda. |
| `methods` | Pole objektů v pořadí zobrazení. Prázdné nebo chybějící pole znamená nedostupnou podporu. |
| `id` | Jedinečný řetězec začínající malým písmenem a pokračující malými písmeny ASCII, číslicemi nebo pomlčkami. Platí první platný povolený výskyt. |
| `label` | Neprázdný řetězec pro tlačítko a název obrázku. Zadejte krátké označení společné pro všechny jazyky. |
| `image` | Řetězec ve tvaru `img/nazev.webp`. Název smí obsahovat písmena ASCII, číslice, pomlčky a podtržítka. Dodržte velikost písmen. |
| `enabled` | Logická hodnota. Pouze `true` povolí metodu. |

## Příklady změn

U příkladů 1 až 7 nahraďte jen uvedené klíče uvnitř `support`. Pole `methods` nahrazujte celé. Příklad 8 ukazuje jeden nový objekt.

### 1. Výchozí CZK

Při každém otevření se zobrazí CZK.

```json
{
  "defaultMethod": "czk"
}
```

### 2. Výchozí BTC LN

Dialog začne metodou Lightning Network.

```json
{
  "defaultMethod": "btc-ln"
}
```

### 3. Změna pořadí

Navigace začne BTC LN a pokračuje EUR a CZK. Výchozí zůstává EUR.

```json
{
  "methods": [
    {
      "id": "btc-ln",
      "label": "BTC LN",
      "image": "img/donate_BTC_LN.webp",
      "enabled": true
    },
    {
      "id": "eur",
      "label": "EUR",
      "image": "img/donate_EUR.webp",
      "enabled": true
    },
    {
      "id": "czk",
      "label": "CZK",
      "image": "img/donate_CZK.webp",
      "enabled": true
    }
  ]
}
```

### 4. Vypnutí CZK

V nabídce zůstanou EUR a BTC LN.

```json
{
  "methods": [
    {
      "id": "eur",
      "label": "EUR",
      "image": "img/donate_EUR.webp",
      "enabled": true
    },
    {
      "id": "czk",
      "label": "CZK",
      "image": "img/donate_CZK.webp",
      "enabled": false
    },
    {
      "id": "btc-ln",
      "label": "BTC LN",
      "image": "img/donate_BTC_LN.webp",
      "enabled": true
    }
  ]
}
```

### 5. Jediná metoda

Zobrazí se pouze EUR. Šipky a textová navigace se skryjí.

```json
{
  "methods": [
    {
      "id": "eur",
      "label": "EUR",
      "image": "img/donate_EUR.webp",
      "enabled": true
    }
  ]
}
```

### 6. Deaktivace všech metod

Prázdné pole zobrazí zprávu o nedostupnosti. Pro obnovení vraťte původní pole.

```json
{
  "methods": []
}
```

### 7. Výměna obrázku

Po nahrání nového souboru do `public/img/` změňte cestu pro EUR. Ostatní položky ponechte v poli.

```json
{
  "methods": [
    {
      "id": "eur",
      "label": "EUR",
      "image": "img/donate_EUR_v2.webp",
      "enabled": true
    },
    {
      "id": "czk",
      "label": "CZK",
      "image": "img/donate_CZK.webp",
      "enabled": true
    },
    {
      "id": "btc-ln",
      "label": "BTC LN",
      "image": "img/donate_BTC_LN.webp",
      "enabled": true
    }
  ]
}
```

### 8. Přidání metody

Připojte objekt na konec pole `methods`. Ukázka je vypnutá a používá pouze název budoucího souboru. Po doplnění překladů a vlastního obrázku nastavte `enabled` na `true`.

```json
{
  "id": "extra",
  "label": "EXTRA",
  "image": "img/donate_EXTRA.webp",
  "enabled": false
}
```

Pro novou metodu doplňte pod `support.methods` v každém slovníku položku se stejným ID. Slovenská ukázka pro testování rozložení

```json
{
  "extra": {
    "title": "Ďalší spôsob podpory",
    "instruction": "Naskenuj kód v príslušnej aplikácii."
  }
}
```

Před povolením metody upravte instrukci podle skutečné aplikace. V ostatních slovnících použijte odpovídající překlady.

## Lokalizace

V adresáři `public/data/lang/` upravte soubory `sk.json`, `cs.json`, `en.json`, `es.json`, `it.json` a `hr.json`. Slovenština slouží jako výchozí a záložní jazyk. Zachovejte stejnou strukturu klíčů.

- `header.support` určuje popisek tlačítka v liště a `ui.close` název křížku.
- `support.title` obsahuje stálý název SUPPORT. Úvod upravte v `support.description`.
- `support.previous` a `support.next` pojmenovávají šipky. `support.methodsLabel` označuje skupinu tlačítek.
- `support.qr` tvoří přístupný název obrázku spolu s označením metody.
- `support.methods.<id>.title` a `support.methods.<id>.instruction` určují nadpis a instrukci. Například texty bankovní aplikace upravte pro EUR i CZK.
- `support.unavailable` se zobrazí při chybě obrázku nebo absenci metod.

## Chybové stavy

Deaktivované položky, neplatné objekty, nepovolené cesty a metody bez úplných slovenských textů se přeskočí. Pokud výchozí metoda vypadne, dialog použije první zbývající. Chybějící či poškozený obrázek nahradí zpráva o nedostupnosti. Ostatní metody zůstanou přístupné. Při prázdném seznamu se zobrazí jen úvod a zpráva.

Chybná struktura skupiny `support` může vyřadit všechny metody. Syntaktická chyba v celém `config.json` může znemožnit načtení portálu. Obnovte platnou kopii souboru. Bez JavaScriptu nebo podpory nativního dialogu zůstává tlačítko vypnuté.

## Bezpečná výměna a kontrola

1. Zálohujte konfiguraci. Připravte vlastní ověřený WebP pro danou metodu. Zachovejte kontrast, světlý okraj a celý obraz bez ořezu. Zkontrolujte, že každý soubor odpovídá správné metodě.
2. Nahrajte obrázek pod novým názvem, aby prohlížeč nepoužil starou kopii z mezipaměti. Změňte `image` a ověřte syntaxi konfigurace i slovníků v editoru JSON.
3. Na testovací kopii znovu načtěte stránku. Ověřte pořadí, popisky, čitelnost na telefonu a návrat k výchozí metodě po zavření. Zkontrolujte údaje v náhledu příslušné aplikace bez potvrzení platby.
4. Po zveřejnění ověřte dostupnost všech obrázků pod přesnými názvy a zkontrolujte konzoli prohlížeče.
