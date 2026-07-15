<?php
Koshkil::uses('sys.db.traits.ownable');
Koshkil::uses('sys.db.traits.translatable');
Koshkil::uses('sys.db.traits.multimedia');
Koshkil::UsesModel("users_uploads");
Koshkil::UsesModel("noticias.categorias");
Koshkil::UsesModel("noticias.etiquetas");

class TModelNoticias extends TModel {
	use TOwnableTrait, TTranslatableTrait, TMultimediaTrait;

	protected $tableName="tbl_noticias";
	protected $dates=['not_fecha','not_fecha_publicacion'];
	protected $json=["not_etiquetas"];

	protected $fillable=array(
		'cat_codigo',
		'idi_codigo',
		'not_parent',
		'not_fecha',
		'not_fecha_publicacion',
		'not_contenido',
		'not_keywords',
		'not_description',
		'not_titulo',
		'not_estado',
		'not_url',
		'not_plugins_data',
		'not_latitud',
		'not_longitud',
		'not_bajada',
		'not_etiquetas'
	);
	protected $skipEncoding=['not_plugins_data'];

	public $primaryKeyColumn="not_codigo";

	public function delete() {
		$imagenesGaleria=TMUsersUploads::where('gal_grupo','noticias')
			->where('gal_relacionado',$this->not_codigo)
			->get();

		foreach($imagenesGaleria as $imagen) {
			$imagePath=$imagen->fullPath(false);
			@unlink($_SERVER["DOCUMENT_ROOT"].Koshkil::getPath($imagePath));
			$this->owner()->parent()->deleteFtp($imagePath);
			$imagen->delete();
		}
		parent::delete();
	}

	protected function setupTableStructure() {
		$this->tablePrefix="not_";
		$this->galleryModel="TMUsersUploads";
		$this->translationParent='not_parent';
		$this->setMultimediaGroup('noticias');
		$this->table->id('not_codigo')
			->belongsTo('noticias.categorias')
			->text('not_titulo',false,'')
			->longtext('not_contenido',false,'')
			->text('not_bajada',false,'')
			->varchar('not_keywords',254,false,'')
			->text('not_description',false,'')
			->tinyint('not_estado',2,false,'1')
			->datetime('not_fecha',false,'0000-00-00 00:00:00')
			->date('not_fecha_publicacion',false,'0000-00-00 00:00:00')
			->varchar('not_url',200,false,'')
			->varchar('not_latitud',42,false,'')
			->varchar('not_longitud',42,false,'')
			->longtext('not_plugins_data',false,'')
			->longtext('not_etiquetas',false,'')
			->addKey('not_url', 'not_url')
			->addKey('status_date', ['not_estado','not_fecha','not_codigo'])
			->addKey('buscador', ['not_titulo','not_contenido'], ['key_type' => 'FULLTEXT']);
	}

	public function categoria() {
		return TMCategorias::noEvents(true)->find($this->cat_codigo);
	}

    public function imagenCabecera($fullObject=false) {
		$imagenQB=TMGaleria::where('gal_relacionado',$this->not_codigo)
            ->where("gal_grupo='noticias'")
            ->where('gal_uso','cabecera');
		$imagen=$imagenQB->first();
		if ($fullObject) return $imagen;
		if ($imagen) {
			$usr_codigo=Koshkil::$controller->usuario->getParentUser();
			return Koshkil::getLink("/webroot/users-uploads/{$usr_codigo}/galleries/{$imagen->gal_grupo}/{$imagen->gal_archivo}");
		}
		return null;
	}

	public function etiquetas() {
		$etiquetasUsuario=TMEtiquetas::alias('nt')
            ->belongsToUser()
            ->where('idi_codigo',$this->idi_codigo)
			->where('tag_codigo','in',$this->not_etiquetas?:[])
            ->get();
        $etiquetas=[];
        foreach($etiquetasUsuario as $etiqueta) {
			$etiquetas[]=$etiqueta->tag_nombre;
        }
		return implode(",",$etiquetas);
	}
}
