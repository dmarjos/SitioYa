<?php
Koshkil::Uses("sys.exceptions.TQueryBuilderException");
Koshkil::Uses("sys.tools.collection");
Koshkil::Uses("sys.tools.utils.stringUtils");
/**
 * Query builder used by models to compose SQL queries.
 *
 * Supports fluent methods to build SELECT/INSERT/UPDATE/DELETE statements and
 * returns either arrays or model instances depending on configuration.
 */
class TQueryBuilder {

	/**
	 * Reference to the parent model.
	 *
	 * @var TModel|null
	 */
	private $_parentModel=null;

	/**
	 * Database connection instance.
	 *
	 * @var TConnection
	 */
	private $db;

	/**
	 * Whether the query has been compiled.
	 *
	 * @var bool
	 */
	private $_compiled=false;

	/**
	 * Debug mode flag.
	 *
	 * @var bool
	 */
	private $_debug=false;

	/**
	 * Instance mode flag for single record retrieval.
	 *
	 * @var bool
	 */
	private $_instance=false;

	/**
	 * Distinct rows flag.
	 *
	 * @var bool
	 */
	private $_distinct=false;

	/**
	 * Selected fields string or array.
	 *
	 * @var string|array
	 */
	private $_fields="";

	/**
	 * Main table name.
	 *
	 * @var string
	 */
	private $_table="";

	/**
	 * Join clauses array.
	 *
	 * @var array
	 */
	private $_joins=[];

	/**
	 * Joined table names string.
	 *
	 * @var string
	 */
	private $_joinedTables="";

	/**
	 * WHERE conditions array.
	 *
	 * @var array
	 */
	private $_where=[];

	/**
	 * OR WHERE conditions array.
	 *
	 * @var array
	 */
	private $_or_where=[];

	/**
	 * HAVING conditions array.
	 *
	 * @var array
	 */
	private $_having=[];

	/**
	 * OR HAVING conditions array.
	 *
	 * @var array
	 */
	private $_or_having=[];

	/**
	 * ORDER BY clause string.
	 *
	 * @var string
	 */
	private $_orderBy="";

	/**
	 * GROUP BY clause string.
	 *
	 * @var string
	 */
	private $_groupBy="";

	/**
	 * Page size for pagination.
	 *
	 * @var int
	 */
	private $_pageSize=20;

	/**
	 * Query offset for pagination.
	 *
	 * @var int
	 */
	private $_offset=-1;

	/**
	 * Query limit.
	 *
	 * @var int
	 */
	private $_limit=-1;

	/**
	 * Model class name for hydration.
	 *
	 * @var string|null
	 */
	private $_className = null;

	/**
	 * Calculate total rows flag.
	 *
	 * @var bool
	 */
	private $_calcFoundRows=true;

	/**
	 * Trigger model events flag.
	 *
	 * @var bool
	 */
	private $_triggerEvents=true;

	/**
	 * Table alias for queries.
	 *
	 * @var string|null
	 */
	private $_alias=null;

	/**
	 * Minimum records validation count.
	 *
	 * @var int|null
	 */
	private $_minRecords=null;

	/**
	 * Compiled SQL query string.
	 *
	 * @var string
	 */
	public $compiledSQL="";

	/**
	 * Final executed SQL string.
	 *
	 * @var string
	 */
	public $finalSQL="";

	/**
	 * Total record count from query.
	 *
	 * @var int
	 */
	public $totalRecords=0;

	/**
	 * Affected rows count.
	 *
	 * @var int
	 */
	public $affectedRecords=0;

	/**
	 * Debug flag for SQL output.
	 *
	 * @var bool
	 */
	private $debug=false;

	/**
	 * Collection class name for result sets.
	 *
	 * @var string
	 */
	private $_collectionClass="TCollection";

	/**
	 * Constructor.
	 *
	 * @param mixed $parentModel Optional parent model instance used for event forwarding.
	 */
	public function __construct($parentModel=null) {
		$this->_parentModel=$parentModel;
	}

	/**
	 * Discover if the last parameter is a class name.
	 */
	private function _discoverClassName($parameters) {
		$lastIndex=count($parameters) - 1;
		if (is_string($parameters[$lastIndex]) && class_exists($parameters[$lastIndex],false)) {
			$this->_className=$parameters[$lastIndex];
			array_pop($parameters);
		}
		return $parameters;
	}

    /**
     * Set the class name for result hydration.
     *
     * @param string $className Class name to hydrate results into.
     * @return $this
     */
	public function setClassName($className) {
		$this->_className=$className;
		return $this;
	}

