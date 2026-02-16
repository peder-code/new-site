# Rawtrening Modern – Produksjonsplan for redesign

## A) Site inventory (kartlagt + antatt struktur)

> Ekstern henting av innhold fra `rawtrening.no` var blokkert i dette miljøet (HTTP 403 via tunnel), derfor er dette en komplett migreringsmal med presise plasseringer per side.

### Kjerne-sider som skal eksistere
1. **Forside** (`/`) – posisjonering, hovedbudskap, tjenester, siste artikler, CTA til booking.
2. **Tjenester** (`/tjenester/`) – serviceoversikt, pakker, prosess, FAQ.
3. **Om oss** (`/om-oss/` eller `/om-meg/`) – bakgrunn, kompetanse, metodikk.
4. **Blogg** (`/blogg/` eller WP innleggsside) – artikler om trening, helse, longevity.
5. **Kontakt / Booking** (`/kontakt/`, evt `/book/`) – kontaktinfo, kart, skjema, tidsbestilling.
6. **Enkelttjenester** (barnesider under `/tjenester/`) – detaljer per tjeneste.
7. **Eventuelle policies** (`/personvern/`, `/vilkar/`) – juridisk informasjon.

### Innholdsblokker som skal gjenbrukes
- Hero-copy fra eksisterende forside (overskrift, undertekst, primær CTA).
- Alle tjenestebeskrivelser ordrett fra dagens nettsted.
- Om-tekst og faglig profil.
- Alle blogginnlegg (tittel, ingress, innhold, kategorier, featured image).
- Kontaktdata (telefon, e-post, adresse, åpningstider).
- Bookinginfo og lenker til evt. ekstern bookingplattform.

### Bilde- og mediebruk
- Gjenbruk alle eksisterende WordPress media assets via Media Library.
- Prioriter nåværende hero-bilde, tjenestebilder og profilbilder.
- Dersom enkelte bilder mangler i eksport: bruk placeholder i temaet og erstatt manuelt under migrering.

---

## B) Design system

### Visuell retning (Scandinavian premium)
- Ren, luftig layout med tydelig hierarki.
- Dempet medisinsk/funksjonell palett med teal som aksent.
- Konverteringsfokus: tydelige CTA-er for booking og kontakt.

### Typografi
- **Primærfont:** Inter (Google Fonts).
- **Skala:**
  - H1: `clamp(2rem, 5vw, 3.5rem)`
  - H2: `clamp(1.5rem, 3vw, 2.2rem)`
  - Brødtekst: `1rem` / line-height `1.65`
  - Lead: `1.125rem`

### Fargetokens
- `--color-bg: #f5f7f7`
- `--color-surface: #ffffff`
- `--color-text: #13191a`
- `--color-muted: #5d6b70`
- `--color-primary: #0f766e`
- `--color-primary-dark: #0b4d48`
- `--color-border: #d9e0e2`

### Spacing- og komponentregler
- 8px-basert skala (`0.5rem` → `4rem`).
- Knapper: pill-shape, tydelig hover-kontrast.
- Kort: hvit flate + subtil skygge + avrunding.
- Sticky header på desktop/mobil.
- Mobile-first breakpoint ved `900px`.

---

## C) Implementering i WordPress

### Filstruktur (tema)
Opprett tema i:
`/wp-content/themes/rawtrening-modern/`

Innhold:
- `style.css`
- `functions.php`
- `header.php`
- `footer.php`
- `index.php`
- `front-page.php`
- `page.php`
- `single.php`
- `archive.php`
- `template-parts/content/content.php`
- `template-parts/content/content-post.php`
- `template-parts/content/content-post-card.php`
- `template-parts/content/content-none.php`
- `assets/css/main.css`
- `assets/js/main.js`
- `assets/img/placeholder-hero.jpg` (valgfri)
- `assets/img/placeholder-card.jpg` (valgfri)

