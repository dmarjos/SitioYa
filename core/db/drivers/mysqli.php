<?php
Koshkil::Uses("sys.exceptions.Handler");
/**
 * MySQLi driver wrapper providing basic query execution and helper methods.
 */
class TDB_Mysqli {

	/**
	 * MySQLi connection handler.
	 *
	 * @var mysqli|null
	 */
	private $handler=null;

	/**
	 * Enable debug mode.
	 *
	 * @var bool
	 */
	public $debug=false;

	/**
	 * Create a MySQLi connection wrapper.
	 *
	 * @param string $host Hostname or address of MySQL server.
	 * @param string $user Username.
	 * @param string $pass Password.
	 * @param string $name Database name.
	 * @throws EDatabaseError On connection failure.
	 */
	public function __construct($host,$user,$pass,$name) {

		$this->handler=@new mysqli($host,$user,$pass,$name);
		if ($this->handler->connect_error) {
			throw new EDatabaseError("Imposible conectar a la base de datos: {$this->handler->connect_error} ({$this->handler->connect_errno})");
		}
		//$this->setCharSet();
	}

	/**
	 * Return client version information.
	 *
	 * @return mixed Version identifier.
	 */
	public function version() {
		return $this->handler->client_version;
	}

	/**
	 * Set the connection character set.
	 *
	 * @param string $charset Charset name (default: "utf-8").
	 * @return bool True on success, false on failure.
	 */
	public function setCharSet($charset="utf-8") {
		return $this->handler->set_charset($charset);
	}
	/**
	 * Check if a table exists in the current database.
	 *
	 * @param string $tableName Table name to check.
	 * @return bool True if exists, false otherwise.
	 */
	public function table_exists($tableName) {
		$sql="SHOW TABLES LIKE '{$tableName}';";
		$res=$this->execute($sql);
		$row=$res->fetch_assoc();
		return ($row?true:false);
	}

	/**
	 * Return an array with table names in the current database.
	 *
	 * @return array List of table names.
	 */
	public function getTables() {
		$sql="SHOW TABLES;";
		$res=$this->execute($sql);
		$tables=[];
		while ($tbl=$this->getNextRecord($res)) {
			$key="Tables_in_".Configure::read("Database.Name");
			$tables[]=$tbl[$key];
		}
		return $tables;
	}

	/**
	 * Execute a query and return the mysqli_result or false.
	 *
	 * @param string $sql SQL statement to execute.
	 * @return mixed mysqli_result on success, false on failure.
	 * @throws EQueryError On query failure.
	 */
	public function execute($sql) {
		$retVal=$this->handler->query($sql);
		if (!$retVal) {
			KoshkilLog::error("Error al ejecutar SQL: ".mysqli_error($this->handler)."\n ({$sql})<br/>Debug info:<pre>".print_r(debug_backtrace(),true));
			throw new EQueryError("Error al ejecutar SQL: ".mysqli_error($this->handler)."<br/> ({$sql})<bR/>Debug info:<pre>".print_r(debug_backtrace(),true));
		}
		return $retVal;
	}

	/**
	 * Execute a query and return the first row as an associative array.
	 *
	 * @param string $sql SQL query.
	 * @return array|false Associative array of the first row or false.
	 * @throws EQueryError On database error.
	 */
	public function getRow($sql) {
		$res=$this->execute($sql);
		$rec=$res->fetch_assoc();
		if ($this->handler->error) {
			throw new EQueryError($this->handler->error);
		}
		return $rec;
	}

	/**
	 * Fetch the next row from a mysqli_result.
	 *
	 * @param mysqli_result $res Result resource.
	 * @return array|null Associative row or null when no more rows.
	 */
	public function getNextRecord($res) {
		return $res->fetch_assoc();
	}

	/**
	 * Escape a string for use in SQL queries.
	 *
	 * @param string $str Input string.
	 * @return string Escaped string.
	 */
	public function escape($str) {
		return $this->handler->real_escape_string($str);
	}

	/**
	 * Close the underlying MySQLi connection.
	 *
	 * @return void
	 */
	public function close() {
		$this->handler->close();
	}

	/**
	 * Return the last insert id from the connection.
	 *
	 * @return int|string Last insert id.
	 */
	public function lastInsertId() {
		return $this->handler->insert_id;
	}

	/**
	 * Insert a record into a table using an associative array of data.
	 *
	 * @param string $table Table name (optionally with SQL modifiers).
	 * @param array $data Associative array of field => value.
	 * @return mixed Last insert id.
	 * @throws EDatasetError If $data is not an array.
	 */
	public function insert($table, $data) {
		if (!is_array($data)) {
			throw new EDatasetError("No se ha indicado un set de campos y valores");
		}
		$fields=[];
		foreach($data as $field => $value) {
			$escapedValue=Koshkil::escape($value);
			if (!is_null($value))
				$fields[]="{$field}='{$escapedValue}'";
			else
				$fields[]="{$field}=NULL";
		}
		$tableDef=explode(" ",$table);
		$table=array_shift($tableDef);
		$sql="INSERT INTO {$table} SET ".implode(", ",$fields);
		$this->execute($sql);
		return $this->lastInsertId();
	}

