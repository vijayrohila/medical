# Medical store public page (UP FSDA)

Public page with licence, pharmacist and stock details, plus a printable counter QR poster. One store per installation.

## Run on XAMPP
1. Start Apache in the XAMPP Control Panel.
2. Create your login: `php artisan pharmacy:admin you@example.com`
3. Open http://localhost:8080/medical/medical14/public/admin/login

## Set up
1. Store details: licences, pharmacist, address.
2. Stock: download the CSV template, fill it, upload. Repeat every week. Each upload replaces the list.
3. QR poster: print after setting the public web address.

## Change the password
Sign in and open **Password** in the admin menu. If you forgot it, run `php artisan pharmacy:admin you@example.com` to set a new one.

## Going live
- Point the domain at the `public/` folder only, over HTTPS.
- In `.env` set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain`.
- Back up `database/database.sqlite` and `storage/app`.

Confirm the requirements with your district drug inspector; this was built from press reports, not the official order.
