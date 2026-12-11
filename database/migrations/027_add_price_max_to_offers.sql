ALTER TABLE `offers`
    ADD COLUMN `price_max` bigint UNSIGNED NULL DEFAULT NULL AFTER `price_idr`;
