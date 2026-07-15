<?php
Koshkil::uses('sys.tools.collection');
Koshkil::uses('sys.tools.utils.stringUtils');
/**
 * Simple configuration storage and access helper.
 *
 * Acts as an in-memory key/value store for runtime configuration values and
 * exposes read/write/merge helpers used by the framework bootstrap and
 * runtime components.
 */
class Configure {

	/**
	 * Configuration data storage.
	 *
	 * @var array
	 */
	private static $config=[];

	/**
	 * Check if a configuration key exists.
	 *
	 * @param string $var Dot/path-style config key.
	 * @return bool True if the key exists, false otherwise.
	 */
	public static function check($var) {
		$_SESSION['config']=self::$config;
		$sessionElement = '$_SESSION[\'config\']' . stringUtils::pathToIndex($var);
		$stringDelimiter = "'\"";
		$elementsPath = preg_match_all("/(\[[\"']([^']*)[\"']\])/si", $sessionElement, $matches);
		$evalToCode="\$value=isset(\$_SESSION['config']".stringUtils::pathToIndex($var).")?\$_SESSION['config']".stringUtils::pathToIndex($var).':null';
        extract(EvalCode::_eval($evalToCode));
        $retVal=!is_null($value)?true:false;
		return $retVal;
	}


	/**
	 * Read a configuration value by key.
	 *
	 * @param string $var Dot/path-style config key.
	 * @param mixed $defaultValue Default if key not present.
	 * @return mixed Config value or default.
	 */
	public static function read($var, $defaultValue=null) {
		$_SESSION['config']=self::$config;
		$sessionElement = '$_SESSION[\'config\']' . stringUtils::pathToIndex($var);
		$stringDelimiter = "'\"";
		$elementsPath = preg_match_all("/(\[[']([^']*)[']\])/si", $sessionElement, $matches);
		
		$evalToCode="\$value=isset(\$_SESSION['config']".stringUtils::pathToIndex($var).")?\$_SESSION['config']".stringUtils::pathToIndex($var).':null';
        extract(EvalCode::_eval($evalToCode));
        $retVal=!is_null($value)?$value:null;
        unset($_SESSION['config']);
		return $retVal??$defaultValue;
	}

	/**
	 * Read and remove a configuration value (consume semantics).
	 *
	 * @param string $var Dot/path-style config key.
	 * @return mixed The consumed value, or null if not present.
	 */
	public static function consume($var) {
		$_SESSION['config']=self::$config;
		$sessionElement = '$_SESSION[\'config\']' . stringUtils::pathToIndex($var);
		$stringDelimiter = "'\"";
		$elementsPath = preg_match_all("/(\[[\"']([^']*)[\"']\])/si", $sessionElement, $matches);
		$evalToCode="\$value=isset(\$_SESSION['config']".stringUtils::pathToIndex($var).")?\$_SESSION['config']".stringUtils::pathToIndex($var).':null';
        extract(EvalCode::_eval($evalToCode));
        $retVal=!is_null($value)?$value:null;
        unset($_SESSION['config']);
		self::write($var, null);
		return $retVal??$defaultValue;
	}

	/**
	 * Remove a configuration value.
	 *
	 * @param string $var Dot/path-style config key.
	 */
	public static function delete($var) {
		self::write($var, null);
	}

	/**
	 * Write or remove a configuration value.
	 *
	 * @param string $var Dot/path-style config key.
	 * @param mixed $val Value to set, or null to remove the key.
	 * @return void
	 */
	public static function write($var,$val) {
		$_SESSION['config']=self::$config;
		$sessionElement = '$_SESSION[\'config\']' . stringUtils::pathToIndex($var);
		$stringDelimiter = "'\"";
		$elementsPath = preg_match_all("/(\[[\"']([^']*)[\"']\])/si", $sessionElement, $matches);
		if (!is_null($val)) {
			EvalCode::_eval("\$_SESSION['config']".stringUtils::pathToIndex($var).'=unserialize('."'".serialize($val)."')");
		} else {
			EvalCode::_eval("unset(\$_SESSION['config']".stringUtils::pathToIndex($var).')');
		}
		self::$config=$_SESSION['config'];
		unset($_SESSION['config']);
	}

	/**
	 * Merge an array of configuration values into the current config.
	 *
	 * @param array $config Associative array of configuration keys/values.
	 * @return void
	 */
	public static function merge($config) {
		if (isset($config) && is_array($config)) {
			self::$config=arrayUtils::deepMerge(self::$config,$config);
		}
    }
}