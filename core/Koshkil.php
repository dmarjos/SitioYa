<?php
Koshkil::uses("sys.db.connection");
Koshkil::Uses("sys.exceptions.Handler");
Koshkil::uses("sys.tools.configure");
Koshkil::uses("sys.tools.inflector");
Koshkil::uses("sys.tools.support.eval");
Koshkil::uses("sys.tools.utils.stringUtils");
Koshkil::uses("sys.tools.utils.arrayUtils");
Koshkil::uses("sys.tools.I18n");
Koshkil::uses("sys.tools.i18n_helpers");

/**
 * Core helper class for the Koshkil framework.
 *
 * Provides static helpers for configuration loading, class/resource includes,
 * database access and various URL/path utilities used throughout the application.
 */
class Koshkil {

	/**
	 * Internal configuration cache.
	 *
	 * @var array
	 */
	private static $config=[];

	/**
	 * Reference to the current controller instance.
	 *
	 * @var Controller|null
	 */
	public static $controller;

	/**
	 * Cached POST data.
	 *
	 * @var array
	 */
	private static $postData=[];

	/**
	 * Database connection instance.
	 *
	 * @var TConnection|null
	 */
	public static $db=null;

	/**
	 * Reload the current request by redirecting to `SELF`.
	 *
	 * @return void
	 */
	public static function Reload() {
		header("location:" . Configure::read('SELF'));
		die();
	}	

	/**
	 * Escape a string using the active database connection.
	 *
	 * @param string $string Input string to escape.
	 * @return string Escaped string safe for queries.
	 */
	public static function escape($string) {
		$db = self::getDatabase();
		return $db->escape($string);
	}

	/**
	 * Load a configuration PHP file and merge its $CONFIG into Configure.
	 *
	 * @param string $file Absolute path to the config PHP file.
	 * @return void
	 */
	private static function loadConfigFile($file) {
		require_once($file);
		if (isset($CONFIG)) {
			Configure::merge($CONFIG);
		}
	}

	/**
	 * Load and alias a model class by name, supporting plugin prefixes.
	 *
	 * @param string $modelName Model name or plugin.model format.
	 * @param bool|string $useClassName Optional alias to expose the model as.
	 * @return string The resolved class name or alias.
	 */
	public static function UsesModel($modelName,$useClassName=false) {
		self::uses("sys.db.model");
		self::uses("sys.tools.inflector");
		$plugin="";
		if(strpos($modelName,'.')!==false) {
			@list($plugin,$modelName)=explode(".",$modelName);
		}
		if ($modelName && !$plugin) {
			$ns=[
				'com',
				'Models'
			];
		} else if ((!$modelName && $plugin) || ($modelName && $plugin && !in_array($plugin,PluginsManager::$installedPlugins??[]))) {
			$modelName=$plugin;
			$plugin=null;
			$ns=[
				'com',
				'Models'
			];
		} else {
			$ns=[
				'plugins',
				$plugin,
				'Models'
			];
		}
		$ns[]=$modelName;

		$namespace=implode(".",$ns);
		$altNamespace="sys.models.{$modelName}";
		$className="TModel".Inflector::camelize($modelName);
		if ($useClassName===false) {
			$useClassName="TM".Inflector::camelize($modelName);
		}
		if (class_exists($className) && class_exists($useClassName)) return $useClassName;
		if (class_exists($className) && !class_exists($useClassName)) {
			class_alias($className,$useClassName);
			return $useClassName;
		}
		self::uses($namespace,$altNamespace);
		if ($useClassName!==false) {
			if (class_exists($className) && !class_exists($useClassName)){
				class_alias($className,$useClassName);
				return $useClassName;
			}
		}
		return $className;
	}

