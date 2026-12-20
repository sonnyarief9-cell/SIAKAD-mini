## SIAKAD Mini

Proyek ini dijalankan dari Laragon dengan PHP 8.1:

```powershell
cd C:\laragon\www\SIAKAD
php -v
php artisan serve
```

Jika terminal lama masih tidak mengenali `php`, tutup dan buka terminal baru/VS Code agar PATH diperbarui, lalu jalankan `php -v`.
Laragon saat ini diarahkan ke folder `C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64`; folder tersebut telah diisi runtime PHP 8.1.10 yang tersedia agar perintah `php` dapat ditemukan.

## Impor Database SQL

Database lengkap beserta data tersedia di [docs/siakad_dump.sql](docs/siakad_dump.sql). Untuk mengimpor:

```powershell
C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysql.exe -h 127.0.0.1 -u root < C:\laragon\www\SIAKAD\docs\siakad_dump.sql
```

Dump ini membuat database `siakad` bila belum ada dan memuat struktur serta data bawaan. Akun demo menggunakan password `password`.

### Impor melalui phpMyAdmin

Gunakan [database/siakad_phpmyadmin.sql](database/siakad_phpmyadmin.sql). Buat database terlebih dahulu melalui panel hosting/phpMyAdmin, pilih database tersebut, buka menu **Import**, pilih berkas ini, lalu klik **Import**. SQL ini tidak memuat perintah `CREATE DATABASE`/`USE` agar sesuai akun hosting yang tidak memiliki izin membuat database.

### Import REST API ke Postman

Di Postman pilih **Import**, lalu pilih [docs/postman_siakad.json](docs/postman_siakad.json). Atur variabel collection `baseUrl` dan `token` sebelum menjalankan request. Koleksi ini berisi 10 request REST API SIAKAD Mini beserta contoh respons.

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## SIAKAD Mini

Project akademik sederhana Laravel 10 untuk tema SIAKAD.

## Setup

1. Atur MySQL pada `.env` (`DB_DATABASE=siakad`) dan buat database.
2. Jalankan `composer install`.
3. Jalankan `php artisan migrate --seed`.
4. Jalankan `php artisan storage:link`.
5. Jalankan `php artisan serve`.

Akreditasi demo:
- Admin: `admin@siakad.test` / `password`
- Dosen: `dosen@siakad.test` / `password`
- Mahasiswa: `mahasiswa@siakad.test` / `password`

Dokumentasi ERD: `docs/erd.svg`; koleksi Postman: `docs/postman_siakad.json`.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
