# Správa vozidiel

Vladimír Kubinec

5ZYI33

## Opis projektu

Aplikácia slúži na evidenciu vozidiel, servisných záznamov, tankovaní a dokumentov. Používateľ má prehľad o výdavkoch na vozidlo a termínoch STK, EK a servisu.

## Role

- Používateľ – spravuje svoje vozidlá a všetky záznamy, ktoré s nimi súvisia.
- Administrátor – má rovnaké možnosti ako používateľ, navyše môže upravovať, aktivovať a deaktivovať používateľské účty.

## Prípady použitia

- Pridanie, úprava a odstránenie vozidla.
- Evidencia servisu a tankovaní.
- Nahrávanie, sťahovanie a mazanie dokumentov.
- Filtrovanie a vyhľadávanie záznamov.
- Zobrazenie nákladov a termínov.
- Správa používateľov administrátorom.

## Databázové entity

- Používateľ – ID, login, meno, hash hesla, rola, stav účtu.
- Vozidlo – ID, ID používateľa, značka, model, rok výroby, EČV, VIN, palivo, kilometre, STK, EK, plánovaný servis.
- Servisný záznam – ID, ID vozidla, názov úkonu, opis, dátum, kilometre, cena, názov servisu.
- Tankovanie – ID, ID vozidla, dátum, množstvo paliva, cena za liter, kilometre, čerpacia stanica.
- Dokument – ID, ID vozidla, názov, typ dokumentu, názov súboru, MIME typ, obsah súboru, dátum nahratia.

## Vzťahy medzi entitami

- Používateľ – Vozidlo (1:N)
- Vozidlo – Servisný záznam (1:N)
- Vozidlo – Tankovanie (1:N)
- Vozidlo – Dokument (1:N)

## Stránky aplikácie

- Prehľad
- Moje vozidlá
- Detail vozidla
- Servisná história
- Tankovania
- Dokumenty
- Administrácia
- Prihlásenie a registrácia

## Funkcionalita

- Registrácia a prihlásenie.
- CRUD operácie nad vozidlami, servisnými záznamami a tankovaniami.
- Správa dokumentov.
- Správa používateľov.
- AJAX filtrovanie vozidiel.
- AJAX odosielanie servisného formulára.
- Kontrola vstupov na strane klienta aj servera.
- Responzívne zobrazenie.

## Testovacie účty

| Rola | Login | Heslo |
|---|---|---|
| Administrátor | adm | adm |
| Používateľ | user | user |

## Spustenie aplikácie

Na spustenie aplikácie je potrebný Docker Desktop.

V koreňovom priečinku projektu spustíme nasledujúce príkazy:

```powershell
$env:MARIADB_ROOT_PASSWORD = Read-Host "Heslo správcu databázy"
$env:MARIADB_PASSWORD = Read-Host "Heslo používateľa databázy"
docker compose -p vaii-final -f docker/docker-compose.yml up --build -d
```

Aplikácia je dostupná na http://localhost:8000.

Pri prvom spustení sa vytvoria databázové tabuľky a naimportujú ukážkové dáta. Pri ďalšom spustení zostanú uložené dáta zachované.

## Použité technológie

- PHP
- VAJKO
- MariaDB
- HTML, CSS, JavaScript
- Docker

## Zdroj frameworku

https://github.com/thevajko/vaiicko