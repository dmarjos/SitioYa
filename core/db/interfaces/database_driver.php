<?php
/**
 * Interface that all database drivers must implement.
 *
 * Defines the contract for database operations including queries,
 * transactions, and metadata retrieval.
 */
interface DatabaseDriver {

    /**
     * Get the database version string.
     *
     * @return string
     */
    public function version();

    /**
     * Check if a table exists in the database.
     *
     * @param string $tableName Table name to check.
     * @return bool
     */
    public function table_exists($tableName);

    /**
     * Get a list of all tables in the database.
     *
     * @return array
     */
    public function getTables();

    /**
     * Execute a SQL statement.
     *
     * @param string $sql SQL statement to execute.
     * @return mixed
     */
    public function execute($sql);

    /**
     * Fetch a single row from a query.
     *
     * @param string $sql SQL query.
     * @return array|false
     */
    public function getRow($sql);

    /**
     * Fetch the next record from a result set.
     *
     * @param mixed $res Result set resource.
     * @return array|false
     */
    public function getNextRecord($res);

    /**
     * Escape a string for safe use in queries.
     *
     * @param string $str String to escape.
     * @return string
     */
    public function escape($str);

    /**
     * Close the database connection.
     *
     * @return void
     */
    public function close();

    /**
     * Get the last inserted auto-increment ID.
     *
     * @return int|string
     */
    public function lastInsertId();

    /**
     * Insert a record into a table.
     *
     * @param string $table Table name.
     * @param array $data Associative array of column => value.
     * @return int|string Last insert ID.
     */
    public function insert($table, $data);

    /**
     * Update records in a table.
     *
     * @param string $table Table name.
     * @param array $data Associative array of column => value.
     * @param bool|array $condition WHERE conditions.
     * @return bool
     */
    public function update($table, $data,$condition=false);

    /**
     * Delete records from a table.
     *
     * @param string $table Table name.
     * @param array|string $condition WHERE conditions.
     * @return bool
     */
    public function delete($table, $condition);

    /**
     * Execute a query and return all records.
     *
     * @param string $query SQL query.
     * @param string|null $asClass Optional class name to hydrate results into.
     * @return array Result set with 'data' and 'records' keys.
     */
    public function getRecords($query, $asClass = null);

    /**
     * Execute multiple SQL statements within a transaction.
     *
     * @param array $sqls Array of SQL statements.
     * @return bool
     */
    public function performTransaction(array $sqls);
   
}