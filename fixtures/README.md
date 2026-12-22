# fixtures

Záměrně zastaralé a zranitelné závislosti. **Neinstalují se** a aplikace je nepoužívá, slouží jen jako vstup
pro kontrolu závislostí ve Vitals (parsují se jen lock soubory):

- `composer/composer.lock` (Guzzle 7.4.0, Twig 3.3.0, Nette Utils 3.0.0 a jejich závislosti),
- `npm/package-lock.json` (lodash 4.17.15, minimist 1.2.5, axios 0.21.0),
- `www/lib/tabler/` je nakopírovaná knihovna bez správce balíčků (verze je v hlavičce souboru a v `www/lib/LICENSES.md`).

Lock soubor se znovu vyrobí bez instalace:

```bash
cd fixtures/composer && composer update --no-install --no-scripts --ignore-platform-reqs
cd fixtures/npm && npm install --package-lock-only --ignore-scripts
```
