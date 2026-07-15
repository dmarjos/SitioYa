<?php
Koshkil::uses('sys.db.model');
Koshkil::usesModel('sessions');

/**
 * Database-backed session handler.
 *
 * Implements SessionHandlerInterface to store PHP sessions in a database
 * using the sessions model. Handles session lifecycle including read, write,
 * destroy, and garbage collection operations.
 */
class DatabaseSession implements SessionHandlerInterface
{

    /**
     * Number of seconds to mark the session as expired
     *
     * @var int
     */
    protected $_timeout;
    
    /**
     * Constructor.
     *
     * Initializes the session handler and sets the timeout from PHP ini settings.
     *
     * @param array $config Configuration options (currently unused).
     * @return void
     */
    public function __construct(array $config = [])
    {
        $this->_timeout = (int)ini_get('session.gc_maxlifetime');
    }

    /**
     * Set the session timeout value.
     *
     * @param int $timeout Timeout duration in seconds.
     * @return $this
     */
    public function setTimeout($timeout)
    {
        $this->_timeout = $timeout;

        return $this;
    }

    /**
     * Open the session handler.
     *
     * Called when the session is opened. No specific action required for database sessions.
     *
     * @param string $savePath Path where sessions are stored (unused).
     * @param string $name Session name (unused).
     * @return bool Always returns true.
     */
    public function open($savePath, $name)
    {
        return true;
    }

    /**
     * Close the session handler.
     *
     * Called when the session is closed. No specific action required for database sessions.
     *
     * @return bool Always returns true.
     */
    public function close()
    {
        return true;
    }

    /**
     * Read session data from the database.
     *
     * @param string|int $id Session ID.
     * @return string Session data or empty string if session doesn't exist.
     */
    public function read($id)
    {
        $result = TMSessions::where('id',$id)
            ->first();

        if (!$result) {
            return '';
        }

        if (is_string($result->data)) {
            return $result->data;
        }

        $session = stream_get_contents($result->data);

        if ($session === false) {
            return '';
        }

        return $session;
    }

    /**
     * Write session data to the database.
     *
     * Creates a new session record or updates an existing one.
     *
     * @param string|int $id Session ID.
     * @param mixed $data Session data to store.
     * @return bool True on successful write, false otherwise.
     */
    public function write($id, $data)
    {
        if (!$id) {
            return false;
        }
        $expires = time() + $this->_timeout;
        $record = compact('data', 'expires');
        $record["id"] = $id;
        $sessionRecord = TMSessions::where('id',$id)
            ->first();
        if($sessionRecord) {
            $result = $sessionRecord->fill($record)->update();
        } else {
            $result = TMSessions::create($record);
        }

        return (bool)$result;
    }

    /**
     * Destroy a session.
     *
     * Removes the session record from the database.
     *
     * @param string|int $id Session ID.
     * @return bool Always returns true.
     */
    public function destroy($id)
    {
        TMSessions::where('id',$id)->delete();

        return true;
    }

    /**
     * Garbage collection for expired sessions.
     *
     * Removes all session records that have exceeded their expiration time.
     *
     * @param int $maxlifetime Maximum session lifetime in seconds (unused, uses current time instead).
     * @return bool Always returns true.
     */
    public function gc($maxlifetime)
    {
        TMSessions::where('expires','<',time())->delete();
        return true;
    }
}