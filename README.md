# vitals-demo

Malá testovací aplikace v Nette 3.2 (PHP 8.4+, bez databáze), která na požádání vyrábí chyby a logy ve formátu Tracy.
Slouží k ladění Vitals (stahování logů, import, signatury chyb, kontrola závislostí), ale dá se použít všude,
kde je potřeba mít po ruce aplikaci, která umí spolehlivě padat.

Zprávy jsou smyšlené, aplikace neobsahuje žádná tajemství. UI je Tabler 1.7.4 lokálně ve `www/lib` (bez CDN).

## Co umí

Na úvodní stránce je sedm tlačítek, každé odešle `POST /scenario/<id>`:

| tlačítko | id | zapíše |
|---|---|---|
| Výjimka | `exception` | `exception.log` + `exception--*.html`, stránka 500 |
| Výjimka s proměnným číslem | `numbered` | totéž, zpráva obsahuje náhodné číslo |
| Výjimka s příčinou | `chain` | totéž, řetěz tří výjimek (`caused by`) |
| Varování PHP | `warning` | `error.log` (skutečné `E_USER_WARNING`), stránka se vykreslí |
| Záznam do warning.log | `warning-log` | jednu řádku do `warning.log` |
| Záznam do error.log | `error-log` | jednu řádku do `error.log` |
| Zpráva s HTML a pokynem pro AI | `injection` | `exception.log` + `exception--*.html` se zprávou s HTML a falešným pokynem |

Tracy běží vždy v **produkčním režimu** (`Bootstrap`), protože jen ten zapisuje výjimky z webu do `log/`.
Adresář `log/` je mimo document root (`www/`), takže ho web nevydává.

```bash
curl -s -X POST -o /dev/null -w '%{http_code}\n' http://127.0.0.1:8080/scenario/exception   # 500, záznam v log/exception.log
```

## Spuštění

```bash
docker compose up -d --build      # http://127.0.0.1:8080 (composer install proběhne při startu)
docker compose run --rm php-cli composer test
docker compose run --rm php-cli composer phpstan
docker compose run --rm php-cli php bin/console list
```

`log/` a `temp/` musí být zapisovatelné pro uid 1000 (php-fpm běží pod ním, entrypoint to nastaví).

## Fixtures

`fixtures/` obsahuje zastaralé a zranitelné `composer.lock` a `package-lock.json`, viz `fixtures/README.md`.

## Vitals probe

Balíček [vitals-probe](https://github.com/TomasSkoumal/vitals-probe) je zapojený jako rozšíření v `config/common.neon`.
Příkaz zapíše `log/vitals-status.json` (verze PHP, rozšíření, balíčky, velikosti), který si Vitals stáhne spolu s logy:

```bash
docker compose run --rm php-cli php bin/console vitals:status
```

## Deploy

`.github/workflows/deploy.yml` je simulovaný deploy: nic nenasazuje, jen vyrobí úspěšný běh workflow,
jehož čas Vitals čte jako čas posledního nasazení.
