<?php
/**
 * ChefMate – Main Configuration
 * Values can be overridden by environment variables (for Railway, Render, etc.)
 */

// ─── Environment ─────────────────────────────────────────────────────────────
define('APP_NAME', 'ChefMate');
define('APP_URL',  rtrim(getenv('APP_URL')  ?: 'http://localhost/chefmate', '/'));
define('APP_ENV',  getenv('APP_ENV')        ?: 'development');

// ─── Database ─────────────────────────────────────────────────────────────────
define('DB_HOST',    getenv('DB_HOST')    ?: 'localhost');
define('DB_NAME',    getenv('DB_NAME')    ?: 'chefmate');
define('DB_USER',    getenv('DB_USER')    ?: 'root');
define('DB_PASS',    getenv('DB_PASS')    ?: '');
define('DB_CHARSET', 'utf8mb4');

// ─── JWT ──────────────────────────────────────────────────────────────────────
define('JWT_SECRET', getenv('JWT_SECRET') ?: 'your_jwt_secret_change_this_in_production');
define('JWT_EXPIRY',  604800);

// ─── Spoonacular API ──────────────────────────────────────────────────────────
define('SPOONACULAR_API_KEY',  getenv('SPOONACULAR_API_KEY')  ?: '9406e0eced05483b88319867f3f1c1ca');
define('SPOONACULAR_API_KEY2', getenv('SPOONACULAR_API_KEY2') ?: '1dab5fcf58214d349acf0a70dd9f560b');
define('SPOONACULAR_API_KEY3', getenv('SPOONACULAR_API_KEY3') ?: '9091a1aef3121878af35bce63103d38d44b7eb2f');
define('SPOONACULAR_API_KEY4', getenv('SPOONACULAR_API_KEY4') ?: 'f7ec3f7b112b441e8cfe1960894a6e8f');
define('SPOONACULAR_API_KEY5', getenv('SPOONACULAR_API_KEY5') ?: 'fcd970bf97bf45f58e8135abf7907abe');
define('SPOONACULAR_BASE_URL', 'https://api.spoonacular.com');

// ─── Session ──────────────────────────────────────────────────────────────────
define('SESSION_NAME',     'chefmate_session');
define('SESSION_LIFETIME',  604800);

// ─── Security ─────────────────────────────────────────────────────────────────
define('BCRYPT_COST',     12);
define('CSRF_TOKEN_NAME', 'csrf_token');
