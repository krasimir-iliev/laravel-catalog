# Laravel Catalog

The project is a simple Catalog management system built with [Laravel 13](https://laravel.com/framework/docs/13.x/installation) and [Bootstrap 4](https://getbootstrap.com/docs/4.6/getting-started/introduction/).

Fully responsive design for all mobile devices and browsers.

Integration with Google Analytics 4 has been made to download and visualize base data.

## Setup

Clone the repository and follow the steps below.

1. Run `composer install`
2. Copy `.env.example` to `.env`
3. Run `php artisan key:generate` to generate application key
4. Set valid database credentials of env variables `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`
5. Run `php artisan migrate --seed` to run migrations and seed the database
6. Run `php artisan storage:link` to create a symbolic link for public storage (required for accessing uploaded files such as images)
7. Run `npm i` (Recommended node version `>= v26.13.0`)
8. Run `npm run dev` or `npm run build` as per your environment

## Demo Credentials

### Admin Login

- **Email:** admin@example.com
- **Password:** qwerty

## Credits & References

The following software libraries and other references are utilized in the creation this project.

- [Laravel](https://github.com/laravel/laravel)
- [Laravel UI](https://github.com/laravel/ui)
- [Spatie Laravel Analytics](https://github.com/spatie/laravel-analytics)
- [Yajra Laravel Datatables](https://github.com/yajra/laravel-datatables)
- [Laravel Gates & Policies](https://laravel-news.com/laravel-gates-policies-guards-explained)
- [Laravel Route Organization Tips](https://laravel-news.com/laravel-route-organization-tips)
- [Soft Delete & Restore](https://codeanddeploy.com/blog/laravel/complete-laravel-8-soft-delete-restore-deleted-records-tutorial)
- [Laravel Jobs & Queues](https://shouts.dev/articles/laravel-jobs-and-queues-with-example)
- [Fancyapps](https://github.com/fancyapps/ui)
- [Bootstrap](https://getbootstrap.com/)
- [jQuery](https://jquery.com/)
- [UX Solutions Bootstrap Datepicker](https://github.com/uxsolutions/bootstrap-datepicker)
- [Sebastien MALOT Bootstrap Datetimepicker](https://github.com/smalot/bootstrap-datetimepicker)
- [DataTables](https://github.com/DataTables/Dist-DataTables-Bootstrap4)
- [Highcharts](https://github.com/highcharts/highcharts-dist)
- [NVD3](https://github.com/novus/nvd3)
- [Select2](https://github.com/select2/select2)
- [SortableJS](https://github.com/SortableJS/Sortable)
- [SweetAlert2](https://github.com/sweetalert2/sweetalert2)

## License

The project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Screenshots

### Home

![Screenshot](screenshots/home.png)

### Home - View Product

![Screenshot](screenshots/home-view-product.png)

### Google Analytics - Overview

![Screenshot](screenshots/google-analytics-overview.png)

### List Products

![Screenshot](screenshots/products.png)

### Create Product

![Screenshot](screenshots/create-product.png)

### View Product

![Screenshot](screenshots/view-product.png)

### List Categories

![Screenshot](screenshots/categories.png)

### List Models

![Screenshot](screenshots/models.png)

### List Brands

![Screenshot](screenshots/brands.png)

### List Users

![Screenshot](screenshots/users.png)

### List Deleted Users

![Screenshot](screenshots/deleted-users.png)

### Profile

![Screenshot](screenshots/profile.png)

### Profile - Update Password

![Screenshot](screenshots/profile-update-password.png)

### Profile - Delete Account

![Screenshot](screenshots/profile-delete-account.png)
