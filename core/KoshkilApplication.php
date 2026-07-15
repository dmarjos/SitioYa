<?php
Koshkil::Uses('sys.http.Route');
Koshkil::Uses('sys.web.Controller');
Koshkil::Uses('sys.web.ActionDispatcher');
Koshkil::Uses('sys.tools.profiler');

Koshkil::UsesModel('usuarios_roles');
Koshkil::UsesModel('rules');

require_once('../vendor/smarty/smarty/libs/Smarty.class.php');

/**
 * Application bootstrap wrapper.
 *
 * Handles early request initialization and running the main request lifecycle
 * by dispatching actions and rendering the produced response.
 */
class KoshkilApplication {

    /**
     * KoshkilApplication constructor.
     * Calls `startup()` to prepare the request environment.
     */
    public function __construct() {
        $this->startup();
        Koshkil::getDatabase();
    }

    /**
     * Prepare runtime environment (save POST data into the framework storage).
     *
     * @return void
     */
    public function startup() {
        if ($_POST) {
            Koshkil::savePostData();
        }
    }
    
    /**
     * Execute the application: parse route, invoke action and render response.
     *
     * @return void
     */
    public function run() {

        Profiler::profileCallable(function() use (&$route){
            $route=Route::parseURI();
        }, "Application Run: ParseURI");

        Profiler::profileCallable(function() use (&$response, $route){
            $response=ActionDispatcher::_invoke($route);
        }, "Application Run: ActionDispatcher");

        if(!$response) {
            Profiler::profileCallable(function() use (&$response){
                $response=Koshkil::$controller->getResponse();
            }, "Application Run: GetResponse");
        }

        Profiler::profileCallable(function() use (&$response){
            $response->render(true);
        }, "Application Run: Render");
    }

    /**
     * Hook called when application completes. Left intentionally empty.
     *
     * @return void
     */
    public function done() {}

}

