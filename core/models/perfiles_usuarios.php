<?php
/**
 * User profile model class
 * 
 * Stores extended user profile information such as display name,
 * location, birth date, phone number, and usage statistics.
 */
class TModelPerfilesUsuarios extends TModel {

	/**
	 * Table name for user profiles.
	 *
	 * @var string
	 */
	protected $tableName="tbl_perfiles_usuarios";

	/**
	 * Date fields.
	 *
	 * @var array
	 */
	protected $dates=['prf_fecha_nacimiento'];

	/**
	 * Mass-assignable attributes.
	 *
	 * @var array
	 */
	protected $fillable=array(
		'usr_codigo',
		'prf_tipo',
		'prf_nombre_mostrar',
		'prf_ciudad',
		'prf_provincia',
		'prf_pais',
		'prf_codarea',
		'prf_telefono',
		'prf_dni',
		'prf_fecha_nacimiento',
		'prf_espacio_usado',
		'prf_notas',
	);

	/**
	 * Primary key column.
	 *
	 * @var string
	 */
	public $primaryKeyColumn="prf_codigo";

	/**
	 * Define the database table structure for user profiles.
	 *
	 * @return void
	 */
	protected function setupTableStructure() {
		$this->table->id('prf_codigo')
			->belongsTo('usuarios')
			->varchar('prf_nombre_mostrar',64,false,'')
			->varchar('prf_ciudad',64,false,'')
			->varchar('prf_provincia',64,false,'')
			->varchar('prf_pais',64,false,'')
			->varchar('prf_dni',64,false,'')
			->varchar('prf_codarea',10,false,'')
			->varchar('prf_telefono',64,false,'')
			->date('prf_fecha_nacimiento', false, '0000-00-00')
			->integer('prf_espacio_usado', 11, false,'0')
			->text('prf_notas', false, '');
	}
}
