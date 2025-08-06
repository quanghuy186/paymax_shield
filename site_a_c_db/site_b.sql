
CREATE TABLE `accounts` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `token` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `accounts` (`id`, `username`, `email`, `password`, `created_at`, `token`) VALUES (22, 'amdin', 'amdin@gmail.com', '$2y$10$HzSOqWqcwSHeqperAlIQGe.wFz381T4u5gFNdD7NfJDUAJ3XNSWY.', '2024-09-10 08:18:23', '87e3cae11c20582e87e6388ca5e78e26');


CREATE TABLE `accounts_ruler` (
  `id` int NOT NULL,
  `store_id` int DEFAULT NULL,
  `paypal_account_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `balance_changes` (
  `id` int NOT NULL,
  `paypal_account_id` int DEFAULT NULL,
  `amount` int DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `general_settings` (
  `id` int NOT NULL,
  `hide_cancel_url` tinyint(1) DEFAULT '0',
  `use_telegram` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `general_settings` (`id`, `hide_cancel_url`, `use_telegram`,) VALUES (1, 0, 0);

CREATE TABLE `payment_log` (
  `id` int NOT NULL,
  `store_id` int NOT NULL,
  `store_redirect_id` int NOT NULL,
  `paypal_accout_id` int NOT NULL,
  `total_amount` float NOT NULL,
  `customer_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `total_item` int NOT NULL,
  `order_id` int NOT NULL,
  `status` int NOT NULL,
  `timestamp` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `transaction_id` text,
  `ip_address` varchar(45) DEFAULT NULL,
  'redirect_param' text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `paypal_accounts` (
  `id` int NOT NULL,
  `paypal_group_id` int DEFAULT NULL,
  `paypal_email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` int NOT NULL,
  `is_died` int NOT NULL,
  `is_sandbox` tinyint(1) DEFAULT '0',
  `note` text COLLATE utf8mb4_general_ci,
  `max_amount_receive_per_day` int NOT NULL DEFAULT '1000000',
  `limit_from` date DEFAULT NULL,
  `limit_to` date DEFAULT NULL,
  `data_register` date DEFAULT NULL,
  `limit_amount` float DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `paypal_group` (
  `id` int NOT NULL,
  `group_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `site_ruler` (
  `id` int NOT NULL,
  `store_id` int DEFAULT NULL,
  `store_redirect_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `stores` (
  `id` int NOT NULL,
  `domain_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `consumer_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `consumer_secret` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `alias_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `secret_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` tinyint(1) DEFAULT NULL,
  `is_physical` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `stores_redirect` (
  `id` int NOT NULL,
  `domain_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `transaction_log_detail` (
  `id` int NOT NULL,
  `store_id` int NOT NULL,
  `raw_data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `site_way` int DEFAULT NULL,
  `date_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `order_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `user_login_log` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `login_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `login_ip` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `accounts_ruler`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `balance_changes`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `general_settings`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `payment_log`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`,`store_id`);

ALTER TABLE `paypal_accounts`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `paypal_group`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `site_ruler`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `stores_redirect`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `transaction_log_detail`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `user_login_log`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `accounts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;


ALTER TABLE `accounts_ruler`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `balance_changes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;


ALTER TABLE `general_settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;


ALTER TABLE `payment_log`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `paypal_accounts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `paypal_group`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;


ALTER TABLE `site_ruler`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;


ALTER TABLE `stores`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;


ALTER TABLE `stores_redirect`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;


ALTER TABLE `transaction_log_detail`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `user_login_log`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--add new 
CREATE TABLE `telegram_settings` (
  `id` int(11) NOT NULL,
  `api_token` varchar(255) DEFAULT NULL,
  `chat_id` varchar(255) DEFAULT NULL,
  `is_active` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `telegram_settings`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `telegram_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT

--Insert No group
INSERT INTO `paypal_group` (`id`, `group_name`, `time_stamp`) VALUES ('99999', 'No Group', current_timestamp());

