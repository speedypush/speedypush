
--
-- Table structure `speedy_visit_logs`
--

CREATE TABLE IF NOT EXISTS `{wp_prefix}speedy_visit_logs` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `push_id` int(11) UNSIGNED NOT NULL,
  `subs_id` int(11) UNSIGNED NOT NULL,
  `log_type` tinyint(3) UNSIGNED NOT NULL,
  `referrer` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `push_id` (`push_id`),
  KEY `subs_id` (`subs_id`),
  KEY `log_type` (`log_type`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB {wp_charset};
