
/*-- For Company remarks !!! --Ashik
CREATE TABLE `company_remarks` (
  `id` int(11) NOT NULL,
  `remarks` longtext NOT NULL,
  `pin_status` tinyint(1) NOT NULL DEFAULT 0,
  `company_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `company_remarks`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `company_remarks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

-- ---------------------------------

-- For Company Coms purpose !!! --Ashik
CREATE TABLE `company_coms_purpose` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `added_by` int(11) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `status_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


ALTER TABLE `company_coms_purpose`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `company_coms_purpose`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
COMMIT;

-- ---------------------------------


-- For Company Task !!! --Ashik
CREATE TABLE `company_task_type` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `added_by` int(11) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `status_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


ALTER TABLE `company_task_type`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `company_task_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
COMMIT;

-- ---------------------------------

-- For Company Comms !!! --Ashik
CREATE TABLE `company_coms` (
  `id` int(11) NOT NULL,
  `company_id` int(11) UNSIGNED DEFAULT NULL,
  `channel_id` int(11) UNSIGNED DEFAULT NULL,
  `purpose_id` int(11) UNSIGNED DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `remarks` longtext DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


ALTER TABLE `company_coms`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `company_coms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
COMMIT;
-- ---------------------------------

-- For Company Comms Task !!! --Ashik

CREATE TABLE `comms_tasks` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `task_status` int(11) NOT NULL DEFAULT 0,
  `priority` tinyint(4) DEFAULT 0,
  `pin_status` int(11) NOT NULL DEFAULT 0,
  `description` longtext DEFAULT NULL,
  `task_type` int(11) NOT NULL DEFAULT 0,
  `date` varchar(55) DEFAULT NULL,
  `time` TEXT NULL DEFAULT NULL,
  `task_date` datetime DEFAULT NULL,
  `responsible_person` int(11) DEFAULT NULL,
  `added_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `comms_tasks`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `comms_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
COMMIT;

CREATE TABLE `comms_task_activity` (
  `id` int(11) NOT NULL,
  `task_id` int(11) DEFAULT NULL,
  `task_time` varchar(255) DEFAULT NULL,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

ALTER TABLE `comms_task_activity`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `comms_task_activity`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

CREATE TABLE `comms_task_remarks` (
  `id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `remarks` longtext NOT NULL,
  `pin_status` int(11) NOT NULL DEFAULT 0,
  `added_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `comms_task_remarks`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `comms_task_remarks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
COMMIT;

-- ---------------------------------

-- For previous bugs solve !!! --Ashik
ALTER TABLE `accademic_requirements` CHANGE `updated_at` `updated_at` TIMESTAMP NULL DEFAULT NULL;
ALTER TABLE `accademic_requirements` CHANGE `module` `module_type` TEXT NULL DEFAULT NULL;
ALTER TABLE `accademic_requirements` CHANGE `created_at` `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE `language_requirements` CHANGE `updated_at` `updated_at` TIMESTAMP NULL DEFAULT NULL;
ALTER TABLE `language_requirements` ADD `module_type` TEXT NULL DEFAULT NULL AFTER `individual`, ADD `module_id` INT NULL DEFAULT NULL AFTER `module_type`;
ALTER TABLE `experience_requirements` ADD `module_type` TEXT NULL DEFAULT NULL AFTER `month`, ADD `module_id` INT NULL DEFAULT NULL AFTER `module_type`;


-- For initial Setup !!! --Ashik
ALTER TABLE `initial_setup_statuses` ADD `company_setup_status` INT NULL DEFAULT NULL AFTER `apply_preference_setup_status`;
ALTER TABLE `initial_setup_statuses` ADD `user_setup_status` TINYINT NULL DEFAULT NULL AFTER `office_setup_status`;
ALTER TABLE `offices` ADD `postcode` TEXT NULL DEFAULT NULL AFTER `city`;
ALTER TABLE `offices` CHANGE `contact_person` `contact_person` INT(11) NULL DEFAULT NULL;
ALTER TABLE `companies` ADD `short_name` VARCHAR(100) NULL DEFAULT NULL AFTER `name`;
ALTER TABLE `initial_setup_statuses` ADD `is_skipped` INT NULL DEFAULT NULL AFTER `institute_group_setup_status`;

-- For 3rd party login API !!! --Ashik
ALTER TABLE `agents` CHANGE `token` `token` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;
CREATE TABLE `login_sources` (
  `id` int(11) NOT NULL,
  `source` varchar(255) NOT NULL COMMENT 'Source Url',
  `host_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `login_sources`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `login_sources`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;
ALTER TABLE `login_records` ADD `login_source` INT NULL DEFAULT NULL AFTER `ip_address`;*/

/*ALTER TABLE `university_groups` ADD `website` VARCHAR(255) NULL DEFAULT NULL AFTER `name`;
ALTER TABLE `uni_course_levels` ADD `company_id` INT NOT NULL DEFAULT '1' AFTER `id`;*/

-- ALTER TABLE `agent_universities` ADD `visible_to_subagent` INT NULL DEFAULT '1' AFTER `apply_approval`;

/*ALTER TABLE `agent_uni_agreements` ADD `file` VARCHAR(255) NULL DEFAULT NULL AFTER `agreement_copy_id`, ADD `comment` TEXT NULL DEFAULT NULL AFTER `file`;*/
/*ALTER TABLE `apply_applications` ADD `reason` TEXT NULL DEFAULT NULL AFTER `release_status`;*/

/*CREATE TABLE `notification_settings` (
  `id` int(11) NOT NULL,
  `group_code` text NOT NULL,
  `setting_name` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO `notification_settings` (`id`, `group_code`, `setting_name`, `created_at`, `updated_at`) VALUES
(1, 'Lead', 'Automatic Welcome Email to Students from Q Form', '2020-07-23 08:51:19', NULL),
(2, 'Lead', 'Welcome Email', '2020-07-23 08:51:19', NULL);


CREATE TABLE `notification_setting_values` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `setting_id` int(11) NOT NULL,
  `setting_value` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `notification_settings`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `notification_setting_values`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `notification_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `notification_setting_values`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;*/

  /*ALTER TABLE `packages` DROP `sub_agent`, DROP `accounts`, DROP `university_access`;
  
  CREATE TABLE `package_permissions` (
  `id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `package_permissions`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `package_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;*/

  /*CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `code` varchar(255) NOT NULL,
  `expire` date NOT NULL,
  `percent` tinyint(4) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `is_global` tinyint(4) NOT NULL DEFAULT 1,
  `max_uses` int(11) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `added_by` int(11) NOT NULL,
  `status_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `coupon_companies` (
  `id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `coupon_packages` (
  `id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `coupon_companies`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `coupon_packages`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `coupon_companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `coupon_packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `agent_uni_group_agreements` ADD `apply_approval` INT NOT NULL DEFAULT '0' AFTER `active_status`;
UPDATE `agent_uni_group_agreements` SET `apply_approval`=1 WHERE `company_id`=1000;*/

/*ALTER TABLE `uni_course_level_applications` ADD `processing_time` INT NULL DEFAULT NULL AFTER `application_file`;
ALTER TABLE `applyusers` ADD `extra_permission` LONGTEXT NULL DEFAULT null AFTER `status`;*/

/*ALTER TABLE `applyusers` ADD `designation` TEXT NULL DEFAULT NULL AFTER `email`;*/

