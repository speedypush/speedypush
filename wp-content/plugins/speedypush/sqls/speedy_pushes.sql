
--
-- Table structure `speedy_pushes`
--

CREATE TABLE IF NOT EXISTS `{wp_prefix}speedy_pushes` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `send_type` tinyint(3) UNSIGNED NOT NULL,
  `ttl` SMALLINT (6) UNSIGNED DEFAULT '360',
  `scheduled_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip` varchar(20) NOT NULL,
  `status` tinyint(3) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `title` (`title`),
  KEY `description` (`description`)
) ENGINE=InnoDB {wp_charset};
