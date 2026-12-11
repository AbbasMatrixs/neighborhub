# NeighborHub: how to install this kit (10 minutes)

This kit contains every custom file for the project. You create a fresh Laravel app,
install the auth scaffold, then **copy the kit over it** (overwriting when asked).

Requirements: PHP 8.2+, Composer, MySQL (XAMPP is fine), Git. Laravel 11 or 12.

## 1. Create the project
```bash
composer create-project laravel/laravel neighborhub
cd neighborhub
git init && git add . && git commit -m "chore: initial Laravel project"
```

## 2. Database
Start Apache + MySQL in XAMPP. In phpMyAdmin create a database called `neighborhub`.
Edit `.env`:
```
APP_NAME=NeighborHub
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=neighborhub
DB_USERNAME=root
DB_PASSWORD=
MAIL_MAILER=log
```

## 3. Authentication scaffold (Laravel's built-in auth)
```bash
composer require laravel/ui
php artisan ui bootstrap --auth
```
Do NOT run `npm install` (we load Bootstrap from a CDN).
```bash
git add . && git commit -m "feat: add laravel/ui authentication scaffold"
```

## 4. Copy this kit over the project
Unzip the kit and copy **everything inside the `neighborhub-kit` folder** into your project
root, choosing "Replace" for existing files (`routes/web.php`, `bootstrap/app.php`,
`User.php`, `AppServiceProvider.php`, `Controller.php`, the auth controllers and
`resources/views/layouts/app.blade.php`).

The kit's `layouts/app.blade.php`, `home.blade.php`, `auth/login.blade.php` and `auth/register.blade.php`
replace the scaffold versions (they contain no `@vite` lines). Other scaffold views (password reset)
keep working because they extend the same `layouts.app`.

```bash
git add . && git commit -m "feat: add NeighborHub modules, admin panel and views"
```

## 5. Run
```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```
Open http://127.0.0.1:8000

| Role  | Email                    | Password |
|-------|--------------------------|----------|
| Admin | admin@neighborhub.test   | password |
| User  | user@neighborhub.test    | password |
| User  | ayesha@neighborhub.test  | password |

Admin panel: http://127.0.0.1:8000/admin

## 6. Common problems
| Problem | Fix |
|---|---|
| `Vite manifest not found` | An old scaffold view still has `@vite`. Make sure the kit's `layouts/app.blade.php` replaced the original. |
| Images don't show | Run `php artisan storage:link` (delete `public/storage` first if it exists as a broken folder). |
| `Access denied for user 'root'` | Check `DB_*` in `.env`, then `php artisan config:clear`. |
| `Target class [admin] does not exist` / alias error | `bootstrap/app.php` was not replaced. Re-copy the kit. |
| Page looks unstyled | You are offline: Bootstrap/AdminLTE load from a CDN. |
| Upload fails | Image must be jpg/png/webp and under 2 MB; also check `upload_max_filesize` in php.ini. |

## 7. Team workflow (Git)
```bash
git checkout -b feature/alerts      # friend works on a branch
git add . && git commit -m "feat: alert CRUD"
git push -u origin feature/alerts   # open a Pull Request on GitHub, then merge
```
Suggested split: Hassan = auth, layouts, Module 1, admin; Friend = Module 2 (Alerts) and Module 3 (Posts/Comments).
Commit after every small piece. Example messages: `feat: item CRUD with image upload`, `fix: borrow date validation`.