/*ALTER TABLE `apply_applications` ADD `converted_date` DATETIME NULL DEFAULT NULL AFTER `submission_date`;*/

/*ALTER TABLE `applyusers` CHANGE `type` `type` INT(11) NOT NULL DEFAULT '1' COMMENT '1 = SAMS user, 2 = Partner, 3 = Others Company';
ALTER TABLE `applyusers` ADD `office_country` INT NOT NULL AFTER `designation`;

CREATE TABLE `applyuser_role_types` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `user_type` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `applyuser_role_types`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `applyuser_role_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
COMMIT;

CREATE TABLE `applyuser_market_countries` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `market_country_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `applyuser_market_countries`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `applyuser_market_countries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;*/
/*ALTER TABLE `applyusers` CHANGE `office_country` `office_country` INT(11) NULL DEFAULT NULL;*/
/*ALTER TABLE `apply_applications` ADD `sams_approval` INT NOT NULL DEFAULT '0' AFTER `reason`;*/.
/*ALTER TABLE `apply_applications` ADD `sams_approval_by` INT NULL DEFAULT NULL AFTER `sams_approval`,
 ADD `sams_approval_at` TIMESTAMP NULL DEFAULT NULL AFTER `sams_approval_by`;*/

 /*ALTER TABLE `apply_applications` ADD `dpt` INT NULL DEFAULT NULL AFTER `grade_by_id`, 
 ADD `app` INT NULL DEFAULT NULL AFTER `dpt`, 
 ADD `uct` INT NULL DEFAULT NULL AFTER `app`, 
 ADD `conversion` INT NULL DEFAULT NULL AFTER `uct`;
 ALTER TABLE `apply_applications` ADD `current_step` TEXT NULL DEFAULT NULL AFTER `conversion`;

CREATE TABLE `apply_application_steps` (
  `id` int(11) NOT NULL,
  `application_id` int(11) NOT NULL,
  `type` text NOT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `apply_application_steps`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `apply_application_steps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;*/

/*ALTER TABLE `companies` ADD `membership` INT NOT NULL DEFAULT '0' COMMENT '0=Basic, 1= Pro, 2= Enterprse' AFTER `expired_date`;

CREATE TABLE `billing_histories` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `membership` int(11) NOT NULL,
  `invoice` varchar(100) DEFAULT NULL,
  `current_pay` decimal(23,2) NOT NULL,
  `pre_pay` decimal(23,2) NOT NULL,
  `total` decimal(23,2) NOT NULL,
  `discount` decimal(23,2) NOT NULL DEFAULT 0.00,
  `to_be_paid` decimal(23,2) DEFAULT 0.00,
  `payment_date` timestamp NULL DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


CREATE TABLE `billing_invoices` (
  `id` int(11) NOT NULL,
  `billing_id` int(11) NOT NULL COMMENT 'billing history id',
  `invoice_id` int(11) NOT NULL COMMENT 'current invoice id',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


CREATE TABLE `current_invoices` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `membership` int(11) NOT NULL,
  `month` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `users` int(11) NOT NULL,
  `total` decimal(23,2) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `pre` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `billing_histories`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `billing_invoices`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `current_invoices`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `billing_histories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `billing_invoices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `current_invoices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

CREATE TABLE `coupon_used` (
  `id` int(11) NOT NULL,
  `billing_id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


ALTER TABLE `coupon_used`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `coupon_used`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;*/

  /*ALTER TABLE `apply_application_steps` ADD `status_by` INT NULL DEFAULT NULL AFTER `status`, 
  ADD `status_at` TIMESTAMP NULL DEFAULT NULL AFTER `status_by`;*/

  /*ALTER TABLE `applyusers` ADD `photo` VARCHAR(50) NULL DEFAULT NULL AFTER `designation`;*/

  
/*CREATE TABLE `uni_scholarships` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `deadline` date NOT NULL,
  `university_id` int(11) NOT NULL,
  `course_level_id` int(11) NOT NULL,
  `amount` decimal(23,2) NOT NULL,
  `currency_id` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `uni_scholarships`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `uni_scholarships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;*/

/*ALTER TABLE `apply_applications` ADD `after_approval_status` INT NULL DEFAULT NULL AFTER `sams_approval_at`, 
ADD `after_approval_status_reason` LONGTEXT NULL DEFAULT NULL AFTER `after_approval_status`;
ALTER TABLE `apply_applications` CHANGE `after_approval_status` `after_approval_status` INT(11) NULL DEFAULT NULL COMMENT 'null = active, 1= hold, 2=declined';
ALTER TABLE `initial_setup_statuses` CHANGE `apply_preference_setup_status` `apply_preference_setup_status` TINYINT(1) NULL DEFAULT NULL COMMENT '2= sams apply, 3 = both(tik)';*/

/*CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);*/

/*ALTER TABLE `uni_scholarships` ADD `amount_type` INT NOT NULL DEFAULT '0' AFTER `amount`;
ALTER TABLE `uni_scholarships` CHANGE `currency_id` `currency_id` INT(11) NULL DEFAULT NULL;*/

