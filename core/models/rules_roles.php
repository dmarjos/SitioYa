<?php
Koshkil::Uses("sys.db.model");

/**
 * Rule-Role association model class
 * 
 * Junction table that associates rules with roles, including specific
 * attribute permissions (bitwise flags for CRUD operations).
 */
class TModelRulesRoles extends TModel {

	/**
	 * Table name for rule-role associations.
	 *
	 * @var string
	 */
	protected $tableName="tbl_rules_roles";

	/**
	 * Primary key column (composite key, so null).
	 *
	 * @var string|null
	 */
	public $primaryKeyColumn=null;

	/**
	 * Mass-assignable attributes.
	 *
	 * @var array
	 */
	protected $fillable=array(
        "rul_codigo",
        "rol_codigo",
        "rrl_atributos"
    );

	/**
	 * Check if rule-role association has specific attribute
	 * 
	 * @param int $attribute Bitwise attribute constant to check
	 * @return bool True if attribute is set
	 */
    public function hasAttribute($attribute) {
    	return (($this->rrl_atributos & $attribute)==$attribute);
    }

	/**
	 * Define the database table structure for rule-role associations.
	 *
	 * @return void
	 */
	protected function setupTableStructure() {
		$this->table->belongsTo('rules')
			->belongsTo('roles')
			->integer('rrl_atributos', 4, false,'15')
			->initialRecords([
				["rul_codigo"=>5,"rol_codigo"=>2,"rrl_atributos"=>8],
				["rul_codigo"=>7,"rol_codigo"=>2,"rrl_atributos"=>8],
				["rul_codigo"=>4,"rol_codigo"=>4,"rrl_atributos"=>8],
			]);
	}

}
