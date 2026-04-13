<div align="center">

# 🍳 ChefMate

**Your premium AI-powered recipe & meal planning companion**

[![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?logo=php&logoColor=white&style=for-the-badge)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8%2B-4479A1?logo=mysql&logoColor=white&style=for-the-badge)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white&style=for-the-badge)](https://getbootstrap.com/)
[![Spoonacular](https://img.shields.io/badge/Spoonacular-API-FF6B35?style=for-the-badge)](https://spoonacular.com/food-api)
[![License: MIT](https://img.shields.io/badge/License-MIT-22c55e?style=for-the-badge)](LICENSE)

*Discover 380,000+ recipes · Plan your week · Generate grocery lists — all in one place.*

</div>

---

## ✨ Features

### 🔍 Recipe Discovery
Browse and search over **380,000 recipes** powered by the Spoonacular API. Filter by cuisine, diet, meal type, and intolerances. Click any recipe for full details — ingredients, step-by-step instructions, nutrition facts, and estimated cook time.

### 🗓️ Drag-and-Drop Meal Planner
Plan your entire week with an intuitive **drag-and-drop grid** (Breakfast / Lunch / Dinner × 7 days). Search and add recipes directly from the planner modal, reorder slots, and clear plans in a single click.

### 🛒 Smart Grocery List
Automatically **aggregate ingredients** from your weekly meal plan into a consolidated, category-sorted shopping list. Check off items as you shop and regenerate at any time.

### ❤️ Personal Recipe Collection
Save any recipe to **My Recipes** for instant access. Manage your favorites from a dedicated page with card-level actions.

### 👤 Profile & Account Management
View your personal stats (saved recipes, meals planned, days active), update your display name, change your password, and permanently delete your account — all from a single polished profile page.

### 🌙 Dark / Light Mode
Full **dark/light theme toggle** with system-preference detection and persistent user choice across sessions.

### 🔄 API Fallback System
ChefMate automatically **rotates between two Spoonacular keys** when the daily quota is hit, then gracefully falls back to curated **mock data** (12 recipes) so the app is always functional — even offline.

### 🔐 Secure Authentication
JWT HS256 tokens, bcrypt password hashing (cost 12), PDO prepared statements, `httpOnly` cookies — built security-first from day one.

### 📱 Fully Responsive
Mobile-first layout with Bootstrap 5, tested across phones, tablets, and desktops.

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | PHP 8+, PDO |
| **Database** | MySQL 8 / MariaDB 10.4+ |
| **Frontend** | HTML5, Vanilla CSS, Vanilla JS, Bootstrap 5.3 |
| **Auth** | JWT HS256 (pure PHP, zero dependencies) + bcrypt |
| **External API** | [Spoonacular Food API](https://spoonacular.com/food-api) |
| **Server** | Apache / XAMPP (local) or any Apache VPS |

---

## 📁 Project Structure

```
chefmate/
├── api/
│   ├── auth/                     # register, login, logout, me, session-sync
│   ├── recipes/                  # browse/random, detail, search
│   ├── favorites/                # CRUD favorites
│   ├── meal-plans/               # CRUD meal plans + items
│   ├── grocery-list/             # generate + fetch grocery list
│   ├── spoonacular_service.php   # API wrapper — key rotation + mock fallback
│   └── mock_recipes.php          # 12 offline demo recipes
│
├── assets/
│   ├── css/
│   │   ├── main.css              # design system, layout, dark mode tokens
│   │   └── components.css        # cards, modals, navbar, animations
│   ├── js/
│   │   ├── app.js                # global helpers, theme toggle
│   │   ├── auth.js               # login / register flow
│   │   ├── recipes.js            # explorer page — infinite scroll, filters
│   │   ├── recipe-details.js     # single recipe view, toggle favorite
│   │   ├── meal-planner.js       # drag-and-drop planner
│   │   ├── grocery-list.js       # shopping list generation & check-off
│   │   ├── my-recipes.js         # favorites management
│   │   └── profile.js            # profile stats, password change, delete account
│   └── images/
│
├── config/
│   ├── config.php                # app settings, API keys, JWT secret
│   ├── config.example.php        # safe template (no real secrets)
│   └── database.php              # PDO singleton connection
│
├── database/
│   └── schema.sql                # full MySQL schema + seed structure
│
├── includes/
│   ├── head.php                  # HTML <head> — meta tags, CSS links
│   ├── navbar.php                # responsive navbar with auth state
│   ├── footer.php                # footer + JS includes
│   ├── helpers.php               # jsonResponse(), sanitize(), auth helpers
│   └── jwt.php                   # JWT encode/decode (HS256, pure PHP)
│
├── middleware/
│   └── auth_middleware.php       # requireJwt() — protects API routes
│
├── index.php                     # landing / dashboard page
├── recipes.php                   # recipe explorer
├── recipe-details.php            # single recipe view
├── my-recipes.php                # saved favorites
├── meal-planner.php              # weekly meal planner
├── grocery-list.php              # grocery list
├── profile.php                   # user profile + account settings
├── login.php
├── register.php
├── .htaccess                     # security headers, auth header passthrough
├── composer.json
└── Procfile                      # for PaaS deployment (e.g., Heroku)
```

---

## 🚀 Quick Start (XAMPP)

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) with Apache + MySQL running
- PHP 8.0+
- A free [Spoonacular API key](https://spoonacular.com/food-api)

---

### 1. Clone the Repository

```bash
git clone https://github.com/kenniperalta02-cmd/chefmate.git C:/xampp/htdocs/chefmate
```

> Or download the ZIP and extract it to `C:/xampp/htdocs/chefmate`.

---

### 2. Create the Database

1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **New** → name it `chefmate` → click **Create**
3. Select the `chefmate` database → **Import** tab → choose `database/schema.sql` → **Go**

---

### 3. Configure the App

Copy the example config and fill in your values:

```bash
cp config/config.example.php config/config.php
```

Edit `config/config.php`:

```php
// App
define('APP_URL',  'http://localhost/chefmate');
define('APP_ENV',  'development');          // 'production' on live server

// Database
define('DB_HOST',  'localhost');
define('DB_NAME',  'chefmate');
define('DB_USER',  'root');
define('DB_PASS',  '');                    // your MySQL password

// Spoonacular (get yours at spoonacular.com/food-api)
define('SPOONACULAR_API_KEY',  'YOUR_PRIMARY_KEY');
define('SPOONACULAR_API_KEY2', 'YOUR_BACKUP_KEY'); // optional — auto-rotates on quota

// Security — change this before going to production!
define('JWT_SECRET', 'replace-with-a-long-random-string');
```

> **Free tier tip:** Spoonacular gives 150 requests/day per key. ChefMate rotates to your backup key automatically when the first hits its limit, then falls back to built-in mock data — so the app never goes blank.

---

### 4. Start XAMPP & Open the App

1. Open the **XAMPP Control Panel**
2. Start **Apache** and **MySQL**
3. Navigate to: `http://localhost/chefmate/`

---

## 📡 API Reference

All API endpoints live under `/api/`. JSON is returned for every response.

### 🔑 Authentication

| Method | Endpoint | Auth | Description |
|--------|----------|:----:|-------------|
| `POST` | `/api/auth/register.php` | — | Create account (name, email, password) |
| `POST` | `/api/auth/login.php` | — | Login → returns JWT |
| `POST` | `/api/auth/logout.php` | — | Clears session |
| `GET` | `/api/auth/me.php` | JWT | Get authenticated user info |

### 🍽️ Recipes

| Method | Endpoint | Auth | Description |
|--------|----------|:----:|-------------|
| `GET` | `/api/recipes/index.php` | — | Browse / random recipes |
| `GET` | `/api/recipes/index.php?query=pasta` | — | Search with optional filters |
| `GET` | `/api/recipes/detail.php?id={id}` | — | Full single recipe details |
| `GET` | `/api/recipes/search.php?query={q}` | — | Lightweight search (used by planner modal) |

**Available query params for browse/search:** `query`, `cuisine`, `diet`, `type`, `intolerances`, `number`, `offset`

### ❤️ Favorites

| Method | Endpoint | Auth | Description |
|--------|----------|:----:|-------------|
| `GET` | `/api/favorites/index.php` | JWT | List all saved recipes |
| `POST` | `/api/favorites/index.php` | JWT | Save a recipe |
| `DELETE` | `/api/favorites/index.php?recipe_id={id}` | JWT | Remove a recipe |

### 🗓️ Meal Plans

| Method | Endpoint | Auth | Description |
|--------|----------|:----:|-------------|
| `GET` | `/api/meal-plans/index.php` | JWT | List all plans with nested items |
| `POST` | `/api/meal-plans/index.php` | JWT | Create a plan for a week |
| `PUT` | `/api/meal-plans/index.php` | JWT | Add a recipe to a slot |
| `DELETE` | `/api/meal-plans/index.php?item_id={id}` | JWT | Remove a single slot |
| `DELETE` | `/api/meal-plans/index.php?plan_id={id}` | JWT | Delete an entire week |

### 🛒 Grocery List

| Method | Endpoint | Auth | Description |
|--------|----------|:----:|-------------|
| `GET` | `/api/grocery-list/index.php?week=YYYY-MM-DD` | JWT | Fetch list for a week |
| `POST` | `/api/grocery-list/index.php` | JWT | Generate list from a meal plan |

> **Auth header format:** `Authorization: Bearer <token>`

---

## 🔒 Security

| Concern | Mitigation |
|---|---|
| Password storage | `password_hash()` with bcrypt, cost 12 |
| Token auth | JWT HS256, signed with a secret ≥ 32 chars |
| SQL injection | PDO prepared statements throughout |
| XSS | `htmlspecialchars()` on all output |
| Directory traversal | `.htaccess` blocks directory listing & `config/` access |
| CSRF | `SameSite=Lax` + `httpOnly` session cookies |
| Sensitive files | `config.php` excluded from `.gitignore`-tracked secrets |

---

## ⚠️ Known Limitations

- **Spoonacular free tier:** 150 API requests/day per key — use two keys to effectively double this.
- **MariaDB compatibility:** `JSON_ARRAYAGG` requires MariaDB 10.5+. The meal planner uses PHP-side aggregation for compatibility with older XAMPP installs.
- **No email verification** on registration.
- **No password reset** flow (planned for a future release).

---

## 🌐 Production Deployment (Apache VPS)

```bash
# 1. Upload files to your server
scp -r chefmate/ user@yourserver:/var/www/html/

# 2. Import the schema
mysql -u root -p chefmate < database/schema.sql

# 3. Create and update config.php (never commit real secrets)
cp config/config.example.php config/config.php
nano config/config.php
# Set: APP_URL, APP_ENV=production, DB_PASS, JWT_SECRET, API keys

# 4. Enable HTTPS with Let's Encrypt
certbot --apache -d yourdomain.com

# 5. Set correct file permissions
chmod 640 config/config.php
chown www-data:www-data -R /var/www/html/chefmate
```

> Make sure `mod_rewrite` is enabled and `AllowOverride All` is set for your vhost so `.htaccess` rules take effect.

---

## 🤝 Contributing

1. Fork the repo and create your branch: `git checkout -b feature/my-feature`
2. Commit your changes with a clear message: `git commit -m "feat: add XYZ"`
3. Push and open a Pull Request against `main`

Please follow the existing code style (PSR-12 for PHP, consistent JS formatting).

---

## 📄 License

This project is licensed under the **MIT License** — free to use, modify, and distribute. See [LICENSE](LICENSE) for details.

---

## 🙏 Credits

| Resource | Link |
|---|---|
| Recipe data | [Spoonacular Food API](https://spoonacular.com/food-api) |
| UI framework | [Bootstrap 5](https://getbootstrap.com) |
| Icons | [Bootstrap Icons](https://icons.getbootstrap.com) |
| Local dev server | [XAMPP](https://www.apachefriends.org/) |
