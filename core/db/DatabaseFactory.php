<?php
/**
 * Factory that instantiates the configured database driver class.
 *
 * Reads configuration values from `Configure` and attempts to instantiate
 * a PDO-based driver first, falling back to legacy drivers if PDO is not
 * available for the requested database.
 */
class DatabaseFactory {

    /**
     * Create a database driver instance based on configuration.
     *
     * @param string $connectionName Connection configuration prefix.
     * @return mixed
     * @throws Exception If the driver configuration is missing.
     */
    public static function create($connectionName) {
        $driver = Configure::read("{$connectionName}.Driver");
        $host = Configure::read("{$connectionName}.Host");
        $dbName = Configure::read("{$connectionName}.Name");
        $userName = Configure::read("{$connectionName}.User");
        $password = Configure::read("{$connectionName}.Password");

        $port = Configure::read("{$connectionName}.Port");
        $charset = Configure::read("{$connectionName}.Charset");

        if (!$driver) {
            throw new Exception("Database driver not configured for {$connectionName}");
        }

        $driver = strtolower($driver);

        // Try PDO driver first
        Koshkil::Uses("sys.db.drivers.pdo." . $driver);
        $className = "TDBPDO_" . ucwords($driver);
        try {
            if ($driver === 'sqlite') {
                // For sqlite the "Name" holds the path
                return new $className($dbName, $userName, $password, $host, $port, $charset);
            }
            return new $className($host, $userName, $password, $dbName, $port, $charset);
        } catch (EPDONotAvailable $e) {
            // Fallback to non-PDO driver
            Koshkil::Uses("sys.db.drivers." . $driver);
            $className = "TDB_" . ucwords($driver);
            if ($driver === 'sqlite') {
                return new $className($dbName, $userName, $password, $host);
            }
            return new $className($host, $userName, $password, $dbName, $port);
        }
    }
}
