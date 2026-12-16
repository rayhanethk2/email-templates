# Débouchage en Flandre : site vitrine Laravel

Site vitrine pur Laravel 13 (PHP 8.3+) pour un service de dépannage sanitaire en Flandre (Belgique) : urgence 24h/24 et 7j/7, pages services, pages villes avec SEO local, FAQ et formulaire de contact/rappel.

**Aucune base de données, aucune migration, aucune authentification, aucun back-office.** Sessions et cache sur fichiers.

## Démarrage

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build        # ou `npm run dev` pour le développement
php artisan serve
php artisan test
```

## Où modifier le contenu

| Fichier | Contenu |
| --- | --- |
| `config/site.php` | Nom, téléphone, e-mail, adresse, top bar, menu, hero, avantages, étapes, mentions légales |
| `config/services_data.php` | Services (`/services/{slug}`) et FAQ |
| `config/cities.php` | Villes de Flandre (`/zones-d-intervention/{slug}`) |
| `.env` | `SITE_PHONE`, `SITE_PHONE_TEL`, `SITE_EMAIL`, `CONTACT_MAIL_TO`, `MAIL_*` |

Le téléphone et les e-mails fournis sont **fictifs** : à remplacer avant mise en ligne.

## Architecture

- `app/Http/Controllers/SiteController.php` : unique contrôleur, lit les configs, `abort(404)` pour un slug service/ville inconnu, génère `sitemap.xml` et `robots.txt`.
- `app/Http/Requests/ContactRequest.php` : validation du formulaire (+ champ piège anti-spam `website`).
- `app/Mail/ContactMail.php` : e-mail envoyé à `CONTACT_MAIL_TO` (par défaut `MAIL_MAILER=log`, donc écrit dans `storage/logs`).
- `app/Support/Schema.php` : JSON-LD (LocalBusiness, Service, FAQPage, BreadcrumbList).
- `resources/views` : layout, partials, composants (`<x-icon>`, `<x-logo>`…) et pages Blade.
- Front : Tailwind CSS 4 + Alpine.js (menu burger, accordéon FAQ, filtres de villes), polices Plus Jakarta Sans et Inter auto-hébergées (sous-ensembles latin) via Vite.

## À propos du dépôt

Ce dépôt contenait à l'origine la collection de templates d'e-mails HTML « Free Email Templates by Colorlib » (dossiers numérotés `1` à `20`). Ils sont conservés tels quels à la racine ; l'application Laravel cohabite avec eux et n'en dépend pas.
