<?php
/**
 * ChefMate – Configuration Template
 * Copy this file to config.php and fill in your values.
 * NEVER commit config.php to version control.
 */

// ─── Environment ─────────────────────────────────────────────────────────────
define('APP_NAME', 'ChefMate');
define('APP_URL',  'http://localhost/chefmate');  // No trailing slash
define('APP_ENV',  'development');                // 'production' on live server

// ─── Database ─────────────────────────────────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_NAME',    'chefmate');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

// ─── JWT ──────────────────────────────────────────────────────────────────────
define('JWT_SECRET', 'CHANGE_THIS_TO_A_LONG_RANDOM_STRING_MIN_32_CHARS');
define('JWT_EXPIRY',  604800); // 7 days in seconds

// ─── Spoonacular API ──────────────────────────────────────────────────────────
// Get your free key at https://spoonacular.com/food-api
define('SPOONACULAR_API_KEY',  'YOUR_PRIMARY_API_KEY_HERE');
define('SPOONACULAR_API_KEY2', 'YOUR_BACKUP_API_KEY_HERE');   // optional fallback
define('SPOONACULAR_API_KEY3', 'YOUR_THIRD_API_KEY_HERE');    // optional second fallback
define('SPOONACULAR_API_KEY4', 'YOUR_FOURTH_API_KEY_HERE');   // optional third fallback
define('SPOONACULAR_BASE_URL', 'https://api.spoonacular.com');

// ─── Session ──────────────────────────────────────────────────────────────────
define('SESSION_NAME',     'chefmate_session');
define('SESSION_LIFETIME',  604800);

// ─── Security ─────────────────────────────────────────────────────────────────
define('BCRYPT_COST',      12);
define('CSRF_TOKEN_NAME',  'csrf_token');
