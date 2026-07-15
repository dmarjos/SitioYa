<?php
Koshkil::Uses('sys.db.querybuilder');
Koshkil::Uses('sys.events.traits.manager');
Koshkil::Uses('sys.tools.utils.stringUtils');
Koshkil::Uses('sys.tools.utils.datesUtils');
Koshkil::Uses("sys.db.manager");
Koshkil::Uses("sys.db.schema.table");
Koshkil::Uses('sys.tools.support.cache');
Koshkil::Uses('sys.cache.CacheManager');
/**
 * Base active-record style model used by the framework.
 *
 * Provides attribute storage, JSON/date handling, query builder access
 * and convenience static methods for creating and querying records.
 */
#[AllowDynamicProperties]
class TModel implements ArrayAccess {
	use TEventManagerTrait;

	/**
	 * Query builder instance for this model.
	 * @var TQueryBuilder
	 */
	private $qb;

	/**
	 * Whether this model is read-only.
	 * @var bool
	 */
	protected $readOnly=false;

	/**
	 * Legacy table structure definition.
	 * @var mixed|null
	 */
	protected $structure=NULL;

	/**
	 * The database table name for this model.
	 * @var string
	 */
	protected $tableName="";
	
	/**
	 * Table schema helper instance.
	 * @var Table|null
	 */
	protected $table = null;
	
	/**
	 * Table alias for queries.
	 * @var string
	 */
	protected $alias="";

	/**
	 * List of mass-assignable attributes.
	 * @var array
	 */
	protected $fillable=[];

	/**
	 * List of attributes that should not be encoded.
	 * @var array
	 */
	protected $skipEncoding=[];
	
	/**
	 * List of attributes where quotes should be encoded.
	 * @var array
	 */
	protected $encodeQuotes=[];

	/**
	 * List of date/datetime attributes.
	 * @var array
	 */
	protected $dates=[];

	/**
	 * List of JSON-encoded attributes.
	 * @var array
	 */
	protected $json=[];

	/**
	 * Model attribute values.
	 * @var array
	 */
	public $attributes=[];

	/**
	 * The primary key field name.
	 * @var string
	 */
	protected $primaryKeyColumn="";

	/**
	 * Whether audit trail is enabled for this model.
	 * @var bool
	 */
	protected $auditEnabled=true;

	/**
	 * Custom encoding functions per attribute.
	 * @var array|null
	 */
	protected $encodingFunction=null;
	
	/**
	 * Custom decoding functions per attribute.
	 * @var array|null
	 */
	protected $decodingFunction=null;

	/**
	 * Table name prefix.
	 * @var string
	 */
	protected $tablePrefix='';

	/**
	 * List of dependent model names that reference this model.
	 * @var array
	 */
	protected $dependantModels=[];
	
	/**
	 * List of behavior names to attach to this model.
	 * @var array
	 */
	protected $behaviors=[];

	/**
	 * Loaded behavior instances.
	 * @var array
	 */
	private $loadedBehaviors=[];

	/**
	 * Constructor.
	 *
	 * Initializes the model and prevents recursive initialization.
	 */
	public function __construct() {
		// OPTIMIZATION: Only profile model initialization in deep debug mode
		// Profiling every object creation adds overhead with large result sets
		if (Configure::read('Debug.Level', 0) >= 7) {
			$className = get_class($this);
			Profiler::profileCallable(function() {
				$this->initBuilder();
				$this->initModel();
			}, "Model Initialization: ".$className);
		} else {
			$this->initBuilder();
			$this->initModel();
		}
	}
	
	/**
	 * Load and attach a behavior to the model.
	 *
	 * @param string $behavior Behavior name.
	 * @return void
	 */
	protected function loadBehavior($behavior) {
		if (isset($this->loadedBehaviors[$behavior])) {
			return;
		}
		$className = Koshkil::UsesBehavior($behavior);
		$useClassName=Inflector::camelize($behavior)."Behavior";
		if(class_exists($className) && !class_exists($useClassName)) {
			class_alias($className,$useClassName);
		}
		if (class_exists($useClassName)) {
			$this->loadedBehaviors[$behavior]=new $useClassName();
		}
	}

