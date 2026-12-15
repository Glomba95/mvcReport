# README

<div align="center">
  <img src="app/public/img/book.png" alt="Book image" width="500">
</div>

Detta projekt är skapat som en del av kursen **Objektorienterade webbteknologier** vid Blekinge Tekniska Högskola (BTH).

Projektet består av en personlig webbplats byggd med Symfony och Twig. 

## Installation

### Förutsättningar

För att köra projektet behöver du ha följande installerat:

- PHP
- Composer
- Node.js och npm
- Symfony CLI

### 1. Klona repot

Öppna en terminal och klona repot:

```bash
git clone https://github.com/Glomba95/mvcReport
```

Ställ dig sedan i projektkatalogen.

### 2. Installera PHP-beroenden

Installera projektets Composer-beroenden:

```bash
composer install
```

### 3. Installera JavaScript-beroenden

Installera projektets npm-paket:

```bash
npm install
```

### 4. Bygg projektets tillgångar

Bygg CSS- och JavaScript-filerna med Webpack Encore:

```bash
npm run build
```

### 5. Starta webbservern

Starta Symfony-servern:

```bash
symfony server:start
```

Öppna sedan adressen som visas i terminalen i din webbläsare.