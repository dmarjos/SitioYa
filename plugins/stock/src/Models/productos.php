<?php
Koshkil::uses('sys.db.traits.ownable');
Koshkil::uses('sys.db.traits.translatable');
Koshkil::uses('sys.db.traits.orderable');
Koshkil::uses('sys.db.traits.multimedia');
Koshkil::UsesModel("stock.variaciones");
Koshkil::UsesModel("stock.accesorios","TMProductosAccesorios");
Koshkil::UsesModel("stock.agrupaciones");
Koshkil::UsesModel("stock.categorias");
Koshkil::UsesModel("users_uploads");

class TModelProductos extends TModel {
	use TOwnableTrait, TTranslatableTrait, TOrderableTrait, TMultimediaTrait;

	protected $tableName="tbl_productos";
	protected $fillable=array(
		'cat_codigo',
		'pro_nombre',
		'pro_descripcion',
		'pro_destacado',
		'pro_oferta',
		'pro_precio',
		'pro_precio2',
		'pro_precio2_hasta',
		'pro_hot',
		'pro_url',
		'pro_envio',
		'pro_financiado',
		'pro_contenedor',
		'pro_keywords',
		'pro_description',
		'pro_agrupaciones',
		'pro_url_video',
		'pro_url_mercadopago',
		'pro_adjunto',
		'pro_codigo_externo',
        'pro_stock',
        'pro_estado',
		'pro_url_video1',
		'pro_url_video2',
		'pro_url_video3',
		'pro_url_video4',
		'pro_nombre_video1',
		'pro_nombre_video2',
		'pro_nombre_video3',
		'pro_nombre_video4',
		'pro_direccion',
		'pro_ciudad',
		'pro_provincia',
		'pro_superficie',
		'pro_coordenadas',
		'pro_reservado',
		'pro_vendido',
	);


	protected $dates=['pro_precio2_hasta'];
	
	public $primaryKeyColumn="pro_codigo";

	protected function setupTableStructure() {
		$this->orderField='pro_indice';
		$this->tablePrefix="pro_";
		$this->galleryModel="TMUsersUploads";
		$this->translationParent='pro_parent';
		$this->setMultimediaGroup('productos');
		$this->table->id('pro_codigo')
			->belongsTo('stock.categorias')
			->varchar('pro_nombre',80,false,'')
			->text('pro_descripcion',false,'')
			->tinyint('pro_envio',1,false,'0')
			->tinyint('pro_financiado',1,false,'0')
			->tinyint('pro_destacado',1,false,'')
			->tinyint('pro_oferta',1,false,'')
			->tinyint('pro_contenedor',1,false,'0')
			->double('pro_precio',false,'0.00')
			->double('pro_precio2',false,'0.00')
			->date('pro_precio2_hasta',false,'0000-00-00')
			->tinyint('pro_hot',1,false,'')
			->varchar('pro_url',120,false,'')
			->varchar('pro_keywords',255,false,'')
			->varchar('pro_agrupaciones',255,false,'')
			->varchar('pro_description',255,false,'')
			->varchar('pro_url_video',255,false,'')
			->varchar('pro_url_mercadopago',255,false,'')
			->varchar('pro_adjunto',255,false,'')
			->varchar('pro_codigo_externo',64,false,'')
			->integer('pro_stock',11,false,'0')
			->tinyint('pro_estado',1,false,'1')
			->varchar('pro_url_video1',255,false,'')
			->varchar('pro_url_video2',255,false,'')
			->varchar('pro_url_video3',255,false,'')
			->varchar('pro_url_video4',255,false,'')
			->varchar('pro_nombre_video1',64,false,'')
			->varchar('pro_nombre_video2',64,false,'')
			->varchar('pro_nombre_video3',64,false,'')
			->varchar('pro_nombre_video4',64,false,'')
			->varchar('pro_direccion',255,false,'')
			->varchar('pro_ciudad',255,false,'')
			->varchar('pro_provincia',255,false,'')
			->varchar('pro_superficie',255,false,'')
			->varchar('pro_coordenadas',255,false,'')
			->tinyint('pro_reservado',1,false,'0')
			->tinyint('pro_vendido',1,false,'0')
			->addKey('buscador', ['pro_nombre', 'pro_keywords'], ["key_type"=>"FULLTEXT"]);
	}


	public function variaciones() {
		return TMVariaciones::alias('v')->mainLanguage()->where('pro_codigo',$this->pro_codigo)->get();
	}

	public function stockVariaciones() {
		$retVal=TMVariaciones::select('sum(var_stock) as var_stock')
			->where('pro_codigo',$this->pro_codigo)
			->first();
		return $retVal->var_stock;
	}

	public function drivers() {
		return TMGaleria::where('gal_relacionado',$this->pro_codigo)
			->where('gal_grupo','drivers')
			->where('gal_estado',1)
			->get();
	}
	public function variacion($var_codigo) {
		return TMVariaciones::where('var_codigo',$var_codigo)
			->where('pro_codigo',$this->pro_codigo)
			->first();
	}

	public function accesorios() {
		return TMProductos::alias('p')
			->select(['p.*','pa.prc_cantidad'])
			->join(TMAccesorios::alias('pa'),'p.pro_codigo=pa.pro_codigo')
			->where('pa.pro_parent',$this->pro_codigo)
			->get()
			;
	}

	public function categoria() {
		return TMCategorias::noEvents(true)->find($this->cat_codigo);
	}

	public function hasAgrupacion($grp_codigo) {
		return (in_array($grp_codigo,explode(",",$this->pro_agrupaciones)));
	}

	public function nombreAdjunto() {
		return $this->pro_adjunto?md5("{$this->pro_codigo}_{$this->pro_adjunto}").".bin":'';
	}

	public function urlArchivoAdjunto() {
		//->pro_adjunto ? "https://{$_SERVER["SERVER_NAME"]}/panel/download?id=" . md5 ( $producto->pro_codigo . "_" . $producto->pro_adjunto ) : ""

		$user=$this->owner();
		if ($user->hasFtp()) {
			return ["url"=>($user->usr_ftp_url?"//{$user->usr_ftp_url}":"")."/resources/users-uploads/".$this->owner()->usr_codigo."/attachments/".$this->nombreAdjunto(),"name"=>$this->pro_adjunto];
		} else {
			return ["url"=>"//{$_SERVER["SERVER_NAME"]}".Koshkil::getLink('/download').'?name='.$this->nombreAdjunto(),"name"=>$this->pro_adjunto];
		}

	}
}
