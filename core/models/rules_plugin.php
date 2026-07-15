<?php
Koshkil::Uses("sys.db.model");

/**
 * Rule-Plugin mapping model class
 * 
 * Junction table that associates rules with plugins, storing plugin-specific
 * attribute permissions (bitwise flags for CRUD operations).
 * Enables multiple plugins to share the same rule with different permission sets.
 */
class TModelRulesPlugin extends TModel {

	/**
	 * Table name for rule-plugin mappings.
	 *
	 * @var string
	 */
	protected $tableName="tbl_rules_plugin";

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
        "rpl_plugin",
        "rpl_atributos"
    );

	/**
	 * Check if rule-plugin mapping has specific attribute
	 * 
	 * @param int $attribute Bitwise attribute constant to check
	 * @return bool True if attribute is set
	 */
    public function hasAttribute($attribute) {
    	return (($this->rpl_atributos & $attribute)==$attribute);
    }

	/**
	 * Define the database table structure for rule-plugin mappings.
	 *
	 * @return void
	 */
	protected function setupTableStructure() {
		$this->table->belongsTo('rules')
			->varchar('rpl_plugin', 64, false, '')
			->integer('rpl_atributos', 4, false, '15');
	}

}
