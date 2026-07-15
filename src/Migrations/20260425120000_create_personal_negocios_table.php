<?php
/**
 * Migration: Create table for business personnel
 * 
 * Creates tbl_personal_negocios to store staff members working at businesses
 */
class Migration20260425120000 {

	/**
	 * Run the migration
	 */
	public function up() {
		$sql = "
		CREATE TABLE IF NOT EXISTS `tbl_personal_negocios` (
			`prs_codigo` int(11) NOT NULL AUTO_INCREMENT,
			`bns_codigo` int(11) NOT NULL,
			`prs_nombre` varchar(40) NOT NULL DEFAULT '',
			`prs_descripcion` text,
			PRIMARY KEY (`prs_codigo`),
			KEY `idx_bns_codigo` (`bns_codigo`),
			CONSTRAINT `fk_personal_negocios_bns` FOREIGN KEY (`bns_codigo`) 
				REFERENCES `tbl_negocios` (`bns_codigo`) ON DELETE CASCADE ON UPDATE CASCADE
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
		";
		
		Koshkil::$db->execute($sql);
	}

	/**
	 * Reverse the migration
	 */
	public function down() {
		$sql = "DROP TABLE IF EXISTS `tbl_personal_negocios`";
		Koshkil::$db->execute($sql);
	}
}
