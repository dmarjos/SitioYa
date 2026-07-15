<?php
/**
 * Provides methods for table-level definitions like engine, charset, and collation.
 *
 * This trait allows configuration of MySQL/MariaDB table storage engine,
 * character set, and collation during schema setup.
 */
trait SchemaDefinitionsTrait {
    /**
     * Get the table storage engine.
     *
     * @return string The table engine (e.g., 'InnoDB', 'MyISAM').
     */
    public function getTableEngine() {
        return $this->engine;
    }

    /**
     * Get the table collation.
     *
     * @return string The table collation (e.g., 'utf8mb4_unicode_ci').
     */
    public function getTableCollate() {
        return $this->collate;
    }

    /**
     * Get the table character set.
     *
     * @return string The table charset (e.g., 'utf8mb4').
     */
    public function getTableCharset() {
        return $this->charset;
    }

    /**
     * Set the table collation.
     *
     * @param string $collate Collation name.
     * @return $this
     */
    public function collate($collate) {
        $this->collate = $collate;
        return $this;
    }

    /**
     * Set the table charset.
     *
     * @param string $charset Charset name.
     * @return $this
     */
    public function charset($charset) {
        $this->charset = $charset;
        return $this;
    }
    
    /**
     * Set the table storage engine.
     *
     * @param string $engine Engine name.
     * @return $this
     */
    public function engine($engine) {
        $this->engine = $engine;
        return $this;
    }
}