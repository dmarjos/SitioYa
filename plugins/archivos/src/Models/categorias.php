<?php
Koshkil::uses('sys.db.traits.hierarchy');
Koshkil::uses('sys.db.traits.ownable');
Koshkil::uses('sys.db.traits.translatable');
class TModelCategorias extends TModel {
	use THierarchyTrait, TOwnableTrait, TTranslatableTrait;

	protected $tableName="tbl_archivos_categorias";
	protected $dates=[];
	protected $fillable=array(
		/*
		'cat_parent',
		'tra_codigo',
		'idi_codigo',
		'usr_codigo',
		*/
		'cat_nombre',
		'cat_url',
		'cat_descripcion',
		'cat_fecha'
	);

	protected $dependantModels=["archivos"];
	public $primaryKeyColumn="cat_codigo";

	protected function setupTableStructure() {
		$this->tablePrefix="cat_";
		$this->parentField='cat_parent';
		$this->textField='cat_nombre';
		$this->table->id('cat_codigo')
			->varchar('cat_nombre',100,false,'')
			->varchar('cat_url',60,false,'')
			->text('cat_descripcion',false,'');
	}

	public function canDelete() {
		if (!parent::canDelete()) return false;
		return ($this->children()->count()==0);
	}

	/*
	public function usuario() {
		return TMUsuarios::find($this->usr_codigo);
	}
	*/
}
