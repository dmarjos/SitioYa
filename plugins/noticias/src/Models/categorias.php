<?php
Koshkil::uses('sys.db.traits.hierarchy');
Koshkil::uses('sys.db.traits.ownable');
Koshkil::uses('sys.db.traits.translatable');
class TModelCategorias extends TModel {
	use THierarchyTrait, TOwnableTrait, TTranslatableTrait;

	protected $tableName="tbl_noticias_categorias";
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

	public function childrenWithNews() {
		$sqlBlogQty=TMNoticias::alias('n')->mainLanguage('n')
			->noCalcRows()
			->select("count(not_codigo)")
			->where("n.cat_codigo=c.cat_codigo")
			->where('n.not_estado','1')
			->compile();
		return static::alias('c')->mainLanguage('c')
            ->where('cat_parent',$this->cat_codigo)
            ->select("c.*, ({$sqlBlogQty}) as news_number")
			->having('news_number','>','0')
			->get()
            ;
	}
}
