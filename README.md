# CKO tema 2.0

WordPress tema Centra za kritičko obrazovanje.

- `models/` jezik, tipovi sadržaja, polja u adminu, podešavanja, kontakt forma
- `controllers/` priprema podataka za prikaz
- `views/` šabloni stranica i delova
- `assets/` CSS, JS, fontovi i oblici izvedeni iz logoa

Sadržaj je u bazi: polja sa prefiksom `cko_` ne preimenovati. Boje su promenljive na vrhu `assets/css/base.css`. Fontovi su pod OFL licencom (`assets/fonts/OFL.txt`).

Pri svakoj izmeni povećati `CKO_THEME_VERSION` u `functions.php`, da se osveže keš i adrese.
