-- Run this in phpMyAdmin or MySQL CLI while the selected database is SMS_DB_NAME.
-- This migration adds the password reset table and documents the activity
-- log columns used by the application.

-- Password reset tokens
CREATE TABLE IF NOT EXISTS password_resets (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email      VARCHAR(180) NOT NULL,
    token      VARCHAR(64)  NOT NULL UNIQUE,
    expires_at TIMESTAMP    NOT NULL,
    used       TINYINT(1)   NOT NULL DEFAULT 0,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_token (token),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- The application schema uses activity_log.created_at and details.
-- Existing installations should add these columns manually if absent:
-- ALTER TABLE activity_log ADD COLUMN details TEXT DEFAULT NULL AFTER action;
