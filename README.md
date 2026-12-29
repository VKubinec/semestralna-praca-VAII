# Správa vozidiel

Vladimír Kubinec

5ZYI33

## Stručný opis projektu
Webová aplikácia určená majiteľom jedného alebo viacerých vozidiel. Umožní evidovať vozidlá, vykonaný servis auta, tankovania a súvisiace dokumenty na jednom mieste. Používateľ získa prehľad o prevádzkových nákladoch, servisnej histórii a blížiacich sa termínoch technických kontrol či plánovaného servisu.

## Role v projekte
Prihlásený používateľ: Spravuje vlastné vozidlá, servisné záznamy, tankovania a dokumenty. Sleduje prevádzkové náklady, servisnú históriu a nadchádzajúce termíny. Môže svoje údaje pridávať, zobrazovať, upravovať a mazať. Nemá prístup k údajom ostatných používateľov.
Administrátor: Má možnosti bežného používateľa a navyše spravuje používateľské účty. Môže zobrazovať zoznam účtov, upravovať ich údaje a aktivovať alebo deaktivovať účty.

## Prípady použitia podľa rolí
Používateľ: pridá, upraví alebo odstráni vozidlo, servisný záznam či tankovanie. Nahrá, stiahne alebo odstráni dokument, vyfiltruje záznamy a zobrazí náklady a nadchádzajúce termíny.
Administrátor: zobrazí používateľské účty, upraví ich údaje a aktivuje alebo deaktivuje účet.

## Databázové entity
Používateľ: PK: id; login, meno, hash hesla, rola (USER/ADMIN), aktívny účet.
Vozidlo: PK: id; FK: pouzivatel_id → Používateľ; značka, model, rok výroby, EČV, VIN, druh paliva, aktuálny stav kilometrov, platnosť STK, platnosť EK, dátum plánovaného servisu.
Servisný záznam: PK: id; FK: vozidlo_id → Vozidlo; názov úkonu, opis vykonaných prác, dátum servisu, stav kilometrov pri servise, celková cena, názov servisu.
Tankovanie: PK: id; FK: vozidlo_id → Vozidlo; dátum tankovania, počet litrov, cena za liter, stav kilometrov pri tankovaní, názov čerpacej stanice.
Dokument: PK: id; FK: vozidlo_id → Vozidlo; názov dokumentu, typ dokumentu (účtenka, faktúra, technický preukaz, poistka, iný), pôvodný názov súboru, MIME typ, obsah súboru (BLOB), dátum nahratia.

## Vzťahy medzi entitami
Používateľ – Vozidlo (1:N): Používateľ môže evidovať viacero vozidiel. Každé vozidlo patrí jednému používateľovi.
Vozidlo – Servisný záznam (1:N): Vozidlo môže mať viacero servisných záznamov.
Vozidlo – Tankovanie (1:N): Vozidlo môže mať viacero záznamov o tankovaní.
Vozidlo – Dokument (1:N): Vozidlo môže mať viacero priložených dokumentov.

## Hlavné stránky aplikácie
Prehľad: Súhrn vozidiel, nákladov a nadchádzajúcich termínov.
Moje vozidlá: Zoznam, vyhľadávanie a správa vozidiel.
Detail vozidla: Údaje o vozidle, náklady a servisná história.
Servisná história: Správa a filtrovanie servisných záznamov.
Tankovania: Správa tankovaní a prehľad výdavkov na palivo.
Dokumenty: Nahrávanie, sťahovanie a mazanie súborov.
Administrácia: Správa používateľských účtov.

## Rozdelenie funkcionality
Základné funkcie:
- Registrácia, prihlásenie, roly a kontrola prístupu.
- Kompletné CRUD operácie nad vozidlami, servisnými záznamami a tankovaniami.
- Správa dokumentov, súhrn nákladov a zobrazenie termínov.
- AJAX filtrovanie záznamov a odosielanie formulára na pridanie servisu.
- Responzívny dizajn a validácia vstupov na klientovi aj serveri.
- Implementácia v PHP s frameworkom VAJKO, spustenie cez Docker s automatickým importom ukážkových dát.

Rozširujúce funkcie (len návrh, nie sú implementované):
- Grafy mesačných nákladov.
- E-mailové upozornenia na blížiace sa termíny.
- Export servisnej histórie a nákladov do CSV.

## Testovacie účty – úloha 9

| Rola | Login | Heslo |
|---|---|---|
| Administrátor | admin | AdminTest123! |
| Používateľ | user | UserTest123! |
## Spustenie aplikácie v Dockeri (VAII 2026/27)

Potrebný je nainštalovaný a spustený Docker Desktop (s Docker Compose).
Príkazy spusti v PowerShelli v koreňovom priečinku projektu, kde je tento README.

Pôvodný súbor `docker/.env` nie je súčasťou odovzdávaného ZIP; jeho obsah nebol kontrolovaný ani upravovaný.
Pri prvom spustení zvoľ dve **lokálne databázové heslá** (nie heslá účtov aplikácie).
Nastavenia platia pre aktuálne okno PowerShellu; pri ďalšom spustení použi rovnaké hodnoty.