-- CREATE TABLE `assessments` (
--   `id` int(11) NOT NULL,
--   `enrollment_id` int(11) NOT NULL,
--   `lead_id` int(11) NOT NULL,
--   `application_id` int(11) DEFAULT NULL,
--   `status` int(11) DEFAULT NULL,
--   `review` text DEFAULT NULL,
--   `reference` varchar(100) NOT NULL,
--   `company_id` int(11) NOT NULL,
--   `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
--   `updated_at` timestamp NULL DEFAULT NULL
-- ) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ALTER TABLE `assessments`
--   ADD PRIMARY KEY (`id`);

-- ALTER TABLE `assessments`
--   MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- ALTER TABLE `assessments` ADD `grade` INT NULL DEFAULT NULL AFTER `reference`;

-------------------------------------------------
-- Mostafijur

/*CREATE TABLE `manage_tickets` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `department_type` VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'Billing, Technical' COLLATE 'latin1_swedish_ci',
  `ticket_number` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
  `status` VARCHAR(255) NULL DEFAULT NULL COMMENT 'initiate, in_process, completed' COLLATE 'latin1_swedish_ci',
  `creator_agent_id` INT(10) UNSIGNED NULL DEFAULT NULL,
  `product_id` INT(10) UNSIGNED NULL DEFAULT NULL,
  `creator_admin_id` INT(10) UNSIGNED NULL DEFAULT NULL,
  `requester_id` INT(10) UNSIGNED NULL DEFAULT NULL,
  `assigned_to` INT(10) UNSIGNED NULL DEFAULT NULL,
  `assisting` INT(10) UNSIGNED NULL DEFAULT NULL,
  `subject` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
  `description` TEXT(65535) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
  `priority` VARCHAR(32) NULL DEFAULT NULL COMMENT 'low, medium, high' COLLATE 'latin1_swedish_ci',
  `attachment` INT(10) UNSIGNED NULL DEFAULT NULL COMMENT 'Related to media table',
  `start_time` DATETIME NULL DEFAULT NULL,
  `end_time` DATETIME NULL DEFAULT NULL,
  `creator_type` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
  `redo` TINYINT(5) NULL DEFAULT '0',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB; 

 CREATE TABLE `ticket_comments` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `ticket_id` INT(10) UNSIGNED NOT NULL,
  `comment` TEXT(65535) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
  `attachment` INT(10) UNSIGNED NULL DEFAULT NULL,
  `created_by` INT(10) UNSIGNED NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB; 


 CREATE TABLE `ticket_departments` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `department` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_general_ci',
  `status` TINYINT(4) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `department` (`department`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB; 


 CREATE TABLE `ticket_priorities` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_general_ci',
  `color` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
  `time` DECIMAL(12,1) NULL DEFAULT NULL,
  `status` TINYINT(4) NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB; 


CREATE TABLE `ticket_products` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_general_ci',
  `status` TINYINT(4) NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `name` (`name`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB; 



CREATE TABLE `admins` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_unicode_ci',
  `email` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_unicode_ci',
  `password` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_unicode_ci',
  `type` TINYINT(2) NOT NULL DEFAULT '0',
  `status` INT(11) NOT NULL DEFAULT '0',
  `department_id` INT(11) NULL DEFAULT NULL,
  `attachment_id` INT(11) NULL DEFAULT NULL,
  `is_supervisor` INT(11) NOT NULL DEFAULT '0',
  `assigned_country` INT(11) NULL DEFAULT NULL,
  `remember_token` VARCHAR(100) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COMMENT='type 1=> superadmin\r\ntype 2=> data-entry\r\ntype 3 => Technical Support\r\ntype 4 => Sales Support'
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB;


CREATE TABLE `ticket_tags` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `ticket_id` INT(10) UNSIGNED NOT NULL,
  `t_tag_id` INT(10) UNSIGNED NOT NULL,
  `created_by` INT(10) UNSIGNED NOT NULL,
  `updated_by` INT(10) UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;


CREATE TABLE `t_tags` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_general_ci',
  `created_by` INT(10) NULL DEFAULT NULL,
  `updated_by` INT(10) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;


 */
-- Billing change sql


--  CREATE TABLE `sams_invoices` (
--   `id` INT(11) NOT NULL AUTO_INCREMENT,
--   `company_id` INT(11) NOT NULL,
--   `package_id` INT(11) NULL DEFAULT NULL,
--   `pricing_period` INT(11) NULL DEFAULT NULL,
--   `coupon_id` INT(11) NULL DEFAULT NULL,
--   `invoice_no` VARCHAR(100) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
--   `current_pay` DECIMAL(23,2) NOT NULL DEFAULT '0.00',
--   `pre_pay` DECIMAL(23,2) NOT NULL DEFAULT '0.00',
--   `net_total` DECIMAL(23,2) NOT NULL DEFAULT '0.00',
--   `grand_total` DECIMAL(23,2) NOT NULL DEFAULT '0.00',
--   `discount` DECIMAL(23,2) NOT NULL DEFAULT '0.00',
--   `payment_date` DATE NULL DEFAULT NULL,
--   `invoice_date` DATE NULL DEFAULT NULL,
--   `payment_status` ENUM('Due','Paid') NOT NULL DEFAULT 'Due' COLLATE 'latin1_swedish_ci',
--   `created_by` INT(11) NULL DEFAULT NULL,
--   `updated_by` INT(11) NULL DEFAULT NULL,
--   `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
--   `updated_at` TIMESTAMP NULL DEFAULT NULL,
--   PRIMARY KEY (`id`) USING BTREE
-- )
-- COLLATE='latin1_swedish_ci'
-- ENGINE=InnoDB
-- AUTO_INCREMENT=2
-- ;

