<?php
Koshkil::uses('sys.db.traits.translatable');
Koshkil::uses('sys.db.traits.multimedia');
Koshkil::usesModel("productos","TMProductos");
Koshkil::usesModel("productos_talles","TMProductosTalles");

class TModelVariaciones extends TModel {
	use TTranslatableTrait, TMultimediaTrait;

	protected $tableName="tbl_variaciones";
	protected $fillable=array(
		'pro_codigo',
		'var_nombre',
		'var_descripcion',
		'var_precio',
		'var_precio2',
		'var_codigo_externo',
		'var_stock'
	);

	public $primaryKeyColumn="var_codigo";

	protected function setupTableStructure() {
		$this->tablePrefix="var_";
		$this->galleryModel="TMUsersUploads";
		$this->translationParent='var_parent';
		$this->setMultimediaGroup('variaciones');
		$this->table->id('var_codigo')
			->belongsTo('stock.productos')
			->varchar('var_nombre',80,false,'')
			->text('var_descripcion',false,'')
			->float('var_precio',11,2,false,'0.00')
			->float('var_precio2',11,2,false,'0.00')
			->varchar('var_codigo_externo',64,false,'')
			->integer('var_stock',11,false,'0');
	}

	public function producto() {
		return TMProductos::noEvents(true)->find($this->pro_codigo);
	}

	public function talles() {
		return TMProductosTalles::where('pro_codigo',$this->pro_codigo.'_'.$this->var_codigo)->get();
	}
}