	/**
	 * Initialize the model instance.
	 *
	 * Sets up table structure, loads events, validates schema, and attaches behaviors.
	 *
	 * @return void
	 */
	protected function initModel() {
		$this->loadClassEvents($this);
		$this->table = new Table($this->tableName, $this);
		$loadFromCache = false;
		$reflector = new ReflectionClass(get_class($this));
        $filePath = $reflector->getFileName();
		$currentMtime = filemtime($filePath);
		
		// Try to load from new cache system
		$cache = CacheManager::engine('models');
		if ($cache) {
			$cacheKey = "model:{$this->tableName}";
			$cachedData = $cache->get($cacheKey);
			
			if ($cachedData && isset($cachedData['mtime'], $cachedData['structure'])) {
				// Validate cache is not stale (file hasn't been modified)
				if ($cachedData['mtime'] >= $currentMtime) {
					$loadFromCache = true;
					$this->table->setFullStructure($cachedData['structure']);
					$this->triggerEvent("setupTableStructure");
				}
			}
		} else {
			// Fallback to legacy cache if new system not available
			if (Cache::doesCacheExist('models/' . $this->tableName . '.cache', $currentMtime)) {
				$loadFromCache = true;
				$structure = Cache::getCache('models/' . $this->tableName . '.cache');
				$this->table->setFullStructure($structure);
				$this->triggerEvent("setupTableStructure");
			}
		}

		if (!$loadFromCache) {
			$className = get_class($this);
			$modelInitializationStack = Configure::read('System.ModelInitializationStack', []);
			if (isset($modelInitializationStack[$className]) && $modelInitializationStack[$className]==1) {
				return;
			}
			$modelInitializationStack[$className] = 1;
			Configure::write('System.ModelInitializationStack', $modelInitializationStack);

			$this->setupTableStructure();
			if(!$this->table->getStructure()) {
				return;
			}
			$this->triggerEvent("setupTableStructure");
			if (Configure::read("Database.AutoUpdateSchema")===true) {
				Manager::checkTable($this);
			}
			
			// Save to new cache system with mtime
			if ($cache) {
				$cacheKey = "model:{$this->tableName}";
				$cache->set($cacheKey, [
					'structure' => $this->table->getFullStructure(),
					'mtime' => $currentMtime
				]);
			} else {
				// Fallback to legacy cache
				Cache::saveCache('models/' . $this->tableName . '.cache', $this->table->getFullStructure());
			}

			$modelInitializationStack = Configure::read('System.ModelInitializationStack', []);
			unset($modelInitializationStack[$className]);
			Configure::write('System.ModelInitializationStack', $modelInitializationStack);
		}

		foreach($this->behaviors as $behavior) {
			$this->loadBehavior($behavior);
		}
	}

	/**
	 * Return the internal Table schema helper instance.
	 *
	 * @return Table
	 */
	public function getTable() {
		return $this->table;
	}

    /**
     * Define the table structure for this model.
     *
     * Override this method to define columns, keys, and relationships.
     *
     * @return void
     */
	protected function setupTableStructure() {}

    /**
     * Check if a field is mass-assignable.
     *
     * @param string $field Field name to check.
     * @return bool
     */
	public function isFillable($field) {
		return in_array($field,$this->fillable);
	}
	
    /**
     * Check if the current record can be deleted.
     *
     * Validates that no dependent records exist in related models.
     *
     * @return bool True if safe to delete.
     */
	public function canDelete() {
		foreach($this->dependantModels as $model) {
			$className=Koshkil::UsesModel($model);
			$instance=new $className;
			if ($instance->hasField($this->primaryKeyColumn)) {
				$records=$className::noEvents(false,get_class($instance))->where($this->primaryKeyColumn,$this->recordId())->first();
				if ($records) return false;
			}
		}
		return true;
	}

    /**
     * Get the primary key field name for this model.
     *
     * @return string|null
     */
	public static function getPrimaryKeyColumn() {
		$dummy=new static;
		$retVal=$dummy->primaryKeyColumn;
		unset($dummy);
		return $retVal;
	}