    /**
     * Get the compiled query string.
     *
     * @return string
     */
	public function getQuery() {
		return $compiledSQL;
	}

    /**
     * Reset the query builder to its initial state.
     *
     * @return $this
     */
	public function clear() {
		$this->_compiled=false;
		$this->_distinct=false;
		$this->_fields=[];
		$this->_table="";
		$this->_joinedTables="";
		$this->_debug=false;
		$this->_joins=[];
		$this->_where=[];
		$this->_having=[];
		$this->_or_where=[];
		$this->_or_having=[];
		$this->_groupBy="";
		$this->_orderBy="";
		$this->_offset=-1;
		$this->_limit=-1;
		$this->_instance=null;
		$this->_minRecords=-1;
		$this->totalRecords=0;
		$this->affectedRecords=0;
		$this->_triggerEvents=true;
		return $this;
	}

    /**
     * Check if events are enabled for this query.
     *
     * @return bool
     */
	public function hasEventsEnabled() {
		return $this->_triggerEvents;
	}

    /**
     * Disable or enable event triggering for this query.
     *
     * @param bool $disabled Whether to disable events.
     * @param string|null $className Optional class name.
     * @return $this
     */
	public function noEvents($disabled=true,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;
		$this->_triggerEvents=!$disabled;
		return $this;
	}

    /**
     * Set minimum record count expectation for this query.
     *
     * @param int $records Minimum expected records.
     * @param string|null $className Optional class name.
     * @return $this
     */
	public function minimumRecords($records,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;
		$this->_minRecords=intVal($records);
		return $this;
	}

    /**
     * Set the page size for pagination.
     *
     * @param int $pageSize Number of records per page.
     * @param string|null $className Optional class name.
     * @return $this
     */
	public function pageSize($pageSize,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;
		$this->_pageSize=$pageSize;
		return $this;
	}

    /**
     * Set the current page for pagination.
     *
     * @param int $pageNumber Page number (1-based).
     * @return $this
     */
	public function page($pageNumber){
		$this->offset(($pageNumber-1)*$this->_pageSize)
			->take($this->_pageSize);
		return $this;
	}

	/**
	 * Truncate the table (delete all records and reset auto-increment).
	 *
	 * @return $this
	 */
	public function truncate() {
		Koshkil::$db->execute("truncate {$this->_table}");
		return $this;
	}

    /**
     * Disable SQL_CALC_FOUND_ROWS for this query.
     *
     * @return $this
     */
	public function noCalcRows() {
		$this->_calcFoundRows=false;
		return $this;
	}
	/**
	 * Add fields to the SELECT clause.
	 *
	 * @param string|array $fields Field name or array of fields to select.
	 * @param string|null $className Optional model class to hydrate results into.
	 * @return $this
	 */
	public function select($fields,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		if (!is_array($this->_fields) && !empty($this->_fields)) {
			$this->_fields=[$this->_fields];
		}

		if (is_array($fields)) {
			$_fields=[];
			if (count($fields)==2 && is_object($fields[0]) && is_string($fields[1])) {
				if (is_a($fields[0],"TQueryBuilder")) {
					$fields[0]->noCalcRows();
					$sql=$fields[0]->compile();
					$_fields[]="({$sql}) as {$fields[1]}";
				}
			} else {
				foreach($fields as $idx=>$field) {
					if (!is_numeric($idx)) {
						$_fields[]="{$field} as {$idx}";
					} else if (is_array($field) && count($field)==2 && is_object($field[0]) && is_string($field[1])) {
						if (!is_a($field[0],"TQueryBuilder")) continue;
						$field[0]->noCalcRows();
						$sql=$field[0]->compile();
						$_fields[]="({$sql}) as {$field[1]}";
					} else $_fields[]=$field;
				}
			}

			$this->_fields=array_merge($this->_fields, $_fields);
		} else
			$this->_fields[]=$fields;
		return $this;
	}

    /**
     * Add DISTINCT to the query.
     *
     * @param string|null $className Optional class name.
     * @return $this
     */
	public function distinct($className = null) {
		if (is_string ( $className ) && class_exists ( $className, false ))
			$this->_className = $className;

		$this->_distinct = true;
		return $this;

	}

    /**
     * Set the collection class for results.
     *
     * @param string $collectionClass Collection class name.
     * @param string|null $className Optional model class name.
     * @return $this
     */
	public function withCollection($collectionClass,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;
		if (is_string($collectionClass) && class_exists($collectionClass,false))
			$this->_collectionClass=$collectionClass;
		return $this;
	}