-- CREATE TABLE `sams_invoice_details` (
--   `id` INT(11) NOT NULL AUTO_INCREMENT,
--   `invoice_id` INT(11) NOT NULL,
--   `company_id` INT(11) NULL DEFAULT NULL,
--   `type` ENUM('Package','Extra') NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
--   `amount` DECIMAL(10,0) NULL DEFAULT NULL,
--   `expired_date` DATE NULL DEFAULT NULL,
--   `num_of_office` INT(11) NULL DEFAULT '0',
--   `num_of_user` INT(11) NULL DEFAULT '0',
--   `num_of_leads` INT(11) NULL DEFAULT '0',
--   `num_of_email` INT(11) NULL DEFAULT '0',
--   `created_by` INT(11) NULL DEFAULT NULL,
--   `updated_by` INT(11) NULL DEFAULT NULL,
--   `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
--   `updated_at` TIMESTAMP NULL DEFAULT NULL,
--   PRIMARY KEY (`id`) USING BTREE
-- )
-- COLLATE='latin1_swedish_ci'
-- ENGINE=InnoDB
-- AUTO_INCREMENT=2
-- ;


--  ALTER TABLE `company_packages`
--   CHANGE COLUMN `num_of_office` `num_of_office` INT(11) NULL DEFAULT '0' AFTER `expired_date`,
--   CHANGE COLUMN `num_of_user` `num_of_user` INT(11) NULL DEFAULT '0' AFTER `num_of_office`,
--   CHANGE COLUMN `num_of_leads` `num_of_leads` INT(11) NULL DEFAULT '0' AFTER `num_of_user`;

-- ALTER TABLE `company_packages`
--   ADD COLUMN `package_id` INT(11) NULL DEFAULT NULL AFTER `coupon_id`;
  
-- ALTER TABLE `companies`
--   ADD COLUMN `is_trial` TINYINT(1) NULL DEFAULT '0' AFTER `has_training`,
--   ADD COLUMN `package_id` INT(11) NULL DEFAULT NULL AFTER `membership`;
-- ALTER TABLE `companies`
--   ADD COLUMN `auto_invoice_date` DATE NULL DEFAULT NULL AFTER `expired_date`,
--   ADD COLUMN `is_invoice` TINYINT(1) NULL DEFAULT '0' AFTER `auto_invoice_date`;

-- ALTER TABLE `packages`
--   CHANGE COLUMN `num_of_office` `num_of_office` INT(11) NULL DEFAULT '0' AFTER `price`,
--   CHANGE COLUMN `num_of_user` `num_of_user` INT(11) NULL DEFAULT '0' AFTER `num_of_office`,
--   CHANGE COLUMN `num_of_leads` `num_of_leads` INT(11) NULL DEFAULT '0' AFTER `num_of_user`;

-- ALTER TABLE `packages`
--   CHANGE COLUMN `price` `price` DECIMAL(10,0) NOT NULL DEFAULT 0 AFTER `name`,
--   ADD COLUMN `per_user_price` DECIMAL(10,0) NOT NULL DEFAULT 0 AFTER `price`;


CREATE TABLE `pricing_periods` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `value` INT(11) NOT NULL,
  `name` VARCHAR(100) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
  `status` TINYINT(4) NULL DEFAULT '1',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `value` (`value`) USING BTREE
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB
AUTO_INCREMENT=0
;

 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('1', '1 Months');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('2', '2 Months');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('3', '3 Months');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('4', '4 Months');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('5', '5 Months');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('6', '6 Months');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('7', '7 Months');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('8', '8 Months');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('9', '9 Months');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('10', '10 Months');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('11', '11 Months');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('12', '1 Years');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('18', '1 Years 6 Months');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('24', '2 Years');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('30', '2 Years 6 Months');
 INSERT INTO `pricing_periods` (`value`, `name`) VALUES ('36', '3 Years');

CREATE TABLE `cronjob_logs` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
  `time` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
;

/*ALTER TABLE `company_packages`
  ADD COLUMN `num_of_storage` INT(11) NULL DEFAULT '0' COMMENT 'In GB' AFTER `num_of_email`;


ALTER TABLE `sams_invoices`
  ADD COLUMN `invoice_type` ENUM('Package','Addon') NOT NULL DEFAULT 'Package' AFTER `coupon_id`;

ALTER TABLE `sams_invoice_details`
  CHANGE COLUMN `type` `type` ENUM('Package','Extra','User','Email','Storage') NULL DEFAULT NULL COLLATE 'latin1_swedish_ci' AFTER `company_id`;

ALTER TABLE `sams_invoice_details`
  ADD COLUMN `num_of_storage` INT(11) NULL DEFAULT '0' AFTER `num_of_email`;

ALTER TABLE `packages`
  ADD COLUMN `num_of_storage` INT(11) NULL DEFAULT '0' AFTER `num_of_email`;

  
ALTER TABLE `packages`
  CHANGE COLUMN `num_of_storage` `num_of_storage` INT(11) NULL DEFAULT '0' COMMENT 'In GB' AFTER `num_of_email`,
  CHANGE COLUMN `status` `status` INT(11) NOT NULL DEFAULT '0' AFTER `num_of_storage`;

ALTER TABLE `sams_invoice_details`
  CHANGE COLUMN `num_of_storage` `num_of_storage` INT(11) NULL DEFAULT '0' COMMENT 'In GB' AFTER `num_of_email`;

ALTER TABLE `sams_invoices`
  ADD COLUMN `addon_type` VARCHAR(100) NULL DEFAULT NULL AFTER `invoice_type`;

ALTER TABLE `sams_invoice_details`
  ADD COLUMN `unit_price` DECIMAL(10,0) NULL DEFAULT '0' AFTER `amount`,
  ADD COLUMN `unit` INT NULL DEFAULT '0' AFTER `unit_price`;*/

-- ALTER TABLE `packages`
--   ADD COLUMN `discount_type` INT NULL DEFAULT 0 AFTER `price`,
--   ADD COLUMN `discount_amount` DECIMAL(10,0) NULL DEFAULT '0' AFTER `discount_type`;

-- ALTER TABLE `packages`
--   CHANGE COLUMN `discount_type` `semi_annually_discount` DECIMAL(10,0) NULL DEFAULT '0' AFTER `price`,
--   CHANGE COLUMN `discount_amount` `annually_discount` DECIMAL(10,0) NULL DEFAULT '0' AFTER `semi_annually_discount`;

-- End Billing change sql
-- End Billing change sql

/*ALTER TABLE `agent_uni_agreements` ADD `domicile` TINYINT NOT NULL DEFAULT '0' AFTER `select_type`;*/

-- ALTER TABLE `offices`
--   ADD COLUMN `billing_address` LONGTEXT NULL DEFAULT NULL AFTER `contact_details`,
--   ADD COLUMN `billing_email` VARCHAR(100) NULL DEFAULT NULL AFTER `billing_address`,
--   ADD COLUMN `billing_phone_code` INT NULL DEFAULT NULL AFTER `billing_email`,
--   ADD COLUMN `billing_phone` VARCHAR(50) NULL DEFAULT NULL AFTER `billing_phone_code`;
-- ALTER TABLE `offices`
--   CHANGE COLUMN `billing_phone_code` `billing_phone_code` VARCHAR(50) NULL DEFAULT NULL AFTER `billing_email`;

/*ALTER TABLE `sams_invoices`
  ADD COLUMN `payment_method` VARCHAR(100) NULL DEFAULT NULL AFTER `payment_status`,
  ADD COLUMN `transaction_id` VARCHAR(255) NULL DEFAULT NULL AFTER `payment_method`,
  ADD COLUMN `transaction_by` INT NULL DEFAULT NULL AFTER `transaction_id`,
  ADD COLUMN `start_date` DATETIME NULL DEFAULT NULL AFTER `transaction_by`,
  ADD COLUMN `end_date` DATETIME NULL DEFAULT NULL AFTER `start_date`;

ALTER TABLE `sams_invoices`
  CHANGE COLUMN `payment_date` `payment_date` DATETIME NULL DEFAULT NULL AFTER `discount`;
*/

-- ALTER TABLE `agent_uni_group_agreements` ADD `config_type` INT NOT NULL DEFAULT '1' AFTER `active_status`;
-- ALTER TABLE `agent_uni_group_agreements` CHANGE `config_type` `config_type` INT(11) NOT NULL DEFAULT '1' COMMENT '1=centralized, 0= institute-wise';

-- ALTER TABLE `uni_course_levels`
--   ADD COLUMN `group_id` INT(11) NULL DEFAULT NULL AFTER `company_id`,
--   CHANGE COLUMN `university_id` `university_id` INT(11) NULL DEFAULT NULL AFTER `group_id`;


-- CREATE TABLE `applyuser_task_activity` (
--   `id` INT(11) NOT NULL AUTO_INCREMENT,
--   `applyuser_task_id` INT(11) NULL DEFAULT NULL,
--   `task_time` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
--   `start_time` DATETIME NULL DEFAULT NULL,
--   `end_time` DATETIME NULL DEFAULT NULL, 
--   `created_at` TIMESTAMP NULL DEFAULT NULL,
--   `updated_at` TIMESTAMP NULL DEFAULT NULL,
--   PRIMARY KEY (`id`) USING BTREE
-- ) 
-- COLLATE='utf8_general_ci'
-- ENGINE=InnoDB
-- ;

/*ALTER TABLE `notifications` ADD `lead_id` INT NULL DEFAULT NULL AFTER `read_at`,
ADD `enrollment_id` INT NULL DEFAULT NULL AFTER `lead_id`, 
ADD `counter` INT NOT NULL DEFAULT '0' AFTER `enrollment_id`;
 
CREATE TABLE `problem_areas` (
`id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
`area` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
`serial` INT(11) NULL DEFAULT NULL,
`created_by` INT(11) NULL DEFAULT NULL,
`updated_by` INT(11) NULL DEFAULT NULL,
`created_at` TIMESTAMP NULL DEFAULT NULL,
`updated_at` TIMESTAMP NULL DEFAULT NULL,
PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB;*/

/*ALTER TABLE `agent_uni_agreements` ADD `group_id` INT NULL DEFAULT NULL AFTER `company_id`;
ALTER TABLE `agent_uni_agreements` CHANGE `university_id` `university_id` INT(10) UNSIGNED NULL DEFAULT NULL;

ALTER TABLE `uni_scholarships` ADD `group_id` INT NULL DEFAULT NULL AFTER `deadline`;
ALTER TABLE `uni_scholarships` CHANGE `university_id` `university_id` INT(11) NULL DEFAULT NULL;

ALTER TABLE `company_uni_commissions` CHANGE `pathway_id` `pathway_id` INT(11) NULL DEFAULT NULL;
ALTER TABLE `company_uni_commissions` CHANGE `university_id` `university_id` INT(11) NULL DEFAULT NULL;
UPDATE `company_uni_commissions` SET `pathway_id`= null;

ALTER TABLE `agent_uni_group_agreements` 
ADD `agreement` INT NOT NULL DEFAULT '0' AFTER `config_type`, 
ADD `commission` INT NOT NULL DEFAULT '0' AFTER `agreement`, 
ADD `key_contact` INT NOT NULL DEFAULT '0' AFTER `commission`;*/


/*ALTER TABLE `invoices`
  ADD COLUMN `po_no` VARCHAR(125) NULL DEFAULT NULL AFTER `ref_no`;
  
ALTER TABLE `login_records`
  ADD COLUMN `company_id` INT(11) NULL DEFAULT NULL AFTER `auth_id`;*/

/*  CREATE TABLE `company_agreement_approval` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `company_id` INT(11) NULL DEFAULT NULL,
  `terms_and_condition` TINYINT(4) NULL DEFAULT '0',
  `commission_structure` TINYINT(4) NULL DEFAULT '0',
  `agreement` TINYINT(4) NULL DEFAULT '0',
  `review_and_final` TINYINT(4) NULL DEFAULT '0',
  `created_by` INT(11) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB
;

CREATE TABLE `applyuser_teams` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `team_name` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
  `created_by` INT(11) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB
;

CREATE TABLE `applyuser_team_members` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `team_id` INT(11) NULL,
  `applyuser_id` INT(11) NULL,
  `created_by` INT(11) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB
;

CREATE TABLE `applyuser_team_institutes` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `team_id` INT(11) NULL DEFAULT NULL,
  `institute_id` INT(11) NULL DEFAULT NULL,
  `created_by` INT(11) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB
;

CREATE TABLE `applyuser_team_companies` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `team_id` INT(11) NULL DEFAULT NULL,
  `company_id` INT(11) NULL DEFAULT NULL,
  `created_by` INT(11) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='latin1_swedish_ci'
ENGINE=InnoDB
;*/

/*CREATE TABLE `institute_email_addresses` (
  `id` int(11) NOT NULL,
  `given_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `family_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `phone` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `department` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `course_level` int(11) DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `university_id` int(11) DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


CREATE TABLE `institute_key_contacts` (
  `id` int(11) NOT NULL,
  `given_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `family_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `phone` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `department` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `is_active` int(11) NOT NULL DEFAULT 0,
  `company_id` int(11) NOT NULL,
  `university_id` int(11) DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

ALTER TABLE `institute_email_addresses`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `institute_key_contacts`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `institute_email_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `institute_key_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;*/

  
-- ALTER TABLE `sams_invoices`
--   ADD COLUMN `is_upgrade` TINYINT(2) NULL DEFAULT '0' AFTER `addon_type`,
--   ADD COLUMN `adjustment` DECIMAL(23,2) NULL DEFAULT '0.00' AFTER `discount`;

--   ALTER TABLE `sams_invoices`
--   CHANGE COLUMN `is_upgrade` `is_adjustment` TINYINT(2) NULL DEFAULT '0' AFTER `addon_type`,
--   CHANGE COLUMN `adjustment` `adjustment_amount` DECIMAL(23,2) NULL DEFAULT '0.00' AFTER `discount`;

-- ALTER TABLE `sams_invoices`
--   ADD COLUMN `comments` TEXT NULL DEFAULT NULL AFTER `transaction_by`;

-- ALTER TABLE `company_agreements`
--   ADD COLUMN `territory` VARCHAR(255) NULL DEFAULT NULL AFTER `tier3`;
  
-- ALTER TABLE `company_agreements`
--   CHANGE COLUMN `territory` `territory` VARCHAR(255) NULL DEFAULT '[]' COLLATE 'latin1_swedish_ci' AFTER `tier3`;

/*ALTER TABLE `packages`
  CHANGE COLUMN `price` `price` DECIMAL(10,2) NOT NULL DEFAULT '0' AFTER `name`,
  CHANGE COLUMN `semi_annually_discount` `semi_annually_discount` DECIMAL(10,2) NULL DEFAULT '0' AFTER `price`,
  CHANGE COLUMN `annually_discount` `annually_discount` DECIMAL(10,2) NULL DEFAULT '0' AFTER `semi_annually_discount`,
  CHANGE COLUMN `per_user_price` `per_user_price` DECIMAL(10,2) NOT NULL DEFAULT '0' AFTER `annually_discount`;
ALTER TABLE `sams_invoice_details`
  CHANGE COLUMN `amount` `amount` DECIMAL(10,2) NULL DEFAULT NULL AFTER `type`,
  CHANGE COLUMN `unit_price` `unit_price` DECIMAL(10,2) NULL DEFAULT '0' AFTER `amount`;*/

/*
CREATE TABLE `demo_booking_assign_admins` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` INT(11) NULL DEFAULT NULL,
  `include_exclude` ENUM('include','exclude') NULL DEFAULT 'include' COLLATE 'utf8mb4_unicode_ci',
  `added_by` INT(11) NULL DEFAULT NULL,
  `updated_by` INT(11) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
;
CREATE TABLE `demo_booking_assign_countries` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `assign_id` INT(11) NULL DEFAULT NULL,
  `country_id` INT(11) NULL DEFAULT NULL,
  `added_by` INT(11) NULL DEFAULT NULL,
  `updated_by` INT(11) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
;
*/

/*create table `demo_booking_available_countries` (
  `id` int unsigned not null auto_increment primary key,
  `admin_id` int unsigned not null,
  `country_id` int unsigned not null,
  `is_included` tinyint(1) not null default '1',
  `creator_id` int unsigned null,
  `editor_id` int unsigned null,
  `created_at` timestamp null,
  `updated_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;

CREATE TABLE `demo_booking_dates` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `country_id` INT(11) NULL DEFAULT NULL,
  `available_date` DATE NULL DEFAULT NULL,
  `added_by` INT(11) NULL DEFAULT NULL,
  `updated_by` INT(11) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
;

CREATE TABLE `demo_booking_appointments` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` INT(11) NULL DEFAULT NULL,
  `appointment_type` ENUM('Y','N') NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
  `appointment_datetime` DATETIME NULL DEFAULT NULL,
  `added_by` INT(11) NULL DEFAULT NULL,
  `updated_by` INT(11) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
;

create table `demo_booking_available_times` (
  `id` int unsigned not null auto_increment primary key,
  `available_date_id` int unsigned not null,
  `admin_id` int unsigned not null,
  `country_id` int unsigned not null,
  `time_slot_id` int unsigned not null,
  `available_date` date not null,
  `available_time` time not null,
  `available_date_time` datetime not null,
  `status` enum('available', 'booked') not null default 'available',
  `demo_booking_id` int unsigned null,
  `created_at` timestamp null,
  `updated_at` timestamp null
) default character set utf8mb4 collate UTF8MB4_UNICODE_CI;*/

-- ALTER TABLE `roles`
--   ADD COLUMN `company_id` INT NULL DEFAULT NULL AFTER `guard_name`;

-- ALTER TABLE `permissions`
--   ADD COLUMN `group_by` ENUM('Features','Permissions') NULL DEFAULT NULL AFTER `guard_name`;

/*CREATE TABLE `company_roles` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` INT(10) UNSIGNED NULL DEFAULT NULL,
  `role_id` INT(10) UNSIGNED NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='latin1_swedish_ci'
ENGINE=MyISAM
;

ALTER TABLE `agents` ADD `session_id` TEXT NULL DEFAULT NULL AFTER `remember_token`;*/

-- CREATE TABLE `applyuser_tasks` (
--  `id` INT(11) NOT NULL AUTO_INCREMENT,
--  `title` TEXT NOT NULL COLLATE 'latin1_swedish_ci',
--  `company_id` INT(11) NULL DEFAULT NULL,
--  `lead_id` INT(11) NULL DEFAULT NULL,
--  `enrollment_id` INT(11) NULL DEFAULT NULL,
--  `task_status` INT(11) NOT NULL DEFAULT '0' COMMENT '1=created, 2=start, 3=Pause, 4=Finish',
--  `priority` TINYINT(4) NULL DEFAULT '0',
--  `pin_status` INT(11) NOT NULL DEFAULT '0',
--  `description` LONGTEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
--  `nationalities_id` INT(11) NULL DEFAULT NULL,
--  `task_categories_id` INT(11) NULL DEFAULT NULL,
--  `task_type` INT(11) NOT NULL DEFAULT '0',
--  `taskfile` INT(11) NULL DEFAULT NULL,
--  `tag` VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
--  `date` DATE NULL DEFAULT NULL,
--  `task_date` DATETIME NULL DEFAULT NULL,
--  `edate` DATE NULL DEFAULT NULL,
--  `task_repeat` TINYINT(4) NULL DEFAULT NULL,
--  `accepted` TINYINT(4) NULL DEFAULT '0',
--  `task_end` TEXT NOT NULL COLLATE 'latin1_swedish_ci',
--  `module_type` TEXT NOT NULL COLLATE 'latin1_swedish_ci',
--  `module_id` INT(11) NULL DEFAULT NULL,
--  `added_by` INT(11) NULL DEFAULT NULL COMMENT 'Belongs To Apply User',
--  `updated_by` INT(11) NULL DEFAULT NULL,
--  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
--  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
--  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
--  PRIMARY KEY (`id`) USING BTREE
-- )
-- COLLATE='latin1_swedish_ci'
-- ENGINE=InnoDB
-- ROW_FORMAT=DYNAMIC
-- ;

-- CREATE TABLE `applyuser_sub_tasks` (
--  `id` INT(11) NOT NULL AUTO_INCREMENT,
--  `applyuser_task_id` INT(11) NOT NULL,
--  `title` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
--  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
--  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
--  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
--  PRIMARY KEY (`id`) USING BTREE
-- )
-- COLLATE='utf8_general_ci'
-- ENGINE=InnoDB
-- ROW_FORMAT=DYNAMIC
-- ;

-- CREATE TABLE `applyuser_task_remarks` (
--  `id` INT(11) NOT NULL AUTO_INCREMENT,
--  `applyuser_task_id` INT(11) NOT NULL,
--  `remarks` LONGTEXT NOT NULL COLLATE 'latin1_swedish_ci',
--  `pin_status` INT(11) NOT NULL DEFAULT '0',
--  `added_by` INT(11) NOT NULL,
--  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
--  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
--  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
--  PRIMARY KEY (`id`) USING BTREE
-- )
-- COLLATE='latin1_swedish_ci'
-- ENGINE=InnoDB
-- ROW_FORMAT=DYNAMIC
-- ;

-- CREATE TABLE `task_related_applyusers` (
--  `id` INT(11) NOT NULL AUTO_INCREMENT,
--  `applyuser_task_id` INT(11) NOT NULL,
--  `applyuser_id` INT(11) NOT NULL,
--  `type` TINYINT(4) NULL DEFAULT NULL COMMENT 'created=1, res_person=2, assisting=3, following=4',
--  `seen_status` TINYINT(4) NOT NULL DEFAULT '0',
--  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--  `updated_at` TIMESTAMP NULL DEFAULT NULL,
--  `isStarted` INT(11) NOT NULL DEFAULT '0',
--  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
--  PRIMARY KEY (`id`) USING BTREE
-- )
-- COLLATE='latin1_swedish_ci'
-- ENGINE=InnoDB
-- ROW_FORMAT=DYNAMIC
-- ;

-- ALTER TABLE `university_groups` CHANGE `added_by_type` `added_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `university_groups` CHANGE `updated_by_type` `updated_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `university_groups` CHANGE `status_by_type` `status_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;

-- UPDATE `university_groups` SET `added_by_type`='App\\Models\\Admin' WHERE `added_by_type`='Admin';
-- UPDATE `university_groups` SET `added_by_type`='App\\Models\\Agent' WHERE `added_by_type`='Agent';
-- UPDATE `university_groups` SET `updated_by_type`='App\\Models\\Admin' WHERE `updated_by_type`='Admin';
-- UPDATE `university_groups` SET `updated_by_type`='App\\Models\\Agent' WHERE `updated_by_type`='Agent';
-- UPDATE `university_groups` SET `status_by_type`='App\\Models\\Admin' WHERE `status_by_type`='Admin';
-- UPDATE `university_groups` SET `status_by_type`='App\\Models\\Agent' WHERE `status_by_type`='Agent';

-- ALTER TABLE `courses` CHANGE `added_by_type` `added_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `courses` CHANGE `updated_by_type` `updated_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `courses` CHANGE `status_by_type` `status_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;

-- UPDATE `courses` SET `added_by_type`='App\\Models\\Admin' WHERE `added_by_type`='Admin';
-- UPDATE `courses` SET `added_by_type`='App\\Models\\Agent' WHERE `added_by_type`='Agent';
-- UPDATE `courses` SET `updated_by_type`='App\\Models\\Admin' WHERE `updated_by_type`='Admin';
-- UPDATE `courses` SET `updated_by_type`='App\\Models\\Agent' WHERE `updated_by_type`='Agent';
-- UPDATE `courses` SET `status_by_type`='App\\Models\\Admin' WHERE `status_by_type`='Admin';
-- UPDATE `courses` SET `status_by_type`='App\\Models\\Agent' WHERE `status_by_type`='Agent';

-- ALTER TABLE `course_groups` CHANGE `added_by_type` `added_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `course_groups` CHANGE `updated_by_type` `updated_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `course_groups` CHANGE `status_by_type` `status_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;

-- UPDATE `course_groups` SET `added_by_type`='App\\Models\\Admin' WHERE `added_by_type`='Admin';
-- UPDATE `course_groups` SET `added_by_type`='App\\Models\\Agent' WHERE `added_by_type`='Agent';
-- UPDATE `course_groups` SET `updated_by_type`='App\\Models\\Admin' WHERE `updated_by_type`='Admin';
-- UPDATE `course_groups` SET `updated_by_type`='App\\Models\\Agent' WHERE `updated_by_type`='Agent';
-- UPDATE `course_groups` SET `status_by_type`='App\\Models\\Admin' WHERE `status_by_type`='Admin';
-- UPDATE `course_groups` SET `status_by_type`='App\\Models\\Agent' WHERE `status_by_type`='Agent';

-- ALTER TABLE `course_levels` CHANGE `added_by_type` `added_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `course_levels` CHANGE `updated_by_type` `updated_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `course_levels` CHANGE `status_by_type` `status_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;

-- UPDATE `course_levels` SET `added_by_type`='App\\Models\\Admin' WHERE `added_by_type`='Admin';
-- UPDATE `course_levels` SET `added_by_type`='App\\Models\\Agent' WHERE `added_by_type`='Agent';
-- UPDATE `course_levels` SET `updated_by_type`='App\\Models\\Admin' WHERE `updated_by_type`='Admin';
-- UPDATE `course_levels` SET `updated_by_type`='App\\Models\\Agent' WHERE `updated_by_type`='Agent';
-- UPDATE `course_levels` SET `status_by_type`='App\\Models\\Admin' WHERE `status_by_type`='Admin';
-- UPDATE `course_levels` SET `status_by_type`='App\\Models\\Agent' WHERE `status_by_type`='Agent';

-- ALTER TABLE `documents` CHANGE `added_by_type` `added_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `documents` CHANGE `updated_by_type` `updated_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `documents` CHANGE `status_by_type` `status_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;

-- UPDATE `documents` SET `added_by_type`='App\\Models\\Admin' WHERE `added_by_type`='Admin';
-- UPDATE `documents` SET `added_by_type`='App\\Models\\Agent' WHERE `added_by_type`='Agent';
-- UPDATE `documents` SET `updated_by_type`='App\\Models\\Admin' WHERE `updated_by_type`='Admin';
-- UPDATE `documents` SET `updated_by_type`='App\\Models\\Agent' WHERE `updated_by_type`='Agent';
-- UPDATE `documents` SET `status_by_type`='App\\Models\\Admin' WHERE `status_by_type`='Admin';
-- UPDATE `documents` SET `status_by_type`='App\\Models\\Agent' WHERE `status_by_type`='Agent';

-- ALTER TABLE `language_tests` CHANGE `added_by_type` `added_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `language_tests` CHANGE `updated_by_type` `updated_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `language_tests` CHANGE `status_by_type` `status_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;

-- UPDATE `language_tests` SET `added_by_type`='App\\Models\\Admin' WHERE `added_by_type`='Admin';
-- UPDATE `language_tests` SET `added_by_type`='App\\Models\\Agent' WHERE `added_by_type`='Agent';
-- UPDATE `language_tests` SET `updated_by_type`='App\\Models\\Admin' WHERE `updated_by_type`='Admin';
-- UPDATE `language_tests` SET `updated_by_type`='App\\Models\\Agent' WHERE `updated_by_type`='Agent';
-- UPDATE `language_tests` SET `status_by_type`='App\\Models\\Admin' WHERE `status_by_type`='Admin';
-- UPDATE `language_tests` SET `status_by_type`='App\\Models\\Agent' WHERE `status_by_type`='Agent';

-- ALTER TABLE `levels` CHANGE `added_by_type` `added_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `levels` CHANGE `updated_by_type` `updated_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `levels` CHANGE `status_by_type` `status_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;

-- UPDATE `levels` SET `added_by_type`='App\\Models\\Admin' WHERE `added_by_type`='Admin';
-- UPDATE `levels` SET `added_by_type`='App\\Models\\Agent' WHERE `added_by_type`='Agent';
-- UPDATE `levels` SET `updated_by_type`='App\\Models\\Admin' WHERE `updated_by_type`='Admin';
-- UPDATE `levels` SET `updated_by_type`='App\\Models\\Agent' WHERE `updated_by_type`='Agent';
-- UPDATE `levels` SET `status_by_type`='App\\Models\\Admin' WHERE `status_by_type`='Admin';
-- UPDATE `levels` SET `status_by_type`='App\\Models\\Agent' WHERE `status_by_type`='Agent';

-- ALTER TABLE `universities` CHANGE `added_by_type` `added_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `universities` CHANGE `updated_by_type` `updated_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `universities` CHANGE `status_by_type` `status_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;

-- UPDATE `universities` SET `added_by_type`='App\\Models\\Admin' WHERE `added_by_type`='Admin';
-- UPDATE `universities` SET `added_by_type`='App\\Models\\Agent' WHERE `added_by_type`='Agent';
-- UPDATE `universities` SET `updated_by_type`='App\\Models\\Admin' WHERE `updated_by_type`='Admin';
-- UPDATE `universities` SET `updated_by_type`='App\\Models\\Agent' WHERE `updated_by_type`='Agent';
-- UPDATE `universities` SET `status_by_type`='App\\Models\\Admin' WHERE `status_by_type`='Admin';
-- UPDATE `universities` SET `status_by_type`='App\\Models\\Agent' WHERE `status_by_type`='Agent';

-- ALTER TABLE `universitylists` CHANGE `added_by_type` `added_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `universitylists` CHANGE `updated_by_type` `updated_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
-- ALTER TABLE `universitylists` CHANGE `status_by_type` `status_by_type` VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;

-- UPDATE `universitylists` SET `added_by_type`='App\\Models\\Admin' WHERE `added_by_type`='Admin';
-- UPDATE `universitylists` SET `added_by_type`='App\\Models\\Agent' WHERE `added_by_type`='Agent';
-- UPDATE `universitylists` SET `updated_by_type`='App\\Models\\Admin' WHERE `updated_by_type`='Admin';
-- UPDATE `universitylists` SET `updated_by_type`='App\\Models\\Agent' WHERE `updated_by_type`='Agent';
-- UPDATE `universitylists` SET `status_by_type`='App\\Models\\Admin' WHERE `status_by_type`='Admin';
-- UPDATE `universitylists` SET `status_by_type`='App\\Models\\Agent' WHERE `status_by_type`='Agent';

-- CREATE TABLE `office_email_settings` (
--  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
--  `office_id` INT(10) UNSIGNED NOT NULL,
--  `sender_name` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_unicode_ci',
--  `sender_email` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_unicode_ci',
--  `verified_as_sender` TIMESTAMP NULL DEFAULT NULL,
--  `creator_id` INT(10) UNSIGNED NULL DEFAULT NULL,
--  `editor_id` INT(10) UNSIGNED NULL DEFAULT NULL,
--  `created_at` TIMESTAMP NULL DEFAULT NULL,
--  `updated_at` TIMESTAMP NULL DEFAULT NULL,
--  PRIMARY KEY (`id`) USING BTREE
-- )
-- COLLATE='utf8mb4_unicode_ci'
-- ENGINE=InnoDB
-- ;

-- CREATE TABLE `package_addons` (
--  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
--  `package_id` INT(10) UNSIGNED NOT NULL,
--  `unit_quantity` INT(10) UNSIGNED NOT NULL,
--  `unit_type` ENUM('number','GB') NOT NULL DEFAULT 'number' COLLATE 'utf8mb4_unicode_ci',
--  `feature_type` ENUM('user','email','storage') NOT NULL COLLATE 'utf8mb4_unicode_ci',
--  `feature_price` DECIMAL(10,2) NOT NULL,
--  `additional_user` INT(10) UNSIGNED NULL DEFAULT NULL,
--  `additional_email` INT(10) UNSIGNED NULL DEFAULT NULL,
--  `additional_storage` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'In GB',
--  `created_at` TIMESTAMP NULL DEFAULT NULL,
--  `updated_at` TIMESTAMP NULL DEFAULT NULL,
--  PRIMARY KEY (`id`) USING BTREE
-- )
-- COLLATE='utf8mb4_unicode_ci'
-- ENGINE=InnoDB
-- ;


create table `demo_bookings` (
  `id` int unsigned not null auto_increment primary key,
  `first_name` varchar(255) not null,
  `last_name` varchar(255) not null,
  `company_name` varchar(255) not null,
  `email` varchar(255) not null,
  `timezone` varchar(255) not null,
  `phone_country_id` int unsigned not null,
  `country_id` int unsigned not null,
  `phone` varchar(255) not null,
  `status` enum('pending', 'accepted', 'confirmed', 'declined') not null default 'pending',
  `time_slot_id` int unsigned not null,
  `appointment_id` int unsigned null,
  `booking_date` date null,
  `booking_time` time null,
  `booking_date_time` datetime null,
  `booking_date_time_local` datetime null,
  `email_token` varchar(255) null,
  `meeting_media_url` text null,
  `approver_id` int unsigned null comment 'Approver should be SAMS Admin user.',
  `created_at` timestamp null, `updated_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;

create table `appointment_clients` (
  `id` int unsigned not null auto_increment primary key,
  `appointment_id` int unsigned not null,
  `country_id` int not null comment 'Current Location.',
  `timezone` varchar(255) null,
  `name` varchar(255) not null,
  `email_address` varchar(255) not null,
  `emailed` tinyint unsigned not null default '0',
  `appointment_status` enum('Pending', 'Confirmed', 'No Show', 'Canceled', 'Rescheduled') not null default 'Pending',
  `created_at` timestamp null, `updated_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;

create table `appointment_activity_logs` (
  `id` int unsigned not null auto_increment primary key,
  `appointment_id` int unsigned not null,
  `model` text null,
  `model_id` int unsigned null,
  `type` enum('email', 'status_changed') null,
  `description` text not null,
  `creator_type` enum('admin', 'agent') null,
  `creator_id` int unsigned null,
  `created_at` timestamp null,
  `updated_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;

alter table `appointments` add `timezone` varchar(255) null after `length`;
alter table `appointment_clients` add `client_status` enum('Pending', 'Confirmed', 'Canceled') not null default 'Pending' after `appointment_status`;

-- Added on 03-03-2021 By Md. Asraful Islam

create table `admin_tasks` (
  `id` int unsigned not null auto_increment primary key,
  `title` varchar(255) not null,
  `task_status` enum('Created', 'Start', 'Pause', 'Finish') not null default 'Created',
  `priority` tinyint(1) not null default '0', `pin_status` tinyint(1) not null default '0',
  `description` text not null,
  `task_category_id` int unsigned null,
  `task_type_id` int unsigned null, `task_file` int unsigned null,
  `tag` varchar(255) null, `task_date_time` datetime not null,
  `task_end_date_time` datetime null,
  `task_repeat` tinyint(1) not null default '0', 
  `accepted` tinyint(1) not null default '0',
  `task_end` smallint unsigned null,
  `creator_type` enum('Admin') not null default 'Admin',
  `creator_id` int unsigned null,
  `editor_id` int unsigned null,
  `created_at` timestamp null,
  `updated_at` timestamp null,
  `deleted_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;

create table `admin_sub_tasks` (
  `id` int unsigned not null auto_increment primary key,
  `admin_task_id` int not null,
  `title` varchar(255) not null,
  `created_at` timestamp null,
  `updated_at` timestamp null,
  `deleted_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;

create table `admin_task_activities` (
  `id` int unsigned not null auto_increment primary key,
  `admin_task_id` int unsigned not null,
  `task_time` smallint unsigned null,
  `start_time` datetime null,
  `end_time` datetime null,
  `created_at` timestamp null,
  `updated_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;

create table `admin_task_remarks` (
  `id` int unsigned not null auto_increment primary key,
  `admin_task_id` int unsigned not null,
  `remarks` text not null,
  `pin_status` tinyint(1) not null default '0',
  `creator_id` int unsigned null,
  `editor_id` int unsigned null,
  `created_at` timestamp null,
  `updated_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;

create table `admin_task_related_admins` (
  `id` int unsigned not null auto_increment primary key,
  `admin_task_id` int unsigned not null,
  `admin_id` int unsigned not null,
  `type` enum('Creator','Responsible Person','Assisting', 'Following') not null default 'Responsible Person',
  `seen_status` tinyint(1) not null default '0',
  `is_started` tinyint(1) not null default '0',
  `created_at` timestamp null,
  `updated_at` timestamp null,
  `deleted_at` timestamp null
  ) default character set utf8mb4 collate utf8mb4_unicode_ci;

create table `admin_task_categories` (
  `id` int unsigned not null auto_increment primary key,
  `name` varchar(255) not null,
  `task_time` int unsigned null,
  `status` tinyint(1) not null default '0',
  `creator_id` int unsigned not null,
  `editor_id` int unsigned not null,
  `created_at` timestamp null,
  `updated_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;

create table `status_and_types` (
  `id` int unsigned not null auto_increment primary key,
  `group` enum('admin_task_types') null,
  `name` varchar(255) not null,
  `value` varchar(255) null,
  `code` varchar(255) null,
  `editable` tinyint(1) not null default '0',
  `created_at` timestamp null, `updated_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;

alter table `status_and_types` add unique `status_and_types_code_unique`(`code`);

# Added on 24-03-2021

create table `batch_emails` (
  `id` int unsigned not null auto_increment primary key,
  `subject` varchar(255) not null,
  `body` longtext not null,
  `send_to` varchar(255) not null,
  `template_id` int unsigned null,
  `country_id` int unsigned null,
  `draft_at` datetime null,
  `sent_at` datetime null,
  `total_receiver` int unsigned not null default '0',
  `created_at` timestamp null,
  `updated_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;

create table `batch_email_receivers` (
  `id` int unsigned not null auto_increment primary key,
  `batch_email_id` int unsigned not null,
  `model` varchar(255) null,
  `model_id` int unsigned null,
  `name` varchar(255) null,
  `email` varchar(255) null,
  `status` enum('pending', 'sent', 'opened') not null default 'pending',
  `sent_at` datetime null,
  `opened_at` datetime null,
  `created_at` timestamp null,
  `updated_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;

create table `batch_email_sections` (
  `id` int unsigned not null auto_increment primary key,
  `batch_email_id` int unsigned not null,
  `title` varchar(255) null,
  `img_id` int unsigned null,
  `btn` varchar(255) null,
  `url` varchar(255) null,
  `txt` text null,
  `created_at` timestamp null,
  `updated_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;

create table `postmark_webhook_responses` (
  `id` int unsigned not null auto_increment primary key,
  `RecordType` varchar(255) null,
  `ServerID` int unsigned null,
  `MessageID` varchar(255) null,
  `MessageStream` varchar(255) null,
  `Metadata` varchar(255) null,
  `Tag` varchar(255) null,
  `RespondedJsonData` text null,
  `created_at` timestamp null,
  `updated_at` timestamp null
) default character set utf8mb4 collate utf8mb4_unicode_ci;



CREATE TABLE `sales_new_agents` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `agency_name` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_general_ci',
  `main_contact_person` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_general_ci',
  `designation` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_general_ci',
  `reference` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
  `website` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_general_ci',
  `phone` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_general_ci',
  `email` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_general_ci',
  `country_id` INT(11) NULL DEFAULT NULL,
  `company_id` INT(11) NULL DEFAULT NULL,
  `status` TINYINT(4) NOT NULL DEFAULT '0',
  `agent_priority` VARCHAR(15) NOT NULL DEFAULT 'Regular' COLLATE 'utf8mb4_general_ci',
  `created_by` INT(11) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
AUTO_INCREMENT=0
;

ALTER TABLE comms_tasks ADD sales_lead_id INT (11) NULL AFTER company_id;

ALTER TABLE company_coms ADD sales_lead_id INT (11) NULL AFTER company_id;
ALTER TABLE company_remarks ADD sales_lead_id INT (11) NULL AFTER company_id;

