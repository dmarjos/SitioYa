<?php
Koshkil::usesModel('galeria');
Koshkil::uses('sys.db.traits.ownable');
class TModelIdiomas extends TModel {
	use TOwnableTrait;
	
	protected $tableName="tbl_idiomas";
	protected $fillable=['idi_nombre','idi_abrev'];

	public $primaryKeyColumn="idi_codigo";

	protected function setupTableStructure() {
		$this->table->id('idi_codigo')
			->varchar('idi_nombre',30,false,'')
			->varchar('idi_abrev',2,false,'');
	}

	public function imagenBandera($fullObject=false) {
		$imagen=TMGaleria::where('gal_relacionado',$this->idi_codigo)
			->where('gal_grupo','idiomas')
			->first();

		if ($fullObject) return $imagen;
		if ($imagen)
			return $imagen->fullPath();
		return Koshkil::getLink('/webroot/img/icons/flag_generic.png');
	}
}