### Aktivering (nøyaktige steg)
1. Last opp temamappen til `wp-content/themes/`.
2. Gå til **Utseende → Temaer**, aktiver **Rawtrening Modern**.
3. Gå til **Innstillinger → Lesing**:
   - Sett ønsket statisk forside.
   - Sett innleggsside (Blogg).
4. Gå til **Utseende → Menyer**:
   - Tildel meny til **Hovedmeny**.
   - Tildel meny til **Bunnmeny**.
5. Gå til **Tilpass** og legg inn telefon/e-post/adresse (Theme Mods brukes i footer schema/kontakt).
6. Verifiser at kontakt-/booking-side har aktivt skjema (f.eks. Contact Form 7 shortcode).

---

## Migreringssjekkliste (100 % ferdigstillelse)

### 1) Forside (`/`)
- [ ] Hero tittel → erstatt med dagens forside-H1.
- [ ] Hero undertekst → erstatt med dagens ingress.
- [ ] Hero-bilde → sett dagens hovedbilde fra forside.
- [ ] Primær CTA → lenk til dagens booking/kontakt.
- [ ] Innholdsseksjon under hero → lim inn eksisterende forsideblokker i Gutenberg.
- [ ] “Siste artikler” vises automatisk (3 nyeste innlegg).

**Hvis innhold ikke kan hentes automatisk:**
- Replace with content from: `https://www.rawtrening.no/` (section: Hero + hovedinnhold).

### 2) Tjenester (`/tjenester/` + undersider)
- [ ] Opprett/bruk side med alle tjenestetitler fra eksisterende side.
- [ ] Lim inn original tjenestetekst per tjeneste (ingen nye helsepåstander).
- [ ] Knytt hvert tjenestekort til korrekt underside.
- [ ] Legg inn eksisterende tjenestebilder.

**Fallback:**
- Replace with content from: `https://www.rawtrening.no/tjenester/` (section: alle serviceblokker).

### 3) Om-side (`/om-oss/`)
- [ ] Flytt over biografi, metode og kompetanse.
- [ ] Flytt over relevante bilder (profil, studio, trening).

**Fallback:**
- Replace with content from: `https://www.rawtrening.no/om-oss/` eller tilsvarende side-slug.

### 4) Blogg
- [ ] Bekreft at alle innlegg er importert.
- [ ] Bekreft at kategorier/tagger er intakte.
- [ ] Kontroller featured images per innlegg.

### 5) Kontakt / Booking (`/kontakt/`)
- [ ] Lim inn original kontakttekst.
- [ ] Sett telefon/e-post/adresse i tema (Tilpasser) + på kontaktsiden.
- [ ] Sett inn eksisterende skjema-shortcode.
- [ ] Bekreft CTA-knapp i header peker riktig.

**Fallback:**
- Replace with content from: `https://www.rawtrening.no/kontakt/` (section: kontaktinfo + booking).

### 6) Juridiske sider
- [ ] Verifiser personvern/evt. vilkår i footer.
- [ ] Oppdater interne lenker etter samme URL-struktur.

---

## D) Final QA checklist

### Funksjonelt
- [ ] Mobilmeny åpner/lukker korrekt.
- [ ] Menylenker fungerer på alle sider.
- [ ] Kontakt-/bookingskjema sender uten feil.
- [ ] Bloggarkiv + enkeltinnlegg rendres riktig.

### Innhold og SEO
- [ ] H1 kun én gang per side.
- [ ] Korrekt heading-hierarki (H2/H3).
- [ ] Meta title/description styres av SEO-plugin eller tema fallback.
- [ ] JSON-LD schema output valideres (HealthClub/Organization).
- [ ] URL-struktur matcher gammel side der mulig.

### Ytelse og tilgjengelighet
- [ ] Bilder komprimeres og har alt-tekst.
- [ ] Lazy-loading aktiv på ikke-kritiske bilder.
- [ ] Kontrast og tastaturnavigasjon testet.
- [ ] Lighthouse: Performance / Accessibility / Best Practices / SEO kontrollert.
