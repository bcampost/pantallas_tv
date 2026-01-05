# PantallasTV

Proyecto Laravel para administrar sucursales y playlists de videos (MP4) y reproducirlos en pantallas vía /s/{CODE}.

## Setup local
1. `composer install`
2. `cp .env.example .env`
3. Configura DB en `.env`
4. `php artisan key:generate`
5. `php artisan migrate`
6. `php artisan serve`
