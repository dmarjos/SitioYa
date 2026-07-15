<?php
Koshkil::uses('sys.db.traits.ownable');
class TModelUsuariosDominios extends TModel {
	use TOwnableTrait;

	protected $tableName="tbl_usuarios_dominios";
	protected $fillable=[
		'dom_dominio',
		'dom_estado',
		'usr_codigo',
	];

	public $primaryKeyColumn="dom_codigo";

	protected function setupTableStructure() {
		$this->table->id('dom_codigo')
			->varchar('dom_dominio',128,false,'')
			->tinyint('dom_estado',1,false,'0')
			->belongsTo('usuarios');
	}
}
