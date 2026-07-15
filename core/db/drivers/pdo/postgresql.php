<?php
Koshkil::Uses("sys.exceptions.Handler");
Koshkil::Uses("sys.db.interfaces.database_driver");

/**
 * PDO PostgreSQL driver implementation.
 *
 * Provides a thin wrapper around PDO for PostgreSQL-specific helpers.
 */
class TDBPDO_Postgresql implements DatabaseDriver {

    /**
     * PDO connection handler.
     *
     * @var PDO|null
     */
    private $handler = null;

    /**
     * Enable debug mode.
     *
     * @var bool
     */
    public $debug = false;

	/**
	 * Create a PDO PostgreSQL connection.
	 *
	 * @param string $host Database hostname.
	 * @param string $user Username.
	 * @param string $pass Password.
	 * @param string $name Database name.
	 * @param int $port Port number (default: 5432).
	 * @param string|null $charset Character set.
	 * @throws EPDONotAvailable If PDO PostgreSQL driver is not available.
	 * @throws PDOException On connection failure.
	 */
    public function __construct($host, $user, $pass, $name, $port = 5432, $charset = null) {
        try {
            $dsn = "pgsql:host={$host};port={$port};dbname={$name}";
            $this->handler = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            if ($charset) {
                $this->handler->exec("SET NAMES '{$charset}'");
            }
        } catch (PDOException $e) {
            $message = $e->getMessage();
            if (stripos($message, 'could not find driver') !== false) {
                throw new EPDONotAvailable('PostgreSQL PDO Driver not found');
            }
            throw $e;
        }
    }

	/**
	 * Return client version information.
	 *
	 * @return string Version identifier.
	 */
    public function version() {
        return $this->handler->getAttribute(PDO::ATTR_CLIENT_VERSION) ?: 'PDO PostgreSQL';
    }

	/**
	 * Check if a table exists in the database.
	 *
	 * @param string $tableName Name of the table to check.
	 * @return bool True if table exists, false otherwise.
	 */
    public function table_exists($tableName) {
        $stmt = $this->handler->prepare("SELECT to_regclass(:t) AS name");
        $stmt->execute(['t' => $tableName]);
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        return !empty($r['name']);
    }

	/**
	 * Get list of all user tables in the database.
	 *
	 * @return array Array of table names.
	 */
    public function getTables() {
        $stmt = $this->handler->query("SELECT tablename FROM pg_tables WHERE schemaname NOT IN ('pg_catalog','information_schema')");
        return $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
    }

	/**
	 * Execute a SQL query.
	 *
	 * @param string $sql SQL query to execute.
	 * @return PDOStatement Result statement.
	 */
    public function execute($sql) {
        return $this->handler->query($sql);
    }

	/**
	 * Execute a query and return the first row.
	 *
	 * @param string $sql SQL query.
	 * @return array|false Associative array of the first row or false.
	 */
    public function getRow($sql) {
        $res = $this->handler->query($sql);
        return $res ? $res->fetch(PDO::FETCH_ASSOC) : false;
    }

	/**
	 * Fetch the next row from a PDOStatement result.
	 *
	 * @param PDOStatement $res Result resource.
	 * @return array|false Associative row or false when no more rows.
	 */
    public function getNextRecord($res) {
        return $res->fetch(PDO::FETCH_ASSOC);
    }

	/**
	 * Escape a string for use in SQL queries.
	 *
	 * @param string $str Input string.
	 * @return string Quoted string safe for SQL.
	 */
    public function escape($str) {
        return $this->handler->quote($str);
    }

	/**
	 * Close the database connection.
	 *
	 * @return void
	 */
    public function close() {
        $this->handler = null;
    }

	/**
	 * Return the last insert ID from the connection.
	 *
	 * @return string Last insert ID.
	 */
    public function lastInsertId() {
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
    public function insert($table, $data) {
        if (!is_array($data)) throw new EDatasetError("No se ha indicado un set de campos y valores");
        $cols = [];
        $placeholders = [];
        foreach ($data as $k => $v) {
            $cols[] = $k;
            $placeholders[] = ":{$k}";
        }
        $sql = "INSERT INTO {$table} (" . implode(',', $cols) . ") VALUES (" . implode(',', $placeholders) . ")";
        $stmt = $this->handler->prepare($sql);
        $stmt->execute($data);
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
    public function update($table, $data, $condition = false) {
        if (!is_array($data)) throw new EDatasetError("No se ha indicado un set de campos y valores");
        $sets = [];
        foreach ($data as $k => $v) {
            $sets[] = "{$k} = :{$k}";
        }
        if (is_array($condition)) $where = "WHERE " . implode(' AND ', $condition);
        elseif ($condition) $where = "WHERE {$condition}";
        else $where = '';
        $sql = "UPDATE {$table} SET " . implode(', ', $sets) . ' ' . $where;
        $stmt = $this->handler->prepare($sql);
        $stmt->execute($data);
    }

	/**
	 * Delete records from a table.
	 *
	 * @param string $table Table name.
	 * @param mixed $condition String or array used to build the WHERE clause.
	 * @return void
	 */
    public function delete($table, $condition) {
        if (is_array($condition)) $where = "WHERE " . implode(' AND ', $condition);
        elseif ($condition) $where = "WHERE {$condition}";
        else $where = '';
        $sql = "DELETE FROM {$table} {$where}";
        $this->handler->query($sql);
    }

	/**
	 * Execute a query and return paginated records structure.
	 *
	 * @param string $query SQL query to execute.
	 * @param string|null $asClass Optional class name to fetch as objects.
	 * @return array|false ['data'=>rows,'records'=>total] or false on failure.
	 */
    public function getRecords($query, $asClass = null) {
        $stmt = $this->handler->query($query);
        if (!$stmt) return false;
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return ['data' => $rows, 'records' => count($rows)];
    }

	/**
	 * Execute a set of SQL queries within a transaction.
	 *
	 * @param array $sqls Array of SQL strings to execute.
	 * @return void
	 * @throws Exception If any query fails, rolls back the transaction.
	 */
    public function performTransaction(array $sqls) {
        $this->handler->beginTransaction();
        try {
            foreach ($sqls as $s) {
                $this->handler->exec($s);
            }
            $this->handler->commit();
        } catch (Exception $e) {
            $this->handler->rollBack();
            throw $e;
        }
    }
}