    /**
     * Get the table alias or table name if no alias set.
     *
     * @return string
     */
	public function getAlias() {
		return $this->_alias?:$this->tableName();
	}

    /**
     * Set a table alias.
     *
     * @param string $tableAlias Alias name.
     * @param string|null $className Optional class name.
     * @return $this
     */
	public function alias($tableAlias,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		$this->_alias=$tableAlias;
		if (is_array($this->_table) && !empty($this->_table)) {
			$this->_table[0].=" as {$tableAlias}";
		} else {
			$this->_table.=" as {$tableAlias}";
		}
		return $this;
	}

    /**
     * Get the primary table name.
     *
     * @return string
     */
	public function tableName() {
		if (is_array($this->_table) && !empty($this->_table)) {
			return $this->_table[0];
		} else {
			return $this->_table;
		}
	}

    /**
     * Set or add a table to the FROM clause.
     *
     * @param string $table Table name.
     * @param string|null $className Optional class name.
     * @return $this
     */
	public function from($table,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		if (!is_array($this->_table) && !empty($this->_table)) {
			$this->_table=[$this->_table,$table];
		} else if(is_array($this->_table))
			$this->_table[]=$table;
		else
			$this->_table=$table;
		return $this;
	}

    /**
     * Add an ORDER BY clause.
     *
     * Accepts multiple signatures:
     * - order("field", "ASC")
     * - order("field ASC")
     *
     * @return $this
     * @throws TQueryBuilderException
     */
	public function order() {
		$parameters = $this->_discoverClassName(func_get_args());
		$paramCount = count($parameters);

		switch($paramCount) {
			case 2:
				$orderBy=$parameters[0]." ".$parameters[1]."";
				break;
			case 1:
				$orderBy=$parameters[0];
				break;
			default:
				throw new TQueryBuilderException("ORDER malformed. (".serialize($parameters).")");
		}
		if (!is_array($this->_orderBy) && !empty($this->_orderBy)) {
			$this->_orderBy=[$this->_orderBy,$orderBy];
		} else if(is_array($this->_orderBy))
			$this->_orderBy[]=$orderBy;
		else
			$this->_orderBy=$orderBy;
		return $this;
	}

    /**
     * Add a GROUP BY clause.
     *
     * @param string $groupBy Group by expression.
     * @param string|null $className Optional class name.
     * @return $this
     */
	public function group($groupBy,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		if (!is_array($this->_groupBy) && !empty($this->_groupBy)) {
			$this->_groupBy=[$this->_groupBy,$groupBy];
		} else if(is_array($this->_groupBy))
			$this->_groupBy[]=$groupBy;
		else
			$this->_groupBy=$groupBy;
		return $this;
	}

	/**
	 * Helper to build where conditions.
	 */
	private function _whereConditionBuilder($condition) {
		if (is_array($condition)) {
			switch(count($condition)) {
				case 3:
					if (is_array($condition[2]))
						$where=$condition[0]." ".$condition[1]." ('".implode("', '",$condition[2])."')";
					else
						$where=$condition[0]." ".$condition[1]." '".$condition[2]."'";
					break;
				case 2:
					if (is_array($condition[1]))
						$where=$condition[0]." in ('".implode("', '",$condition[1])."')";
					else
						$where=$condition[0]."='".$condition[1]."'";
					break;
				case 1:
					$where=$condition[0];
					break;
				default:
					throw new TQueryBuilderException("Where condition malformed");
			}
			return $where;
		} else {
			return $condition;
		}
	}
	
    /**
     * Add OR conditions to the WHERE clause.
     *
     * @return $this
     * @throws TQueryBuilderException
     */
	public function orWhere() {
		$parameters = $this->_discoverClassName(func_get_args());
		$paramCount = count($parameters);

		$_wheres=[];
		for($idx=0; $idx<$paramCount; $idx++) {
			if (is_array($parameters[$idx])) {
				$conditions=$parameters[$idx];
				foreach($conditions as $condition) {
					$_wheres[]=$this->_whereConditionBuilder($condition);
				}
			} else
				$_wheres[]=$parameters[$idx];
		}
		return $this->where("(".implode(" OR ",$_wheres).")");
	}

    /**
     * Add a raw WHERE clause without escaping.
     *
     * @return $this
     * @throws TQueryBuilderException
     */
	public function rawWhere() {
		$parameters = $this->_discoverClassName(func_get_args());
		$paramCount = count($parameters);

		switch($paramCount) {
			case 3:
				$where=$parameters[0]." ".$parameters[1]." ".$parameters[2]."";
				break;
			case 1:
				$where=$parameters[0];
				break;
			default:
				throw new TQueryBuilderException("Where condition malformed");
		}
		if (is_array($where))
			$this->_where=array_merge($this->_where,$where);
		else
			$this->_where[]=$where;
		return $this;
	}

