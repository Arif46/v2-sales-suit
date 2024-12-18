ALTER TABLE `apply_applications`
	ADD COLUMN `application_submit_status` TINYINT(3) NULL DEFAULT '0' COMMENT '1=The Application has been submitted,2=The Application is saved and due to submit' AFTER `grade`;

ALTER TABLE `apply_applications`
	CHANGE COLUMN `application_submit_status` `application_submit_status` TINYINT(3) NULL DEFAULT '0' COMMENT '0=default,1=The Application has been submitted,2=The Application is saved and due to submit' AFTER `grade`;


ALTER TABLE coupons ADD added_months INT (11) NULL AFTER expire;
ALTER TABLE coupons ADD allowed_users INT (11) NULL AFTER added_months;


ALTER TABLE sales_new_agents ADD lead_ref_no VARCHAR (255)  NULL AFTER agency_name;
ALTER TABLE sales_new_agents ADD profile_image_id INT (11) NULL AFTER phone_country_id;
ALTER TABLE sales_new_agents ADD updated_by INT (11) NULL AFTER created_by;

ALTER TABLE sales_new_agents ADD country_type VARCHAR (50) NULL AFTER country_id; 


CREATE TABLE `franchise_companies` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_general_ci',
  `country_id` INT(11) NULL DEFAULT NULL,
  `status` TINYINT(4) NULL DEFAULT '1',
  `created_by` INT(11) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT current_timestamp(),
  `updated_at` TIMESTAMP NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;


ALTER TABLE sales_new_agents ADD type ENUM('Inbound','Outbound') NULL DEFAULT NULL AFTER country_type;
ALTER TABLE sales_new_agents ADD channel_id INT (11) NULL DEFAULT NULL AFTER type;
ALTER TABLE sales_new_agents ADD business_email VARCHAR (250) NOT NULL AFTER email;


ALTER TABLE sales_new_agents ADD accepted_supervisor_by INT (11) NULL DEFAULT NULL AFTER company_id;
ALTER TABLE sales_new_agents ADD accept_status INT (11) NULL DEFAULT NULL AFTER accepted_supervisor_by;
ALTER TABLE sales_new_agents ADD accepted_at DATETIME NULL DEFAULT NULL AFTER accept_status;



ALTER TABLE `sams_invoices` ADD `payment_term` ENUM('new','renew') NULL DEFAULT 'new' AFTER `comments`;

ALTER TABLE `companies`
  ADD COLUMN `is_exclusive` TINYINT(2) NULL DEFAULT 0 AFTER `franchise_id`;



  CREATE TABLE `sams_invoice_reasons` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_id` INT(10) UNSIGNED NULL DEFAULT NULL,
  `reason_type` ENUM('cancel','hold') NULL DEFAULT NULL COLLATE 'utf8_general_ci',
  `summary` LONGTEXT NULL DEFAULT NULL COLLATE 'utf8_general_ci',
  `created_by` INT(10) NULL DEFAULT NULL,
  `updated_by` INT(10) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8_general_ci'
ENGINE=InnoDB 
;


ALTER TABLE `sams_invoices`
  ADD COLUMN `vat_amount` DECIMAL(23,2) NOT NULL DEFAULT '0.00' AFTER `discount`;

CREATE TABLE `company_account_managers` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` INT(11) NULL DEFAULT NULL,
  `admin_id` INT(11) NULL DEFAULT NULL,
  `type` ENUM('Supervisor','Assistance') NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
;

ALTER TABLE `admins`
  ADD COLUMN `for_account_manager` TINYINT(2) NOT NULL DEFAULT '0' AFTER `is_supervisor`;

ALTER TABLE `companies`
  ADD COLUMN `approval_status` TINYINT(2) NOT NULL DEFAULT '1' AFTER `apply_preference_status`;