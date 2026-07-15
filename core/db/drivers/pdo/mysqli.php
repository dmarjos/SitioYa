<?php
Koshkil::Uses("sys.exceptions.Handler");
Koshkil::Uses("sys.db.interfaces.database_driver");

/**
 * PDO MySQL driver implementation.
 *
 * Implements the `DatabaseDriver` interface using PDO for safer prepared
 * statements and cleaner error handling.
 */
class TDBPDO_Mysqli implements DatabaseDriver {

	/**
	 * PDO connection handler.
	 *
	 * @var PDO|null
	 */
	private $handler=null;

	/**
	 * Enable debug mode.
	 *
	 * @var bool
	 */
	public $debug=false;

	private function logQuery($query) {
		if (Configure::read('Debug.Level') >= 6) {
			KoshkilLog::addLog('db_query', "Execute Query: " . $query);
		}
	}
	/**
	 * Create a PDO MySQL connection.
	 *
	 * @param string $host Database hostname.
	 * @param string $user Username.
	 * @param string $pass Password.
	 * @param string $name Database name.
	 * @param int $port Port number (default: 3306).
	 * @param string|null $charset Character set.
	 * @throws EPDONotAvailable If PDO MySQL driver is not available.
	 * @throws PDOException On connection failure.
	 */
	public function __construct($host, $user, $pass, $name, $port = 3306, $charset = null, $version = null) {
		try {
			$dsn = "mysql:host={$host};port={$port};dbname={$name}";
			if ($charset) $dsn .= ";charset={$charset}";
			$options = [
				PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
				// OPTIMIZATION: Use associative arrays (faster than objects)
				PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
				// OPTIMIZATION: Use unbuffered queries for large result sets
				PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => Configure::read('Database.UseBufferedQueries', true),
				// OPTIMIZATION: Emulated prepares can be faster for simple queries
				PDO::ATTR_EMULATE_PREPARES => Configure::read('Database.EmulatePrepares', false),
			];
			if (defined('PDO::MYSQL_ATTR_INIT_COMMAND') && $charset) {
				$options[PDO::MYSQL_ATTR_INIT_COMMAND] = "SET NAMES {$charset}";
			}
			$this->handler = @new PDO($dsn, $user, $pass, $options);
			if ($charset && !defined('PDO::MYSQL_ATTR_INIT_COMMAND')) {
				$this->handler->exec("SET NAMES '{$charset}'");
			}
		} catch (PDOException $e) {
			$message = $e->getMessage();
			if (stripos($message, 'could not find driver') !== false) {
				throw new EPDONotAvailable('MySQL PDO Driver not found');
			}
			throw $e;
		}
	}

	/**
	 * Build a SELECT SQL query string from flexible table specification.
	 *
	 * @param mixed $table Table name (string) or array with fields, table, grouping options.
	 * @param mixed $condition Condition string or array for WHERE clause.
	 * @param string $order ORDER BY clause.
	 * @param int $start Offset for LIMIT.
	 * @param int $number Number of rows for LIMIT.
	 * @return string Generated SQL query string.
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
	 * Build a CREATE TABLE SQL query string from flexible table specification.
	 *
	 * Status: To-Do
	 * 
	 * @param string $table Table name (string).
	 * @param array $columns Columns definitions.
	 * @param array $keys Keys definitions.
	 * @param array $options Options and extra parameters.
	 * @return string Generated SQL query string.
	 */
	public function getCreate($tableName, $columns, $keys, $options = []) {

		$sql = [
			"CREATE TABLE {$tbl_name} ("
		];
		$columns=[];
		foreach($columns as $fieldName=>$column) {
			$columnDef="`{$fieldName}` {$column["type"]}";
			if (strpos("int", $column["type"]) === false) {
				if (isset($column["length"]) && !empty($column["length"])) $columnDef.="({$column["length"]})";
			}
			if ($column["extra"]) $columnDef.=" ".$column["extra"];
			$sql[]=$columnDef . ", ";
		}
		if (!$keys) {
			$lastColumn = array_pop($sql);
			$lastColumn = substr($lastColumn, 0, -2);
			$sql[] = $lastColumn;
		} else {
			foreach($keys as $keyDef) {
				if ($keyDef["primary"]) {
					$keys[]="PRIMARY KEY ({$keyDef["fields"]})";
					$primaryKeyColumn=$keyDef["fields"];
				} else if ($keyDef["foreign"]) {
					// Foreign keys are not implemented in MyISAM
					if ($keyDef["references"]["table"] instanceof Model) {
						$references = $keyDef["references"]["table"]->getTableName();
					} else {
						$references = $keyDef["references"]["table"];
					}
					$references .= "({$keyDef["references"]["field"]})";
					$fkName = $keyDef["key_name"] ?? "fk_{$tbl_name}_{$keyDef["fields"]}";
					if (!isset($keyDef["on_delete"])) {
						$keyDef["on_delete"]="NO ACTION";
					}
					if (!isset($keyDef["on_update"])) {
						$keyDef["on_update"]="NO ACTION";
					}
					$keys[] = "CONSTRAINT `ct_{$fkName}` FOREIGN KEY `{$fkName}` ({$keyDef["fields"]}) REFERENCES {$references} ON DELETE {$keyDef["on_delete"]} ON UPDATE {$keyDef["on_update"]}";
				} else if (strtolower($keyDef["key_type"]??'')!="fulltext"){
					$keys[]="KEY `{$keyDef["key_name"]}` ({$keyDef["fields"]})";
				} else {
					$keys[]="FULLTEXT KEY `{$keyDef["key_name"]}` ({$keyDef["fields"]})";
				}
			}
		}
		

		$createTable="".implode(", ",$columns).($keys?", ".implode(",",$keys):'').") ENGINE={$tableEngine} DEFAULT CHARSET={$charset} COLLATE {$collate};";

	}

