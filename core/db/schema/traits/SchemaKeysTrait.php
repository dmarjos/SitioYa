<?php
/**
 * Provides methods for managing keys and indexes in schema definitions.
 *
 * This trait offers functionality to define primary keys, foreign keys,
 * and other indexes on table columns.
 */
trait SchemaKeysTrait {

    /**
     * Define a primary key on the table.
     *
     * @param string $columnName Name of the column to set as primary key.
     * @return $this
     */
    public function primaryKey($columnName) {
        $this->structure['keys'][] = [
            'key_name' => '',
            'primary' => true,
            'fields' => $columnName
        ];
        return $this;
    }

    /**
     * Add a key or index to the table.
     *
     * @param string $keyName Name of the key/index.
     * @param string|array $columns Column name(s) for the key.
     * @param array $options Key options (e.g., foreign, unique, references).
     * @return $this
     */
    public function addKey($keyName, $columns, $options = []) {
        $key =[
            'key_name' => $keyName,
            'primary' => false,
            'fields' => is_array($columns) ? implode(',', $columns) : $columns
        ];
        if ($options && is_array($options)) {
            $key = array_merge($key, $options);
        }
        $this->structure['keys'][] = $key;
        return $this;
    }

}