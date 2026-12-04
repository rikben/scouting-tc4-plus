# Scouting TC4 Plus

Een child theme voor het officiële WordPress-thema van Scouting Nederland (TC4, "Scouting 2020").
Het lost de bekende problemen van het thema op en voegt een paar handige dingen toe. Het
parent-thema zelf blijft ongewijzigd, zodat je het kunt blijven bijwerken.

Gebaseerd op [ScoutingTC4-WordpressImprovements](https://github.com/ScoutingScherpenzeel/ScoutingTC4-WordpressImprovements)
van Scouting Scherpenzeel (MIT-licentie).

## Wat het oplost

| Probleem in het officiële thema | Oplossing |
| --- | --- |
| Pagina's en berichten met een wachtwoord tonen hun inhoud aan iedereen, zonder om een wachtwoord te vragen. Ook nieuwsblokken, overzichten, zoekresultaten en de RSS-feed lieten de tekst zien. | Er verschijnt een wachtwoordformulier (met melding bij een fout wachtwoord). In overzichten staat alleen "Dit bericht is beveiligd met een wachtwoord." |
| Paginabanners worden niet of half getoond, of de kop breekt midden in een woord. | Banner als echte afbeelding (scherp, `srcset`, goed uitgesneden), kop schaalt mee op mobiel. Ook een banner per categorie en op de homepage als er geen slider is. |
| Tekstkleur en lettergrootte uit de editor werken niet. | Het thema zette `font-size: 16px` op élk element; dat is weggehaald. Kleur en grootte werken nu op alinea's, koppen, lijsten, groepen en kolommen. Scouting-kleuren staan in het kleurenpalet van de editor. |
| De galerij toont alle foto's onder elkaar, zonder marges. | Galerijblok en klassieke `[gallery]` staan in een raster. In het galerijblok opent een klik op een foto een vergroting (lightbox) waarin je kunt bladeren, ook als de galerij op "Link naar: Mediabestand" staat en bij galerijen van vóór WordPress 5.9. |
| WooCommerce-pagina's zien er kapot uit. | WooCommerce-ondersteuning aangemeld, botsingen met Bootstrap opgelost (adresvelden, rijen), knoppen en prijzen in Scouting-stijl, winkelwagen- en afrekenblokken netjes. |
| Woorden worden midden in het woord afgebroken ("bi-jeenkomsten"). Dat gebeurt bij geplakte tekst met harde spaties (`&nbsp;`) tussen alle woorden. | Reeksen harde spaties worden bij het weergeven gewone spaties; losse harde spaties (zoals in "€ 300") blijven staan. Ook samenvattingen in overzichten worden weer goed ingekort. |
| Knoppen-blok (core) heeft de verkeerde kleur en vorm. | Knoppen in de Scouting-stijl (pil, hoofdkleur), eigen kleuren blijven werken. |
| Blokken binnen groepen en kolommen krijgen een extra container, waardoor de opmaak verspringt. | Alleen blokken op het hoogste niveau krijgen een container; "volledige breedte" en "brede breedte" werken. |
| Geen zichtbare focus bij toetsenbordgebruik, geen "Naar inhoud"-link. | Focusrand en skiplink toegevoegd; het mobiele menu is toegankelijk. |
| De beheerbalk is verborgen voor ingelogde gebruikers. | De beheerbalk is terug (en uit te zetten in je profiel). |

## Wat er verder in zit

- **Formulieren (Contact Form 7):** nette velden en knoppen, plus de opmaak van `.luctor-form`
  (die stond eerst als Extra CSS in de Customizer). Het raster voor velden naast elkaar
  werkt nu ook met de `<p>`-tags die Contact Form 7 automatisch toevoegt.
- **reCAPTCHA:** de badge wordt alleen verborgen als de verplichte Google-vermelding onder het
  formulier staat (dat regelt het thema zelf).
- **Blokken:** "GB – Laatste nieuws" (filtert nu echt op de gekozen categorie) en "GB – Knop".
- **Paginasjablonen:** "Alleen inhoud (zonder menu en kruimelpad)" en "Lege pagina (zonder
  header en footer)".
- **RSS-feed:** opgeschoond voor koppelingen zoals de Scouting App, met uitgelichte afbeelding.
- **Geen externe CDN's:** Bootstrap, Font Awesome, Popper, imagesLoaded en de lettertypes worden
  vanaf je eigen site geladen. Dat is sneller, en er gaan geen bezoekersgegevens naar Google
  Fonts of een CDN.
- **Animaties:** nieuwsitems schuiven rustig in beeld, behalve als de bezoeker in de
  systeeminstellingen minder beweging heeft gekozen.
- **Beveiliging:** geen Flash-uploads meer; SVG-uploads alleen voor beheerders.
- **404-pagina:** stel in de thema-opties een eigen pagina in, of krijg een nette standaardtekst
  met zoekveld.

## Installeren

Nodig:

- Het officiële Scouting-thema. De map moet `hansrochat-scouting-2020-7696afcbde3b` blijven heten
  (zo staat het in `style.css` als `Template`).
- De plugins **Timber** (versie 1.x, "timber-library") en **Advanced Custom Fields PRO**. Die heeft
  het officiële thema ook al nodig.
- WordPress 6.4 of nieuwer.

Stappen:

