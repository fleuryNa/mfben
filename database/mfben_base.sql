-- MFBEN — installation sur une base MySQL ou MariaDB vide.

-- Créez et sélectionnez la base mfben avant d’importer ce fichier.

-- Pour créer le premier administrateur, utilisez php spark mfben:creer-admin identifiant.

SET NAMES utf8mb4;

CREATE TABLE `portal_contents` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kind` VARCHAR(16) NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `summary` TEXT NOT NULL,
  `body` TEXT NOT NULL,
  `category` VARCHAR(50) NOT NULL DEFAULT '',
  `target` VARCHAR(2048) NOT NULL DEFAULT '',
  `image` VARCHAR(2048) NOT NULL DEFAULT '',
  `position` INT NOT NULL DEFAULT 0,
  `published_at` DATETIME DEFAULT NULL,
  `legacy_slug` VARCHAR(64) DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_portal_contents_legacy_slug` (`legacy_slug`),
  KEY `idx_portal_contents_kind_published_at` (`kind`, `published_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `backoffice_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(64) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) NOT NULL,
  `session_version` VARCHAR(32) NOT NULL,
  `active` TINYINT NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_backoffice_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `backoffice_access_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `actor` VARCHAR(64) NOT NULL,
  `event` VARCHAR(32) NOT NULL,
  `target` VARCHAR(100) NOT NULL DEFAULT '',
  `occurred_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_backoffice_access_log_occurred_at` (`occurred_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `version` VARCHAR(255) NOT NULL,
  `class` VARCHAR(255) NOT NULL,
  `group` VARCHAR(255) NOT NULL,
  `namespace` VARCHAR(255) NOT NULL,
  `time` INT NOT NULL,
  `batch` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

START TRANSACTION;

