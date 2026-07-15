<?php
/**
 * Provides methods for defining table relationships in schema definitions.
 *
 * This trait enables models to declare belongsTo, hasMany, and hasOne relationships,
 * and provides methods to access related records through those relationships.
 */
trait SchemaRelationsTrait {

    /**
     * Define a belongsTo relationship with another model.
     *
     * Creates a foreign key column and registers the relationship for later access.
     *
     * @param string $modelName Name of the related model.
     * @param array $options Options including column_name, virtualMethodName, and FK options.
     * @return $this
     * @throws Exception If the referenced model doesn't have an index field defined.
     */
    public function belongsTo($modelName, $options = []) {
        $modelClassName = Koshkil::UsesModel($modelName);
        $modelInstance = new $modelClassName();
        $primaryKey = $modelInstance->getPrimaryKeyColumn();
        if (isset($options['column_name']) && $options['column_name']) {
            $columnName = $options['column_name'];
        } else {
            $columnName = $primaryKey;
        }
        if (!$primaryKey) {
            throw new Exception("Referenced model {$modelName} does not have an index field defined.");
        }
        $this->integer($columnName, 11, true, null);
        $this->addKey("fk_{$this->tableName}_{$primaryKey}", $primaryKey, array_merge(['foreign' => true, 'references' => ['table' => $modelInstance->getTableName(), 'field' => $primaryKey]], $options));
        if (isset($options['virtualMethodName']) && $options['virtualMethodName']) {
            $virtualMethodName = $options['virtualMethodName'];
        } else {
            $tableName = preg_replace('/^TM/si', '', $modelClassName);
            $tableNameWords = array_map('strtolower', explode('_', Inflector::deCamelize($tableName)));
            $tableNameWords[count($tableNameWords) - 1] = Inflector::singularize($tableNameWords[count($tableNameWords) - 1]);
            $virtualMethodName = implode("_", $tableNameWords);
        }
        $this->belongsTo[$virtualMethodName] = ['model' => $modelName, 'foreignKey' => $primaryKey, 'column' => $columnName];
        return $this;
    }

    /**
     * Define a hasMany relationship with another model.
     *
     * Registers the relationship for querying multiple related records.
     *
     * @param string $modelName Name of the related model.
     * @param array $options Options including column_name and virtualMethodName.
     * @return $this
     * @throws Exception If the referenced model doesn't have an index field defined.
     */
    public function hasMany($modelName, $options = []) {
        $modelClassName = Koshkil::UsesModel($modelName);
        $modelInstance = new $modelClassName();
        $primaryKey = $modelInstance->getPrimaryKeyColumn();
        if (!$primaryKey) {
            throw new Exception("Referenced model {$modelName} does not have an index field defined.");
        }
        /*
        if (isset($options['columnName']) && $options['columnName']) {
            $columnName = $options['columnName'];
        } else {
            $columnName = $primaryKey;
        }
        $this->integer($columnName, 11, true, null);
        */

        if (isset($options['foreignKey']) && $options['foreignKey']) {
            $foreignKey = $options['foreignKey'];
        } else {
            $foreignKey = $primaryKey;
        }
        if (isset($options['virtualMethodName']) && $options['virtualMethodName']) {
            $virtualMethodName = $options['virtualMethodName'];
        } else {
            $virtualMethodName = strtolower(Inflector::deCamelize($modelName));
        }
        $relationDefinition = ['model' => $modelName, 'foreignKey' => $foreignKey];
        if (isset($options['orderBy']) && $options['orderBy']) {
            $relationDefinition['orderBy'] = $options['orderBy'];
        }
        if (isset($options['where']) && $options['where']) {
            $relationDefinition['where'] = $options['where'];
        }  
        $this->hasMany[$virtualMethodName] = $relationDefinition;
        return $this;
    }

