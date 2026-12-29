-- ksf_crm_rbac_ownership_migration.sql
-- Add RBAC ownership columns to existing CRM tables (BR-CRM-012).
-- 0_ prefix is resolved to TB_PREF by FA's db_import().
-- Uses MariaDB 10.2+ "ADD COLUMN IF NOT EXISTS" for idempotency.

ALTER TABLE `0_ksf_crm_leads`
    ADD COLUMN IF NOT EXISTS `ownership_level` ENUM('OWN','MANAGED','SHARED') NOT NULL DEFAULT 'OWN',
    ADD COLUMN IF NOT EXISTS `owned_by_person_id` INT(11) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `owned_by_team_id` INT(11) DEFAULT NULL;

ALTER TABLE `0_ksf_crm_quotes`
    ADD COLUMN IF NOT EXISTS `ownership_level` ENUM('OWN','MANAGED','SHARED') NOT NULL DEFAULT 'OWN',
    ADD COLUMN IF NOT EXISTS `owned_by_person_id` INT(11) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `owned_by_team_id` INT(11) DEFAULT NULL;

ALTER TABLE `0_ksf_crm_meetings`
    ADD COLUMN IF NOT EXISTS `ownership_level` ENUM('OWN','MANAGED','SHARED') NOT NULL DEFAULT 'OWN',
    ADD COLUMN IF NOT EXISTS `owned_by_person_id` INT(11) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `owned_by_team_id` INT(11) DEFAULT NULL;

ALTER TABLE `0_ksf_crm_communications`
    ADD COLUMN IF NOT EXISTS `ownership_level` ENUM('OWN','MANAGED','SHARED') NOT NULL DEFAULT 'OWN',
    ADD COLUMN IF NOT EXISTS `owned_by_person_id` INT(11) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `owned_by_team_id` INT(11) DEFAULT NULL;

ALTER TABLE `0_ksf_crm_opportunities`
    ADD COLUMN IF NOT EXISTS `ownership_level` ENUM('OWN','MANAGED','SHARED') NOT NULL DEFAULT 'OWN',
    ADD COLUMN IF NOT EXISTS `owned_by_person_id` INT(11) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `owned_by_team_id` INT(11) DEFAULT NULL;

ALTER TABLE `0_ksf_crm_customer_types`
    ADD COLUMN IF NOT EXISTS `ownership_level` ENUM('OWN','MANAGED','SHARED') NOT NULL DEFAULT 'OWN',
    ADD COLUMN IF NOT EXISTS `owned_by_person_id` INT(11) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `owned_by_team_id` INT(11) DEFAULT NULL;

ALTER TABLE `0_ksf_crm_realms`
    ADD COLUMN IF NOT EXISTS `ownership_level` ENUM('OWN','MANAGED','SHARED') NOT NULL DEFAULT 'OWN',
    ADD COLUMN IF NOT EXISTS `owned_by_person_id` INT(11) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `owned_by_team_id` INT(11) DEFAULT NULL;

ALTER TABLE `0_ksf_crm_territories`
    ADD COLUMN IF NOT EXISTS `ownership_level` ENUM('OWN','MANAGED','SHARED') NOT NULL DEFAULT 'OWN',
    ADD COLUMN IF NOT EXISTS `owned_by_person_id` INT(11) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `owned_by_team_id` INT(11) DEFAULT NULL;

ALTER TABLE `0_ksf_crm_contracts`
    ADD COLUMN IF NOT EXISTS `ownership_level` ENUM('OWN','MANAGED','SHARED') NOT NULL DEFAULT 'OWN',
    ADD COLUMN IF NOT EXISTS `owned_by_person_id` INT(11) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `owned_by_team_id` INT(11) DEFAULT NULL;

ALTER TABLE `0_ksf_crm_helpdesk_cases`
    ADD COLUMN IF NOT EXISTS `ownership_level` ENUM('OWN','MANAGED','SHARED') NOT NULL DEFAULT 'OWN',
    ADD COLUMN IF NOT EXISTS `owned_by_person_id` INT(11) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `owned_by_team_id` INT(11) DEFAULT NULL;

ALTER TABLE `0_ksf_crm_activity_rules`
    ADD COLUMN IF NOT EXISTS `ownership_level` ENUM('OWN','MANAGED','SHARED') NOT NULL DEFAULT 'OWN',
    ADD COLUMN IF NOT EXISTS `owned_by_person_id` INT(11) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `owned_by_team_id` INT(11) DEFAULT NULL;
