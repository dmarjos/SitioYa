<?php
/**
 * Migration: Create table for business products
 * 
 * Creates tbl_productos_negocios to store products offered by businesses
 */
class Migration20260425120001 {

	/**
	 * Run the migration
	 */
	public function up() {
		$sql = "
		CREATE TABLE IF NOT EXISTS `tbl_productos_negocios` (
			`pro_codigo` int(11) NOT NULL AUTO_INCREMENT,
			`bns_codigo` int(11) NOT NULL,
			`pro_nombre` varchar(40) NOT NULL DEFAULT '',
			`pro_descripcion` text,
			`pro_precio` decimal(19,2) DEFAULT 0.00,
			PRIMARY KEY (`pro_codigo`),
			KEY `idx_bns_codigo` (`bns_codigo`),
			CONSTRAINT `fk_productos_negocios_bns` FOREIGN KEY (`bns_codigo`) 
				REFERENCES `tbl_negocios` (`bns_codigo`) ON DELETE CASCADE ON UPDATE CASCADE
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
		";
		
		Koshkil::$db->execute($sql);
	}

	/**
	 * Reverse the migration
	 */
	public function down() {
		$sql = "DROP TABLE IF EXISTS `tbl_productos_negocios`";
		Koshkil::$db->execute($sql);
	}
}
