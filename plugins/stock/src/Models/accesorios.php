<?php
class TModelAccesorios extends TModel {

	protected $tableName="tbl_producto_accesorio";
	protected $fillable=['pro_codigo','pro_parent','prc_cantidad'];

	public $primaryKeyColumn="prc_codigo";

	protected function setupTableStructure() {
		$this->table->id('prc_codigo')
			->belongsTo('stock.productos')
			->integer('pro_parent',11,false,'0')
			->integer('prc_cantidad',11,false,'1');
	}
}
