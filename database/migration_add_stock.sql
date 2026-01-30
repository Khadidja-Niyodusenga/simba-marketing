-- Run this if your products table was created without the stock column
ALTER TABLE `products` ADD COLUMN `stock` int(11) NOT NULL DEFAULT 0 AFTER `price`;