INSERT INTO `portal_contents` (`kind`, `title`, `summary`, `body`, `category`, `target`, `image`, `position`, `published_at`, `legacy_slug`, `created_at`, `updated_at`) VALUES
  ('actualite', 'Loi de finances 2026–2027 : préparation des textes d’application', 'Une équipe multisectorielle a travaillé du 6 au 11 juillet à la préparation des textes d’application de la loi de finances.', 'La publication du ministère présente les travaux engagés après la promulgation de la loi. Le texte de la loi est accessible dans la rubrique Budget.', 'Budget', '', 'assets/portail/images/reunion.jpg', 10, '2026-07-12 00:00:00', 'actualite-detail', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
  ('actualite', 'Clôture de l’exercice 2025–2026 et préparation du budget suivant', 'Le ministère a examiné l’exécution budgétaire et les dossiers susceptibles d’être reportés à l’exercice suivant.', 'La réunion du 26 juin a réuni des responsables de la dépense publique, de la comptabilité et de la trésorerie. Elle a également abordé la transition vers l’exercice 2026–2027.', 'Finances publiques', '', 'assets/portail/images/budget.jpg', 20, '2026-06-26 00:00:00', 'cloture-budgetaire', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
  ('actualite', 'Le Burundi participe aux travaux sur un marché numérique est-africain', 'Le Burundi a pris part au forum régional sur le numérique pour le développement, organisé à Arusha, en Tanzanie.', 'Le forum a permis aux participants d’échanger sur la construction d’un marché numérique commun en Afrique de l’Est.', 'Économie numérique', '', 'assets/portail/images/numerique.jpg', 30, '2026-06-26 00:00:00', 'marche-numerique', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
  ('video', 'Le cadrage budgétaire 2026–2027 expliqué par le ministre', 'Le Dr Alain Ndikumana revient sur les orientations de la lettre de cadrage de l’exercice 2026–2027.', '', '', 'dvl1PySGm_U', 'assets/portail/images/video-cadrage.webp', 10, CURRENT_TIMESTAMP, null, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
  ('lien', 'Office Burundais des Recettes', 'Fiscalité et douanes', '', '', 'https://www.obr.bi/', '', 10, CURRENT_TIMESTAMP, null, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
  ('lien', 'Banque de la République du Burundi', 'Monnaie et secteur bancaire', '', '', 'https://www.brb.bi/', '', 20, CURRENT_TIMESTAMP, null, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
  ('lien', 'Institut National de la Statistique du Burundi', 'Statistiques nationales', '', '', 'https://www.insbu.bi/', '', 30, CURRENT_TIMESTAMP, null, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
  ('lien', 'Agence de Régulation et de Contrôle des Télécommunications', 'Télécommunications', '', '', 'https://www.arct.gov.bi/', '', 40, CURRENT_TIMESTAMP, null, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

-- Historique des migrations déjà matérialisées par ce fichier.
INSERT INTO `migrations` (`version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
  ('2026-12-01-140000', CONCAT('App', CHAR(92), 'Database', CHAR(92), 'Migrations', CHAR(92), 'CreatePortalContents'), 'default', 'App', UNIX_TIMESTAMP(), 1),
  ('2026-12-01-150000', CONCAT('App', CHAR(92), 'Database', CHAR(92), 'Migrations', CHAR(92), 'CreateBackOfficeAccess'), 'default', 'App', UNIX_TIMESTAMP(), 1);
COMMIT;

-- Relations de la version institutionnelle MFBEN.
CREATE TABLE `backoffice_profiles` (
  `code` varchar(40) NOT NULL,
  `label` varchar(100) NOT NULL,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
CREATE TABLE `backoffice_permissions` (
  `code` varchar(40) NOT NULL,
  `label` varchar(100) NOT NULL,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
CREATE TABLE `backoffice_profile_permissions` (
  `profile_code` varchar(40) NOT NULL,
  `permission_code` varchar(40) NOT NULL,
  PRIMARY KEY (`profile_code`,`permission_code`),
  KEY `backoffice_profile_permissions_permission_code_foreign` (`permission_code`),
  CONSTRAINT `backoffice_profile_permissions_permission_code_foreign` FOREIGN KEY (`permission_code`) REFERENCES `backoffice_permissions` (`code`),
  CONSTRAINT `backoffice_profile_permissions_profile_code_foreign` FOREIGN KEY (`profile_code`) REFERENCES `backoffice_profiles` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
CREATE TABLE `portal_page_resources` (
  `page_id` int(10) unsigned NOT NULL,
  `resource_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`page_id`,`resource_id`),
  KEY `portal_page_resources_resource_id_foreign` (`resource_id`),
  CONSTRAINT `portal_page_resources_page_id_foreign` FOREIGN KEY (`page_id`) REFERENCES `portal_contents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `portal_page_resources_resource_id_foreign` FOREIGN KEY (`resource_id`) REFERENCES `portal_contents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
START TRANSACTION;
INSERT INTO `backoffice_profiles` VALUES
  ('admin', 'Administrateur'),
  ('auditor', 'Auditeur'),
  ('editor', 'Éditeur du portail');
INSERT INTO `backoffice_permissions` VALUES
  ('accounts.manage', 'Gérer les comptes'),
  ('audit.read', 'Consulter le journal'),
  ('portal.edit', 'Préparer les contenus'),
  ('portal.publish', 'Publier et retirer les contenus');
INSERT INTO `backoffice_profile_permissions` VALUES
  ('admin', 'accounts.manage'),
  ('admin', 'audit.read'),
  ('admin', 'portal.edit'),
  ('admin', 'portal.publish'),
  ('auditor', 'audit.read'),
  ('editor', 'portal.edit');
INSERT INTO migrations (version, class, `group`, namespace, time, batch) VALUES ('2026-12-02-080000', CONCAT('App', CHAR(92), 'Database', CHAR(92), 'Migrations', CHAR(92), 'SeparatePagesAndPermissions'), 'default', 'App', UNIX_TIMESTAMP(), 2);
COMMIT;
