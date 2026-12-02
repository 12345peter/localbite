# LocalBite – éttermi asztalfoglalási és előrendelési rendszer

PHP 8.2+, MySQL 8+, HTML/CSS/JavaScript alapú, MVC szerkezetű oktatási projekt.

## Funkciók

- Nyilvános éttermi és napi menüoldal
- Vendégfoglalás (név, e-mail, telefon, dátum, időpont, létszám, megjegyzés)
- Asztalválasztás és szerveroldali ütközésvizsgálat
- Foglalás státuszok: függőben, elfogadva, elutasítva, lemondva
- Előrendelés a foglaláshoz kapcsolva
- Belső bejelentkezés és szerepkörök: admin, recepciós, konyha
- Recepciós foglaláskezelés
- Konyhai rendeléslista és státuszfrissítés
- Admin menüelem-kezelés
- PDO prepared statementek, CSRF védelem, jelszóhash-elés, szerepkör-ellenőrzés

## Könyvtárstruktúra

```text
LocalBite/
├── app/
│   ├── Controllers/
│   ├── Core/
│   ├── Models/
│   └── Views/
├── config/
├── database/
├── public/
│   ├── assets/
│   └── index.php
├── scripts/
├── storage/logs/
└── README.md
```

## Követelmények

- PHP 8.2 vagy újabb
- PHP bővítmények: pdo, pdo_mysql, mbstring
- MySQL 8.0 vagy újabb (MariaDB 10.5+ is használható)
- Apache vagy PHP beépített webszerver
- Böngésző

## Telepítés XAMPP alatt

1. Másold a `LocalBite` mappát a `C:\xampp\htdocs\` könyvtárba.
2. Indítsd el az Apache és MySQL szolgáltatást a XAMPP Control Panelben.
3. Nyisd meg a phpMyAdmin felületet: `http://localhost/phpmyadmin`.
4. Importáld a `database/schema.sql` fájlt. Ez létrehozza a `localbite` adatbázist és a táblákat.
5. Szerkeszd a `config/config.php` fájlt, és add meg a saját adatbázis-felhasználónevedet és jelszavadat.
6. Böngészőben nyisd meg: `http://localhost/LocalBite/public/`.

### Ajánlott Apache beállítás

Élesebb vagy bemutató környezetben a webkiszolgáló dokumentumgyökere a projekt `public/` mappája legyen. Így az `app/`, `config/` és `database/` mappák nem érhetők el közvetlenül.

## Telepítés PHP beépített webszerverével

A projekt gyökérkönyvtárában:

```bash
php -S localhost:8000 -t public
```

Ezután: `http://localhost:8000`

A `public/` dokumentumgyökér használata kötelező, ne a projekt gyökerét szolgáld ki.

## Kezdő adminisztrátor létrehozása

A projekt gyökerében futtasd:

```bash
php scripts/create_admin.php
```

A script bekéri az admin nevét, e-mail címét és jelszavát, majd létrehozza a fiókot. Ne használj egyszerű vagy újrahasznosított jelszót.

## Első használat

1. Adminisztrátorként lépj be a `/login` oldalon.
2. Az Admin / Menükezelés oldalon vegyél fel napi menüelemeket.
3. A `database/schema.sql` kezdeti adatai között található 8 mintaasztal.
4. A vendégoldalon add le a foglalást.
5. A recepciós/admin felületen hagyd jóvá a foglalást.
6. A vendég a foglalás beküldésekor menüelemeket is előrendelhet.
7. A konyhai felhasználó a `/kitchen` oldalon frissítheti a rendelés állapotát.

## Szerepkörök

- `admin`: teljes hozzáférés, menükezelés, foglalások, konyhai lista
- `reception`: foglalások áttekintése, jóváhagyása, elutasítása, lemondása
- `kitchen`: rendelések megtekintése és státuszának frissítése

A vendégnek nem kell belső fiók: a foglalás és előrendelés név és elérhetőség megadásával történik.

## Fontos üzleti szabályok / oktatási projekt korlátai

- Egy asztalra azonos időszakban nem lehet két aktív foglalás.
- A foglalás alapértelmezett időtartama 120 perc (`RESERVATION_DURATION_MINUTES`).
- A nyitvatartási idők és a foglalási időtartam a `config/config.php` fájlban állíthatók.
- Az előrendelés csak a kiválasztott foglaláshoz kapcsolódik.
- E-mail/SMS küldés és online fizetés nincs implementálva.
- A rendszer egy étterem adatait kezeli.
- A vendég a foglalás után kapott foglalási kódot megőrizheti; automatikus e-mail visszaigazolás még nincs.

## Fejlesztői megjegyzések

- A kód MVC szerkezetű: Controller kezeli a kérést, Model az adatbázist, View a megjelenítést.
- Minden adatbázis-művelet PDO prepared statementet használ.
- A CSRF token a POST űrlapokban kötelező.
- Éles telepítés előtt HTTPS, rendszeres adatbázismentés, hibalogolás és biztonsági felülvizsgálat szükséges.
- A mintaalkalmazás nem helyettesít éles környezetre kész biztonsági auditot.