```powershell
$env:MARIADB_ROOT_PASSWORD = Read-Host "Lokálne heslo správcu databázy"
$env:MARIADB_PASSWORD = Read-Host "Lokálne heslo aplikácie k databáze"
docker compose -p vaii-final -f docker/docker-compose.yml up --build -d
docker compose -p vaii-final -f docker/docker-compose.yml ps
```

Otvor http://localhost:8000. Pri prvom štarte Docker vytvorí databázu a vykoná SQL súbory
`01_vozidla.sql` až `06_demo_data.sql`. Ukážkové vozidlá, servis, tankovanie a dokument
sú dostupné pod existujúcim testovacím administrátorským účtom uvedeným vyššie.
Účty bez vozidiel môžu pridať vlastné vozidlo.

Použitie názvu projektu `vaii-final` vytvorí oddelený databázový volume od pôvodného projektu.
Ak pôvodná aplikácia už počúva na porte 8000, najprv zastav jej kontajnery. Nemaž jej volume.
Pri opakovanom štarte sa uložené údaje zachovajú; inicializačné SQL sa vykonáva len pri prázdnom volume.

Zastavenie testovacej aplikácie (bez vymazania databázy):

```powershell
docker compose -p vaii-final -f docker/docker-compose.yml stop
```

Prípadné chyby počas spúšťania:

```powershell
docker compose -p vaii-final -f docker/docker-compose.yml logs web db
```

Pri prechode z existujúcej databázy treba po zálohe spustiť iba novú schému
`docker/sql/05_dokumenty.sql`; nedovoľ, aby sa celý pôvodný init znovu vykonal nad existujúcimi dátami.

## Kontrola požiadaviek VAII 2026/27

- PHP + VAJKO, MVC: modely, controllery, pohľady.
- Dynamické stránky: prehľad, vozidlá, detail vozidla, servis, tankovania, dokumenty,
  prihlásenie a administrácia.
- Vlastný JavaScript v `public/js/` (filtrovanie, servisný formulár, registrácia), vlastné CSS.
- DB entity: vozidlo, servisný záznam, tankovanie, dokument; používateľ je ďalšia entita.
- Väzby 1:N s cudzími kľúčmi; CRUD vozidiel, servisných záznamov a tankovaní.
- Autentifikácia, roly USER/ADMIN a kontrola vlastníctva záznamov.
- AJAX 1: vyhľadávanie, filtrovanie podľa paliva a triedenie vozidiel zo servera.
- AJAX 2: pridanie/úprava servisu cez asynchrónny POST, pri chybe sa zachovajú vstupy.
- Dokumenty: nahrávanie, zobrazenie zoznamu, filtrovanie, sťahovanie a mazanie súborov PDF/JPG/PNG do 2 MB.
  Súbory sú uložené v DB ako BLOB a zmazanie vozidla odstráni priradené dokumenty.
- Validácia v prehliadači aj PHP, parametrizované DB dopyty, hashované heslá, CSRF token pre POST.
- Docker: import schémy a ukážkových dát na čistej databáze.
- Responzívne rozhranie pre telefón aj počítač.

Nepovinné rozširujúce funkcie (grafy, e-maily, CSV export) nie sú predmetom minimálneho rozsahu.

### Manuálny akceptačný test

1. Spusť projekt podľa návodu. Prihlás sa administrátorským účtom a over ukážkové dáta.
2. Pridaj vozidlo, otvor detail, uprav ho. Pridaj, uprav a vymaž servis a tankovanie.
3. Na stránke vozidiel skús vyhľadávanie, druh paliva a triedenie. V DevTools/Network
   sa má objaviť požiadavka s hlavičkou `X-Requested-With: XMLHttpRequest` bez obnovy stránky.
4. Pridaj alebo uprav servis. V Network over asynchrónny POST a JSON odpoveď.
5. Nahraj vlastný ukážkový PDF/JPG/PNG, stiahni a otvor ho, potom ho vymaž.
   Skús i nepovolený formát alebo súbor väčší ako 2 MB a over, že ho aplikácia odmietne.
6. Zaregistruj nového používateľa a over, že nevidí vozidlá/dokumenty iného používateľa
   ani administráciu; po odhlásení nie sú chránené stránky dostupné.
7. Správca môže upraviť meno a login účtu, aktivovať/deaktivovať účet.
   Neaktívny účet nesmie mať prístup k aplikácii.
8. Skús chybné hodnoty vo formulároch (prázdny povinný text, záporné kilometre, neplatný dátum,
   nezhodné heslá) a zobrazenie v mobilnej šírke.
9. Zastav a spusti kontajnery znova; uložené zmeny musia zostať.

Zdroj prevzatého frameworku VAJKO: https://github.com/thevajko/vaiicko.
Použitie AI je uvedené v súbore `AI_POUZITIE.md` a pri novom/upravenom kóde.

### Kontrola syntaxe a jednotkový test

```powershell
docker compose -p vaii-final -f docker/docker-compose.yml exec web sh -c 'find App Framework public tests -name "*.php" -exec php -l {} \;'
docker compose -p vaii-final -f docker/docker-compose.yml exec web php tests/validation.php
```
