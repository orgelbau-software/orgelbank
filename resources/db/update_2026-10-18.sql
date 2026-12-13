-- Vorhandene Mehrfachdatensätze vor dem Index manuell zusammenführen.
SELECT
  `be_id`,
  `rk_datum`,
  COUNT(*) AS `anzahl`
FROM `reisekosten`
GROUP BY `be_id`, `rk_datum`
HAVING COUNT(*) > 1;

UPDATE `reisekosten`
SET `rk_datum` = STR_TO_DATE(CONCAT(`rk_jahr`, ' ', LPAD(`rk_kw`, 2, '0'), ' Monday'), '%x %v %W');

ALTER TABLE `reisekosten` DROP INDEX `proj_id`;
ALTER TABLE `reisekosten` DROP INDEX `proj_id_2`;

ALTER TABLE `reisekosten`
  ADD UNIQUE KEY `be_id_datum` (`be_id`, `rk_datum`);

ALTER TABLE `projekt` CHANGE `proj_geloescht` `proj_geloescht` INT(11) NULL DEFAULT '0';
ALTER TABLE `projekt` CHANGE `proj_archivdatum` `proj_archivdatum` DATETIME NULL;
ALTER TABLE `benutzerverlauf` CHANGE `bv_post` `bv_post` VARCHAR(1000) NULL;
ALTER TABLE `projekt` CHANGE `proj_keinezeitenfuer` `proj_keinezeitenfuer` VARCHAR(255) NULL;
ALTER TABLE `projekt` CHANGE `proj_sortierung` `proj_sortierung` INT(11) NULL;
ALTER TABLE `projekt_aufgabe` CHANGE `pa_lastchange` `pa_lastchange` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE `projekt_aufgabe` CHANGE `pa_createdate` `pa_createdate` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;


INSERT INTO `option_meta` (`option_id`, `option_modul`, `option_name`, `option_value`, `option_autoload`, `option_comment`, `option_editable`, `option_lastchange`, `option_createdate`) VALUES (NULL, 'Projekt', 'projekt_verwaltungs_allgemein', '1', '1', 'Interne ID für Allgemeine Verwaltungsprojekte', '', '2026-11-01 21:27:02.000000', '2026-11-01 21:27:02.000000');
INSERT INTO `option_meta` (`option_id`, `option_modul`, `option_name`, `option_value`, `option_autoload`, `option_comment`, `option_editable`, `option_lastchange`, `option_createdate`) VALUES (NULL, 'Zeiterfassung', 'zeiterfassung_aufgabe_id_urlaub', '2', '1', 'Interne ID für Urlaubs Aufgabe', '', '2026-11-01 21:27:02.000000', '2026-11-01 21:27:02.000000');
INSERT INTO `option_meta` (`option_id`, `option_modul`, `option_name`, `option_value`, `option_autoload`, `option_comment`, `option_editable`, `option_lastchange`, `option_createdate`) VALUES (NULL, 'Zeiterfassung', 'zeiterfassung_aufgabe_id_krank', '3', '1', 'Interne ID für Krank Aufgabe', '', '2026-11-01 21:27:02.000000', '2026-11-01 21:27:02.000000');

INSERT INTO `option_meta` (`option_id`, `option_modul`, `option_name`, `option_value`, `option_autoload`, `option_comment`, `option_editable`, `option_lastchange`, `option_createdate`) VALUES (NULL, 'Rechnung', 'rechnung_allgemein_iban', 'DE25472601210816716300', '1', 'Unsere IBAN fuer Rechnungen', '', '2026-12-01 21:27:02.000000', '2026-12-01 21:27:02.000000');
INSERT INTO `option_meta` (`option_id`, `option_modul`, `option_name`, `option_value`, `option_autoload`, `option_comment`, `option_editable`, `option_lastchange`, `option_createdate`) VALUES (NULL, 'Rechnung', 'rechnung_allgemein_ustid', '123456789', '1', 'Unsere UmsatzsteuerID fuer Rechnungen', '', '2026-12-01 21:27:02.000000', '2026-12-01 21:27:02.000000');

ALTER TABLE `gemeinde` ADD `g_leitwegid` VARCHAR(50) NULL DEFAULT NULL AFTER `g_kundennr`;


INSERT INTO `aufgabe` (`au_id`, `au_bezeichnung`, `au_beschreibung`, `au_geloescht`, `au_parentid`, `au_lastchange`, `au_createdate`) VALUES ('1', '(Intern)', 'Intern', '0', '0', '2026-12-07 09:20:09.000000', '2026-12-07 09:20:09.000000');
INSERT INTO `aufgabe` (`au_id`, `au_bezeichnung`, `au_beschreibung`, `au_geloescht`, `au_parentid`, `au_lastchange`, `au_createdate`) VALUES ('2', 'Krank', 'Krank', '0', '1', '2026-12-07 09:20:35.000000', '2026-12-07 09:20:35.000000');
INSERT INTO `aufgabe` (`au_id`, `au_bezeichnung`, `au_beschreibung`, `au_geloescht`, `au_parentid`, `au_lastchange`, `au_createdate`) VALUES ('3', 'Urlaub', 'Urlaub', '0', '1', '2026-12-07 09:20:35.000000', '2026-12-07 09:20:35.000000');


ALTER TABLE `rechnung_pflege` ADD `rp_kaeuferreferenz` VARCHAR(100) NULL AFTER `rp_zieldatum`;
ALTER TABLE `rechnung_stunde` ADD `rs_kaeuferreferenz` VARCHAR(100) NULL AFTER `rs_zieldatum`;
ALTER TABLE `rechnung_end` ADD `re_kaeuferreferenz` VARCHAR(100) NULL AFTER `re_zieldatum`;
ALTER TABLE `rechnung_abschlag` ADD `ra_kaeuferreferenz` VARCHAR(100) NULL AFTER `ra_zieldatum`;
ALTER TABLE `rechnung_position` ADD `rpos_kaeuferreferenz` VARCHAR(100) NULL AFTER `rpos_text`;

ALTER TABLE `gemeinde` ADD `g_rechnungsabteilung` VARCHAR(100) NULL AFTER `g_rgemeinde`, ADD `g_rechnungsemail` VARCHAR(100) NULL AFTER `g_rechnungsabteilung`;