# BioMed Market

A marketplace app for medical equipment: buyers browse ads and contact sellers, sellers register a store and post ads, admins review stores and ads.

- `android/` - Android app (WebView shell + bundled UI in `app/src/main/assets/www`)
- `backend/` - Laravel API with MySQL

## Run the backend

```bash
cd backend
composer install
cp .env.example .env   # set DB_PASSWORD and APP_URL
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve --host=0.0.0.0 --port=8010
```

The phone and the computer must be on the same Wi-Fi network.

## API address used by the app

Set in `android/app/src/main/assets/www/config.js`: `https://biomedmarket.alwaysdata.net/api`. Keep it unchanged: a new address means every user has to install a new APK. For local testing, point it at the computer's IP and do not commit that change.

## Demo logins

Created by `backend/database/seeders/DatabaseSeeder.php`. The password is `SEED_PASSWORD` from the environment, or the default in `backend/config/app.php` when it is not set:

- Admin: `admin@biomedmarket.test`
- Seller with an approved store: `seller@biomedmarket.test`
- Buyer: `buyer@biomedmarket.test`

## Hosting

The backend and its MySQL (MariaDB) database run on alwaysdata's free plan (100 MB, no card) at `https://biomedmarket.alwaysdata.net`. The site's root is `~/biomed/backend/public` on the server, and `public/app` links to the web version of the app.

- Secrets live only in `~/biomed/backend/.env` on the server; a local copy is kept in `hosting-secrets.txt`, which git ignores.
- `FILES_IN_DATABASE=true` keeps uploaded images in the database (`stored_files` tables).
- The free plan's 100 MB covers the code and the database together. Check it under Usage in the alwaysdata panel.

To deploy a new version after pushing to `main`:

```bash
ssh biomedmarket@ssh-biomedmarket.alwaysdata.net 'cd biomed && git pull -q && cd backend && composer install --no-dev -o -q && php artisan migrate --force && php artisan config:cache && php artisan route:cache'
```

`backend/Dockerfile` builds a container image of the backend, for hosts that run one: `docker build -f backend/Dockerfile -t biomed-market .` from the repository root.

## Build the APK

Every push to `main` runs `.github/workflows/build-apk.yml`. The APK is attached to the run as an artifact and also published to the `apk` branch as `BioMedMarket.apk`.
