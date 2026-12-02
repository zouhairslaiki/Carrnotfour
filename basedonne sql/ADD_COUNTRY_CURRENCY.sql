ALTER TABLE `user` 
ADD COLUMN `country` VARCHAR(2) DEFAULT 'FR' AFTER `language`,
ADD COLUMN `currency` VARCHAR(3) DEFAULT 'EUR' AFTER `country`;

UPDATE `user` SET `country` = 'FR', `currency` = 'EUR' WHERE `country` IS NULL OR `currency` IS NULL;
