<?php
Koshkil::uses('sys.db.traits.ownable');
Koshkil::UsesModel("archivos.categorias");

class TModelArchivos extends TModel {
	use TOwnableTrait;

	protected $tableName="tbl_archivos";
	protected $dates=['fil_creado'];
	protected $fillable=[
		'cat_codigo',
		'fil_nombre',
		'fil_descripcion',
		'fil_creado'
	];

	public $primaryKeyColumn="fil_codigo";

	protected function setupTableStructure() {
		$this->table->id('fil_codigo')
			->varchar('fil_nombre',256,false,'')
			->varchar('fil_descripcion',254,false,'')
			->datetime('fil_creado',false,null)
			->belongsTo('archivos.categorias');
	}
	/*
	public function usuario() {
		return TMUsuarios::find($this->usr_codigo);
//		return $this->owner();
	}
	*/
	public function filePath($physical=false) {
		$filePath=($physical?$_SERVER["DOCUMENT_ROOT"]:'').Koshkil::getPath("/webroot/users-uploads/{$this->usr_codigo}/galleries/files");
		$fileName=md5(strtolower($this->fil_nombre)).".bin";
		return $filePath."/".$fileName;
	}
	public function delete() {
		@unlink($this->filePath(true));
		parent::delete();
	}

	public function nombreCategoria() {
		if ($this->cat_codigo!=0) {
			$categoria=TMCategorias::noEvents(true)->find($this->cat_codigo);
			if ($categoria) {
				return $categoria->cat_nombre;
			}
		}
		return "N/D";
	}
}
