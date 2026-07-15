<?php
Koshkil::Uses("sys.db.model");

/**
 * User-Role association model class
 * 
 * Junction table that associates users with roles.
 * Audit is disabled for performance.
 */
class TModelUsuariosRoles extends TModel {

	/**
	 * Table name for user-role associations.
	 *
	 * @var string
	 */
	protected $tableName="tbl_usuarios_roles";

	/**
	 * Primary key column (composite key, so null).
	 *
	 * @var string|null
	 */
	public $primaryKeyColumn=null;

	/**
	 * Disable audit for performance.
	 *
	 * @var bool
	 */
	protected $auditEnabled=false;

	/**
	 * Mass-assignable attributes.
	 *
	 * @var array
	 */
	protected $fillable=array(
        "usr_codigo",
        "rol_codigo",
    );

	/**
	 * Define the database table structure for user-role associations.
	 *
	 * @return void
	 */
	protected function setupTableStructure() {
		$this->table->belongsTo('usuarios')
			->belongsTo('roles')
			->initialRecords([
				[
					"usr_codigo"=>1,
					"rol_codigo"=>1
				]
			]);
	}
}
