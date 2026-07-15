<?php
/**
 * Web elements manager for scripts and styles.
 *
 * Provides utilities to register and manage JavaScript and CSS resources
 * for web pages, including support for minified versions and themed paths.
 */
class WebElements {
	/**
	 * Add a JavaScript file to the page.
	 *
	 * Registers a script for inclusion in the page. Automatically uses minified
	 * versions when available in production mode. Supports both single paths and
	 * arrays of paths.
	 *
	 * @param string|array $path Path to script file or array of paths.
	 * @param bool $forceTop If true, adds script at the beginning. Default is false.
	 * @return void
	 */
	public static function addScript($path, $forceTop = false) {
		$addScript=function($path, $forceTop = false) {
			$baseDir = Configure::read("System.BaseDir")??'';
			if (substr($path, 0, strlen($baseDir)) == $baseDir && $baseDir)
				$path = substr($path, strlen($baseDir));
			//    	if (!isset($_SESSION["usuario"])) return;
			$scripts = Configure::read("scripts");
			if (!is_array($scripts))
				$scripts = [];
			$webPath = Configure::read("Web.Path");
			if (count(explode("://", $path)) == 1){
				$script = $webPath . $path;
				if (substr($script,-3)=='.js' && substr($script,-6)!='.min.js' && !Configure::read('Debug.Javascript')) {
					$path=dirname($script);
					$scriptFile=basename($script,'.js');
					if (file_exists($_SERVER["DOCUMENT_ROOT"].$path."/".$scriptFile.'.min.js')) {
						$script=$path."/".$scriptFile.'.min.js';
					}
				}
			}else
				$script = $path;
	
			if (!in_array($script, $scripts)) {
				if (!$forceTop)
					$scripts[] = $script;
				else
					array_unshift($scripts, $script);
			}
	
			Configure::write("scripts", $scripts);
		};
		if(is_array($path)) {
			foreach($path as $_script) {
				$addScript($_script,$forceTop);
			}
		} else {
			$addScript($path,$forceTop);
		}
	}

	/**
	 * Add a CSS stylesheet to the page.
	 *
	 * Registers a stylesheet for inclusion in the page. Supports both file paths
	 * and configuration arrays with additional options.
	 *
	 * @param string|array $path Path to stylesheet or config array with 'file' key.
	 * @param bool $returnPath If true, returns the link tag instead of registering. Default is false.
	 * @return string|void Link tag if $returnPath is true, void otherwise.
	 */
	public static function addStyle($path, $returnPath = false) {
		$baseDir = Configure::read("System.BaseDir")??'';
		if (substr($path, 0, strlen($baseDir)) == $baseDir && $baseDir)
			$path = substr($path, strlen($baseDir));
		$webPath = Configure::read("Web.Path");

		$styles = Configure::read("styles");
		if (!is_array($styles))
			$styles = [];
		if (is_array($path))
			$fileName = $path['file'];
		else
			$fileName = $path;

		if (!$styles)
			$styles = [];

		if (count(explode("://", $fileName)) == 1)
			$fileName = $webPath . $fileName;

		if (is_array($path))
			$path["file"] = $fileName;
		else
			$path = $fileName;

		if ($returnPath) {
			return "<link href=\"{$path}\" rel=\"stylesheet\" type=\"text/css\"/>".PHP_EOL;
		}
		$styles[$fileName] = $path;
		Configure::write("styles", $styles);
	}

	/**
	 * Get the themed CSS link path.
	 *
	 * Resolves CSS file paths to use themed versions when available.
	 *
	 * @param string $path Original CSS path.
	 * @return string Resolved CSS path, potentially with theme directory.
	 */
	public static function getCSSLink($path) {
		$path = Koshkil::GetLink($path);
		$baseDir = Configure::read("System.BaseDir");
		$path = substr($path, strlen($baseDir));

		if (substr($path, 0, 12) == "/webroot/css") {
			$cssBaseDir = $baseDir . "/webroot";
			$physBaseDir = $_SERVER["DOCUMENT_ROOT"] . $cssBaseDir . "/themes/" . Configure::read("DEFAULT_THEME");
			if (file_exists($physBaseDir) . "/css") {
				$path = $cssBaseDir . "/themes/" . Configure::read("DEFAULT_THEME") . "/css" . substr($path, 14);
			}
		} else if (substr($path, 0, 4) == "/css") {
			$cssBaseDir = $baseDir . "/webroot";
			$physBaseDir = $_SERVER["DOCUMENT_ROOT"] . $cssBaseDir . "/themes/" . Configure::read("DEFAULT_THEME");
			if (file_exists($physBaseDir) . "/css") {
				$path = $cssBaseDir . "/themes/" . Configure::read("DEFAULT_THEME") . $path;
			}
		}
		return $path;
	}


}