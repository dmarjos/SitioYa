<?php
Koshkil::uses('sys.db.traits.hierarchy');
Koshkil::uses('sys.db.traits.multimedia');
Koshkil::uses('sys.db.traits.translatable');
Koshkil::uses('sys.db.traits.ownable');

Koshkil::UsesModel("galeria","TMGaleria");
Koshkil::UsesModel('imagenes.categorias');
Koshkil::UsesModel("users_uploads");

class TModelGaleriasImagenes extends TModel {
	use THierarchyTrait, TTranslatableTrait, TOwnableTrait, TMultimediaTrait;

	protected $tableName="tbl_galerias_imagenes";
	protected $fillable=['gim_nombre','cat_codigo','gim_descripcion','gim_url'];

	public $primaryKeyColumn="gim_codigo";

	protected function setupTableStructure() {
		$this->tablePrefix="gim_";
		$this->galleryModel="TMUsersUploads";
		$this->translationParent='tra_codigo';
		$this->setMultimediaGroup('galerias_imagenes');
		$this->table->id('gim_codigo')
			->integer('gim_parent',11,false,'0')
			->belongsTo('imagenes.categorias')
			->varchar('gim_nombre',40,false,'')
			->text('gim_descripcion',false,'')
			->varchar('gim_url',40,false,'');
	}

	public function canDelete() {
		if (!parent::canDelete()) return false;
		return ($this->children()->count()==0);
	}

	public function categoria() {
		return TMCategorias::noEvents(true)->find($this->cat_codigo);
	}

    public function imagenCabecera($fullObject=false) {
		$imagenQB=TMGaleria::where('gal_relacionado',$this->gim_codigo)
            ->where("gal_grupo='galerias_cabeceras'")
            ->where('gal_uso','cabecera');
		$imagen=$imagenQB->first();
		if ($fullObject) return $imagen;
		if ($imagen) {
			$usr_codigo=Koshkil::$controller->usuario->getParentUser();
			return Koshkil::getLink("/webroot/users-uploads/{$usr_codigo}/galleries/{$imagen->gal_grupo}/{$imagen->gal_archivo}");
		}
		return null;
	}

	public function imagenesActivas() {
		return TMGaleria::where("gal_grupo","galerias_imagenes")
			->where("gal_relacionado",$this->gim_codigo)
			//->where('gal_estado','1')
			->order("gal_indice","asc")
			->get();
	}
}