	/**
	 * Initialize and return the internal query builder instance for this model.
	 *
	 * @return $this
	 */
	public function initBuilder() {
		$this->qb=new TQueryBuilder($this);
		$this->qb->clear();
		$this->qb->from($this->tableName.($this->alias!=""?" as ".$this->alias:""));
		return $this;
	}

	/**
	 * Get the model query builder instance.
	 *
	 * @return TQueryBuilder
	 */
	public function builder() {
		return $this->qb;
	}

	/**
	 * Fill model attributes from an associative array respecting `$fillable`.
	 *
	 * @param array $data Source data array.
	 * @param string $prefix Optional prefix to apply to keys when mapping.
	 * @return $this
	 */
	public function fill($data,$prefix="") {
		foreach($data as $field=>$value) {
			if ($prefix) $field=$prefix.$field;
			if (in_array($field,$this->fillable))
				$this->setAttribute($field,$value);
		}
		return $this;
	}

    /**
     * Check if the model has a specific field.
     *
     * @param string $fieldName Field name to check.
     * @return bool
     */
	public function hasField($fieldName) {
		if ($this->table->hasField($fieldName)) {
			return true;
		}
		return isset($this->attributes[$fieldName]);
	}

	/**
	 * Create a new record from the provided data and persist it.
	 *
	 * @param array $data Associative array of field => value to insert.
	 * @param array $tempFillable Optional list of additional fillable fields.
	 * @return mixed Result returned by the query builder insert operation.
	 */
	public static function create($data,$tempFillable=[]) {
		$instance = new static;
		if ($instance->readOnly) return;
		//$record=[$instance->primaryKeyColumn=>$instance[$instance->primaryKeyColumn]];
		foreach($data as $field=>$value) {
			if (in_array($field,$instance->fillable) || (is_array($tempFillable) && in_array($field,$tempFillable)))
				$instance->{$field}=$value;
		}
		$retVal=$instance->builder()->insert($instance->record(),get_class($instance));
		$retVal=$instance->triggerEvent("create",$retVal);
		return $retVal;
	}

	/**
	 * Update the current model record in the database.
	 *
	 * @return mixed Result returned by the query builder update operation.
	 */
	public function update() {
		if ($this->readOnly) return;
		$record=[$this->primaryKeyColumn=>$this[$this->primaryKeyColumn]];
		foreach($this->attributes as $field=>$value) {
			if (in_array($field,$this->fillable))
				$record[$field]=$value;
		}
		$retVal=$this->initBuilder()->builder()->update($record,get_class($this));
		$this->triggerEvent("update");
		return $retVal;
	}

	/**
	 * Delete the current record from the database if an index is present.
	 *
	 * @return void
	 */
	public function delete() {
		if ($this->readOnly) return;
		if ($this->primaryKeyColumn && $this[$this->primaryKeyColumn]) {
			foreach($this->loadedBehaviors as $behavior) {
				if(method_exists($behavior,"beforeDelete")) {
					$behavior->beforeDelete($this);
				}
			}
			$this->initBuilder()->builder()->where($this->primaryKeyColumn,$this[$this->primaryKeyColumn])->delete();
			$this->triggerEvent("delete");
		}
		return;
	}

	/**
	 * Return the current model attributes as an associative array.
	 *
	 * @return array
	 */
	public function record() {
		return $this->attributes;
	}

    /**
     * Encode a field value for safe storage.
     *
     * @param mixed $value Value to encode.
     * @param bool $encodeQuotes Whether to encode quotes.
     * @return mixed Encoded value.
     */
	public function encodeFieldValue($value,$encodeQuotes) {
		if (!is_string($value)) return $value;
		$html=htmlentities($value);//,ENT_COMPAT | ENT_HTML401,"ISO-8859-1");
		if (preg_match_all("/&[lr]dquo;/si",$html,$matches)) {
			foreach($matches[0] as $specialQuotes) {
				$value=html_entity_decode(str_replace($specialQuotes,"&quot",$html));
			}
		}
		/*
		if(ini_get('default_charset')=="UTF-8")
			$value=stringUtils::utf8_decode($value);
		*/
		$value=htmlentities($value); //,ENT_COMPAT | ENT_HTML401,"ISO-8859-1");
		$value=stringUtils::replace_all("[:euro:]","&euro;",$value);
		$value=stringUtils::replace_all("&lt;","<",$value);
		if (!$encodeQuotes)
			$value=stringUtils::replace_all("&quot;",'"',$value);
		$value=stringUtils::replace_all("&gt;",">",$value);
		$value=stringUtils::replace_all("&amp;","&",$value);
		return $value;
	}

