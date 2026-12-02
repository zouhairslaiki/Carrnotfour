

-- Add email verification fields
ALTER TABLE `user` ADD COLUMN `email_verified` TINYINT(1) DEFAULT 0 AFTER `PWD`;
ALTER TABLE `user` ADD COLUMN `verification_code` VARCHAR(6) DEFAULT NULL AFTER `email_verified`;
ALTER TABLE `user` ADD COLUMN `code_expires_at` DATETIME DEFAULT NULL AFTER `verification_code`;
ALTER TABLE `user` ADD COLUMN `verified_at` DATETIME DEFAULT NULL AFTER `code_expires_at`;

-- Add user preference fields
ALTER TABLE `user` ADD COLUMN `dark_mode` TINYINT(1) DEFAULT 0 AFTER `verified_at`;
ALTER TABLE `user` ADD COLUMN `language` VARCHAR(10) DEFAULT 'fr' AFTER `dark_mode`;

-- Add created_at timestamp
ALTER TABLE `user` ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `language`;

-- Update existing users (set them as verified for backward compatibility)
UPDATE `user` SET `email_verified` = 1, `verified_at` = NOW() WHERE `email_verified` = 0;