    /**
     * Add a WHERE IS NULL condition.
     *
     * @param string|array $field Field name or array of field names.
     * @param string|null $className Optional class name.
     * @return $this
     */
	public function whereNull($field,$className=null) {
		if (is_string($className) && class_exists($className,false)){
			$this->_className=$className;
		}

		if (is_array($field)) {
			$where=[];
			foreach($field as $fld) {
				$where[]=$fld." IS NULL";
			}
		}  else {
			$where="{$field} IS NULL";
		}

		if (is_array($where))
			$this->_where=array_merge($this->_where,$where);
		else
			$this->_where[]=$where;

		return $this;
	}

    /**
     * Add a WHERE clause with safe encoding of values.
     *
     * @return $this
     * @throws TQueryBuilderException
     */
	public function whereEncoding() {
		$parameters = $this->_discoverClassName(func_get_args());
		$paramCount = count($parameters);
		switch($paramCount) {
			case 3:
				if (is_array($parameters[2]))
					$where=$parameters[0]." ".$parameters[1]." ('".implode("', '",$parameters[2])."')";
				else
					$where=$parameters[0]." ".$parameters[1]." '".$this->safeEncoding($parameters[2])."'";
				break;
			case 2:
				$where=$parameters[0]."='".$this->safeEncoding($parameters[1])."'";
				break;
			case 1:
				$where=$parameters[0];
				break;
			default:
				throw new TQueryBuilderException("Where condition malformed");
		}

		if (is_array($where))
			$this->_where=array_merge($this->_where,$where);
		else
			$this->_where[]=$where;
		return $this;
	}
	/**
	 * Add a WHERE clause. Supports multiple signatures:
	 * - where("field", "=", "value")
	 * - where("field", "value")
	 * - where("raw sql string")
	 *
	 * @return $this
	 */
	public function where() {
		$parameters = $this->_discoverClassName(func_get_args());
		$paramCount = count($parameters);

		if (is_array($parameters[0])) {
			$where = $this->_whereConditionBuilder($parameters[0]);
		} else {
			switch($paramCount) {
				case 3:
					if (is_array($parameters[2]))
						$where=$parameters[0]." ".$parameters[1]." ('".implode("', '",$parameters[2])."')";
					else
						$where=$parameters[0]." ".$parameters[1]." '".$parameters[2]."'";
					break;
				case 2:
					if(is_array($parameters[1])) {
						$options = array_map(function($item) {
							if ($item === null) {
								return 'NULL';
							}
							$item = str_replace("'", "\'", $item);
							return "'{$item}'";
						}, $parameters[1]);
						$where=$parameters[0]." IN (".implode(", ", $options) .")";	
					} else {
						$where=$parameters[0]."='".$parameters[1]."'";
					}
					break;
				case 1:
					$where=$parameters[0];
					break;
				default:
					throw new TQueryBuilderException("Where condition malformed");
			}
		}
		if (is_array($where))
			$this->_where=array_merge($this->_where,$where);
		else
			$this->_where[]=$where;
		return $this;
	}

    /**
     * Add a HAVING clause.
     *
     * @return $this
     * @throws TQueryBuilderException
     */
	public function having() {
		$parameters = $this->_discoverClassName(func_get_args());
		$paramCount = count($parameters);

		switch($paramCount) {
			case 3:
				if (is_array($parameters[2]))
					$having=$parameters[0]." ".$parameters[1]." ('".implode("', '",$parameters[2])."')";
				else
					$having=$parameters[0]." ".$parameters[1]." '".$parameters[2]."'";
				break;
			case 2:
				$having=$parameters[0]."='".$parameters[1]."'";
				break;
			case 1:
				$having=$parameters[0];
				break;
			default:
				throw new TQueryBuilderException("Having condition malformed");
		}
		if (is_array($having))
			$this->_having=array_merge($this->_having,$having);
		else
			$this->_having[]=$having;
		return $this;
	}