    /**
     * Decode a field value retrieved from storage.
     *
     * @param mixed $value Value to decode.
     * @return mixed Decoded value.
     */
	public function decodeFieldValue($value) {
		$value=stringUtils::replace_all("&euro;","[:euro:]",$value);
		return $value;
	}

    /**
     * Get an attribute value with decoding and transformation.
     *
     * @param string $attribute Attribute name, optionally with |function suffix.
     * @return mixed
     */
	private function getAttribute($attribute) {
		// OPTIMIZATION: Parse pipe syntax only if needed
		$function = null;
		if(strpos($attribute,'|')!==false) {
			list($fieldName,$function)=explode("|",$attribute,2);
		} else {
			$fieldName=$attribute;
		}

		$retVal=$this->attributes[$fieldName];

		// OPTIMIZATION: Fast path for common case - no special handling
		// Check if we need any processing at all
		$needsProcessing = (
			(!is_null($this->decodingFunction) && isset($this->decodingFunction[$attribute])) ||
			(!empty($function)) ||
			(!empty($this->dates) && in_array($fieldName,$this->dates)) ||
			(!empty($this->json) && in_array($fieldName,$this->json))
		);
		
		if (!$needsProcessing) {
			return $retVal;
		}

		// Apply decoding function if configured
		if (!is_null($this->decodingFunction) && isset($this->decodingFunction[$attribute])) {
			$func=$this->decodingFunction[$attribute];
			return $func($retVal);
		}
		
		// Apply pipe function if present
		if (!empty($function)) $retVal=$function($retVal);
		
		// Date formatting - only for date fields
		if (!empty($this->dates) && in_array($fieldName,$this->dates)) {
			// OPTIMIZATION: Use strlen check before regex (much faster)
			$len = strlen($retVal);
			if ($len >= 10) {  // Minimum date length
				if ($len >= 19 && preg_match_all("/([0-9]{4})\-([0-9]{2})\-([0-9]{2}) ([0-9]{2}):([0-9]{2}):([0-9]{2})/si",$retVal,$matches)) {
					list($d,$t)=explode(" ",$retVal);
					$d=implode("/",array_reverse(explode("-",$d)));
					$retVal=$d." ".$t;
				} else if ($len == 10 && preg_match_all("/([0-9]{4})\-([0-9]{2})\-([0-9]{2})/si",$retVal,$matches)) {
					$retVal=implode("/",array_reverse(explode("-",$retVal)));
				}
			}
		} else if (!empty($this->json) && in_array($fieldName,$this->json)) {
			// JSON decoding - only for json fields
			$retVal=@json_decode($retVal,true);
			if (!$retVal) {
				$retVal=[];
			}
		}

		return $retVal;
	}

    /**
     * Get or set a raw attribute value without decoding.
     *
     * @param string $attribute Attribute name.
     * @param mixed|null $value Optional value to set.
     * @return mixed
     */
	public function rawAttribute($attribute,$value=null) {
		if(strpos($attribute,'|')!==false) {
			list($fieldName,$function)=explode("|",$attribute);
		} else {
			$fieldName=$attribute;
		}
		if (!is_null($value)) {
			$this->attributes[$fieldName]=$value;
			return $value;
		} else
			$retVal=$this->attributes[$fieldName];
		//$retVal=$this->decodeFieldValue($retVal);
		if (!empty($function)) $retVal=$function($retVal);
		return $retVal;
	}

    /**
     * Get or set a raw attribute value without decoding.
     *
     * @param array $record Record array to set.
     * @return void
     */
	public function rawAttributes($record) {
		$this->attributes=$record;
	}

