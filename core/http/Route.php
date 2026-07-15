<?php
Koshkil::Uses('sys.web.Plugins.PluginsManager');
Koshkil::Uses('sys.http.RewriteManager');
Koshkil::Uses('sys.tools.inflector');
/**
 * Route parser and helper.
 *
 * Parses the incoming URI, applies rewrites and resolves plugin/controller/action
 * information for the dispatcher. Handles plugin detection, admin routing, and
 * file extension-specific behavior (js, css, map files).
 */
class Route {

    /**
     * Parse a URI using a regular expression.
     *
     * @param string $regexp Regular expression pattern to match.
     * @param string $uri URI string to parse.
     * @return array Array of matches from preg_match_all.
     */
    private static function parseRegexp($regexp,$uri) {
        preg_match_all($regexp,$uri,$matches,PREG_SET_ORDER);
        return $matches;
    }
    /**
     * Parse the incoming URI and extract route information.
     *
     * Processes the request URI to determine the plugin, controller, action,
     * and arguments. Handles admin routing, plugin detection, and special file
     * types (js, css, map). Applies rewrite rules and resolves controller paths.
     *
     * @return array Route information including plugin, controller, action, and arguments.
     */
    public static function parseURI() {

        $enabledPlugins=PluginsManager::getInstalledPlugins();
        RewriteManager::processRules();

        $scriptName=$_SERVER["SCRIPT_NAME"];
		if ($_SERVER["REDIRECT_URL"] && $_SERVER["REDIRECT_URL"]!="/webroot/index.php") {
			$requestedUri=$_SERVER["REDIRECT_URL"].(isset($_SERVER["REDIRECT_QUERY_STRING"])?"?".$_SERVER["REDIRECT_QUERY_STRING"]:"");
		}else{
            $requestedUri=str_replace($scriptName,"",$_SERVER["REQUEST_URI"]);
        }
        $requestedUri=str_replace('/webroot/',"",$requestedUri);
        if(substr($requestedUri,0,1)=='/') {
            $requestedUri=substr($requestedUri,1);
        }
        if(strpos($requestedUri,'?')===false) {
            $requestedUri.='?';
        }
		list($uri,$qs)=@explode("?",$requestedUri);
        if($uri=='/') {
            $uri="";
        }
		$uri=str_replace("-","_",$uri);
		$sep=(substr($uri,0,1)!="/"?"/":"");
        $dirname=dirname($uri);
        if($dirname=='.') {
            $dirname='';
        } else {
            $dirname.="/";
        }

        $uri=$uri?strtolower($dirname.basename($uri,".php")):strtolower($dirname."index");
		if (substr($uri,0,strlen(Configure::read("System.BaseFolder")??''))==Configure::read("System.BaseFolder")??'')
			$uri=substr($uri,strlen(Configure::read("System.BaseFolder")??''));

		if (substr($uri,0,2)=="//") $uri=substr($uri,1);

		$uriInfo=parse_url($uri);

        
        $route=[
            'uri'=>$uri,
            'qs'=>$qs,
            'plugin'=>'',
            'controller'=>'',
            'action'=>'',
            'arguments'=>[]
        ];

        $pathParts=explode("/",$uri);
        $isAdmin=false;
        if(count($pathParts)>1) {
            if($pathParts[0]=='admin') {
                $isAdmin=true;
                array_shift($pathParts);
            }
        }
        if(in_array($pathParts[0],$enabledPlugins ?? [])) {
            $route['plugin']=$pathParts[0];
            array_shift($pathParts);
        } 

        $controllersPath=Configure::read("System.PhysicalPath").'/'.($route['plugin']?"plugins/{$route['plugin']}/src/Controllers":'src/Controllers');
        $controllerFolder=[];

        if($isAdmin) {
            $controllerFolder[]='Admin';
        }

        while($pathParts) {
            $subFolder=array_shift($pathParts);
            
            $controllerFolder[]=ucwords($subFolder);
            $checkControllerFolder=$controllersPath.'/'.implode('/',$controllerFolder);
            if (!(file_exists($checkControllerFolder) && is_dir($checkControllerFolder)) || !$pathParts) {
                array_unshift($pathParts,$subFolder);
                array_pop($controllerFolder);
                break;
            }
        }
        if(isset($controllerFolder[0]) && $controllerFolder[0]==='') {
            array_shift($controllerFolder);
        }
        if(count($pathParts)>2) {
            $route['controller']=$pathParts[0];
            $route['action']=$pathParts[1];
            array_shift($pathParts);
            array_shift($pathParts);
            $route['arguments']=$pathParts;
        } else if (count($pathParts)==2){
            $route['controller']=$pathParts[0];
            $route['action']=$pathParts[1];
        } else {
            $route['controller']=$pathParts[0]??null;
            $route['action']='index';
        }
        if(!isset($route['controller'])) {
            $route['controller']='index';
        }
        if(!isset($route['action']) || $route['action']=='') {
            $route['action']='index';
        }
        if (isset($_REQUEST['action'])) {
            $route['action']=$_REQUEST['action'];
        }
        if (isset($_REQUEST['subaction'])) {
            $route['subaction']=$_REQUEST['subaction'];
        }

        $ext = pathinfo($uri, PATHINFO_EXTENSION);
		switch($ext) {
			case 'js':
				if ($route['plugin']) {
					$pluginsFolder=Koshkil::getPath('plugins',true);
                    $physicalJsFile=$uri;
                    if(substr($physicalJsFile,0,1)=="/") {
                        $physicalJsFile=substr($physicalJsFile,1);
                    }
                    if(substr($physicalJsFile,0,strlen($route['plugin'])+1)=="{$route['plugin']}/") {
                        $physicalJsFile=substr($physicalJsFile,strlen($route['plugin'])+1);
                    }
                    $physicalJsFile=$pluginsFolder.'/'.$route['plugin']."/webroot/{$physicalJsFile}";
					if (file_exists($physicalJsFile)) {
						header('Content-Type: text/javascript');
						readfile($physicalJsFile);
						die();
					}
                }
                $route['controller']=substr($route['controller'],0,-3);
                $route['action']='javascript';
				break;

            case 'css':
                if ($route['plugin']) {
                    $pluginsFolder=Koshkil::getPath('plugins',true);
                    $physicalCSSFile=$uri;
                    if(substr($physicalCSSFile,0,1)=="/") {
                        $physicalCSSFile=substr($physicalCSSFile,1);
                    }
                    if(substr($physicalCSSFile,0,strlen($route['plugin'])+1)=="{$route['plugin']}/") {
                        $physicalCSSFile=substr($physicalCSSFile,strlen($route['plugin'])+1);
                    }
                    $physicalCSSFile=$pluginsFolder.'/'.$route['plugin']."/webroot/{$physicalCSSFile}";
                    if (file_exists($physicalCSSFile)) {
                        header('Content-Type: text/css');
                        readfile($physicalCSSFile);
                        die();
                    }
                }
                break;
            case 'map':
                if ($route['plugin']) {
                    $pluginsFolder=Koshkil::getPath('plugins',true);
                    $physicalCSSFile=$uri;
                    if(substr($physicalCSSFile,0,1)=="/") {
                        $physicalCSSFile=substr($physicalCSSFile,1);
                    }
                    if(substr($physicalCSSFile,0,strlen($route['plugin'])+1)=="{$route['plugin']}/") {
                        $physicalCSSFile=substr($physicalCSSFile,strlen($route['plugin'])+1);
                    }
                    $physicalCSSFile=$pluginsFolder.'/'.$route['plugin']."/webroot/{$physicalCSSFile}";
                    if (file_exists($physicalCSSFile)) {
                        header('Content-Type: application/json');
                        readfile($physicalCSSFile);
                        die();
                    }
                }
                break;
        }
        $route['controller']=($controllerFolder?'':($isAdmin?'admin/':'')).($controllerFolder?(implode('/',$controllerFolder).'/'):'').Inflector::camelize($route['controller']);
        $route['raw_action']=strtolower($route['action']);
        $route['action']=Inflector::camelize($route['action'],true);
        
        Configure::write('System.Route',$route);
        return $route;
    }

    /**
     * Get the current route information.
     *
     * @return array Current route configuration.
     */
    public static function get() {
        return Configure::read('System.Route');
    }

    /**
     * Set the action for the current route.
     *
     * @param string $action Action name to set.
     * @return array Updated route configuration.
     */
    public static function setAction($action) {
        $route=self::get();
        $route['action']=Inflector::camelize($action,true);
        $route['raw_action']=$action;
        Configure::write('System.Route',$route);
        return $route;
    }
    
    /**
     * Remove plugin from the current route.
     *
     * Clears the plugin property in the route configuration.
     *
     * @return void
     */
    public static function ignorePlugin() {
        $route=self::get();
        $route['plugin']='';
        Configure::write('System.Route',$route);
    }
}