	/**
	 * Return version information.
	 *
	 * @return string Version identifier.
	 */
    public function version() 
    {
        return 'Koshkil Framework 1.0';
    }

	/**
	 * Check if a table exists in the database.
	 *
	 * @param string $tableName Name of the table to check.
	 * @return bool True if table exists.
	 */
    public function table_exists($tableName) 
    {
		$query="SHOW TABLES LIKE '{$tableName}';";
        $result = $this->handler->query($query);
    }

	/**
	 * Get list of all tables in the database.
	 *
	 * @return void
	 */
    public function getTables() 
    {
        
    }

	/**
	 * Execute a SQL query.
	 *
	 * @param string $query SQL query to execute.
	 * @return PDOStatement Result statement.
	 */
    public function execute($query) 
    {
		if (Configure::read('Debug.Level') >= 6) {
			KoshkilLog::addLog('db_query', "Execute Query: " . $query);
		}
		try {
			$result = $this->handler->query($query);
		} catch (Exception $e) {
			KoshkilLog::addLog('db_query', "Failed Execute Query: " . $query . " With Error: " . $e->getMessage());
		}
        return $result;
    }

	/**
	 * Execute a query and return the first row.
	 *
	 * @param string $query SQL query.
	 * @return array|false Associative array of the first row or false.
	 */
    public function getRow($query) 
    {
        $result = $this->handler->query($query);
        $row = $result->fetch();
        return $row;
    }

	/**
	 * Fetch the next row from a PDOStatement result.
	 *
	 * @param PDOStatement $res Result resource.
	 * @return array|false Associative row or false when no more rows.
	 */
    public function getNextRecord($res) 
    {
        
    }

	/**
	 * Escape a string for use in SQL queries.
	 *
	 * @param string $str Input string.
	 * @return string Quoted string safe for SQL.
	 */
    public function escape($str) 
    {
        return $this->handler->quote($str);
    }

	/**
	 * Close the database connection.
	 *
	 * @return void
	 */
    public function close() 
    {
        
    }

	/**
	 * Return the last insert ID from the connection.
	 *
	 * @return string Last insert ID.
	 */
    public function lastInsertId() 
    {
        return $this->handler->lastInsertId();
    }

	/**
	 * Insert a record into a table using prepared statements.
	 *
	 * @param string $table Table name.
	 * @param array $data Associative array of field => value.
	 * @return string Last insert ID.
	 * @throws EDatasetError If $data is not an array.
	 */
    public function insert($table, $data) 
    {
		if (!is_array($data)) {
			throw new EDatasetError("No se ha indicado un set de campos y valores");
		}

        $columnValues = [];
		foreach($data as $field => $value) {
            $columnValues[] = "{$field} = :{$field}";
		}

		$tableDef=explode(" ",$table);
		$table=array_shift($tableDef);
		$query="INSERT INTO {$table} SET ".implode(", ",$columnValues);
        $pdoStatement = $this->handler->prepare($query);
		$pdoStatement->execute($data);
		return $this->lastInsertId();
    }

