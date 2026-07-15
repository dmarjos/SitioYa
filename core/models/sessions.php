<?php
Koshkil::Uses("sys.db.model");

/**
 * Session storage model class
 * 
 * Manages database-backed session storage with session ID, data,
 * creation/modification timestamps, and expiration time.
 */
class TModelSessions extends TModel {
	/**
	 * Table name for sessions.
	 *
	 * @var string
	 */
	protected $tableName="tbl_sessions";

	/**
	 * Primary key column.
	 *
	 * @var string
	 */
	public $primaryKeyColumn="id";

	/**
	 * Date fields.
	 *
	 * @var array
	 */
	protected $dates=[];

	/**
	 * Mass-assignable attributes.
	 *
	 * @var array
	 */
	protected $fillable=[
		'id',
		'data',
		'expires',
	];

	/**
	 * Define the database table structure for sessions.
	 *
	 * @return void
	 */
	protected function setupTableStructure() {
		$this->table->char('id', 40, false, null, null, ["CHARACTER SET" => "ascii", "COLLATE" => "ascii_bin"])
			->datetime('created', true, null, ["extra" => "DEFAULT CURRENT_TIMESTAMP"])
			->datetime('modified', true, null, ["extra" => "DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"])
			->blob('data')
			->integer('expires', 11, true, null)
			->primaryKey('id');
	}
}
