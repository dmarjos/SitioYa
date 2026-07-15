<?php
/**
 * Provides methods for managing table columns in schema definitions.
 *
 * This trait offers functionality to check for field existence and add new columns
 * to a table structure during migrations or schema setup.
 */
trait SchemaColumnsTrait {

    /**
     * Check if a field exists in the table structure.
     *
     * @param string $fieldName Name of the field to check.
     * @return bool True if the field exists, false otherwise.
     */
    public function hasField($fieldName) {
        if (!isset($this->structure['fields']) || !is_array($this->structure['fields']) || empty($this->structure) || empty($this->structure['fields']))  {
            return false;
        }
        return isset($this->structure['fields'][$fieldName]);
    }

    /**
     * Add a new column to the table structure.
     *
     * @param string $columnName Name of the column to add.
     * @param string $type SQL data type (e.g., 'int', 'varchar', 'enum').
     * @param array $options Column options including length, null, default, extra, CHARACTER SET, COLLATE.
     * @return $this
     */
    public function addColumn($columnName, $type, $options = []) {

        $extra = [];
        $colDefinition = [
            'type' => $type,
        ];

        if (isset($options['CHARACTER SET'])) {
            $extra[] = "CHARACTER SET " . $options['CHARACTER SET'];
        }
        if (isset($options['COLLATE'])) {
            $extra[] = "COLLATE " . $options['COLLATE'];
        }

        if (isset($options['null']) && !$options['null']) {
            $extra[] = "NOT NULL";
        } else {
            $extra[] = "NULL";
        }

        if (isset($options['extra']) && strpos($options['extra'], 'AUTO_INCREMENT') !== false) {
            $extra[] = "AUTO_INCREMENT";
            $options['extra'] = str_replace('AUTO_INCREMENT', '', $options['extra']);
        }

        if ((!isset($options['default']) || is_null($options['default'])) && isset($options['null']) && $options['null'] === true) {
            $extra[] = "DEFAULT NULL";
        } else if (!is_null($options['default'])) {
            $extra[] = "DEFAULT '" . $options['default'] . "'";
        }
        
        if ($type == 'enum' && isset($options['values'])) {
            $length = "'" . implode("', '", $options['values']) . "'";
            $colDefinition['length'] = $length;
        } else if (isset($options['length'])) {
            $colDefinition["length"] = $options['length'];
        }

        if (isset($options['extra'])) {
            $extra[] = $options['extra'];
        } 
        if ($extra) {
            $colDefinition["extra"] = implode(" ", $extra);
        }

        $this->structure['fields'][$columnName] = $colDefinition;
        return $this;
    }
    
}