	/**
	 * Load and alias a behavior class by name, supporting plugin prefixes.
	 *
	 * @param string $modelName Behavior name or plugin.behavior format.
	 * @param bool|string $useClassName Optional alias to expose the behavior as.
	 * @return string The resolved class name or alias.
	 */
	public static function UsesBehavior($behaviorName,$useClassName=false) {
		self::uses("sys.db.behavior");
		self::uses("sys.tools.inflector");
		$plugin="";
		if(strpos($behaviorName,'.')!==false) {
			@list($plugin,$behaviorName)=explode(".",$behaviorName);
		}
		if ($behaviorName && !$plugin) {
			$ns=[
				'com',
				'Models',
				'Behaviors'
			];
		} else if ((!$behaviorName && $plugin) || ($behaviorName && $plugin && !in_array($plugin,PluginsManager::$installedPlugins??[]))) {
			$behaviorName=$plugin;
			$plugin=null;
			$ns=[
				'com',
				'Models',
				'Behaviors'
			];
		} else {
			$ns=[
				'plugins',
				$plugin,
				'Models',
				'Behaviors'
			];
		}
		$ns[]=Inflector::camelize($behaviorName);

		$namespace=implode(".",$ns);
		$altNamespace="sys.models.behaviors.{$behaviorName}";
		$className=($plugin ? Inflector::camelize($plugin) : "") . Inflector::camelize($behaviorName) . "Behavior";
		if (class_exists($className) && class_exists($useClassName)) return $useClassName;
		if (class_exists($className) && $useClassName && !class_exists($useClassName)) {
			class_alias($className,$useClassName);
			return $useClassName;
		}
		self::uses($namespace,$altNamespace);
		if ($useClassName!==false) {
			if (class_exists($className) && !class_exists($useClassName)){
				class_alias($className,$useClassName);
				return $useClassName;
			}
		}
		return $className;
	}

	/**
	 * Include a PHP file by namespace-like path (e.g. sys.db.connection).
	 *
	 * @param string $namespace Dot-separated pseudo-namespace.
	 * @param mixed $options Additional options or alternative namespace.
	 * @return bool True if the file was included, false otherwise.
	 */
	public static function Uses($namespace,$options="") {
		if(is_array($options)) {
			extract($options);
			$altNamespace=(isset($altNamespace) && $altNamespace)? $altNamespace : null;
		} else {
			$altNamespace=$options;
		}
		$actualPath = isset($actualPath) ? $actualPath : false;
		if (!$actualPath) {
			$components = explode(".", $namespace);
			$environment = $components[0];
	
			$environmentPaths=[
				'sys'=>'core',
				'plugins'=>'plugins',
				'com'=>'src',
			];
			$path = array(
				$environmentPaths[$environment]
			);
			if ($environment=='plugins') {
				$path[]=$components[1].'/src';
				array_shift($components);
			}
			$rest = array_shift($components);
			foreach ($components as $idx=>$pathComponent) {
				$path[] = $pathComponent=='widgets'?ucwords($pathComponent):(($environment=='plugins'&&($idx<count($components)-1))?ucwords($pathComponent):$pathComponent);
			}
			$fileToSeekFor = implode("/", $path);
		} else {
			$fileToSeekFor = implode("/", explode(".", $namespace));
		}

		if (!isset(self::$config['System'])) {
			self::$config['System']=[];
		}
		if (!isset(self::$config['System']['PhysicalPath'])) {
			self::$config['System']['PhysicalPath']=$_SERVER['DOCUMENT_ROOT'];
		}
		$fileName=str_replace("\\","/",self::$config['System']['PhysicalPath']."/".$fileToSeekFor.".php");
		if (file_exists($fileName)) {
			require_once(self::$config['System']['PhysicalPath']."/".$fileToSeekFor.".php");
			if(isset($useClassName)) {
				$className=Inflector::camelize($path[count($path)-1]);
				if (class_exists($className) && !class_exists($useClassName)) {
					class_alias($className,$useClassName);
				}
			}
			return true;
		} else if ($altNamespace) {
			return self::Uses($altNamespace);
		} else {
			return false;
		}
	}

