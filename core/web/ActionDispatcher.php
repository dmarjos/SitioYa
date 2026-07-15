<?php
Koshkil::Uses('sys.http.Response');

/**
 * Action dispatcher responsible for routing requests to controllers.
 *
 * Handles controller loading, instantiation, action invocation and response
 * management for the application's request/response cycle.
 */
class ActionDispatcher {

    /**
     * Get the default controller instance.
     *
     * @param array $parameters Parameters to pass to the controller.
     * @return Controller|Response Controller instance or Response object.
     */
    public static function getController($parameters) {
        if (Configure::read('System.DefaultController')) {
            $defaultController = Configure::read('System.DefaultController');
            $controllersPath=Configure::read("System.PhysicalPath").'/src/Controllers';
            $controllerSource = $controllersPath."/".implode("",explode(" ", ucwords(implode(" ",explode("_",Configure::read('System.DefaultController'))))))."Controller.php";
            require_once($controllerSource);
            $className=basename($controllerSource,".php");
            $controller=new $className($parameters);
            $response = $controller->startupProcess();
            if ($response instanceof Response) {
                return $response;
            }
        } else {
            $controller=new Controller($parameters);
        }
        return $controller;
    }
    
    /**
     * Load and call a specific controller with the given route.
     *
     * @param string $controllerSource Path to the controller file.
     * @param array $route Route information including controller, action and arguments.
     * @return Response The response object from the controller.
     */
    private static function callController($controllerSource, $route) {
        $className=basename($controllerSource,".php");
        require_once($controllerSource);
        if (!class_exists($className)) {
            $controller = self::getController();
            $controller->Response->setCode(500);
            $controller->Response->setMessage("Class {$className} not defined on {$controllerSource}");
        } else {
            $controller=new $className();
            if (!$controller instanceof Controller) {
                $controller = self::getController();
                $controller->Response->setCode(500);
                $controller->Response->setMessage("Class {$className} must be an instance of Controller or a child of Controller");
            } else {
                if(!method_exists($controller,$route['action'])) {
                    $response = $controller->startupProcess();
                    if ($response instanceof Response) {
                        return $response;
                    }
                    if(method_exists($controller,"index")) {
                        call_user_func([$controller,'index']);
                        $controller->Response->setCode(200);
                    } else {
                        $controller->Response->setCode(404);
                        $controller->Response->setMessage("Method {$route['action']} not defined on {$className}");
                    }
                } else {
                    $controller->Response->setCode(200);
                }
            }
    
            Configure::write("SELF",$_SERVER["REQUEST_URI"]);
            Configure::write("PHP_SELF",$_SERVER["REQUEST_URI"]);
            Configure::write("DOCUMENT_ROOT",$_SERVER["DOCUMENT_ROOT"]);
            Configure::write("QUERY_STRING",$route['qs']);
            if($controller->getResponse()->getCode()==200) {
                $response = $controller->startupProcess();
                if ($response instanceof Response) {
                    return $response;
                }
                if($response !== false) {
                    $response=method_exists($controller,$route['action']) ? call_user_func_array([$controller,$route['action']],$route['arguments']) : null;
                    if ($response !== null && !($response instanceof Response)) {
                        throw new Exception('Controller actions can only return Response or null.');
                    }
                }
            }
        }
        $result = $controller->shutdownProcess();
        if ($result instanceof Response) {
            return $result;
        }
        if (!$response) {
            $response = $controller->getResponse();
        }
        return $response;
    }
    
    /**
     * Invoke the dispatcher to route a request.
     *
     * Resolves the controller file, instantiates it and executes the action
     * specified in the route. Handles 404 errors and default controllers.
     *
     * @param array $route Route information including plugin, controller, action and arguments.
     * @return Response The response object.
     */
    public static function _invoke($route){

        $controllersPath=$route['plugin']?"plugins/{$route['plugin']}/src/Controllers":'src/Controllers';
        $controllerSource=Configure::read("System.PhysicalPath")."/{$controllersPath}/{$route["controller"]}Controller.php";

        if (!file_exists($controllerSource)) {
            if($route['action']=='index') {
                $_=explode("/",$route['controller']);
                if(count($_)>1) {
                    $action=strtolower(array_pop($_));
                    $controller=implode("/",$_);
                    $route['controller']=$controller;
                    $route['action']=$action;
                    return self::_invoke($route);
                } else {
                    if (Configure::read('System.DefaultController')) {
                        $defaultController = Configure::read('System.DefaultController');
                        $controllersPath=Configure::read("System.PhysicalPath").'/src/Controllers';
                        $controllerSource = $controllersPath."/".implode("",explode(" ", ucwords(implode(" ",explode("_",Configure::read('System.DefaultController'))))))."Controller.php";
                        require_once($controllerSource);
                        $className=basename($controllerSource,".php");
                        $controller=new $className();
                        $response = $controller->startupProcess();
                        if ($response instanceof Response) {
                            return $response;
                        }
                    } else {
                        $controller=new Controller();
                    }
                    $controller->Response->setCode(404);
                    KoshkilLog::notFound('File not found: '.(isset($_SERVER['REQUESTED_URI'])?$_SERVER['REQUESTED_URI']:(isset($_SERVER['REDIRECT_URL'])?$_SERVER['REDIRECT_URL']:print_r($_SERVER,true))));
                }
            } else {
                if (Configure::read('System.DefaultController')) {
                    $defaultController = Configure::read('System.DefaultController');
                    $controllersPath=Configure::read("System.PhysicalPath").'/src/Controllers';
                    $controllerSource = $controllersPath."/".implode("",explode(" ", ucwords(implode(" ",explode("_",Configure::read('System.DefaultController'))))))."Controller.php";
                    $response = self::callController($controllerSource, $route);
                } else {
                    KoshkilLog::notFound('File not found: '.(isset($_SERVER['REQUESTED_URI'])?$_SERVER['REQUESTED_URI']:(isset($_SERVER['REDIRECT_URL'])?$_SERVER['REDIRECT_URL']:print_r($_SERVER,true))));
                    $controller=new Controller();
                    $controller->Response->setCode(404);
                    $response = $controller->getResponse();
                }
            }
        } else {
            $response = self::callController($controllerSource, $route);
        }
        return (isset($response) && $response instanceof Response)?$response:$controller->getResponse();
    }
}