    /**
     * Set an attribute value with encoding and transformation.
     *
     * @param string $attribute Attribute name.
     * @param mixed $value Value to set.
     * @return mixed Encoded value.
     */
	private function setAttribute($attribute,$value) {
		if (!in_array($attribute,$this->skipEncoding)) {
			if (!is_null($this->encodingFunction) && isset($this->encodingFunction[$attribute])) {
				$value=call_user_func($this->encodingFunction[$attribute],$value);
			} else
				$value=$this->encodeFieldValue($value,in_array($attribute,$this->encodeQuotes));
		}

		if (in_array($attribute,$this->dates)) {
			$dt=preg_match_all("/([0-9]{2})\/([0-9]{2})\/([0-9]{4}) ([0-9]{2}):([0-9]{2}):([0-9]{2})/si",$value,$matches) || preg_match_all("/([0-9]{2})\/([0-9]{2})\/([0-9]{4}) ([0-9]{2}):([0-9]{2})/si",$value,$matches) || preg_match_all("/([0-9]{2})\/([0-9]{2})\/([0-9]{4})/si",$value,$matches);
			if ($dt) {
				list($d,$t)=explode(" ",$value);
				$d=implode("-",array_reverse(explode("/",$d)));
				if ($t) {
					$hms=explode(":",$t);
					for($i=count($hms); $i<3; $i++) $hms[]="00";
					$t=implode(":",$hms);
				}
				$value=trim($d." ".$t);
			} else if (preg_match_all("/([0-9]{2})\/([0-9]{2})\/([0-9]{4})/si",$value,$matches)) {
				$value=implode("/",array_reverse(explode("-",$value)));
			}
		} else if (in_array($attribute,$this->json) && (is_array($value) || is_object($value))) {
			$value=@json_encode($value);
		}
		$this->attributes[$attribute]=$value;
		return $value;
	}

    /**
     * Handle static method calls.
     *
     * Forwards calls to either the model instance or query builder.
     *
     * @param string $method Method name.
     * @param array $parameters Method parameters.
     * @return mixed
     * @throws Exception If method not found.
     */
	public static function __callStatic($method,$parameters) {
		$instance = new static;
		if (method_exists($instance,$method))
			return call_user_func_array(array($instance, $method), $parameters);
		else if (method_exists($instance->builder(),$method)) {
			if (is_array($parameters))
				$parameters[]=get_class($instance);
			else
				$parameters=[get_class($instance)];
			return call_user_func_array(array($instance->builder(), $method), $parameters);
		}
		throw new Exception("TModel error. Method '{$method}' not found. Debug info:<pre>".print_r(debug_backtrace(),true));
	}

    /**
     * Handle dynamic method calls.
     *
     * Forwards calls to table relations, behaviors, or query builder.
     *
     * @param string $method Method name.
     * @param array $parameters Method parameters.
     * @return mixed
     * @throws Exception If method not found.
     */
	public function __call($method,$parameters) {
		if ($this->table && $this->table->isCallable($method)) {
			return $this->table->callRelation($method,$this->record());
		}
		foreach($this->loadedBehaviors as $behavior) {
			if(method_exists($behavior,$method)) {
				$behavior->record = $this;
				return call_user_func_array(array($behavior, $method), $parameters);	
			}
		}
		$builder=$this->builder();
		if ($builder && method_exists($builder,$method)) {
			return call_user_func_array(array($builder, $method), $parameters);
		} else {
			throw new Exception("TQueryBuilder error. Method '{$method}' not found. Debug info:<pre>".print_r(debug_backtrace(),true));
		}
	}

	/**
	 * Check if an offset exists (ArrayAccess implementation).
	 *
	 * @param mixed $offset Array key to check.
	 * @return bool
	 */
	#[\ReturnTypeWillChange]
	public function offsetExists ($offset) {
		return isset($this->attributes[$offset]);
	}

	/**
	 * Get an offset value (ArrayAccess implementation).
	 *
	 * @param mixed $offset Array key to retrieve.
	 * @return mixed|null
	 */
	#[\ReturnTypeWillChange]
	public function offsetGet ($offset) {
		if(strpos($offset,'|')!==false) {
			list($fieldName,$function)=explode("|",$offset);
		} else {
			$fieldName=$offset;
		}
		if (isset($this->attributes[$fieldName])) {
			return $this->getAttribute($offset);
		} else
			return null;

	}

