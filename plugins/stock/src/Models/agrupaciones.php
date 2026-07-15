<?php
Koshkil::uses('sys.db.traits.hierarchy');
Koshkil::uses('sys.db.traits.ownable');
Koshkil::uses('sys.db.traits.translatable');
class TModelAgrupaciones extends TModel {
	use THierarchyTrait, TOwnableTrait, TTranslatableTrait;

	protected $tableName="tbl_productos_agrupaciones";
	protected $fillable=['grp_nombre','grp_descripcion','grp_url'];

	public $primaryKeyColumn="grp_codigo";

	protected $dependantModels=["productos"];

	/*
	public function subAgrupaciones() {
		return $this->builder()
			->clear()
			->from($this->tableName)
			->where('grp_parent',$this->grp_codigo)
			->get();
	}
	public function setTable($tableName) {
	$this->tableName=$tableName;
	return $this->initBuilder();
}
	*/

	protected function setupTableStructure() {
		$this->tablePrefix="grp_";
		$this->parentField='grp_parent';
		$this->translationParent='tra_codigo';
		$this->table->id('grp_codigo')
			->varchar('grp_nombre',40,false,'')
			->text('grp_descripcion',false,'')
			->varchar('grp_url',40,false,'');
	}
}
