<?php
/**
 * Thin facade for obtaining database connections.
 *
 * Centralizes the call to `DatabaseFactory` so other parts of the framework
 * only need to reference `DatabaseConnection::connect()`.
 */
class DatabaseConnection {

    /**
     * Create or retrieve a database connection by name.
     *
     * @param string $connectionName Connection config prefix (e.g. `Database.master`).
     * @return mixed Database connection instance.
     */
    public static function connect($connectionName)
    {
        // Delegate to DatabaseFactory to centralize driver selection
        Koshkil::Uses('sys.db.DatabaseFactory');
        return DatabaseFactory::create($connectionName);
    }

}