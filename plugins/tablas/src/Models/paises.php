<?php
Koshkil::uses('sys.db.traits.ownable');
class TModelPaises extends TModel {
	use TOwnableTrait;

	protected $tableName="tbl_paises";
	protected $fillable=['pai_nombre','pai_abrev','pai_moneda','pai_signo','pai_cotizacion'];

	public $primaryKeyColumn="pai_codigo";

	protected function setupTableStructure() {
		$this->table->id('pai_codigo')
			->varchar('pai_nombre',30,false,'')
			->varchar('pai_moneda',30,false,'')
			->varchar('pai_signo',5,false,'')
			->float('pai_cotizacion',18,6,false,'1')
			->varchar('pai_abrev',2,false,'');
	}
}
