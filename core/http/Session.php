<?php
Koshkil::uses("sys.tools.support.eval");
Koshkil::uses("sys.tools.utils.stringUtils");
/**
 * Session manager wrapper.
 *
 * Provides a higher-level API over PHP sessions including engine selection,
 * configuration, read/write helpers and lifecycle management.
 */
class Session {

    /**
     * The Session handler instance used as an engine for persisting the session data.
     *
     * @var \SessionHandlerInterface
     */
    protected $_engine;

    /**
     * Indicates whether the sessions has already started
     *
     * @var bool
     */
    protected $_started;

    /**
     * The time in seconds the session will be valid for
     *
     * @var int
     */
    protected $_lifetime;

    /**
     * Whether this session is running under a CLI environment
     *
     * @var bool
     */
    protected $_isCLI = false;

	/**
	 * Create and configure a new Session instance.
	 *
	 * Loads session configuration from config files and initializes the session
	 * handler. Sets security-related ini settings and creates a configured Session instance.
	 *
	 * @return static Configured Session instance.
	 */
	public static function create() {
		Koshkil::loadConfig(['sessions']);
		$sessionConfig = Configure::read('Sessions');
		if ($sessionConfig['defaults'] == 'database') {
			Koshkil::Uses('sys.http.session.DatabaseSession');
		}

        if (!isset($sessionConfig['ini']['session.cookie_secure']) && Koshkil::env('HTTPS') && ini_get('session.cookie_secure') != 1) {
            $sessionConfig['ini']['session.cookie_secure'] = 1;
        }

        if (!isset($sessionConfig['ini']['session.name'])) {
            $sessionConfig['ini']['session.name'] = $sessionConfig['cookie'];
        }

        if (!empty($sessionConfig['handler'])) {
            $sessionConfig['ini']['session.save_handler'] = 'user';
        }

        // In PHP7.2.0+ session.save_handler can't be set to user by the user.
        // https://github.com/php/php-src/commit/a93a51c3bf4ea1638ce0adc4a899cb93531b9f0d
        if (version_compare(PHP_VERSION, '7.2.0', '>=')) {
            unset($sessionConfig['ini']['session.save_handler']);
        }

        if (!isset($sessionConfig['ini']['session.use_strict_mode']) && ini_get('session.use_strict_mode') != 1) {
            $sessionConfig['ini']['session.use_strict_mode'] = 1;
        }

        if (!isset($sessionConfig['ini']['session.cookie_httponly']) && ini_get('session.cookie_httponly') != 1) {
            $sessionConfig['ini']['session.cookie_httponly'] = 1;
        }

		return new static($sessionConfig);
	}

    /**
     * Calls ini_set for each of the keys in `$options` and set them
     * to the respective value in the passed array.
     *
     * ### Example:
     *
     * ```
     * $session->options(['session.use_cookies' => 1]);
     * ```
     *
     * @param array $options Ini options to set.
     * @return void
     * @throws \RuntimeException if any directive could not be set
     */
    public function options(array $options)
    {
        if (session_status() === \PHP_SESSION_ACTIVE || headers_sent()) {
            return;
        }

        foreach ($options as $setting => $value) {
            if (ini_set($setting, (string)$value) === false) {
                throw new RuntimeException(
                    sprintf('Unable to configure the session, setting %s failed.', $setting)
                );
            }
        }
    }

	/**
	 * Constructor.
	 *
	 * Configures the session with provided settings including timeout, cookie name,
	 * cookie path, and session handler. Initializes session engine if configured.
	 *
	 * @param array $config Session configuration options.
	 * @return void
	 */
	public function __construct(array $config = []) {

        if (isset($config['timeout'])) {
            $config['ini']['session.gc_maxlifetime'] = 60 * $config['timeout'];
        }

        if (!empty($config['cookie'])) {
            $config['ini']['session.name'] = $config['cookie'];
        }

        if (!isset($config['ini']['session.cookie_path'])) {
            $cookiePath = empty($config['cookiePath']) ? '/' : $config['cookiePath'];
            $config['ini']['session.cookie_path'] = $cookiePath;
        }

        if (!empty($config['ini']) && is_array($config['ini'])) {
            $this->options($config['ini']);
        }

        if (!empty($config['handler']['engine']) && $config['defaults'] != 'php') {
            $class = $config['handler']['engine'];
            unset($config['handler']['engine']);
            $this->engine($class, $config['handler']);
        }

        $this->_lifetime = (int)ini_get('session.gc_maxlifetime');
        $this->_isCLI = (PHP_SAPI === 'cli' || PHP_SAPI === 'phpdbg');
        session_register_shutdown();
	}

    /**
     * Sets the session handler instance to use for this session.
     * If a string is passed for the first argument, it will be treated as the
     * class name and the second argument will be passed as the first argument
     * in the constructor.
     *
     * If an instance of a SessionHandlerInterface is provided as the first argument,
     * the handler will be set to it.
     *
     * If no arguments are passed it will return the currently configured handler instance
     * or null if none exists.
     *
     * @param string|\SessionHandlerInterface|null $class The session handler to use
     * @param array $options the options to pass to the SessionHandler constructor
     * @return \SessionHandlerInterface|null
     * @throws \InvalidArgumentException
     */
    public function engine($class = null, array $options = [])
    {
        if ($class === null) {
            return $this->_engine;
        }
        if ($class instanceof SessionHandlerInterface) {
            return $this->setEngine($class);
        }

		$handler = new $class($options);
        if (!($handler instanceof SessionHandlerInterface)) {
            throw new Exception(
                'The chosen SessionHandler does not implement SessionHandlerInterface, it cannot be used as an engine.'
            );
        }

        return $this->setEngine($handler);
    }

