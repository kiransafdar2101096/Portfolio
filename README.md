# Kiran Safdar: portfolio

Live site: https://my-portfolio-website.kesug.com

A Laravel 13 portfolio. All text, the photo, the resume and the projects come from MySQL and are edited at `/admin`.

## Run it locally

Needs PHP 8.3+, Composer and a MySQL database.

1. `composer install`
2. Copy `.env.example` to `.env`, fill in the database values, set `APP_ENV=local`, `APP_URL=http://localhost:8000` and choose a `SETUP_KEY`
3. `php artisan key:generate`
4. `php artisan serve`, then open `http://localhost:8000/admin/setup` to create the tables and the admin login

Run the tests with `php artisan test`.

## Host it on InfinityFree

1. Run `composer install --no-dev`; the host has no Composer.
2. Upload everything in this folder, including `vendor` and the hidden `.htaccess`, to `htdocs`. The root `.htaccess` sends visitors to `public/`.
3. Copy `.env.example`, fill in every value (create `APP_KEY` with `php artisan key:generate --show`) and upload it as `.env`.
4. Open `/admin/setup` once.

Never commit `.env`. Dashboard uploads are stored in `public/uploads` on the server and are not in Git.

## Forgot the password?

Delete the row in the `users` table in phpMyAdmin, then open `/admin/setup` again. Existing content is kept.
