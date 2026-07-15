<?php
/**
 * Named exceptions classes used within the framework
 */

/**
 * System exception class
 * 
 * Base exception class for system-level errors
 */
class ESysException extends TException {
}

/**
 * Application exception class
 * 
 * Base exception class for application-level errors
 */
class EAppException extends TException {
}

/**
 * Invalid operation exception
 * 
 * Thrown when an invalid operation is attempted
 */
class EInvalidOperation extends ESysException {
}

/**
 * Invalid request exception
 * 
 * Thrown when an invalid HTTP request is made
 */
class EInvalidRequest extends ESysException {
}

/**
 * Template error exception
 * 
 * Thrown when an error occurs in template rendering
 */
class ETemplateError extends ESysException {
}

/**
 * List error exception
 * 
 * Thrown when an error occurs in list operations
 */
class EListError extends ESysException {
}

/**
 * Database error exception
 * 
 * Thrown when a database operation fails
 */
class EDatabaseError extends ESysException {
}

/**
 * Query error exception
 * 
 * Thrown when a database query fails
 */
class EQueryError extends ESysException {
}

/**
 * Dataset error exception
 * 
 * Thrown when an error occurs in dataset operations
 */
class EDatasetError extends ESysException {
}

/**
 * Base exception class for the framework
 * 
 * Extends PHP's Exception class to add additional details property
 */
class TException extends Exception {

	/**
	 * Additional error details.
	 *
	 * @var string
	 */
	public $details = '';

	/**
	 * Constructor
	 * 
	 * @param string $msg Exception message
	 * @param int $errno Error number
	 * @param string $details Additional error details
	 */
	public function __construct($msg, $errno=0, $details='') {
		$this->details = $details;
		parent::__construct($msg, $errno);
	}

	/**
	 * Get formatted error message from exception
	 * 
	 * @param Exception $e The exception to format
	 * @param bool $advanced Whether to show advanced details
	 * @return string Formatted HTML error message
	 */
	static public function getErrorMessage($e,$advanced=false) {
		$msg = "\n".'<exception><pre style="border-left:1px solid #ccc;padding-left:10px;margin:5px 0px">';
		if ($advanced || Config::DEBUG_MODE) {
			$msg .= '[<b style="color:#c00">'.get_class($e).($e instanceof EPHPError ? ': '.(array_key_exists($e->errno, $e->types) ? $e->types[$e->errno] : 'Unknown') : '').'</b>]<br />';
		}
		$msg .= $e->getMessage();
		if ($advanced || Config::DEBUG_MODE) {
			$msg .= $e instanceof EPHPError ? '<br />#in '.$e->errfile.' ('.$e->errline.')' : '<br />#in '.$e->getFile().' ('.$e->getLine().')';
			if ($e instanceof TException) { $msg .= '<pre style="padding:5px;margin:0px;display:block">'.$e->details."</pre>"; }
      		$msg .= '<pre style="padding:0px;margin:0px;display:block">'.htmlspecialchars($e->getTraceAsString())."</pre>";
    	}
    	return $msg.'</pre></exception>';
	}
}

/**
 * PHP error exception class
 * 
 * Translates PHP errors to exceptions that can be handled with the
 * global exception handler in the framework
 */
class EPHPError extends ESysException {
	/**
	 * PHP error type names mapping.
	 *
	 * @var array
	 */
	public $types = array(
		E_ERROR           => "Error",
		E_WARNING         => "Warning",
		E_PARSE           => "Parsing Error",
		E_NOTICE          => "Notice",
		E_CORE_ERROR      => "Core Error",
		E_CORE_WARNING    => "Core Warning",
		E_COMPILE_ERROR   => "Compile Error",
		E_COMPILE_WARNING => "Compile Warning",
		E_USER_ERROR      => "User Error",
		E_USER_WARNING    => "User Warning",
		E_USER_NOTICE     => "User Notice",
		E_STRICT          => "Runtime Notice"
	);

	/**
	 * Error number.
	 *
	 * @var int
	 */
	public $errno;

	/**
	 * Error message string.
	 *
	 * @var string
	 */
	public $errstr;

	/**
	 * File where error occurred.
	 *
	 * @var string
	 */
	public $errfile;

	/**
	 * Line number where error occurred.
	 *
	 * @var int
	 */
	public $errline;

	/**
	 * Constructor
	 * 
	 * @param int $errno Error number
	 * @param string $errstr Error message
	 * @param string $errfile File where error occurred
	 * @param int $errline Line number where error occurred
	 */
	public function __construct($errno, $errstr, $errfile, $errline) {
		$this->errfile = $errfile;
		$this->errline = $errline;
		$this->errno = $errno;
		$this->errstr = $errstr;
		parent::__construct($errstr, $errno);
	}
}
