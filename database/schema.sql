-- ============================================================
-- ChefMate – MySQL Schema
-- Run this file once to set up the database.
-- Compatible with MySQL 8+ / MariaDB 10.4+
-- ============================================================

CREATE DATABASE IF NOT EXISTS `chefmate`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `chefmate`;

-- ─── Users ───────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(100)    NOT NULL,
    `email`      VARCHAR(191)    NOT NULL,
    `password`   VARCHAR(255)    NOT NULL,
    `avatar`     VARCHAR(500)    DEFAULT NULL,
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Saved / Favourite Recipes ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `recipes_saved` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`          INT UNSIGNED NOT NULL,
    `recipe_id`        INT UNSIGNED NOT NULL,
    `title`            VARCHAR(500) NOT NULL,
    `image`            VARCHAR(500) DEFAULT NULL,
    `ready_in_minutes` SMALLINT UNSIGNED DEFAULT NULL,
    `servings`         TINYINT UNSIGNED  DEFAULT NULL,
    `source_url`       VARCHAR(500) DEFAULT NULL,
    `summary`          TEXT         DEFAULT NULL,
    `created_at`       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_saved_user_recipe` (`user_id`, `recipe_id`),
    KEY `idx_saved_user`   (`user_id`),
    KEY `idx_saved_recipe` (`recipe_id`),
    CONSTRAINT `fk_saved_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Meal Plans ───────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `meal_plans` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED NOT NULL,
    `week_start` DATE         NOT NULL,
    `name`       VARCHAR(200) NOT NULL DEFAULT 'My Meal Plan',
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_plan_user_week` (`user_id`, `week_start`),
    KEY `idx_plan_user` (`user_id`),
    CONSTRAINT `fk_plan_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Meal Plan Items ──────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `meal_plan_items` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `meal_plan_id` INT UNSIGNED NOT NULL,
    `recipe_id`    INT UNSIGNED NOT NULL,
    `title`        VARCHAR(500) NOT NULL,
    `image`        VARCHAR(500) DEFAULT NULL,
    `day_of_week`  TINYINT UNSIGNED NOT NULL COMMENT '0=Mon … 6=Sun',
    `meal_type`    ENUM('BREAKFAST','LUNCH','DINNER','SNACK') NOT NULL,
    `servings`     TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_item_plan` (`meal_plan_id`),
    CONSTRAINT `fk_item_plan`
        FOREIGN KEY (`meal_plan_id`) REFERENCES `meal_plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Grocery Lists ────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `grocery_lists` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`      INT UNSIGNED NOT NULL,
    `meal_plan_id` INT UNSIGNED DEFAULT NULL,
    `week_start`   DATE         NOT NULL,
    `items`        JSON         NOT NULL COMMENT 'Array of {name,amount,unit,checked,recipeTitle}',
    `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_grocery_user` (`user_id`),
    CONSTRAINT `fk_grocery_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_grocery_plan`
        FOREIGN KEY (`meal_plan_id`) REFERENCES `meal_plans` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Categories (static seed) ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `categories` (
    `id`    TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug`  VARCHAR(50)      NOT NULL,
    `label` VARCHAR(100)     NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_cat_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `categories` (`slug`, `label`) VALUES
    ('breakfast',   'Breakfast'),
    ('lunch',       'Lunch'),
    ('dinner',      'Dinner'),
    ('dessert',     'Dessert'),
    ('vegetarian',  'Vegetarian'),
    ('vegan',       'Vegan'),
    ('gluten-free', 'Gluten Free'),
    ('snack',       'Snack');