	/**
	 * Load framework configuration files from the config folder.
	 *
	 * @param mixed $configFiles File name or array of configuration file names to load.
	 * @param bool $debug If true, dumps debug information during loading.
	 * @return void
	 */
	public static function loadConfig($configFiles=false,$debug=false) {
		$physicalFolder=realpath(dirname(dirname(__FILE__)));
		if(!isset(self::$config['System'])) {
			self::$config['System']=[];
		}
		if(!isset(self::$config['System']['TempPath'])) {
			self::$config['System']['TempPath']=$physicalFolder.'/tmp';
		}
		if (!Configure::read('System.DefaultController')) {
			Configure::write("System.DefaultController","index");
		}
		Configure::write("LOG_USERS","true");
		Configure::write("System.PhysicalPath",$physicalFolder);
		Configure::write("System.TempPath",$physicalFolder.'/tmp');
		$webPath=str_replace(realpath($_SERVER["DOCUMENT_ROOT"]),'',$physicalFolder);
		Configure::write("Web.Path",$webPath);
		$configFolder=$physicalFolder."/config";

		if ($configFiles===false) {
			$configFiles=[
				"config.php",
				"datasources.php",
				"cache.php",
				"extensions.php", 
				"sessions.php", 
				"rewrite.php",
				"i18n.php"
			];
		}

		if (!is_array($configFiles))
			$configFiles=[$configFiles];

		if ($debug) dump_var($configFiles);

		foreach($configFiles as $configFile) {
			if (file_exists($configFolder."/{$configFile}")) {
				self::loadConfigFile($configFolder."/{$configFile}");
			}
			if (!$_SERVER["SERVER_NAME"] && file_exists($configFolder."/domains/cli/{$configFile}")) {
				self::loadConfigFile($configFolder."/domains/cli/{$configFile}");
			} else if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}/{$configFile}")) {
				self::loadConfigFile($configFolder."/domains/{$_SERVER["SERVER_NAME"]}/{$configFile}");
			} else if (file_exists($configFolder."/domains/".$_SERVER["SERVER_NAME"]."/{$configFile}.php")) {
				self::loadConfigFile($configFolder."/domains/".$_SERVER["SERVER_NAME"]."/{$configFile}.php");
			} else if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.{$configFile}")) {
				self::loadConfigFile($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.{$configFile}");
			} else if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.php") && $configFile=="config.php") {
				self::loadConfigFile($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.php");
			}
		}
	}

	/**
	 * Dump the internal configuration and (optionally) halt execution.
	 *
	 * @param bool $die Whether to terminate execution after dumping.
	 * @return void
	 */
	public static function dumpConfig($die = true) {
		dump_var([self::$page, self::$config], $die);
	}

	/**
	 * Redirect to a given application URL (resolves via `getLink`).
	 *
	 * @param string $url Relative or absolute URL to redirect to.
	 * @return void
	 */
	public static function redirect($url) {
		$redirectTo = self::getLink($url);
		header("location:" . $redirectTo);
		die();
	}

	/**
	 * Build a web-accessible link from an internal path, applying Web.Path.
	 *
	 * @param string $path Internal path or absolute URL.
	 * @return string Fully resolved URL.
	 */
	public static function getLink($path) {
		$path_info = parse_url($path);
		if (isset($path_info["scheme"]) && isset($path_info["host"]))
			return $path;
		$retVal = "";
		if (substr($path, 0, 1) != "/") {
			$path = "/" . $path;
		}
		$retVal = Configure::read("Web.Path") . $path;

		$retVal = str_replace("\\", "/", $retVal);
		$retVal = str_replace("//", "/", $retVal);
		$retVal = str_replace("/index.php//", "/", $retVal);
		$retVal = str_replace("/index.php/index.php/", "/", $retVal);
		//if (!preg_match("/(jpg|js|css|png|gif)/si",$retVal))
		//$retVal=str_replace("-","_",$retVal);

		$doubleBaseDir = Configure::read("System.BaseFolder")??'' . Configure::read("System.BaseFolder")??'';
		$retVal = str_replace($doubleBaseDir, Configure::read("System.BaseFolder")??'', $retVal);
		if(strpos($retVal,'?')===false) {
			$retVal.='?';
		}
		list($url,$qs)=explode("?",$retVal);
		if (substr($url,-4)=='.php') $url=substr($url,0,-4);
		$retVal=$url.($qs?"?".$qs:"");
		return $retVal;
	}

	/**
	 * Resolve a path into the application's web or physical filesystem path.
	 *
	 * @param string $path Internal path to resolve.
	 * @param bool $physical If true, return the filesystem path instead of web path.
	 * @return string Resolved path.
	 */
	public static function getPath($path,$physical=false) {
		$path_info = parse_url($path);
		if (isset($path_info["scheme"]) && isset($path_info["host"])) {
			return $path;
		}
		$retVal = "";
		if (substr($path, 0, 1) != "/")
			$path = "/" . $path;

		$retVal = Configure::read("Web.Path") . $path;

		$retVal = str_replace("\\", "/", $retVal);
		$retVal = str_replace("//", "/", $retVal);
		$retVal = str_replace("/index.php//", "/index.php/", $retVal);
		$retVal = str_replace("/index.php/index.php/", "/index.php/", $retVal);
		$retVal = str_replace("/index.php", "", $retVal);
		//if (!preg_match("/(jpg|js|css|png|gif)/si",$retVal))
		//$retVal=str_replace("-","_",$retVal);

		$doubleBaseDir = Configure::read("System.BaseFolder") . Configure::read("System.BaseFolder");
		$retVal = str_replace($doubleBaseDir, Configure::read("System.BaseFolder")??'', $retVal);
		return ($physical?str_replace('\\','/',Configure::read('System.PhysicalPath')):'').$retVal;
	}

	/**
	 * Return a connected database instance for the given prefix.
	 *
	 * @param string $prefix Connection prefix configured in datasources (default: "master").
	 * @return mixed Database connection instance.
	 */
	public static function getDatabase($prefix = "master") {

		if (self::$db!==null) return self::$db;
		if ($prefix)
			$prefix = strtolower($prefix);

		$dbConfig='Database.'.$prefix;
		self::$db=DatabaseConnection::connect($dbConfig);
		return self::$db;
	}

	/**
	 * Return a link to a theme resource.
	 *
	 * @param string $path Resource path inside the theme.
	 * @param string $theme Optional theme name (defaults to configured theme).
	 * @return string URL to the theme resource.
	 */
	public static function getThemePath($path,$theme="") {
		if (substr($path, 0, 1) != "/")
			$path = "/" . $path;
		$thePath = self::getLink('/themes/' . (!empty($theme)?$theme:Configure::read('Templates.Theme')) . $path);
		return $thePath;
	}

	/**
	 * Resolve the filesystem path for the templates directory for a given plugin/theme.
	 *
	 * @param string $templateFolder Template folder name or special tokens like 'MAIN'/'GLOBAL'.
	 * @param string|null $plugin Plugin name (if templates are provided by a plugin).
	 * @param bool $ignorePlugin When true, do not use plugin-specific paths.
	 * @return string Filesystem path to the templates directory.
	 */
	public static function getTemplatesPath($templateFolder="",$plugin=null, $ignorePlugin = false) {
		if($templateFolder!==false) {
			$templateFolder=$templateFolder?:Configure::read('Templates.folder');
		} else {
			$templateFolder="";
		}
        $baseDir=Configure::read("System.BaseFolder");
        $route=Route::get();
        $theme=Configure::read("Templates.Theme",'default');
		if ($ignorePlugin || (!$plugin && (!$route['plugin'] || in_array($templateFolder,['MAIN','GLOBAL'])))) {
            $templatesBaseDir=$_SERVER["DOCUMENT_ROOT"].$baseDir."/webroot/themes/{$theme}/templates";
			if ($templateFolder==='GLOBAL') {
				$templatesBaseDir.='/'.Configure::read('Templates.folder');
			}
			if(in_array($templateFolder,['MAIN','GLOBAL'])) {
				$templateFolder="";
			}
		} else if ($plugin) {
            $templatesBaseDir=$_SERVER["DOCUMENT_ROOT"].$baseDir."/plugins/{$plugin}/webroot/templates";
		} else if ($route['plugin']) {
            $templatesBaseDir=$_SERVER["DOCUMENT_ROOT"].$baseDir."/plugins/{$route['plugin']}/webroot/templates";
		}
        $themeTemplateDir=$templatesBaseDir.($templateFolder!=""?"/":"").$templateFolder;
        if (file_exists($themeTemplateDir)){
            $templatesBaseDir=$themeTemplateDir;
        }
        $templatesBaseDir=str_replace("//","/",$templatesBaseDir);
		return $templatesBaseDir;
	}


	/**
	 * Persist current `$_POST` data into an internal store for later retrieval.
	 *
	 * @return void
	 */
	public static function savePostData() {
		if($_POST && is_array($_POST) && !empty($_POST)) {
			foreach($_POST as $key=>$val) {
				self::$postData[$key]=$val;
			}
		}
	}

	/**
	 * Set a single persisted POST field value.
	 *
	 * @param string $field Field name.
	 * @param mixed $value Value to store.
	 * @return void
	 */
	public static function setOld($field,$value) {
		self::$postData[$field]=$value;
	}

	/**
	 * Clear any persisted POST data and flash/error messages.
	 *
	 * @return void
	 */
	public static function clearPostData() {
		self::$postData=[];
		Configure::write('flash_message',null);
		Configure::write('error_message',null);
	}

	/**
	 * Check whether an error flag is set for a given variable.
	 *
	 * @param string $variable Variable name.
	 * @return mixed Error flag value from Configure.
	 */
	public static function hasError($variable) {
		return Configure::read("ERROR_{$variable}");
	}

	/**
	 * Set an error flag for a variable, optionally forcing it true.
	 *
	 * @param string $variable Variable name.
	 * @param bool $force When true, force the error flag to true.
	 * @return void
	 */
	public static function setError($variable,$force=false) {
		if ($force===true) {
			Configure::write("ERROR_{$variable}",true); return;
		}
		Configure::write("ERROR_{$variable}",false);
		if (isset($_POST[$variable]) && empty($_POST[$variable])) {
			Configure::write("ERROR_{$variable}",true);
		}
	}

	/**
	 * Retrieve a previously persisted POST value or a default.
	 * Supports index and value queries using `|` and `@` notation respectively.
	 *
	 * @param string $key Field key, may include '|index' or '@value' modifiers.
	 * @param mixed $default Default to return when no value is available.
	 * @return mixed Persisted value or default/null.
	 */
	public static function old($key,$default=false) {
		$index=null;
		$value=null;
		$_key=null;

		if(strpos($key,'|')!==false) {
			list($key,$index)=explode("|",$key);
		} 
		if(strpos($key,'@')!==false) {
			list($value,$key)=@explode("@",$key);
		}
		if (is_null($key) && !is_null($value)) {
			$key=$value;
			$value=null;
		}

		if (!isset(self::$postData[$key]) && $default!==false/*!empty($default)*/)
			return $default;

		if (isset(self::$postData[$key]) && is_array(self::$postData[$key])) {
			if (!is_null($index)){
				return self::$postData[$key][$index];
			}
			if (!is_null($value))
				return in_array($value,self::$postData[$key])?'1':'0';
		} else {
			if (!is_null($index)){
				if ($default!==false) return $default;
				return "";
			}
		}

		return isset(self::$postData[$key])?self::$postData[$key]:null;
	}

    /**
     * Gets an environment variable from available sources, and provides emulation
     * for unsupported or inconsistent environment variables (i.e. DOCUMENT_ROOT on
     * IIS, or SCRIPT_NAME in CGI mode). Also exposes some additional custom
     * environment information.
     *
     * @param string $key Environment variable name.
     * @param string|bool|null $default Specify a default value in case the environment variable is not defined.
     * @return string|bool|null Environment variable setting.
     * @link https://book.cakephp.org/3/en/core-libraries/global-constants-and-functions.html#env
     */
	/**
	 * Retrieve environment information with compatibility fixes for different SAPIs.
	 *
	 * @param string $key Environment variable name.
	 * @param mixed $default Default value to return if not set.
	 * @return mixed
	 */
	public static function env($key, $default = null)
	{
        if ($key === 'HTTPS') {
            if (isset($_SERVER['HTTPS'])) {
                return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
            }

            return (strpos((string)self::env('SCRIPT_URI'), 'https://') === 0);
        }

        if ($key === 'SCRIPT_NAME' && env('CGI_MODE') && isset($_ENV['SCRIPT_URL'])) {
            $key = 'SCRIPT_URL';
        }

        $val = null;
        if (isset($_SERVER[$key])) {
            $val = $_SERVER[$key];
        } elseif (isset($_ENV[$key])) {
            $val = $_ENV[$key];
        } elseif (getenv($key) !== false) {
            $val = getenv($key);
        }

        if ($key === 'REMOTE_ADDR' && $val === self::env('SERVER_ADDR')) {
            $addr = self::env('HTTP_PC_REMOTE_ADDR');
            if ($addr !== null) {
                $val = $addr;
            }
        }

        if ($val !== null) {
            return $val;
        }

        switch ($key) {
            case 'DOCUMENT_ROOT':
                $name = self::env('SCRIPT_NAME');
                $filename = self::env('SCRIPT_FILENAME');
                $offset = 0;
                if (!strpos($name, '.php')) {
                    $offset = 4;
                }

                return substr($filename, 0, -(strlen($name) + $offset));
            case 'PHP_SELF':
                return str_replace(self::env('DOCUMENT_ROOT'), '', self::env('SCRIPT_FILENAME'));
            case 'CGI_MODE':
                return (PHP_SAPI === 'cgi');
        }

        return $default;
    }

}

/**
 * Debug helper that dumps a variable and optionally halts execution.
 *
 * This is a lightweight helper used across the codebase to inspect values
 * during development. It prints a readable representation and stops execution
 * when `$die` is true.
 *
 * @param mixed $var Variable to dump.
 * @param bool $die Whether to stop execution after dumping (default: true).
 * @return void
 */
function dump_var($var,$die=true) {
	$debug=debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT);
	echo "<pre>";
	if (is_object($var)) {
		$methods=get_class_methods($var);
		if ($methods) {
			var_dump($methods);
			echo "</pre><hr/><pre>";
		}
	}
	var_dump($var);
	echo "</pre>";
	if ($die) die();
}

ini_set('display_errors',0);
Koshkil::loadConfig();

Koshkil::Uses("sys.tools.koshkil_log");
$errorReporting=Configure::read('Error.Reporting');
error_reporting($errorReporting);
if (!defined('IS_CLI')) {
	Koshkil::Uses('sys.exceptions.ExceptionRenderer');
	ExceptionRenderer::initExceptionRenderer();
}