	/**
	 * Set an offset value (ArrayAccess implementation).
	 *
	 * @param mixed $offset Array key to set.
	 * @param mixed $value Value to assign.
	 * @return void
	 */
	#[\ReturnTypeWillChange]
	public function offsetSet ($offset, $value) {
		$this->setAttribute($offset,$value);
	}

	/**
	 * Unset an offset (ArrayAccess implementation).
	 *
	 * @param mixed $offset Array key to unset.
	 * @return void
	 */
	#[\ReturnTypeWillChange]
	public function offsetUnset ($offset) {
		unset($this->attributes[$offset]);
	}

    /**
     * Get a property value dynamically.
     *
     * @param string $varName Property name.
     * @return mixed
     */
	public function __get($varName) {

		if (method_exists($this,$varName))
			return call_user_func([$this,$varName]);
		else if (isset($this->attributes[$varName]))
			return $this->getAttribute($varName);
		else if ($this->table && $this->table->isCallable($varName)) {
			return $this->table->callRelation($varName,$this->record());
		}

		foreach($this->loadedBehaviors as $behavior) {
			if(method_exists($behavior,$varName)) {
				return call_user_func([$behavior, $varName]);	
			}
		}
	
		return null;
	}

    /**
     * Set a property value dynamically.
     *
     * @param string $varName Property name.
     * @param mixed $value Value to set.
     * @return mixed
     */
	public function __set($varName,$value) {
		return $this->setAttribute($varName,$value);
	}

    /**
     * Convert model to string.
     *
     * @return string Serialized attributes.
     */
	public function __toString() {
		return serialize($this->attributes);
	}

    /**
     * Get the table structure definition.
     *
     * @return array
     */
	public function getStructure() {
		return $this->table->getStructure();
	}

    /**
     * Get the table name.
     *
     * @return string
     */
	public function getTableName() {
		return $this->tableName;
	}

    /**
     * Get the current record's primary key value.
     *
     * @return mixed|null
     */
	public function recordId() {
		if ($this->primaryKeyColumn && $this[$this->primaryKeyColumn]) return $this[$this->primaryKeyColumn];
		return null;
	}

    /**
     * Set model attributes as POST data in Koshkil context.
     *
     * @param string|array $prefix Prefix to strip from keys.
     * @return void
     */
	public function asPost($prefix="") {
		foreach($this->attributes as $attr=>$value) {
			if (is_array($prefix)) {
				foreach($prefix as $prx)
					Koshkil::setOld(str_replace($prx,"",$attr),$this->getAttribute($attr));
			} else
				Koshkil::setOld(str_replace($prefix,"",$attr),$this->getAttribute($attr));
		}
	}

    /**
     * Get the primary key field name.
     *
     * @return string|null
     */
	public function primaryKey() {
		if ($this->primaryKeyColumn) return $this->primaryKeyColumn;
		return null;
	}

    /**
     * Check if the table has a specific attribute.
     *
     * @param string $attribute Attribute name.
     * @return bool
     */
	public function hasAttribute($attribute) {
		return $this->table->hasField($attribute);
	}

    /**
     * Get a date field in international format (YYYY-MM-DD).
     *
     * @param string $field Field name.
     * @return string
     */
	public function internationalDate($field) {
		return $this->attributes[$field];
	}

	/**
	 * Set the table prefix.
	 * 
	 * @param string $prefix Prefix to set.
	 */
	public function setTablePrefix($prefix) {
		$this->tablePrefix=$prefix;	
	}

	/**
	 * Get the table prefix.
	 * 
	 * @return string $prefix Prefix to set.
	 */
	public function getTablePrefix() {
		return $this->tablePrefix;
	}

	/**
	 * Set the table prefix.
	 * 
	 * @param string $prefix Prefix to set.
	 */
	public function setBehaviors($behaviors) {
		$this->behaviors=$behaviors;	
	}

	/**
	 * Get the table prefix.
	 * 
	 * @return string $prefix Prefix to set.
	 */
	public function getBehaviors() {
		return $this->behaviors;
	}
}
