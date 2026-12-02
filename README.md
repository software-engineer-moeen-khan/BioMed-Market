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

Set in `android/app/src/main/assets/www/config.js`. Change the IP there and rebuild the APK when the computer's IP changes.

## Demo logins

Created by `backend/database/seeders/DatabaseSeeder.php`. The password is `SEED_PASSWORD` from the environment, or the default in `backend/config/app.php` when it is not set:

- Admin: `admin@biomedmarket.test`
- Seller with an approved store: `seller@biomedmarket.test`
- Buyer: `buyer@biomedmarket.test`

## Hosting

The backend runs on Render's free plan from `backend/Dockerfile` (settings in `render.yaml`), with a TiDB Cloud database.

- Render wipes the server's disk on every restart, so `FILES_IN_DATABASE=true` keeps uploaded images in the database (`stored_files` tables) instead of `storage/`.
- Each start runs the migrations, and adds the demo data only when the database has no users.
- Secrets (`APP_KEY`, the `DB_*` values, `SEED_PASSWORD`) are set in the Render dashboard, not in the repository.
- A free server sleeps after 15 minutes without requests and takes about a minute to wake.

To try the image locally: `docker build -f backend/Dockerfile -t biomed-market .` from the repository root.

## Build the APK

Every push to `main` runs `.github/workflows/build-apk.yml`. The APK is attached to the run as an artifact and also published to the `apk` branch as `BioMedMarket.apk`.
