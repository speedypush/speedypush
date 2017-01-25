
--
-- Table structure `speedy_subscribers`
--

CREATE TABLE IF NOT EXISTS `{wp_prefix}speedy_subscribers` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `subscription_id` varchar(255) NOT NULL,
  `auth_id` varchar(255) NOT NULL,
  `p256dh` varchar(255) NOT NULL,
  `total_click` int(11) UNSIGNED NOT NULL,
  `total_engage` int(11) UNSIGNED NOT NULL,
  `total_sales` int(11) UNSIGNED NOT NULL,
  `total_revenue` int(11) UNSIGNED NOT NULL,
  `total_push` int(11) UNSIGNED NOT NULL,
  `total_spend` int(11) UNSIGNED NOT NULL,
  `token_status` tinyint(3) UNSIGNED NOT NULL DEFAULT '1',
  `last_interaction` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `browser` enum('ch','fi','sa') NOT NULL DEFAULT 'ch',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip` varchar(20) NOT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `subscription_id` (`subscription_id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB {wp_charset};
