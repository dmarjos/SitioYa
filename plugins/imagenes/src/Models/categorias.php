<?php
Koshkil::uses('sys.db.traits.hierarchy');
Koshkil::uses('sys.db.traits.ownable');
Koshkil::uses('sys.db.traits.translatable');

Koshkil::UsesModel('imagenes.galerias_imagenes');

class TModelCategorias extends TModel {
	use THierarchyTrait, TOwnableTrait, TTranslatableTrait;

	protected $tableName="tbl_galerias_categorias";
	protected $dates=['cat_fecha'];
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

	protected $dependantModels=["noticias"];
	public $primaryKeyColumn="cat_codigo";

	protected function setupTableStructure() {
		$this->tablePrefix="cat_";
		$this->parentField='cat_parent';
		$this->textField='cat_nombre';
		$this->translationParent='tra_codigo';
		$this->table->id('cat_codigo')
			->varchar('cat_nombre',40,false,'')
			->varchar('cat_url',60,false,'')
			->text('cat_descripcion',false,'')
			->datetime('cat_fecha',false,'0000-00-00 00:00:00');
	}

	public function canDelete() {
		if (!parent::canDelete()) return false;
		return ($this->children()->count()==0);
	}
}