    /**
     * Add an OR HAVING clause.
     *
     * @return $this
     * @throws TQueryBuilderException
     */
	public function orHaving() {
		$parameters = $this->_discoverClassName(func_get_args());
		$paramCount = count($parameters);

		switch($paramCount) {
			case 3:
				if (is_array($parameters[2]))
					$having=$parameters[0]." ".$parameters[1]." ('".implode("', '",$parameters[2])."')";
				else
					$having=$parameters[0]." ".$parameters[1]." '".$parameters[2]."'";
				break;
			case 2:
				$having=$parameters[0]."='".$parameters[1]."'";
				break;
			case 1:
				$having=$parameters[0];
				break;
			default:
				throw new TQueryBuilderException("Having condition malformed");
		}
		if (is_array($where))
			$this->_or_having=array_merge($this->_or_having,$having);
		else
			$this->_or_having[]=$having;
		return $this;
	}

    /**
     * Set the OFFSET for the query.
     *
     * @param int $offset Number of records to skip.
     * @param string|null $className Optional class name.
     * @return $this
     */
	public function offset($offset,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		$this->_offset=$offset;
		return $this;
	}

    /**
     * Set the LIMIT for the query.
     *
     * @param int $limit Maximum number of records to return.
     * @param string|null $className Optional class name.
     * @return $this
     */
	public function take($limit,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		$this->_limit=$limit;
		return $this;
	}

    /**
     * Add a conditional IF expression to SELECT.
     *
     * @param string $condition Condition expression.
     * @param mixed $true Value if true.
     * @param mixed $false Value if false.
     * @param string $alias Alias for the result.
     * @param string|null $className Optional class name.
     * @return $this
     */
	public function if($condition,$true,$false,$alias,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		$field="IF({$condition},'{$true}','{$false}') as {$alias}";

		return $this->select($field);
	}

    /**
     * Add a JOIN clause.
     *
     * @return $this
     * @throws TQueryBuilderException
     */
	public function join() {
		//$joinedTable,$joinCondition,$type="inner",$isSubquery,$className=null
		$parameters = $this->_discoverClassName(func_get_args());
		$paramCount = count($parameters);

		$isSubquery=false;
		if($paramCount==4 && is_bool($parameters[3])) {
			$isSubquery=$parameters[3];
			$paramCount--;
		}
		switch ($paramCount) {
			case 3:
				$type=$parameters[2];
				$joinCondition=$parameters[1];
				$joinedTable=$parameters[0];
				break;
			case 2:
				$type="inner";
				$joinCondition=$parameters[1];
				$joinedTable=$parameters[0];
				break;
		}

		if (is_object($joinedTable)) {
			if (is_a($joinedTable,"TQueryBuilder")) {
				if($isSubquery) {
					$alias=$joinedTable->getAlias();
					$tableName=$joinedTable->noCalcRows()->compile();
					$tableName=str_replace(" as {$alias} "," ",$tableName);
					$tableName="({$tableName}) as {$alias}";
				} else {
					$tableName=$joinedTable->tableName(true);
				}
			} else {
				throw new TQueryBuilderException("Join must be a table name or a QueryBulder object");
			}
		} else {
			$tableName=$joinedTable;
		}
		$this->_joins[]=["table"=>$tableName,"on"=>"1","condition"=>$joinCondition,"type"=>$type];
		return $this;
	}

    /**
     * Add a JOIN USING clause.
     *
     * @return $this
     * @throws TQueryBuilderException
     */
	public function joinUsing() {
		$parameters = $this->_discoverClassName(func_get_args());
		$paramCount = count($parameters);

		switch ($paramCount) {
			case 3:
				$type=$parameters[2];
				$joinCondition=$parameters[1];
				$joinedTable=$parameters[0];
				break;
			case 2:
				$type="inner";
				$joinCondition=$parameters[1];
				$joinedTable=$parameters[0];
				break;
		}

		if (is_object($joinedTable)) {
			if (is_a($joinedTable,"TQueryBuilder"))
				$tableName=$joinedTable->tableName(true);
			else {
				throw new TQueryBuilderException("Join must be a table name or a QueryBulder object");
			}
		} else {
			$tableName=$joinedTable;
		}
		$this->_joins[]=["table"=>$tableName,"using"=>"1","condition"=>$joinCondition,"type"=>$type];
		return $this;
	}

