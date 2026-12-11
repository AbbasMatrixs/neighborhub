# NeighborHub

A Laravel web application that connects people living in the same housing society:
**share and borrow items**, **report and confirm community alerts**, and **post to the community**.

> Final project, Laravel Web Development. Instructor: Qadir Hassan. Team: Hassan Abbas and `<friend name>`.

## Modules (all with full CRUD)

| Module | What users can do | Entities |
|---|---|---|
| **1. Share & Borrow** | List items with photos, search/filter, send borrow requests, owners accept/reject/mark returned | Categories, Items, Borrow Requests |
| **2. Community Alerts** | Report electricity, water, gas and road issues; neighbours press **"Same here"**; owner marks resolved | Alerts (+ confirmations) |
| **3. Community Posts** | Announcements, recommendations, help requests, lost & found; comment on posts | Posts, Comments |

Everything is free to run: no paid APIs, maps, SMS or payment gateways.

## Requirements coverage

| Requirement | Where |
|---|---|
| Authentication + roles | `laravel/ui` auth, `users.role` (`user` / `admin`) |
| CRUD with Eloquent | Items, Borrow Requests, Alerts, Posts, Comments, Categories |
| Validation | Form Requests (`app/Http/Requests`) + inline rules; errors shown under each field |
| File uploads | Avatar, item photo, post image: `Storage` public disk, type + 2 MB limit |
| Search | Items (keyword, category, area), Alerts (keyword, type, area, status), Posts (keyword, type), admin tables |
| Pagination | Every list, including admin tables (Bootstrap 5 links) |
| Custom middleware | `App\Http\Middleware\IsAdmin` (alias `admin`) protects `/admin/*` |
| Authorization | Policies: `ItemPolicy`, `AlertPolicy`, `PostPolicy`, `CommentPolicy` |
| Blade | `layouts/`, `partials/`, `components/` (item, alert, post cards) |
| Website + admin templates | Garo Estate public skin + Bootstrap 5.3, AdminLTE 4 admin; shared `public/css/theme.css` |

## Requirements

- PHP 8.2+
- Composer
- MySQL (e.g. XAMPP)
- Git
- *(Node.js / `npm install` is not required; Bootstrap 5, AdminLTE 4, and Garo Estate assets load from CDN and `public/garo/`.)*

## Setup

```bash
git clone https://github.com/<your-username>/neighborhub.git
cd neighborhub
composer install
cp .env.example .env
php artisan key:generate
```

Create an empty MySQL database named `neighborhub`, then update `.env`:

```env
APP_NAME=NeighborHub
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=neighborhub
DB_USERNAME=root
DB_PASSWORD=
MAIL_MAILER=log
```

Run migrations, seed demo data, create the storage symlink, and start the server:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000 (Admin panel: http://127.0.0.1:8000/admin)

### Demo accounts
| Role | Email | Password |
|---|---|---|
| Admin | `admin@neighborhub.test` | `password` |
| User | `user@neighborhub.test` | `password` |
| User | `ayesha@neighborhub.test` | `password` |

## How to use

**Residents:** register, then (1) list an item under *Share & Borrow*, (2) request someone else's item with dates,
(3) manage requests under *Borrow requests*, (4) report an outage under *Alerts* and press *Same here* on others' reports,
(5) write a post and comment under *Community*. Edit your avatar in *My profile*.

**Admin:** log in and open *Admin panel*: dashboard statistics, category CRUD, and moderation (search + delete)
for users, items, alerts and posts. Admins can also promote/demote users.

## Folder structure (custom parts)

```
app/
  Http/Controllers/        Home, Item, BorrowRequest, Alert, Post, Comment, Profile
  Http/Controllers/Auth/   Login, Register (extended with phone & area)
  Http/Controllers/Admin/  Dashboard, Category, User, Item, Alert, Post
  Http/Middleware/IsAdmin.php
  Http/Requests/           ItemRequest, AlertRequest, PostRequest
  Models/                  User, Category, Item, BorrowRequest, Alert, Post, Comment
  Policies/                ItemPolicy, AlertPolicy, PostPolicy, CommentPolicy
config/neighborhub.php     area suggestions for forms
database/
  factories/               ItemFactory, AlertFactory, PostFactory
  migrations/              users profile fields, categories, items, borrow_requests, alerts, alert_confirmations, posts, comments
  seeders/                 DatabaseSeeder (admin + demo users, categories, sample records)
public/
  css/theme.css            shared colours + font (website & AdminLTE)
  garo/                    Garo Estate public skin assets (css, js, fonts, img, garo-bs5.css)
resources/views/
  layouts/                 app.blade.php (public Garo + BS5), admin.blade.php (AdminLTE 4)
  partials/                navbar, footer, flash, areas, admin-sidebar, admin-search
  components/              item-card, alert-card, post-card
  items/                   index, show, create, edit, _form
  borrow_requests/         index (sent & received)
  alerts/                  index, show, create, edit, _form
  posts/                   index, show, create, edit, _form
  comments/                edit
  profile/                 edit (profile + avatar upload)
  auth/                    login, register
  admin/                   dashboard, categories/, users/, items/, alerts/, posts/
routes/web.php
```

## Database (ER summary)

```
users 1─∞ items 1─∞ borrow_requests ∞─1 users (borrower)
categories 1─∞ items
users 1─∞ alerts ∞─∞ users          (pivot: alert_confirmations = "Same here")
users 1─∞ posts 1─∞ comments ∞─1 users
```
Draw the diagram at https://dbdiagram.io and add the screenshot here.

## Screenshots
*(add screenshots of: home, items list, item detail, borrow requests, alerts, post + comments, admin dashboard)*

## Team
| Member | Responsibility |
|---|---|
| Hassan Abbas | Setup, authentication, layouts, middleware, Module 1 (Share & Borrow), admin panel |
| `<friend name>` | Module 2 (Community Alerts), Module 3 (Posts & Comments), README, testing |

## Tech
Laravel 12 · PHP 8.2+ · MySQL · Blade · Bootstrap 5 · Garo Estate · AdminLTE 4 · Git/GitHub