    /**
     * Define a hasOne relationship with another model.
     *
     * Registers the relationship for querying a single related record.
     *
     * @param string $modelName Name of the related model.
     * @param array $options Options including column_name and virtualMethodName.
     * @return $this
     * @throws Exception If the referenced model doesn't have an index field defined.
     */
    public function hasOne($modelName, $options = []) {
        $modelClassName = Koshkil::UsesModel($modelName);
        $modelInstance = new $modelClassName();
        $primaryKey = $modelInstance->getPrimaryKeyColumn();
        if (!$primaryKey) {
            throw new Exception("Referenced model {$modelName} does not have an index field defined.");
        }
        if (isset($options['columnName']) && $options['columnName']) {
            $columnName = $options['columnName'];
        } else {
            $columnName = $primaryKey;
        }

        $this->integer($columnName, 11, true, null);

        if (isset($options['foreignKey']) && $options['foreignKey']) {
            $foreignKey = $options['foreignKey'];
        } else {
            $foreignKey = $primaryKey;
        }
        if (isset($options['virtualMethodName']) && $options['virtualMethodName']) {
            $virtualMethodName = $options['virtualMethodName'];
        } else {
            $virtualMethodName = strtolower(Inflector::deCamelize($modelName));
        }
        
        $relationDefinition = ['model' => $modelName, 'foreignKey' => $foreignKey, 'column' => $columnName];
        if (isset($options['where']) && $options['where']) {
            $relationDefinition['where'] = $options['where'];
        }
        $this->hasOne[$virtualMethodName] = $relationDefinition;
        return $this;
    }

    /**
     * Check if a method name corresponds to a defined relationship.
     * 
     * @param string $methodName Name of the method to check.
     * @return bool True if the method name matches a relationship, false otherwise.
     */
    public function isCallable($methodName) {
        return isset($this->belongsTo[$methodName]) || isset($this->hasMany[$methodName]) || isset($this->hasOne[$methodName]);
    }

    /**
     * Execute a relationship call and return the related record(s).
     *
     * Uses caching to avoid redundant database queries for the same relationship.
     *
     * @param string $methodName Name of the relationship method.
     * @param array $parameters Parameters containing the lookup values.
     * @return mixed Related record(s) or null if not found.
     */
    public function callRelation($methodName, $parameters) {
        if (isset($this->belongsTo[$methodName])) {
            $relation = $this->belongsTo[$methodName];
            $lookupId = $parameters[$relation['column']];
            if (!isset($this->_cache[$relation['model'] . '_' . $lookupId])) {
                $modelClassName = Koshkil::UsesModel($relation['model']);
                $lookupRecord = $modelClassName::find($lookupId);
                $this->_cache[$relation['model'] . '_' . $lookupId] = $lookupRecord;
            }
            return $this->_cache[$relation['model'] . '_' . $lookupId];
        } else if (isset($this->hasMany[$methodName])) {
            $relation = $this->hasMany[$methodName];
            $lookupId = $parameters[$relation['foreignKey']];
            if (!isset($this->_cache[$relation['model'] . '_' . $lookupId])) {
                $modelClassName = Koshkil::UsesModel($relation['model']);
                $lookupRecords = $modelClassName::where($relation['foreignKey'], $lookupId);
                if (isset($relation['orderBy'])) {
                    foreach ($relation['orderBy'] as $orderByColumn => $orderDirection) {
                        $lookupRecords = $lookupRecords->order($orderByColumn, $orderDirection);
                    }
                }
                if (isset($relation['where'])) {
                    foreach ($relation['where'] as $whereCondition) {
                        $lookupRecords = $lookupRecords->where($whereCondition);
                    }
                }
                $this->_cache[$relation['model'] . '_' . $lookupId] = $lookupRecords->get();
            }
            return $this->_cache[$relation['model'] . '_' . $lookupId];
        } else if (isset($this->hasOne[$methodName])) {
            $relation = $this->hasOne[$methodName];
            $lookupId = $parameters[$relation['column']];
            if (!isset($this->_cache[$relation['model'] . '_' . $lookupId])) {
                $modelClassName = Koshkil::UsesModel($relation['model']);
                $lookupRecord = $modelClassName::where($relation['foreignKey'], $lookupId);
                if (isset($relation['where'])) {
                    foreach ($relation['where'] as $whereCondition) {
                        $lookupRecord = $lookupRecord->where($whereCondition);
                    }
                }
                $lookupRecord = $lookupRecord->first();
                if (!$lookupRecord && isset($options['createAsRequired']) && $options['createAsRequired'] && !$relation['where']) {
                    $lookupRecord = $modelClassName::create([
                        $relation['foreignKey'] => $lookupId
                    ]);
                }
                $this->_cache[$relation['model'] . '_' . $lookupId] = $lookupRecord;
            }
            return $this->_cache[$relation['model'] . '_' . $lookupId];
        }
        return null;
    }

}