	/**
	 * Compile the internal parts into a SQL query string.
	 *
	 * @param string|null $className Optional class used to influence compilation.
	 * @return string Compiled SQL.
	 */
	public function compile($className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		if (is_array($this->_fields))
			$this->_fields=implode(",",$this->_fields);

		if (empty($this->_fields)) $this->_fields="*";

		if (is_array($this->_table))
			$this->_table=implode(",",$this->_table);

		if (is_array($this->_orderBy)) {
			$__o=[];
			foreach($this->_orderBy as $order) {
				if (substr($order,0,2)!="r ") $__o[]=$order;
			}
			$this->_orderBy=implode(",",$__o);
		}

		if (is_array($this->_groupBy))
			$this->_groupBy=implode(",",$this->_groupBy);

		if (is_array($this->_having))
			$this->_having=implode(" AND ",$this->_having);

		$this->_joinedTables="";
		if (!empty($this->_joins)) {
			foreach($this->_joins as $join) {
				$joinStmt=strtoupper($join["type"])." JOIN ".$join["table"]." ".(isset($join["on"])?"ON":"USING")." (".$join["condition"].")";
				$this->_joinedTables.=" ".$joinStmt;
			}
		}
		$this->_compiled = true;
		$sql = Koshkil::$db->getSelect([
			"calc_found_rows"=>$this->_calcFoundRows,
			"debug" => $this->debug,
			"table" => $this->_table . $this->_joinedTables,
			"distinct" => $this->_distinct,
			"fields" => $this->_fields,
			"grouping" => $this->_groupBy,
			"having" => $this->_having
		], $this->_where, $this->_orderBy, $this->_offset, $this->_limit);
		$sql=str_replace('%%ALIAS%%',$this->getAlias(),$sql);
		$this->compiledSQL=$sql;
		return $sql;
	}

    /**
     * Enable or disable debug mode for this query.
     *
     * @param bool $enable Whether to enable debug.
     * @param string|null $className Optional class name.
     * @return $this
     */
	public function debug($enable,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		$this->_debug=$enable;
		return $this;
	}

	/**
	 * Execute the compiled SELECT and return results.
	 *
	 * If `$this->_className` is set and the class exists, results are
	 * returned as a collection of model instances; otherwise a plain array
	 * of records is returned.
	 *
	 * @param string|null $className Optional class name to hydrate results into.
	 * @return mixed
	 */
	public function get($className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		if (!$this->_compiled) {
			$sql=$this->compile();
		} else {
			$sql=$this->compiledSQL;
		}
		if (Configure::read('Debug.Level')>=6) KoshkilLog::debug("[SQL DEBUG]:{$sql}");
		if (is_string($this->_className) && class_exists($this->_className,false)) {
			Profiler::profileCallable(function() use (&$records, $sql) {
				$records = Koshkil::$db->getRecords($sql, $this->_className);
			}, get_class($this->_parentModel) . " [DB QUERY]: " . $sql);
		} else {
			Profiler::profileCallable(function() use (&$records, $sql) {
				$records = Koshkil::$db->getRecords($sql);
			}, get_class($this->_parentModel) . " [DB QUERY]: " . $sql);
		}
		$this->affectedRecords=is_array($records["data"]) ? count($records["data"]) : 0;
		$this->totalRecords=intval($records["records"]);
		$this->compiledSQL=$sql;
		if (is_string($this->_className) && class_exists($this->_className,false)) {
			Profiler::profileCallable(function() use (&$retVal, $sql, $records) {
				$retVal=new $this->_collectionClass();
				$retVal->setItemClass($this->_className);
				$retVal->setTriggerEvents($this->_triggerEvents);
				$retVal->compiledSQL=$sql;
				$retVal->totalRecords=intval($records["records"]);
				$retVal->affectedRecords=is_array($records["data"]) ? count($records["data"]) : 0;
				$retVal->finalSQL=$this->finalSQL;
				$retVal->setData($records["data"]);
			}, get_class($this->_parentModel) . " [Build Collection]");
		} else
			$retVal=$records["data"];
		return $retVal;
	}

    /**
     * Execute the query and return results as a plain array.
     *
     * @return array
     */
	public function getAsArray() {
		$this->_className=null;
		return $this->get(null);
	}

    /**
     * Generate HTML option elements for a select dropdown.
     *
     * @param mixed $selected Selected value or array of values.
     * @param string|array $textField Field name for option text.
     * @param string|null $className Optional class name.
     * @return string HTML options.
     */
	public function getCombo($selected,$textField,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		if (!is_array($selected)) $selected=[$selected];
		$records=$this->get();

		$retVal=[];
		foreach($records as $record) {
			if (is_string($textField))
				$text=trim("{$record[$textField]}");
			else if(is_array($textField) && is_object($textField[0]) && method_exists($textField[0],$textField[1]))
				$text=call_user_func($textField,$record);
			if (empty($text)) continue;
			$sel="";
			if (in_array($record[$record->primaryKeyColumn],$selected)) $sel=' selected="selected"'; else $sel='';
			$retVal[]="<option value=\"".$record[$record->primaryKeyColumn]."\"{$sel}>{$text}</option>";
		}
		return implode("\n",$retVal);
	}

