-- 拍卖商城数据库结构
-- Database: thinkphp

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20) DEFAULT '',
    `avatar` VARCHAR(255) DEFAULT '',
    `balance` DECIMAL(10,2) DEFAULT 0.00,
    `role` ENUM('user','admin') DEFAULT 'user',
    `status` TINYINT DEFAULT 1,
    `create_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `update_time` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_username` (`username`),
    UNIQUE KEY `uk_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(500) DEFAULT '',
    `sort_order` INT DEFAULT 0,
    `create_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `update_time` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `items` (
    `id` INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT,
    `category_id` INT UNSIGNED DEFAULT 0,
    `seller_id` INT UNSIGNED NOT NULL,
    `starting_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `current_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `reserve_price` DECIMAL(10,2) DEFAULT 0.00,
    `increment_amount` DECIMAL(10,2) DEFAULT 100.00,
    `start_time` DATETIME NOT NULL,
    `end_time` DATETIME NOT NULL,
    `status` ENUM('pending','active','sold','ended','cancelled') DEFAULT 'pending',
    `images` JSON DEFAULT NULL,
    `view_count` INT UNSIGNED DEFAULT 0,
    `bid_count` INT UNSIGNED DEFAULT 0,
    `winner_id` INT UNSIGNED DEFAULT 0,
    `create_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `update_time` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_category` (`category_id`),
    INDEX `idx_seller` (`seller_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_end_time` (`end_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `bids` (
    `id` INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    `item_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `max_amount` DECIMAL(10,2) DEFAULT 0.00,
    `is_auto_bid` TINYINT DEFAULT 0,
    `status` ENUM('active','outbid','won','lost','cancelled') DEFAULT 'active',
    `create_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_item` (`item_id`),
    INDEX `idx_user` (`user_id`),
    INDEX `idx_amount` (`amount`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `orders` (
    `id` INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    `order_no` VARCHAR(50) NOT NULL,
    `item_id` INT UNSIGNED NOT NULL,
    `buyer_id` INT UNSIGNED NOT NULL,
    `seller_id` INT UNSIGNED NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `status` ENUM('pending_payment','paid','shipped','delivered','completed','cancelled') DEFAULT 'pending_payment',
    `address_id` INT UNSIGNED DEFAULT 0,
    `payment_time` DATETIME DEFAULT NULL,
    `delivery_time` DATETIME DEFAULT NULL,
    `create_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `update_time` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_order_no` (`order_no`),
    INDEX `idx_buyer` (`buyer_id`),
    INDEX `idx_seller` (`seller_id`),
    INDEX `idx_item` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `addresses` (
    `id` INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `receiver_name` VARCHAR(50) NOT NULL,
    `receiver_phone` VARCHAR(20) NOT NULL,
    `province` VARCHAR(50) DEFAULT '',
    `city` VARCHAR(50) DEFAULT '',
    `district` VARCHAR(50) DEFAULT '',
    `detail_address` VARCHAR(255) NOT NULL,
    `is_default` TINYINT DEFAULT 0,
    `create_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `update_time` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `watchlist` (
    `id` INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `item_id` INT UNSIGNED NOT NULL,
    `create_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_user_item` (`user_id`,`item_id`),
    INDEX `idx_user` (`user_id`),
    INDEX `idx_item` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `notifications` (
    `id` INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `content` TEXT,
    `type` VARCHAR(50) DEFAULT 'system',
    `is_read` TINYINT DEFAULT 0,
    `create_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_user` (`user_id`),
    INDEX `idx_read` (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 插入默认分类数据
INSERT INTO `categories` (`name`, `description`, `sort_order`) VALUES
('艺术品', '书画、雕塑、古董等艺术品', 1),
('收藏品', '邮票、钱币、手办、卡片等收藏品', 2),
('电子产品', '手机、相机、电脑等数码产品', 3),
('珠宝手表', '钻石、黄金、名表等奢侈品', 4),
('家具家居', '家具、家居装饰品', 5),
('汽车', '二手车、老爷车等', 6),
('酒类', '名酒、陈年佳酿', 7),
('其他', '其他拍卖品', 8);

-- 插入默认管理员
INSERT INTO `users` (`username`, `email`, `password`, `role`) VALUES
('admin', 'admin@auction.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- 默认管理员密码: password
