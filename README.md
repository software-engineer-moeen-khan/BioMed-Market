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

Created by `backend/database/seeders/DatabaseSeeder.php` (password is the `$password` value in that file):

- Admin: `admin@biomedmarket.test`
- Seller with an approved store: `seller@biomedmarket.test`
- Buyer: `buyer@biomedmarket.test`

## Build the APK

Every push to `main` runs `.github/workflows/build-apk.yml`. The APK is attached to the run as an artifact and also published to the `apk` branch as `BioMedMarket.apk`.