    /**
     * Format query results for jQuery DataTables.
     *
     * @return array DataTables response structure.
     */
	public function dataTable() {

		$computedFields=[];

		if (!is_array($this->_fields))
			$_fields=[$this->_fields];
		else
			$_fields=$this->_fields;

		foreach($_fields as $_field){
			$fields=explode(",",$_field);
			foreach($fields as $field) {
				preg_match_all("/ as ([`0-9a-z_]*?)/Usi",$field,$matches,PREG_SET_ORDER);
				if ($matches)
					foreach($matches as $match) $computedFields[]=$match[1];
			}
		}
		$parameters = $this->_discoverClassName(func_get_args());
		$paramCount = count($parameters);

		if ($paramCount==2) {
			$formatters=$parameters[1];
		}
		$columns=$parameters[0];
		if($_POST['iDisplayStart'])
			$this->_offset=$_POST['iDisplayStart'];
		if($_POST['iDisplayLength'])
			$this->_limit=$_POST['iDisplayLength'];

		for ( $i=0 ; $i<intval( $_POST['iSortingCols'] ) ; $i++ ) {
			if ( $_POST[ 'bSortable_'.intval($_POST['iSortCol_'.$i]) ] == "true" && !empty($columns[ intval( $_POST['iSortCol_'.$i] ) ])) {
				$this->order($columns[ intval( $_POST['iSortCol_'.$i] ) ],($_POST['sSortDir_'.$i]==='asc' ? 'asc' : 'desc'));
			}
		}

		$searchW=$searchH=[];
		if ( isset($_POST['sSearch']) && $_POST['sSearch'] != "" ) {

			for ( $i=0 ; $i<count($columns) ; $i++ ) {
				if (in_array($columns[$i],$computedFields))
					$searchH[]= "`".$columns[$i]."` LIKE '%".Koshkil::escape($_POST['sSearch'])."%'";
				else
					$searchW[]= "`".$columns[$i]."` LIKE '%".Koshkil::escape($_POST['sSearch'])."%'";
			}
		}

		if (!empty($searchW))
			$this->where("(".implode (" OR ",$searchW).")");

		if (!empty($searchH))
			$this->having("(".implode (" OR ",$searchH).")");

		for ( $i=0 ; $i<count($columns) ; $i++ ) {
			if ( isset($_POST['bSearchable_'.$i]) && $_POST['bSearchable_'.$i] == "true" && $_POST['sSearch_'.$i] != '' ) {
				$this->where($columns[$i],'LIKE',"%".Koshkil::escape($_POST['sSearch_'.$i])."%");
			}
		}

		$retVal=$this->get();
		$output=array(
			"sEcho" => intval($_POST['sEcho']),
			"iTotalRecords" => $retVal->totalRecords,
			"iTotalDisplayRecords" => $retVal->totalRecords,
			"aaData" => []
		);
		foreach($retVal as $record) {
			$primaryKeyColumn=$record->primaryKeyColumn;
			$aaData=[];
			foreach($columns as $col) $aaData[]=stringUtils::utf8_encode($record->{$col});
			$aaData[]=$record->{$primaryKeyColumn};
			$output["aaData"][]=$aaData;
		}
		return $output;
	}

	/**
	 * Return the first record matching the current criteria.
	 *
	 * @param string|null $className Optional class to hydrate the result into.
	 * @return mixed|null
	 */
	public function first($className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		$this->take(1)->offset(0);
		$retVal=$this->get();
		return $retVal[0];
	}

    /**
     * Execute the query and return an array of specific field values.
     *
     * @return array
     */
	public function lists() {
		$whereClause=null;
		$parameters = $this->_discoverClassName(func_get_args());
		$paramCount = count($parameters);
		$associative = false;
		if (is_bool($parameters[$paramCount - 1]) && $parameters[$paramCount - 1] === true) {
			$associative = true;
			$paramCount--;
		}
		if (is_array($parameters[$paramCount - 1])) {
			$whereClause = $parameters[$paramCount - 1];
			$paramCount--;
		}
		$fields=[];
		for($i=0; $i<$paramCount; $i++) {
			$fields[]=$parameters[$i];
		}
		
		if ($whereClause) $this->where($whereClause);
		$result = $this->get();
		$retVal=[];
		Profiler::profileCallable(function() use (&$retVal, $result, $fields, $associative) {
			foreach($result as $record) {
				$_rec=(is_array($record)?$record:$record->record());
				if (count($fields)>1) {
					$item=[];
					foreach($fields as $fld) {
						if ($associative)
							$item[$fld]=$_rec[$fld];
						else
							$item[]=$_rec[$fld];
					}
				} else {
					$item=$_rec[$fields[0]];
				}
				$retVal[]=$item;
			}
		}, "QueryBuilder process lists");
		return $retVal;
	}

