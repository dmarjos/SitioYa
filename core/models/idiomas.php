<?php
Koshkil::usesModel('galeria');

Koshkil::uses('sys.db.traits.ownable');
/**
 * Language model class
 * 
 * Manages language records with name and abbreviation.
 * Supports ownership tracking and flag image associations.
 */
class TModelIdiomas extends TModel {
	use TOwnableTrait;
	
	/**
	 * Table name for languages.
	 *
	 * @var string
	 */
	protected $tableName="tbl_idiomas";

	/**
	 * Mass-assignable attributes.
	 *
	 * @var array
	 */
	protected $fillable=['usr_codigo','idi_nombre','idi_abrev'];

	/**
	 * Primary key column.
	 *
	 * @var string
	 */
	public $primaryKeyColumn="idi_codigo";

	/**
	 * Define the database table structure for languages.
	 *
	 * @return void
	 */
	protected function setupTableStructure() {
		$this->table->id('idi_codigo')
			->belongsTo('usuarios')
			->char('idi_nombre',30,false,'')
			->char('idi_abrev',2,false,'');
	}

	/**
	 * Get the flag image for the language
	 * 
	 * @param bool $fullObject Whether to return the full gallery object or just the path
	 * @return TModelGaleria|string Gallery object, image path, or generic flag icon path
	 */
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
