-- ============================================================
-- IT Helpdesk Ticket Management System - Complete Database Schema
-- Author: IT Helpdesk System
-- Version: 1.0
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+05:30";

-- ============================================================
-- DATABASE
-- ============================================================
CREATE DATABASE IF NOT EXISTS `helpdesk_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `helpdesk_db`;

-- ============================================================
-- TABLE: departments
-- ============================================================
CREATE TABLE `departments` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(100) NOT NULL,
  `description` TEXT         DEFAULT NULL,
  `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_dept_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: categories
-- ============================================================
CREATE TABLE `categories` (
  `id`            INT(11)      NOT NULL AUTO_INCREMENT,
  `name`          VARCHAR(100) NOT NULL,
  `department_id` INT(11)      DEFAULT NULL,
  `description`   TEXT         DEFAULT NULL,
  `is_active`     TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_cat_dept` (`department_id`),
  CONSTRAINT `fk_cat_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: priorities
-- ============================================================
CREATE TABLE `priorities` (
  `id`           INT(11)      NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(50)  NOT NULL,
  `sla_hours`    INT(11)      NOT NULL DEFAULT 24 COMMENT 'SLA resolution time in hours',
  `color_code`   VARCHAR(10)  NOT NULL DEFAULT '#6c757d',
  `is_active`    TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_priority_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: statuses
-- ============================================================
CREATE TABLE `statuses` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(50)  NOT NULL,
  `color_code` VARCHAR(10)  NOT NULL DEFAULT '#6c757d',
  `is_active`  TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_status_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: users (Admin + Agent + User all in one)
-- ============================================================
CREATE TABLE `users` (
  `id`             INT(11)      NOT NULL AUTO_INCREMENT,
  `employee_id`    VARCHAR(20)  DEFAULT NULL COMMENT 'Employee ID for agents',
  `first_name`     VARCHAR(100) NOT NULL,
  `last_name`      VARCHAR(100) NOT NULL,
  `email`          VARCHAR(150) NOT NULL,
  `password`       VARCHAR(255) NOT NULL,
  `phone`          VARCHAR(20)  DEFAULT NULL,
  `role`           ENUM('admin','agent','user') NOT NULL DEFAULT 'user',
  `department_id`  INT(11)      DEFAULT NULL,
  `profile_pic`    VARCHAR(255) DEFAULT NULL,
  `is_active`      TINYINT(1)   NOT NULL DEFAULT 1,
  `last_login`     DATETIME     DEFAULT NULL,
  `created_at`     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_email` (`email`),
  KEY `idx_users_role` (`role`),
  KEY `idx_users_dept` (`department_id`),
  CONSTRAINT `fk_user_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: tickets
-- ============================================================
CREATE TABLE `tickets` (
  `id`              INT(11)       NOT NULL AUTO_INCREMENT,
  `ticket_number`   VARCHAR(20)   NOT NULL COMMENT 'Auto-generated e.g. TKT-20240001',
  `subject`         VARCHAR(255)  NOT NULL,
  `description`     LONGTEXT      NOT NULL,
  `department_id`   INT(11)       NOT NULL,
  `category_id`     INT(11)       NOT NULL,
  `priority_id`     INT(11)       NOT NULL,
  `status_id`       INT(11)       NOT NULL DEFAULT 1,
  `created_by`      INT(11)       NOT NULL COMMENT 'User ID who raised ticket',
  `assigned_to`     INT(11)       DEFAULT NULL COMMENT 'Agent ID',
  `assigned_at`     DATETIME      DEFAULT NULL,
  `sla_due_date`    DATETIME      DEFAULT NULL,
  `sla_breached`    TINYINT(1)    NOT NULL DEFAULT 0,
  `resolved_at`     DATETIME      DEFAULT NULL,
  `closed_at`       DATETIME      DEFAULT NULL,
  `created_at`      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ticket_number` (`ticket_number`),
  KEY `idx_tkt_status`    (`status_id`),
  KEY `idx_tkt_priority`  (`priority_id`),
  KEY `idx_tkt_dept`      (`department_id`),
  KEY `idx_tkt_created_by`(`created_by`),
  KEY `idx_tkt_assigned`  (`assigned_to`),
  KEY `idx_tkt_created_at`(`created_at`),
  CONSTRAINT `fk_tkt_dept`     FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`),
  CONSTRAINT `fk_tkt_category` FOREIGN KEY (`category_id`)   REFERENCES `categories`  (`id`),
  CONSTRAINT `fk_tkt_priority` FOREIGN KEY (`priority_id`)   REFERENCES `priorities`  (`id`),
  CONSTRAINT `fk_tkt_status`   FOREIGN KEY (`status_id`)     REFERENCES `statuses`    (`id`),
  CONSTRAINT `fk_tkt_created`  FOREIGN KEY (`created_by`)    REFERENCES `users`       (`id`),
  CONSTRAINT `fk_tkt_agent`    FOREIGN KEY (`assigned_to`)   REFERENCES `users`       (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: ticket_replies (Comments + Internal Notes)
-- ============================================================
CREATE TABLE `ticket_replies` (
  `id`          INT(11)    NOT NULL AUTO_INCREMENT,
  `ticket_id`   INT(11)    NOT NULL,
  `user_id`     INT(11)    NOT NULL,
  `message`     LONGTEXT   NOT NULL,
  `is_internal` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = internal note (agents only)',
  `created_at`  DATETIME   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_reply_ticket` (`ticket_id`),
  KEY `idx_reply_user`   (`user_id`),
  CONSTRAINT `fk_reply_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reply_user`   FOREIGN KEY (`user_id`)   REFERENCES `users`   (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: ticket_attachments
-- ============================================================
CREATE TABLE `ticket_attachments` (
  `id`            INT(11)      NOT NULL AUTO_INCREMENT,
  `ticket_id`     INT(11)      NOT NULL,
  `reply_id`      INT(11)      DEFAULT NULL,
  `uploaded_by`   INT(11)      NOT NULL,
  `original_name` VARCHAR(255) NOT NULL,
  `stored_name`   VARCHAR(255) NOT NULL,
  `file_type`     VARCHAR(100) DEFAULT NULL,
  `file_size`     INT(11)      DEFAULT NULL,
  `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_attach_ticket` (`ticket_id`),
  CONSTRAINT `fk_attach_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_attach_user`   FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: ticket_activity_logs (Timeline)
-- ============================================================
CREATE TABLE `ticket_activity_logs` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `ticket_id`   INT(11)      NOT NULL,
  `user_id`     INT(11)      NOT NULL,
  `action`      VARCHAR(100) NOT NULL,
  `description` TEXT         NOT NULL,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_log_ticket` (`ticket_id`),
  CONSTRAINT `fk_log_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_log_user`   FOREIGN KEY (`user_id`)   REFERENCES `users`   (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: audit_logs (System-wide audit)
-- ============================================================
CREATE TABLE `audit_logs` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `user_id`     INT(11)      DEFAULT NULL,
  `action`      VARCHAR(100) NOT NULL,
  `table_name`  VARCHAR(100) DEFAULT NULL,
  `record_id`   INT(11)      DEFAULT NULL,
  `old_values`  LONGTEXT     DEFAULT NULL,
  `new_values`  LONGTEXT     DEFAULT NULL,
  `ip_address`  VARCHAR(45)  DEFAULT NULL,
  `user_agent`  TEXT         DEFAULT NULL,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_user`   (`user_id`),
  KEY `idx_audit_action` (`action`),
  KEY `idx_audit_date`   (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: login_logs
-- ============================================================
CREATE TABLE `login_logs` (
  `id`         INT(11)     NOT NULL AUTO_INCREMENT,
  `user_id`    INT(11)     DEFAULT NULL,
  `email`      VARCHAR(150) NOT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` TEXT        DEFAULT NULL,
  `status`     ENUM('success','failed') NOT NULL DEFAULT 'failed',
  `created_at` DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_login_user` (`user_id`),
  KEY `idx_login_date` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: email_notifications (Dummy queue)
-- ============================================================
CREATE TABLE `email_notifications` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `to_email`    VARCHAR(150) NOT NULL,
  `to_name`     VARCHAR(150) NOT NULL,
  `subject`     VARCHAR(255) NOT NULL,
  `body`        LONGTEXT     NOT NULL,
  `status`      ENUM('pending','sent','failed') NOT NULL DEFAULT 'pending',
  `ticket_id`   INT(11)      DEFAULT NULL,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `sent_at`     DATETIME     DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_email_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: settings
-- ============================================================
CREATE TABLE `settings` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_val` TEXT         DEFAULT NULL,
  `updated_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TRIGGER: Auto-set SLA breach flag
-- ============================================================
DELIMITER $$

CREATE TRIGGER `trg_check_sla_breach`
  BEFORE UPDATE ON `tickets`
  FOR EACH ROW
BEGIN
  -- Mark SLA breached if past due and not yet resolved
  IF NEW.sla_due_date IS NOT NULL
     AND NOW() > NEW.sla_due_date
     AND NEW.status_id NOT IN (5, 6) -- 5=Resolved, 6=Closed
  THEN
    SET NEW.sla_breached = 1;
  END IF;
END$$

-- TRIGGER: Log ticket creation
CREATE TRIGGER `trg_ticket_created`
  AFTER INSERT ON `tickets`
  FOR EACH ROW
BEGIN
  INSERT INTO `ticket_activity_logs` (`ticket_id`, `user_id`, `action`, `description`)
  VALUES (NEW.id, NEW.created_by, 'TICKET_CREATED', CONCAT('Ticket ', NEW.ticket_number, ' created'));
END$$

-- TRIGGER: Log ticket status change
CREATE TRIGGER `trg_ticket_status_changed`
  AFTER UPDATE ON `tickets`
  FOR EACH ROW
BEGIN
  IF OLD.status_id != NEW.status_id THEN
    INSERT INTO `ticket_activity_logs` (`ticket_id`, `user_id`, `action`, `description`)
    VALUES (
      NEW.id,
      IFNULL(NEW.assigned_to, NEW.created_by),
      'STATUS_CHANGED',
      CONCAT('Status changed from status #', OLD.status_id, ' to status #', NEW.status_id)
    );
  END IF;

  IF (OLD.assigned_to IS NULL AND NEW.assigned_to IS NOT NULL)
     OR (OLD.assigned_to != NEW.assigned_to) THEN
    INSERT INTO `ticket_activity_logs` (`ticket_id`, `user_id`, `action`, `description`)
    VALUES (
      NEW.id,
      NEW.assigned_to,
      'TICKET_ASSIGNED',
      CONCAT('Ticket assigned to agent #', NEW.assigned_to)
    );
  END IF;
END$$

DELIMITER ;

-- ============================================================
-- STORED PROCEDURE: Get agent performance summary
-- ============================================================
DELIMITER $$

CREATE PROCEDURE `sp_agent_performance`(
  IN p_from_date DATE,
  IN p_to_date   DATE
)
BEGIN
  SELECT
    u.id,
    CONCAT(u.first_name, ' ', u.last_name) AS agent_name,
    u.email,
    COUNT(t.id)                              AS total_assigned,
    SUM(CASE WHEN t.status_id = 5 THEN 1 ELSE 0 END) AS resolved,
    SUM(CASE WHEN t.status_id = 6 THEN 1 ELSE 0 END) AS closed,
    SUM(CASE WHEN t.sla_breached = 1 THEN 1 ELSE 0 END) AS sla_breached,
    ROUND(
      SUM(CASE WHEN t.status_id IN (5,6) THEN 1 ELSE 0 END)
      / NULLIF(COUNT(t.id), 0) * 100, 2
    ) AS resolution_rate_pct
  FROM users u
  LEFT JOIN tickets t ON t.assigned_to = u.id
    AND DATE(t.created_at) BETWEEN p_from_date AND p_to_date
  WHERE u.role = 'agent' AND u.is_active = 1
  GROUP BY u.id, u.first_name, u.last_name, u.email
  ORDER BY resolved DESC;
END$$

-- STORED PROCEDURE: Monthly report
CREATE PROCEDURE `sp_monthly_report`(IN p_year INT)
BEGIN
  SELECT
    MONTH(created_at)  AS month_num,
    MONTHNAME(created_at) AS month_name,
    COUNT(*)           AS total,
    SUM(CASE WHEN status_id IN (5,6) THEN 1 ELSE 0 END) AS resolved_closed,
    SUM(CASE WHEN sla_breached = 1 THEN 1 ELSE 0 END)   AS sla_breached
  FROM tickets
  WHERE YEAR(created_at) = p_year
  GROUP BY MONTH(created_at), MONTHNAME(created_at)
  ORDER BY month_num;
END$$

DELIMITER ;

-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- Departments
INSERT INTO `departments` (`name`, `description`) VALUES
('IT Support',          'General IT support and helpdesk'),
('Application Support', 'Enterprise application support'),
('Production Support',  'Production environment and releases'),
('AWS Cloud Support',   'AWS infrastructure and cloud services'),
('Network Support',     'Network infrastructure support'),
('Linux Support',       'Linux server administration'),
('Database Support',    'Database administration and support'),
('Desktop Support',     'End-user desktop and hardware support');

-- Categories
INSERT INTO `categories` (`name`, `department_id`, `description`) VALUES
('Software Issue',    1, 'Software installation or functionality issues'),
('Hardware Issue',    8, 'Hardware failures or replacements'),
('Network Issue',     5, 'Network connectivity problems'),
('Login Issue',       1, 'Login or authentication problems'),
('Password Reset',    1, 'Password reset requests'),
('Application Error', 2, 'Application throwing errors'),
('Email Issue',       1, 'Email client or server issues'),
('Printer Issue',     8, 'Printer connectivity or driver issues'),
('VPN Issue',         5, 'VPN connection issues'),
('Server Issue',      6, 'Server performance or downtime'),
('AWS Issue',         4, 'AWS service issues'),
('Linux Issue',       6, 'Linux OS related issues'),
('SQL Issue',         7, 'Database query or performance issues');

-- Priorities (with SLA hours and color)
INSERT INTO `priorities` (`name`, `sla_hours`, `color_code`) VALUES
('Critical', 4,  '#dc3545'),
('High',     8,  '#fd7e14'),
('Medium',   24, '#ffc107'),
('Low',      48, '#198754');

-- Statuses
INSERT INTO `statuses` (`name`, `color_code`) VALUES
('Open',          '#0d6efd'),
('Assigned',      '#6f42c1'),
('In Progress',   '#fd7e14'),
('Pending User',  '#ffc107'),
('Resolved',      '#198754'),
('Closed',        '#6c757d'),
('Rejected',      '#dc3545');

-- Users: admin password = Admin@123, agent/user = Pass@123
-- Passwords hashed with PHP password_hash(..., PASSWORD_BCRYPT)
INSERT INTO `users` (`employee_id`, `first_name`, `last_name`, `email`, `password`, `phone`, `role`, `department_id`, `is_active`) VALUES
('EMP001', 'System',  'Admin',   'admin@helpdesk.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543210', 'admin', 1, 1),
('EMP002', 'Ravi',    'Kumar',   'ravi@helpdesk.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543211', 'agent', 2, 1),
('EMP003', 'Priya',   'Sharma',  'priya@helpdesk.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543212', 'agent', 4, 1),
('EMP004', 'Arun',    'Pandey',  'arun@helpdesk.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543213', 'agent', 1, 1),
(NULL,     'Logesh',  'S',       'logesh@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543214', 'user',  NULL, 1),
(NULL,     'Kavitha', 'R',       'kavitha@example.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543215', 'user',  NULL, 1);

-- Settings
INSERT INTO `settings` (`setting_key`, `setting_val`) VALUES
('site_name',          'IT Helpdesk System'),
('site_email',         'helpdesk@company.com'),
('tickets_per_page',   '15'),
('auto_close_days',    '7'),
('smtp_host',          'smtp.mailtrap.io'),
('smtp_port',          '2525'),
('smtp_user',          ''),
('smtp_pass',          ''),
('company_name',       'My Company Ltd'),
('company_logo',       ''),
('timezone',           'Asia/Kolkata');

-- Sample Tickets
INSERT INTO `tickets` (`ticket_number`, `subject`, `description`, `department_id`, `category_id`, `priority_id`, `status_id`, `created_by`, `assigned_to`, `assigned_at`, `sla_due_date`, `created_at`) VALUES
('TKT-2024-0001', 'Unable to login to ERP application', 'I am unable to login to the ERP portal since morning. Getting invalid credentials error even after password reset.', 2, 4, 2, 3, 5, 2, NOW(), DATE_ADD(NOW(), INTERVAL 8 HOUR), DATE_SUB(NOW(), INTERVAL 2 HOUR)),
('TKT-2024-0002', 'VPN not connecting from home', 'VPN client showing connection timeout error. Tried reinstalling but same issue persists.', 5, 9, 3, 1, 6, NULL, NULL, DATE_ADD(NOW(), INTERVAL 24 HOUR), DATE_SUB(NOW(), INTERVAL 1 HOUR)),
('TKT-2024-0003', 'AWS EC2 instance down - CRITICAL', 'Production EC2 instance i-0abc123 is showing stopped state. This is affecting live application. Need immediate attention.', 4, 11, 1, 3, 5, 3, NOW(), DATE_ADD(NOW(), INTERVAL 4 HOUR), DATE_SUB(NOW(), INTERVAL 30 MINUTE)),
('TKT-2024-0004', 'MySQL query running slow', 'SELECT query on orders table taking more than 30 seconds. Table has 2M+ records. Need query optimization.', 7, 13, 2, 5, 6, 2, NOW(), DATE_ADD(NOW(), INTERVAL 8 HOUR), DATE_SUB(NOW(), INTERVAL 3 DAY)),
('TKT-2024-0005', 'Email not sending from application', 'SMTP configuration seems broken. Application emails not being delivered since yesterday.', 2, 7, 3, 2, 5, 4, NOW(), DATE_ADD(NOW(), INTERVAL 24 HOUR), DATE_SUB(NOW(), INTERVAL 5 HOUR));

-- Sample replies
INSERT INTO `ticket_replies` (`ticket_id`, `user_id`, `message`, `is_internal`, `created_at`) VALUES
(1, 2, 'Hi, we are looking into your ERP login issue. Can you confirm if you are getting any specific error code?', 0, DATE_SUB(NOW(), INTERVAL 1 HOUR)),
(1, 5, 'The error message says: Session expired, please try again. But it happens immediately after entering credentials.', 0, DATE_SUB(NOW(), INTERVAL 45 MINUTE)),
(1, 2, 'Internal: Checked with ERP team. Looks like user account was locked. Unlocking now.', 1, DATE_SUB(NOW(), INTERVAL 30 MINUTE)),
(3, 3, 'Checked AWS console. EC2 was stopped due to scheduled maintenance. Starting instance now.', 0, DATE_SUB(NOW(), INTERVAL 20 MINUTE)),
(4, 2, 'Added INDEX on order_date column. Query time reduced from 30s to 0.3s. Marking resolved.', 0, DATE_SUB(NOW(), INTERVAL 2 DAY));

COMMIT;
SET FOREIGN_KEY_CHECKS = 1;
