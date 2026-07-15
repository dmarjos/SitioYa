<?php
Koshkil::uses('sys.db.traits.hierarchy');
Koshkil::uses('sys.db.traits.ownable');
Koshkil::uses('sys.db.traits.translatable');
class TModelCategorias extends TModel {
	use THierarchyTrait, TOwnableTrait, TTranslatableTrait;

	protected $tableName="tbl_productos_categorias";
	protected $fillable=array(
		/*
		'usr_codigo',
		'cat_parent',
		'tra_codigo',
		'idi_codigo',
		*/
		'cat_nombre',
		'cat_descripcion',
		'cat_url'
	);

	protected $dependantModels=["productos"];
	public $primaryKeyColumn="cat_codigo";

	protected function setupTableStructure() {
		$this->tablePrefix="cat_";
		$this->parentField='cat_parent';
		$this->textField='cat_nombre';
		$this->translationParent='tra_codigo';
		$this->table->id('cat_codigo')
			->varchar('cat_nombre',100,false,'')
			->text('cat_descripcion',false,'')
			->varchar('cat_url',100,false,'');
	}

	public function canDelete() {
		if (!parent::canDelete()) return false;
		return ($this->children()->count()==0);
	}
}