	/**
	 * Update records in a table using prepared statements.
	 *
	 * @param string $table Table name.
	 * @param array $data Associative array of fields to update.
	 * @param mixed $condition Optional string or array for WHERE clause.
	 * @return void
	 * @throws EDatasetError If $data is not an array.
	 */
    public function update($table, $data,$condition=false) 
    {
		if (!is_array($data)) {
			throw new EDatasetError("No se ha indicado un set de campos y valores");
		}

		if (is_array($condition)) $where="WHERE ".implode(" AND ",$condition);
		elseif ($condition) $where="WHERE ".$condition;
		else $where="";

		$fields=[];
        $columnValues = [];
		foreach($data as $field => $value) {
			if (is_numeric($field)) {
				continue;
			}
            $columnValues[] = "{$field} = :{$field}";
		}
		$tableDef=explode(" ",$table);
		$table=array_shift($tableDef);



		$query="UPDATE {$table} SET ".implode(", ",$columnValues)." ".$where;
        $pdoStatement = $this->handler->prepare($query);
		$pdoStatement->execute($data);
    }

	/**
	 * Delete records from a table.
	 *
	 * @param string $table Table name.
	 * @param mixed $condition String or array used to build the WHERE clause.
	 * @return void
	 */
    public function delete($table, $condition) 
    {
		if (is_array($condition)) $where="WHERE ".implode(" AND ",$condition);
		elseif ($condition) $where="WHERE ".$condition;
		else $where="";
		$tableDef=explode(" ",$table);
		$table=array_shift($tableDef);
		$sql="DELETE FROM {$table} ".$where;
		$this->handler->query($sql);
    }

	/**
	 * Execute a query and return paginated records structure.
	 *
	 * @param string $query SQL query to execute.
	 * @param string|null $asClass Optional class name to fetch as objects.
	 * @return array|false ['data'=>rows,'records'=>total] or false on failure.
	 */
    public function getRecords($query, $asClass = null) 
    {
		$this->logQuery($query);
        if($asClass) {
            $result = $this->handler->query($query, PDO::FETCH_CLASS, $asClass, []);
        } else {
            // OPTIMIZATION: Use PDO::FETCH_ASSOC explicitly (faster than default)
            $result = $this->handler->query($query);
        }
        $retVal = false;
        if($result && is_a($result,'PDOStatement')) {
            // OPTIMIZATION: fetchAll with FETCH_ASSOC is faster for large datasets
            // Note: For VERY large datasets (100k+ rows), consider using chunked fetching
            $rows = $result->fetchAll(PDO::FETCH_ASSOC);
            $retVal = [
                'data' => $rows,
                'records' => $result->rowCount()
            ];
        }
        return $retVal;
    }

	/**
	 * Execute a query and process results in chunks (for very large datasets).
	 *
	 * @param string $query SQL query to execute.
	 * @param callable $callback Function to process each chunk of rows.
	 * @param int $chunkSize Number of rows to process at once (default: 1000).
	 * @return int Total number of rows processed.
	 */
    public function getRecordsChunked($query, callable $callback, $chunkSize = 1000) 
    {
		$this->logQuery($query);
        $result = $this->handler->query($query);
        
        if(!$result || !is_a($result,'PDOStatement')) {
            return 0;
        }
        
        $totalRows = 0;
        $chunk = [];
        
        // Fetch one row at a time and batch process
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $chunk[] = $row;
            
            if (count($chunk) >= $chunkSize) {
                $callback($chunk);
                $totalRows += count($chunk);
                $chunk = [];
            }
        }
        
        // Process remaining rows
        if (!empty($chunk)) {
            $callback($chunk);
            $totalRows += count($chunk);
        }
        
        return $totalRows;
    }

	/**
	 * Execute a set of SQL queries within a transaction.
	 *
	 * @param array $querys Array of SQL strings to execute.
	 * @return void
	 */
    public function performTransaction(array $querys) 
    {
        
    }
}