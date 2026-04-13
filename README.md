# ChefMate 🍳

A full-stack recipe discovery and meal planning web app built with **PHP 8, MySQL, Bootstrap 5, and the Spoonacular API**.

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8%2B-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

---

## Features

- 🔍 **Recipe Explorer** — Browse and search 380,000+ recipes powered by Spoonacular
- 🗓️ **Meal Planner** — Drag recipes into a weekly grid (Breakfast / Lunch / Dinner)
- 🛒 **Grocery List** — Auto-generate a shopping list from your meal plan
- ❤️ **Favorites** — Save and manage your personal recipe collection
- 🌙 **Dark Mode** — Full dark/light theme toggle
- 🔐 **Auth** — JWT-based register/login with bcrypt password hashing
- 📱 **Responsive** — Mobile-first layout with Bootstrap 5
- 🔄 **API Fallback** — Automatically rotates to a backup Spoonacular key, then falls back to mock data if both quotas are exceeded

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8+, PDO |
| Database | MySQL 8 / MariaDB 10.4+ |
| Frontend | HTML5, CSS3, Vanilla JS, Bootstrap 5.3 |
| Auth | JWT HS256 (pure PHP, no dependencies) + bcrypt |
| External API | [Spoonacular Food API](https://spoonacular.com/food-api) |
| Server | Apache / XAMPP |

---

## Project Structure

```
chefmate/
├── api/
│   ├── auth/               register, login, logout, me, session-sync
│   ├── recipes/            index (browse/random), detail, search
│   ├── favorites/          CRUD favorites
│   ├── meal-plans/         CRUD meal plans + items
│   ├── grocery-list/       generate + fetch grocery list
│   ├── spoonacular_service.php   API wrapper with key rotation + mock fallback
│   └── mock_recipes.php          offline mock data (12 recipes)
├── assets/
│   ├── css/                main.css, components.css (+ full dark mode)
│   ├── js/                 app.js, auth.js, recipes.js, recipe-details.js,
│   │                       meal-planner.js, grocery-list.js
│   └── images/
├── config/
│   ├── config.php          app settings, API keys, JWT secret
│   └── database.php        PDO connection
├── database/
│   └── schema.sql          full MySQL schema
├── includes/
│   ├── head.php            HTML head (meta, CSS links)
│   ├── navbar.php          responsive navbar
│   ├── footer.php          footer + JS includes
│   ├── helpers.php         jsonResponse, sanitize, auth helpers
│   └── jwt.php             JWT encode/decode (HS256)
├── middleware/
│   └── auth_middleware.php requireJwt() for protected API routes
├── index.php               landing page
├── recipes.php             recipe explorer
├── recipe-details.php      single recipe view
├── my-recipes.php          saved favorites
├── meal-planner.php        weekly meal planner
├── grocery-list.php        grocery list
├── profile.php             user profile + stats
├── login.php
├── register.php
└── .htaccess               security headers, Authorization header passthrough
```

---

## Quick Start (XAMPP)

### 1. Clone the repo

```bash
git clone https://github.com/kenniperalta02-cmd/chefmate.git
```

Place the `chefmate` folder inside `C:/xampp/htdocs/`.

### 2. Create the database

Open **phpMyAdmin** → New → create database `chefmate` → Import → select `database/schema.sql` → Go.

### 3. Configure

Edit `config/config.php`:

```php
define('APP_URL',  'http://localhost/chefmate');

define('DB_HOST',  'localhost');
define('DB_NAME',  'chefmate');
define('DB_USER',  'root');
define('DB_PASS',  '');

define('SPOONACULAR_API_KEY',  'YOUR_PRIMARY_KEY');
define('SPOONACULAR_API_KEY2', 'YOUR_BACKUP_KEY');   // optional, auto-rotates on quota

define('JWT_SECRET', 'change-this-to-a-long-random-string');
```

### 4. Get a Spoonacular API key

1. Sign up free at [spoonacular.com/food-api](https://spoonacular.com/food-api)
2. Copy your API key from the dashboard
3. Paste it into `config/config.php`

> **Quota tip:** The free tier gives 150 requests/day. ChefMate automatically rotates to `SPOONACULAR_API_KEY2` if the first key hits its limit, then falls back to built-in mock data so the app never breaks.

### 5. Start Apache + MySQL in XAMPP, then open:

```
http://localhost/chefmate/
```

---

## API Reference

### Auth
| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| POST | `/api/auth/register.php` | — | Register new user |
| POST | `/api/auth/login.php` | — | Login, returns JWT |
| POST | `/api/auth/logout.php` | — | Clear session |
| GET | `/api/auth/me.php` | JWT | Get current user |

### Recipes
| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | `/api/recipes/index.php` | — | Browse / random recipes |
| GET | `/api/recipes/index.php?query=pasta` | — | Search with filters |
| GET | `/api/recipes/detail.php?id=716429` | — | Single recipe detail |
| GET | `/api/recipes/search.php?query=X` | — | Search (used by meal planner modal) |

### Favorites
| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | `/api/favorites/index.php` | JWT | List saved recipes |
| POST | `/api/favorites/index.php` | JWT | Save a recipe |
| DELETE | `/api/favorites/index.php?recipe_id=X` | JWT | Remove a recipe |

### Meal Plans
| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | `/api/meal-plans/index.php` | JWT | List all plans with items |
| POST | `/api/meal-plans/index.php` | JWT | Create plan for a week |
| PUT | `/api/meal-plans/index.php` | JWT | Add recipe to a plan slot |
| DELETE | `/api/meal-plans/index.php?item_id=X` | JWT | Remove a recipe from plan |
| DELETE | `/api/meal-plans/index.php?plan_id=X` | JWT | Delete entire plan |

### Grocery List
| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | `/api/grocery-list/index.php?week=YYYY-MM-DD` | JWT | Get list for a week |
| POST | `/api/grocery-list/index.php` | JWT | Generate list from meal plan |

---

## Security

- JWT HS256 tokens (pure PHP, zero dependencies)
- `password_hash()` with bcrypt cost 12
- PDO prepared statements — no raw SQL interpolation
- `htmlspecialchars()` output escaping on all user content
- `.htaccess` blocks directory listing, config file access, and passes `Authorization` header to PHP
- `httpOnly` session cookies with `SameSite=Lax`

---

## Known Limitations

- Spoonacular free tier: 150 requests/day per key
- `JSON_ARRAYAGG` requires MariaDB 10.5+ — the meal planner uses PHP-side aggregation for compatibility with older XAMPP versions
- No email verification on registration
- No password reset flow

---

## Deployment (Apache VPS)

```bash
# 1. Upload files
scp -r chefmate/ user@yourserver:/var/www/html/

# 2. Import database
mysql -u root -p chefmate < database/schema.sql

# 3. Update config.php
APP_URL  → https://yourdomain.com/chefmate
APP_ENV  → production
JWT_SECRET → long random string
DB_PASS  → your db password

# 4. Enable HTTPS (Let's Encrypt recommended)
certbot --apache -d yourdomain.com
```

---

## License

MIT — free to use, modify, and distribute.

---

## Credits

- Recipe data by [Spoonacular API](https://spoonacular.com/food-api)
- UI components by [Bootstrap 5](https://getbootstrap.com)
- Icons by [Bootstrap Icons](https://icons.getbootstrap.com)
