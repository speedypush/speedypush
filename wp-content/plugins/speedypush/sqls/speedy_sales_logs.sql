
--
-- Table structure `speedy_sales_logs`
--

CREATE TABLE IF NOT EXISTS `{wp_prefix}speedy_sales_logs` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `push_id` int(11) UNSIGNED NOT NULL,
  `subs_id` int(11) UNSIGNED NOT NULL,
  `order_id` int(11) UNSIGNED NOT NULL,
  `log_type` tinyint(3) UNSIGNED NOT NULL,
  `cart_amount` int(11) UNSIGNED NOT NULL,
  `cart_item_count` tinyint(3) UNSIGNED NOT NULL,
  `cart_items` text,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `push_id` (`push_id`),
  KEY `subs_id` (`subs_id`),
  KEY `log_type` (`log_type`),
  KEY `cart_amount` (`cart_amount`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB {wp_charset};