    /**
     * Start the session.
     *
     * Initializes the PHP session if not already started. Handles CLI environments
     * separately. Checks for session timeout and destroys/restarts if needed.
     *
     * @return bool True if session was started successfully.
     * @throws \RuntimeException If session could not be started.
     */
    public function start()
    {
        if ($this->_started) {
            return true;
        }

        if ($this->_isCLI) {
            $_SESSION = [];
            $this->sessionId('cli');

            return $this->_started = true;
        }

        if (session_status() !== \PHP_SESSION_ACTIVE) {
            //$this->destroy();
            if (ini_get('session.use_cookies') && headers_sent($file, $line)) {
                return false;
            }

            if (!session_start()) {
                throw new RuntimeException('Could not start the session');
            }
        }


        $this->_started = true;

        if ($this->_timedOut()) {
            $this->destroy();

            return $this->start();
        }

        return $this->_started;
    }

    /**
     * Set the engine property and update the session handler in PHP.
     *
     * @param \SessionHandlerInterface $handler The handler to set
     * @return \SessionHandlerInterface
     */
    protected function setEngine(SessionHandlerInterface $handler)
    {
        if (!headers_sent() && session_status() !== \PHP_SESSION_ACTIVE) {
            session_set_save_handler($handler, false);
        }

        return $this->_engine = $handler;
    }

    /**
     * Clear all session data.
     *
     * Optionally regenerates the session ID.
     *
     * @param bool $renew If true, session ID will be regenerated. Default is false.
     * @return void
     */
    public function clear($renew = false)
    {
        $_SESSION = [];
        if ($renew) {
            $this->renew();
        }
    }

    /**
     * Returns whether a session exists
     *
     * @return bool
     */
    protected function _hasSession()
    {
        return !ini_get('session.use_cookies')
            || isset($_COOKIE[session_name()])
            || $this->_isCLI
            || (ini_get('session.use_trans_sid') && isset($_GET[session_name()]));
    }

    /**
     * Restart the session.
     *
     * Regenerates the session ID and clears old session cookie.
     *
     * @return void
     */
    public function renew()
    {
        if (!$this->_hasSession() || $this->_isCLI) {
            return;
        }

        $this->start();
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );

        if (session_id() !== '') {
            session_regenerate_id(true);
        }
    }

    /**
     * Check if session has been started.
     *
     * @return bool True if session has been started.
     */
    public function started()
    {
        return $this->_started || session_status() === \PHP_SESSION_ACTIVE;
    }

    /**
     * Destroy the session.
     *
     * Ends the current session and clears all session data.
     *
     * @return void
     */
    public function destroy()
    {
        if ($this->_hasSession() && !$this->started()) {
            $this->start();
        }

        if (!$this->_isCLI && session_status() === \PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        $_SESSION = [];
        $this->_started = false;
    }

    /**
     * Returns true if the session is no longer valid because the last time it was
     * accessed was after the configured timeout.
     *
     * @return bool
     */
    protected function _timedOut()
    {
        $time = $this->read('Config.time');
        $result = false;

        $checkTime = $time !== null && $this->_lifetime > 0;
        if ($checkTime && (time() - (int)$time > $this->_lifetime)) {
            $result = true;
        }

        $this->write('Config.time', time());

        return $result;
    }

	/**
	 * Write a value to the session.
	 *
	 * @param string $var Session variable path (e.g., 'User.id').
	 * @param mixed $val Value to store.
	 * @return void
	 */
	public function write($var,$val) {
        extract(EvalCode::_eval('$_SESSION'.stringUtils::pathToIndex($var).'=unserialize('."'".serialize($val)."')"));
	}
    
	/**
	 * Read a value from the session.
	 *
	 * @param string $var Session variable path (e.g., 'User.id').
	 * @return mixed Value from session or null if not set.
	 */	
    public function read($var) {
        extract(EvalCode::_eval('$value=$_SESSION'.stringUtils::pathToIndex($var)));
        return $value;
	}

	/**
	 * Delete a value from the session.
	 *
	 * @param string $var Session variable path to delete.
	 * @return null
	 */
	public function delete($var) {
        extract(EvalCode::_eval('unset($_SESSION'.stringUtils::pathToIndex($var).')'));
        return null;
	}

	/**
	 * Read and delete a value from the session.
	 *
	 * @param string $var Session variable path.
	 * @return mixed Value from session or null if not set.
	 */
	public function consume($var) {
        $retVal = $this->read($var);
        $this->delete($var);
        return $retVal;
	}

	/**
	 * Check if a session variable exists.
	 *
	 * @param string $var Session variable path to check.
	 * @return bool True if the variable exists.
	 */
	public function check($var) {
        extract(EvalCode::_eval('$value=isset($_SESSION'.stringUtils::pathToIndex($var).')?$_SESSION'.stringUtils::pathToIndex($var).':null'));
        return $value!==null;
	}

	/**
	 * Dump the entire session contents for debugging.
	 *
	 * @return void
	 */
	public function dumpSession() {
		dump_var($_SESSION);
	}
    
    /**
     * Get the current session ID.
     *
     * @return string Current session ID.
     */
    public function sessionId($id = null) {
        if ($id !== null) {
            @session_id($id);
        }
        return session_id();
    }
}