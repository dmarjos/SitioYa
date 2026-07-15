<?php
Koshkil::uses('sys.db.traits.ownable');
class TModelOpciones extends TModel {
	use TOwnableTrait;

	protected $tableName="tbl_opciones";
	protected $fillable=array(
		'opc_variable',
		'opc_value',
		'opc_record'
	);

	public $primaryKeyColumn="opc_codigo";

	protected function setupTableStructure() {
		$this->table->id('opc_codigo')
			->varchar('opc_variable',128,false,'')
			->varchar('opc_value',255,false,'')
			->integer('opc_record',11,false,'0');
	}
}