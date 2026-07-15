<?php
Koshkil::Uses("sys.db.model");

/**
 * Enabled user-role association model class
 * 
 * Junction table that tracks which roles are currently enabled for users.
 * Audit is disabled for performance.
 */
class TModelUsuariosRolesHabilitados extends TModel {

	/**
	 * Table name for enabled user roles.
	 *
	 * @var string
	 */
	protected $tableName="tbl_usuarios_roles_habilitados";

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
	 * Define the database table structure for enabled user roles.
	 *
	 * @return void
	 */
	protected function setupTableStructure() {
		$this->table->belongsTo('usuarios')
			->belongsTo('roles');		
	}
}
