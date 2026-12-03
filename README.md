# Educational Platform API

A Laravel REST API for an academic catalogue: **countries → universities → faculties → departments → courses**, each with images. Students and visitors can browse the catalogue, and admins manage it through protected endpoints. Validation messages are in Arabic.

Built with **Laravel 10 · Sanctum · Spatie Media Library · MySQL**.

---

## Features

- **Five-level academic hierarchy** with Eloquent relationships: a country has universities, a university has faculties, and so on down to courses.
- **Images for every entity** through Spatie Media Library.
- **Token authentication** with Laravel Sanctum: register, login and logout, with tokens that expire after 24 hours.
- **Role-based access:** anyone can read the catalogue, and only admins can create, update or delete.
- **Strong password rules** on registration (upper case, lower case and a number) with Arabic error messages.
- **Hardened registration:** only validated fields are saved, so a client can never grant itself admin rights. Feature tests cover this.

---

## API

| Method | Endpoint | Access |
|---|---|---|
| `POST` | `/api/register` | public |
| `POST` | `/api/login` | public |
| `POST` | `/api/logout` | signed in |
| `GET` | `/api/countries`, `/api/universities`, `/api/faculties`, `/api/departments`, `/api/courses` | public |
| `GET` | `/api/{resource}/{id}` | admin |
| `POST` | `/api/{resource}` | admin |
| `PUT/PATCH` | `/api/{resource}/{id}` | admin |
| `DELETE` | `/api/{resource}/{id}` | admin |

`{resource}` is one of `countries`, `universities`, `faculties`, `departments` or `courses`. Send `Authorization: Bearer <token>` for protected routes.

---

## Getting started

```bash
git clone https://github.com/SaleemAliMohmmed/educational_platform_api.git
cd educational_platform_api

composer install
cp .env.example .env
php artisan key:generate
```

Set your MySQL connection in `.env`, then:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

> Requires PHP 8.1–8.3 with the `exif` extension (used by Spatie Media Library).

### Creating an admin

Admin rights can't be set through the API. Register a normal account, then promote it:

```bash
php artisan user:make-admin you@example.com
```

### Tests

```bash
php artisan test
```

Tests run on an in-memory SQLite database.

---

## Author

**Saleem Ali Mohammed Qaid**: Full-Stack Engineer & AI Researcher
[GitHub](https://github.com/SaleemAliMohmmed) · [Email](mailto:engsaleemali65@gmail.com)
