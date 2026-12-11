# NeighborHub

A Laravel web application that connects people living in the same housing society:
**share and borrow items**, **report and confirm community alerts**, and **post to the community**.

> Final project, Laravel Web Development. Instructor: Qadir Hassan. Team: Hassan Abbas and *(friend's name)*.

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
| Website + admin templates | Bootstrap 5 website, AdminLTE 4 admin; shared `public/css/theme.css` |

## Setup

```bash
git clone https://github.com/<your-username>/neighborhub.git
cd neighborhub
composer install
cp .env.example .env
php artisan key:generate
# create an empty MySQL database named "neighborhub", then set DB_* in .env
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000

### Demo accounts
| Role | Email | Password |
|---|---|---|
| Admin | admin@neighborhub.test | password |
| User | user@neighborhub.test | password |
| User | ayesha@neighborhub.test | password |

## How to use

**Residents:** register, then (1) list an item under *Share & Borrow*, (2) request someone else's item with dates,
(3) manage requests under *Borrow requests*, (4) report an outage under *Alerts* and press *Same here* on others' reports,
(5) write a post and comment under *Community*. Edit your avatar in *My profile*.

**Admin:** log in and open *Admin panel*: dashboard statistics, category CRUD, and moderation (search + delete)
for users, items, alerts and posts. Admins can also promote/demote users.

## Folder structure (custom parts)

```
app/
  Http/Controllers/        Item, BorrowRequest, Alert, Post, Comment, Profile, Home
  Http/Controllers/Admin/  Dashboard, Category, User, Item, Alert, Post
  Http/Middleware/IsAdmin.php
  Http/Requests/           ItemRequest, AlertRequest, PostRequest
  Models/                  User, Category, Item, BorrowRequest, Alert, Post, Comment
  Policies/                Item, Alert, Post, Comment
config/neighborhub.php     area suggestions
database/{migrations,factories,seeders}
resources/views/{layouts,partials,components,items,borrow_requests,alerts,posts,comments,profile,admin}
routes/web.php
public/css/theme.css       shared colours + font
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
| Hassan Abbas | Setup, authentication, layouts, middleware, Module 1, admin panel |
| *(friend)* | Module 2 (Alerts), Module 3 (Posts & Comments), README, testing |

## Tech
Laravel 11/12 · PHP 8.2+ · MySQL · Blade · Bootstrap 5 · AdminLTE 4 · Git/GitHub
