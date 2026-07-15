<?php
Koshkil::uses('sys.db.traits.hierarchy');
Koshkil::uses('sys.db.traits.ownable');
Koshkil::uses('sys.db.traits.translatable');
class TModelEtiquetas extends TModel {
	use TOwnableTrait, TTranslatableTrait;

	protected $tableName="tbl_noticias_etiquetas";

	protected $fillable=array(
		'tag_nombre',
		'tag_url',
		'tag_faicon',
	);

	public $primaryKeyColumn="tag_codigo";

	protected function setupTableStructure() {
		$this->tablePrefix="tag_";
		$this->translationParent='tra_codigo';
		$this->table->id('tag_codigo')
			->varchar('tag_nombre',40,false,'')
			->varchar('tag_url',60,false,'')
			->varchar('tag_faicon',60,false,'');
	}

}