	/**
	 * Update records in a table.
	 *
	 * @param string $table Table name.
	 * @param array $data Associative array of fields to update.
	 * @param mixed $condition Optional string or array for WHERE clause.
	 * @return void
	 * @throws EDatasetError If $data is not an array.
	 */
	public function update($table, $data,$condition=false) {
		if (!is_array($data)) {
			throw new EDatasetError("No se ha indicado un set de campos y valores");
		}

		if (!$condition) {
			$physPath=Configure::read('System.PhysicalPath');
			$configFolder=$physPath."/config";
			if (file_exists($configFolder."/db.php")) {
				include($configFolder."/db.php");
				if (isset($database[$table])) {
					$_data=[];
					foreach($data as $field => $value) {
						if (isset($database[$table]["fields"][$field]))
							$_data[$field]=$value;
					}
					$data=$_data;
					foreach($database[$table]["keys"] as $key) {
						if ($key["primary"]) {
							$fields=explode(",",$key["fields"]);
							$condition=[];
							foreach($fields as &$field) {
								$field=trim($field);
								$field=stringUtils::replace_all("`","",$field);
								$field="{$field}";
								if (isset($data[$field])) {
									$val=Koshkil::escape($data[$field]);
									$condition[]="`{$field}`='{$val}'";
								}
							}
							break;
						}
					}
				}
			}
		}


		if (is_array($condition)) $where="WHERE ".implode(" AND ",$condition);
		elseif ($condition) $where="WHERE ".$condition;
		else $where="";

		$fields=[];
		foreach($data as $field => $value) {
			$escapedValue=Koshkil::escape($value);
			if (!is_null($value))
				$fields[]="{$field}='{$escapedValue}'";
			else
				$fields[]="{$field}=NULL";
		}
		$tableDef=explode(" ",$table);
		$table=array_shift($tableDef);
		$sql="UPDATE {$table} SET ".implode(", ",$fields)." ".$where;
		$this->execute($sql);
	}

	/**
	 * Delete records from a table with an optional condition.
	 *
	 * @param string $table Table name.
	 * @param mixed $condition String or array used to build the WHERE clause.
	 * @return void
	 */
	public function delete($table, $condition) {
		if (is_array($condition)) $where="WHERE ".implode(" AND ",$condition);
		elseif ($condition) $where="WHERE ".$condition;
		else $where="";
		$tableDef=explode(" ",$table);
		$table=array_shift($tableDef);
		$sql="DELETE FROM {$table} ".$where;
		$this->execute($sql);
	}

	/**
	 * Build a SELECT SQL string from a flexible table specification.
	 *
	 * @param mixed $table Table name or array with fields/table/grouping options.
	 * @param mixed $condition Condition string or array.
	 * @param string $order Order clause.
	 * @param int $start Offset for LIMIT.
	 * @param int $number Number of rows for LIMIT.
	 * @return string SQL query string.
	 */
	public function getSelect($table,$condition="",$order="",$start=-1,$number=-1) {
		if (is_array($condition)) $where="WHERE ".implode(" AND ",$condition);
		elseif ($condition) $where="WHERE ".$condition;
		else $where="";

		if (trim($where)=="WHERE") $where="";
		if ($start!=-1 || $number!=-1) {
			$limits=[];
			if ($start!=-1) $limits[]=$start;
			if ($number!=-1) $limits[]=$number;
			$limit="LIMIT ".implode(", ",$limits);
		}
		else $limit="";

		if ($order) $order="ORDER BY {$order}";
		else $order="";

		$fields="*";
		$groupBy="";
		$having="";
		$calcFoundRows="SQL_CALC_FOUND_ROWS";
		$DISTINCT="";
		if (is_string($table)) {
			if (substr($table,0,9)=="distinct ") {
				$DISTINCT="DISTINCT ";
				$table=substr($table,9);
			}
			$tableName=$table;
		} else if (is_array($table)) {
			$fields=$table["fields"];
			$tableName=$table["table"];

			if (isset($table["grouping"]) && !empty($table["grouping"]) && $table["grouping"]!="t") {
				$groupBy="GROUP BY ";
				if (is_array($table["grouping"]))
					$groupBy.=implode(", ",$table["grouping"]);
				else
					$groupBy.=$table["grouping"];
			}
			if (isset($table["having"]) && !empty($table["having"]) && $table["having"]!="t") {
				$having="HAVING ";
				if (is_array($table["having"]))
					$having.=implode(", ",$table["having"]);
				else
					$having.=$table["having"];
			}
			if ($table["debug"]) KoshkilLog::error($having);
			if ($table["distinct"]) $DISTINCT="DISTINCT ";
			if ($table["calc_found_rows"]===false) $calcFoundRows=" ";
		}


		$query="select {$DISTINCT}{$calcFoundRows} {$fields} from {$tableName} {$where} {$groupBy} {$having} {$order} {$limit}";

		return $query;
	}

	/**
	 * Execute a query and return paginated records structure.
	 *
	 * @param string $query SQL query to execute.
	 * @return array ['data'=>rows,'records'=>total]
	 */
	public function getRecords($query) {
	//	$query=$this->getSelect($table,$condition,$order,$start,$number);
		$debug=Configure::read('Debug.Level')>=6;
		if ($debug) KoshkilLog::debug("[SQL DEBUG]:{$query}");
		$res=$this->execute($query);
		$records=$res->fetch_all(MYSQLI_ASSOC);
		$total=$this->getRow("select found_rows() as total");
		$retVal=array(
			"data"=>$records,
			"records"=>$total["total"]
		);
		if ($debug) $retVal["sql"]=$query;
		return $retVal;
	}

	/**
	 * Convenience to get a single record from a table.
	 *
	 * @param mixed $table Table spec or query.
	 * @param mixed $condition Optional condition.
	 * @return array|null First record or null.
	 */
	public function getRecord($table,$condition="") {
		$retVal=$this->getRecords($table,$condition,"",0,1);
		return $retVal["data"][0];
	}

	/**
	 * Execute a set of SQL statements within a transaction.
	 *
	 * @param array $sqls Array of SQL strings to execute.
	 * @return void
	 */
	public function performTransaction(array $sqls) {

	}
}
