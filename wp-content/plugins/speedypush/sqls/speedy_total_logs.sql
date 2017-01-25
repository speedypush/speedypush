
--
-- Table structure `speedy_total_logs`
--

CREATE TABLE IF NOT EXISTS `{wp_prefix}speedy_total_logs` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `push_id` int(11) UNSIGNED NOT NULL,
  `log_type` tinyint(3) UNSIGNED NOT NULL,
  `total_count` int(11) UNSIGNED NOT NULL,
  `log_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `push_id` (`push_id`),
  KEY `log_type` (`log_type`),
  KEY `log_date` (`log_date`)
) ENGINE=InnoDB {wp_charset};
