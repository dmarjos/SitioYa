<?php
/**
 * Provides shorthand methods for common SQL column types in schema definitions.
 *
 * This trait offers convenient methods to define various SQL data types
 * such as integers, strings, dates, and more with sensible defaults.
 */
trait SchemaColumnTypesTrait {

    /**
     * Get the name of the primary key column.
     * 
     * @return string|null Name of the primary key column or null if not set.
     */
    public function getPrimaryKeyColumn() {
        return $this->primaryKey;
    }

    /**
     * Add an auto-incrementing primary key column.
     *
     * @param string $columnName Name of the ID column.
     * @param array $options Additional options for the column.
     * @return $this
     */
    public function id($columnName, $options = []) {
        $this->integer($columnName, 11, false, null, ['extra' => 'AUTO_INCREMENT'] + $options);
        $this->primaryKey = $columnName;
        return $this->primaryKey($columnName);
    }

    /**
     * Add a CHAR column.
     *
     * @param string $columnName Name of the column.
     * @param int $length Maximum character length.
     * @param bool $null Whether the column can be null.
     * @param string|null $default Default value.
     * @param string|null $collate Collation setting.
     * @param array $options Additional options.
     * @return $this
     */
    public function char($columnName, $length, $null = true, $default = null, $collate = null, $options = []) {
        $collation = null;
        if ($collate) {
            $collation = "COLLATE {$collate}";
        }
        if (isset($options['extra']) && strpos($options['extra'], 'COLLATE') === false && $collation) {
            $options['extra'] = "{$collation}" . ($options['extra'] ? " " . $options['extra'] : "");
        }
        return $this->addColumn($columnName, 'char', array_merge(['length' => $length, 'null' => $null, 'default' => $default], $options));
    }    
    
    /**
     * Add a VARCHAR column.
     *
     * @param string $columnName Name of the column.
     * @param int $length Maximum character length.
     * @param bool $null Whether the column can be null.
     * @param string|null $default Default value.
     * @param string|null $collate Collation setting.
     * @param array $options Additional options.
     * @return $this
     */
    public function varchar($columnName, $length, $null = true, $default = null, $collate = null, $options = []) {
        $collation = null;
        if ($collate) {
            $collation = "COLLATE {$collate}";
        }
        if (isset($options['extra']) && strpos($options['extra'], 'COLLATE') === false && $collation) {
            $options['extra'] = "{$collation}" . ($options['extra'] ? " " . $options['extra'] : "");
        }
        return $this->addColumn($columnName, 'varchar', array_merge(['length' => $length, 'null' => $null, 'default' => $default], $options));
    }    
    
    /**
     * Add an INTEGER column.
     *
     * @param string $columnName Name of the column.
     * @param int $length Display width.
     * @param bool $null Whether the column can be null.
     * @param string|null $default Default value.
     * @param array $options Additional options.
     * @return $this
     */
    public function integer($columnName, $length, $null = true, $default = null, $options = []) {
        return $this->addColumn($columnName, 'int', array_merge(['length' => $length, 'null' => $null, 'default' => $default], $options));
    }

    /**
     * Add a DOUBLE column.
     *
     * @param string $columnName Name of the column.
     * @param bool $null Whether the column can be null.
     * @param string|null $default Default value.
     * @param array $options Additional options.
     * @return $this
     */
    public function double($columnName, $null = true, $default = null, $options = []) {
        return $this->addColumn($columnName, 'double', array_merge(['null' => $null, 'default' => $default], $options));
    }

    /**
     * Add a FLOAT column with precision.
     *
     * @param string $columnName Name of the column.
     * @param int $length Total digits.
     * @param int $decimals Decimal places.
     * @param bool $null Whether the column can be null.
     * @param string|null $default Default value.
     * @param array $options Additional options.
     * @return $this
     */
    public function float($columnName, $length, $decimals, $null = true, $default = null, $options = []) {
        return $this->addColumn($columnName, 'double', array_merge(['length' => "{$length},{$decimals}", 'null' => $null, 'default' => $default], $options));
    }

    /**
     * Add a DECIMAL column with precision.
     *
     * @param string $columnName Name of the column.
     * @param int $length Total digits.
     * @param int $decimals Decimal places.
     * @param bool $null Whether the column can be null.
     * @param string|null $default Default value.
     * @param array $options Additional options.
     * @return $this
     */
    public function decimal($columnName, $length, $decimals, $null = true, $default = null, $options = []) {
        return $this->addColumn($columnName, 'decimal', array_merge(['length' => "{$length},{$decimals}", 'null' => $null, 'default' => $default], $options));
    }

    /**
     * Add a TINYINT column.
     *
     * @param string $columnName Name of the column.
     * @param int $length Display width.
     * @param bool $null Whether the column can be null.
     * @param string|null $default Default value.
     * @param array $options Additional options.
     * @return $this
     */
    public function tinyint($columnName, $length, $null = true, $default = null, $options = []) {
        return $this->addColumn($columnName, 'tinyint', array_merge(['null' => $null, 'default' => $default], $options));
    }

    /**
     * Add an ENUM column with predefined values.
     *
     * @param string $columnName Name of the column.
     * @param array $values Array of allowed values.
     * @param bool $null Whether the column can be null.
     * @param string|null $default Default value.
     * @param array $options Additional options.
     * @return $this
     */
    public function enum($columnName, $values, $null = true, $default = null, $options = []) {
        return $this->addColumn($columnName, 'enum', array_merge(['values' => $values, 'null' => $null, 'default' => $default], $options));
    }

    /**
     * Add a DATETIME column.
     *
     * @param string $columnName Name of the column.
     * @param bool $null Whether the column can be null.
     * @param string|null $default Default value.
     * @param array $options Additional options.
     * @return $this
     */
    public function datetime($columnName, $null = true, $default = null, $options = []) {
        return $this->addColumn($columnName, 'datetime', array_merge(['null' => $null, 'default' => $default], $options));
    }
    
    /**
     * Add a DATE column.
     *
     * @param string $columnName Name of the column.
     * @param bool $null Whether the column can be null.
     * @param string|null $default Default value.
     * @param array $options Additional options.
     * @return $this
     */
    public function date($columnName, $null = true, $default = null, $options = []) {
        return $this->addColumn($columnName, 'date', array_merge(['null' => $null, 'default' => $default], $options));
    }

    /**
     * Add a TEXT column.
     *
     * @param string $columnName Name of the column.
     * @param bool $null Whether the column can be null.
     * @param string|null $default Default value.
     * @param array $options Additional options.
     * @return $this
     */
    public function text($columnName, $null = true, $default = null, $options = []) {
        return $this->addColumn($columnName, 'text', array_merge(['null' => $null, 'default' => $default], $options));
    }
    
    /**
     * Add a LONGTEXT column.
     *
     * @param string $columnName Name of the column.
     * @param bool $null Whether the column can be null.
     * @param string|null $default Default value.
     * @param array $options Additional options.
     * @return $this
     */
    public function longtext($columnName, $null = true, $default = null, $options = []) {
        return $this->addColumn($columnName, 'text', array_merge(['null' => $null, 'default' => $default], $options));
    }
    
    /**
     * Add a BLOB column.
     *
     * @param string $columnName Name of the column.
     * @return $this
     */
    public function blob($columnName) {
        return $this->addColumn($columnName, 'blob', ['null' => true, 'default' => null]);
    }
    
    /**
     * Add a LONGBLOB column.
     *
     * @param string $columnName Name of the column.
     * @return $this
     */
    public function longblob($columnName) {
        return $this->addColumn($columnName, 'blob', ['null' => true, 'default' => null]);
    }

}