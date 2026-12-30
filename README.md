# Arkas Elevators website

PHP 7.4+, Bootstrap 5.3 (stored locally, no build step).

Run locally: `php -S localhost:8000`, or copy the folder into MAMP's `htdocs`.

- `includes/config.php`: phone, WhatsApp, email, address, hours, reviews
- `includes/lifts.php`: lift types and their text
- `gallery.php`: list of job photos (files go in `assets/img/work`)
- `storage/enquiries.php`: enquiries from the contact form, one per line. The web server needs write access to `storage`. Never commit or share this file.

## Images
- Logo and `assets/img/work`: Arkas Elevators' Google Maps and Justdial listings.
- `assets/img/stock`: Unsplash (free licence), by @mpetrucho, @bruno_kelzer, @sunearthmoonstudio, @mahadaamir, @aalolens, @caipod, @declansun, @smalltown_boy, @golfarisa, @ryunosuke_kikuno, @3dottawa, @wanderfleur.
