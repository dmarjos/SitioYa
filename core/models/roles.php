<?php
Koshkil::Uses("sys.db.model");

Koshkil::UsesModel("rules_roles");
Koshkil::UsesModel("usuarios_roles");
Koshkil::UsesModel("usuarios_roles_habilitados");

/**
 * Role model class
 * 
 * Manages user roles and their associated rules. Handles role deletion
 * with cascading removal of related rules and user-role assignments.
 */
class TModelRoles extends TModel {

	/**
	 * Table name for roles.
	 *
	 * @var string
	 */
	protected $tableName="tbl_roles";

	/**
	 * Primary key column.
	 *
	 * @var string
	 */
	public $primaryKeyColumn="rol_codigo";

	/**
	 * Mass-assignable attributes.
	 *
	 * @var array
	 */
	protected $fillable=array(
        "rol_nombre",
		"rol_plugin"
    );

	/**
	 * Get all rules associated with this role.
	 *
	 * @return TCollection Collection of rule-role relationships.
	 */
	public function rules() {
		return TMRulesRoles::where('rrl_codrol',$this->rol_codigo)->get();
	}
	
	/**
	 * Delete role and cascade delete related records
	 * 
	 * Removes all rules_roles, usuarios_roles, and usuarios_roles_habilitados
	 * entries before deleting the role itself.
	 * 
	 * @return mixed Result of parent delete operation
	 */
	public function delete() {
		TMRulesRoles::where('rol_codigo',$this->rol_codigo)->delete();
		TMUsuariosRoles::where('rol_codigo',$this->rol_codigo)->delete();
		TMUsuariosRolesHabilitados::where('rol_codigo',$this->rol_codigo)->delete();
		return parent::delete();
	}


	/**
	 * Define the database table structure for roles.
	 *
	 * @return void
	 */
	protected function setupTableStructure() {
		$this->table->id('rol_codigo')
			->varchar('rol_nombre',64,false,'')
			->varchar('rol_plugin',64,false,'')
			->initialRecords([
				/* 01 */ ["rol_nombre"=>"Superusuario"],
				/* 02 */ ["rol_nombre"=>"Administrador"],
				/* 03 */ ["rol_nombre"=>"Cliente"],
				/* 04 */ ["rol_nombre"=>"Subusuarios"],
			]);

		//$this->table->hasMany("rules_roles",['column_name'=>'rrl_codrol', 'virtualMethodName'=>'rules']);
	}

}
