<?php
Koshkil::uses('sys.db.traits.ownable');
class TModelSucursales extends TModel {
	use TOwnableTrait;

	protected $tableName="tbl_productos_sucursales";

	protected $fillable=array(
		'psc_codigo',
		'pro_codigo',
		'suc_codigo',
	);

	public $primaryKeyColumn="cat_codigo";

	protected function setupTableStructure() {
		$this->tablePrefix="psc_";
		$this->table->id('psc_codigo')
			->belongsTo('stock.productos')
			->belongsTo('stock.sucursales');
	}
}
