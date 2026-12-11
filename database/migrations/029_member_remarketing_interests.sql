ALTER TABLE `members`
    ADD COLUMN `marketing_consent` TINYINT(1) NOT NULL DEFAULT 0;

CREATE TABLE `member_interests` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `member_id` INT NOT NULL,
    `category_id` INT NOT NULL,
    `product_id` INT NULL,
    `action_type` ENUM('signup','view','wishlist','click') NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_member_category` (`member_id`, `category_id`),
    KEY `idx_category_created` (`category_id`, `created_at`),
    CONSTRAINT `member_interests_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
    CONSTRAINT `member_interests_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
