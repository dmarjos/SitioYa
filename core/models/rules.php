<?php
Koshkil::Uses("sys.db.model");
Koshkil::Uses("sys.db.traits.auditable");

Koshkil::UsesModel("rules_roles");
Koshkil::UsesModel("rules_plugin");

/**
 * Rules (permissions) model class
 * 
 * Manages permission rules with bitwise attributes for CRUD operations.
 * Constants define permission types: ADD_RECORD, EDIT_RECORD, DELETE_RECORD, VIEW_RECORD.
 */
class TModelRules extends TModel {
	const ADD_RECORD = 0x0001;
	const EDIT_RECORD = 0x0002;
	const DELETE_RECORD = 0x0004;
	const VIEW_RECORD = 0x0008;

	/**
	 * Table name for rules.
	 *
	 * @var string
	 */
	protected $tableName="tbl_rules";

	/**
	 * Primary key column.
	 *
	 * @var string
	 */
	public $primaryKeyColumn="rul_codigo";

	/**
	 * Mass-assignable attributes.
	 *
	 * @var array
	 */
	protected $fillable=array(
        "rul_nombre",
        "rul_clave",
        "rul_atributos"
    );

	/**
	 * Check if rule has specific attribute.
	 *
	 * @param int $attribute Bitwise attribute constant.
	 * @return bool True if attribute is set.
	 */
	public function hasAttribute($attribute) {
    	return (($this->rul_atributos & $attribute)==$attribute);
    }

	/**
	 * Convert Spanish action name to English attribute name
	 * 
	 * @param string $action Action name in Spanish ('insertar', 'actualizar', 'eliminar')
	 * @return string Attribute name in English ('add', 'edit', 'delete')
	 */
	public static function actionToAttribute($action) {
		$actions=array(
			"insertar"=>"add",
			"actualizar"=>"edit",
			"eliminar"=>"delete"
		);
		return $actions[$action];
	}

	/**
	 * Delete rule and cascade delete related plugin mappings and role assignments
	 * 
	 * @return mixed Result of parent delete operation
	 */
	public function delete() {
		TMRulesPlugin::where('rul_codigo',$this->rul_codigo)->delete();
		TMRulesRoles::where('rul_codigo',$this->rul_codigo)->delete();
		return parent::delete();
	}

	/**
	 * Ensure all rules in array have specific attribute appended
	 * 
	 * @param string|array $rules Rule key(s) to process
	 * @param string $attribute Attribute to append to each rule
	 * @return array Array of rules with attribute appended
	 */
	public static function ensureRuleAttribute($rules,$attribute) {
		if (!is_array($rules)) $rules=explode("|",$rules);
		foreach($rules as &$rule) {
			list($r,$a)=explode(".",$rule);
			$rule=$r.".delete";
		}
		return $rules;
	}

	/**
	 * Define the database table structure for rules.
	 *
	 * @return void
	 */
	protected function setupTableStructure() {
		$this->table->id('rul_codigo')
			->varchar('rul_nombre',64,false,'')
			->varchar('rul_clave',64,false,'')
			->integer('rul_atributos',4,false,'0')
			->initialRecords([
				/* 01 */ ["rul_nombre"=>"Reglas","rul_clave"=>"reglas","rul_atributos"=>15],
				/* 02 */ ["rul_nombre"=>"Roles","rul_clave"=>"roles","rul_atributos"=>15],
				/* 03 */ ["rul_nombre"=>"Usuarios","rul_clave"=>"usuarios","rul_atributos"=>15],
				/* 04 */ ["rul_nombre"=>"Administracion de usuarios","rul_clave"=>"subusuarios","rul_atributos"=>15],
				/* 05 */ ["rul_nombre"=>"Administrador","rul_clave"=>"adminuser","rul_atributos"=>15],
				/* 06 */ ["rul_nombre"=>"Cliente","rul_clave"=>"clientuser","rul_atributos"=>15],
				/* 07 */ ["rul_nombre"=>"Suplantar Identidad","rul_clave"=>"impersonar","rul_atributos"=>15],
			]);
	}
}