    /**
     * Find a record by its primary key.
     *
     * @param mixed $value Primary key value.
     * @param string|null $className Optional class name.
     * @return mixed|null
     */
	public function find($value,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		if (!is_null($this->_className)) {
			$auxModel=new $this->_className;
			$retVal=$this->where($auxModel->primaryKeyColumn,$value)->first();
//			if ($this->_triggerEvents) $retVal=$this->_parentModel->triggerEvent("find",$retVal);
			return $retVal;
		}
	}

	/**
	 * Insert data into the current table and return the created model
	 * instance if the model defines an index field.
	 *
	 * @param array $data Associative data to insert.
	 * @param string|null $className Optional model class name.
	 * @return mixed|null
	 */
	public function insert($data,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		if (!$this->_compiled)
			$sql=$this->compile();

		$primaryKey=Koshkil::$db->insert($this->_table,$data);

		$auxModel=new $this->_className;
		if ($auxModel->primaryKeyColumn) {
			$this->_compiled=false;
			return $this->where($auxModel->primaryKeyColumn,$primaryKey)->first();
		}
		return null;

	}

	/**
	 * Update records in the current table based on provided data and the
	 * primary key found in the model instance.
	 *
	 * @param array $data Associative data for update (must include primary key).
	 * @param string|null $className Optional model class name.
	 * @return $this
	 */
	public function update($data,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		if (!$this->_compiled)
			$sql=$this->compile();

		$auxModel=new $this->_className;

		$primaryKey=Koshkil::$db->update($this->_table,$data,[$auxModel->primaryKeyColumn."='".$data[$auxModel->primaryKeyColumn]."'"]);
		return $this;//->where($auxModel->primaryKeyColumn,$data[$primaryKey])->first();
	}

	/**
	 * Delete records matching the current WHERE clause.
	 *
	 * @return bool
	 * @throws Exception If called without a WHERE clause.
	 */
	public function delete() {
		if (empty($this->_where)) {
			throw new Exception("DELETE without WHERE not allowed");
		}
		Koshkil::$db->delete($this->_table, $this->_where);
		return true;
	}

    /**
     * Configure query to return results as plain arrays.
     *
     * @return $this
     */
	public function asArray() {
		$this->_className=null;
		return $this;
	}

    /**
     * Configure query to return results as model instances.
     *
     * @param string $className Model class name.
     * @return $this
     */
	public function asModel($className) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;
		return $this;
	}

    /**
     * Execute a callback for each result record.
     *
     * @param callable $callback Function to call for each record.
     * @param string|null $className Optional class name.
     * @return void
     */
	public function each($callback,$className=null) {
		if (is_string($className) && class_exists($className,false))
			$this->_className=$className;

		foreach($this->get() as $record) {
			call_user_func($callback,$record);
		}
	}

    /**
     * Safely encode a value for use in queries.
     *
     * @param string $value Value to encode.
     * @return string Encoded value.
     */
	function safeEncoding($value) {
		$origValue=$value;
		if (stringUtils::hasUTF8Chars($value))
			$value=stringUtils::utf8_encode($value);

		$value=htmlentities($value,ENT_COMPAT | ENT_HTML401,"ISO-8859-1");
		if (strpos($value,"&Acirc;")!==false) {
			$value=stringUtils::utf8_decode($origValue);
			$value=htmlentities($value,ENT_COMPAT | ENT_HTML401,"ISO-8859-1");
		}

		$value=stringUtils::replace_all("&lt;","<",$value);
		$value=stringUtils::replace_all("&gt;",">",$value);
		$value=stringUtils::replace_all("&amp;","&",$value);
		$value=stringUtils::replace_all("&iuml;&iquest;&frac12;","&deg;",$value);
		$value=stringUtils::replace_all("&ordm;","&deg;",$value);

		return $value;
	}

    /**
     * Forward method calls to the parent model if available.
     *
     * @param string $method Method name.
     * @param array $parameters Method parameters.
     * @return mixed
     * @throws Exception If method not found.
     */
	public function __call($method,$parameters) {
		if ($this->_parentModel && method_exists($this->_parentModel,$method)) {
			return call_user_func_array([$this->_parentModel, $method], $parameters);
		} else {
			throw new Exception("TQueryBuilder error. Method '{$method}' not found. Debug info:<pre>".print_r(debug_backtrace(),true));
		}
	}

}
