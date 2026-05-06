-- ============================================================
-- Expense Tracker System — Database Setup
-- ============================================================

CREATE DATABASE IF NOT EXISTS `expense_tracker`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `expense_tracker`;

-- ------------------------------------------------------------
-- Users table (basic auth)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100)  NOT NULL,
  `email`      VARCHAR(255)  NOT NULL UNIQUE,
  `password`   VARCHAR(255)  NOT NULL,
  `created_at` TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Categories lookup table
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
  `id`    INT AUTO_INCREMENT PRIMARY KEY,
  `name`  VARCHAR(100) NOT NULL UNIQUE,
  `color` VARCHAR(7)   NOT NULL
) ENGINE=InnoDB;

INSERT INTO `categories` (`name`, `color`) VALUES
  ('Food',          '#FF6B6B'),
  ('Transport',     '#4ECDC4'),
  ('Shopping',      '#45B7D1'),
  ('Bills',         '#96CEB4'),
  ('Entertainment', '#FFEAA7'),
  ('Health',        '#DDA0DD'),
  ('Education',     '#98D8C8'),
  ('Other',         '#B8B8B8');

-- ------------------------------------------------------------
-- Expenses table
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `expenses` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`     INT            NOT NULL,
  `title`       VARCHAR(255)   NOT NULL,
  `amount`      DECIMAL(10,2)  NOT NULL CHECK (`amount` > 0),
  `category`    VARCHAR(100)   NOT NULL,
  `date`        DATE           NOT NULL,
  `notes`       TEXT           NULL,
  `created_at`  TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Index for common queries
CREATE INDEX idx_expenses_user   ON `expenses` (`user_id`);
CREATE INDEX idx_expenses_date   ON `expenses` (`date`);
CREATE INDEX idx_expenses_cat    ON `expenses` (`category`);