1. Download `scouting-tc4-plus-vX.Y.Z.zip` bij de nieuwste
   [release](https://github.com/rikben/scouting-tc4-plus/releases/latest). Gebruik niet de groene
   knop "Code → Download ZIP": die zip heeft een andere mapnaam, waardoor updates niet werken.
2. Ga naar **Weergave → Thema's → Nieuw thema → Thema uploaden** en upload de zip.
3. Activeer **Scouting TC4 Plus**.
4. Loop de punten hieronder na.

### Na het overstappen

- **Extra CSS:** WordPress bewaart de Extra CSS uit de Customizer per thema. Na het activeren
  wordt de oude Extra CSS dus niet meer geladen. De `.luctor-form`-opmaak zit al in dit thema;
  had je nog meer eigen CSS, kopieer die dan naar **Weergave → Customizer → Extra CSS**.
- **Menu's en widgets:** controleer onder **Weergave → Menu's** en **Weergave → Widgets** of alles
  nog op de juiste plek staat. Meestal neemt WordPress dit over.
- **Thema-opties** (logo, kleuren, footer) komen uit ACF en blijven gewoon bewaard.
- **Categoriebanner:** bij **Berichten → Categorieën** kun je nu per categorie een bannerkop en
  -afbeelding instellen.

## Updates

Het thema haalt updates op uit de releases van deze repository. WordPress toont een nieuwe
versie, net als bij andere thema's, onder **Dashboard → Updates** en **Weergave → Thema's**.
Wil je dat de site updates zelf installeert, open dan het thema onder **Weergave → Thema's** en
klik op **Auto-updates inschakelen**.

WordPress kijkt ongeveer twee keer per dag of er een nieuwe versie is. Wil je niet wachten, klik
dan in **Dashboard → Updates** op **Opnieuw controleren**.

### Een nieuwe versie uitbrengen

1. Zet je wijzigingen op de `main`-branch.
2. Maak op GitHub een release: **Releases → Draft a new release**, met een nieuwe tag zoals
   `v1.0.1` (altijd hoger dan de vorige). Zet in de beschrijving wat er veranderd is; dat zien
   beheerders bij "Bekijk details van versie …".
3. Klik op **Publish release**. De workflow in `.github/workflows/release.yml` zet het
   versienummer in `style.css` gelijk aan de tag, maakt de zip en hangt die aan de release.
   Zie je onder **Actions** een rode run, dan staat er geen zip bij de release en komt de
   update niet aan.

Het versienummer in `style.css` in de repository hoef je niet bij te houden; de zip krijgt
altijd het nummer van de tag.

### Fork of updates uitzetten

De repository staat in `style.css` als `Update URI`. Maak je een fork, pas die regel dan aan
naar je eigen repository, of zet in `wp-config.php`:

```php
define( 'TC4PLUS_UPDATE_REPO', 'jouw-account/jouw-repository' ); // andere repository
define( 'TC4PLUS_UPDATE_REPO', false );                          // geen updates
```

Wie een release kan maken in de repository, kan code op elke site met dit thema zetten. Geef
dus alleen mensen die je vertrouwt schrijfrechten.

## Instellingen voor gevorderden

```php
// In wp-config.php: eigen Google Maps-sleutel in plaats van de gedeelde sleutel uit het officiële thema.
define( 'TC4PLUS_GOOGLE_MAPS_KEY', 'jouw-sleutel' );
```

Filters voor ontwikkelaars:

- `tc4plus_patch_parent_css`: geef `false` terug om de stylesheet van het parent-thema
  ongewijzigd te laden. Het child theme maakt standaard een gecorrigeerde kopie in
  `wp-content/uploads/scouting-tc4-plus/`, omdat sommige regels van het parent-thema (zoals
  `html * { font-size: 16px }`) niet met gewone CSS te overschrijven zijn. De kopie wordt
  automatisch vernieuwd als het parent-thema wordt bijgewerkt.
- `tc4plus_clean_rss`: geef `false` terug om de RSS-feed niet op te schonen.
- `tc4plus_fix_pasted_nbsp`: geef `false` terug om harde spaties in geplakte tekst niet om te
  zetten.
- `tc4plus_lightbox_media_links`: geef `false` terug om afbeeldingen met een link naar hun
  bestand niet in de vergroting te openen.

## Bekende beperkingen

- Het officiële thema zet de plugin ACF Pro uit bij elke themawissel en pas weer aan bij het
  volgende bezoek aan het beheer. Open na het wisselen van thema dus meteen een beheerpagina;
  tot dan geeft de website een foutmelding.
- Foto's in een klassieke `[gallery]` of in de klassieke editor met een link naar het bestand
  openen nog steeds het losse bestand. Zet ze om naar een galerij- of afbeeldingsblok (in de
  editor: blok selecteren → "Omzetten naar blokken").
- Het officiële thema gebruikt Timber 1.x, dat niet meer wordt onderhouden. Op PHP 8.2 en nieuwer
  geeft Timber veel "Deprecated"-meldingen in het foutenlogboek. Dat is onschuldig, maar zet
  `WP_DEBUG_DISPLAY` uit op je live site.

## Licentie

MIT. Zie [LICENSE](LICENSE). Oorspronkelijke verbeteringen © Scouting Scherpenzeel e.o.
Font Awesome Free: zie `assets/vendor/fontawesome/LICENSE.txt`. Bootstrap, Popper en imagesLoaded
vallen onder de MIT-licentie. De lettertypes komen uit het officiële thema en worden niet
meegeleverd.
