<?php 
Koshkil::Uses('sys.http.Session');
Koshkil::Uses('sys.http.Response');
Koshkil::Uses('sys.http.Request');
Koshkil::Uses('sys.http.Route');
Koshkil::Uses('sys.http.WebElements');

/**
 * Base controller used by the application.
 *
 * Provides common request/response/session helpers, lifecycle management
 * and view/template interaction for application controllers.
 */
#[AllowDynamicProperties]
class Controller {

    /**
     * Response object for this request.
     *
     * @var Response
     */
    public $Response;

    /**
     * Request object for this request.
     *
     * @var Request
     */
    public $Request;

    /**
     * Session handler.
     *
     * @var Session
     */
    public $Session;

    /**
     * Template file name.
     *
     * @var string|null
     */
    public $templateFile=null;

    /**
     * Template folder path.
     *
     * @var string
     */
    public $templateFolder="";

    /**
     * View instance for rendering.
     *
     * @var View
     */
    public $view;
    
    /**
     * Whether this controller allows open (unauthenticated) access.
     *
     * @var bool
     */
    protected $openAccess=true;

    /**
     * Strict rules for access control.
     *
     * @var string
     */
    protected $strictRules="";

    /**
     * Required roles for access.
     *
     * @var string
     */
    protected $roles="";

    /**
     * Required rules for access.
     *
     * @var string
     */
    protected $rules="";

    /**
     * Lifecycle hook names.
     *
     * @var array
     */
	protected $lifeCycle=["dispatch","init","run"];

    /**
     * Breadcrumb trail.
     *
     * @var array
     */
	protected $breadcrumb=[];

    /**
     * Breadcrumb options.
     *
     * @var array
     */
    protected $bc_options=[];
    
    /**
     * Page title.
     *
     * @var string|null
     */
    protected $title;
    
    /**
     * Current logged-in user.
     *
     * @var TMUsuarios|null
     */
    public $usuario;

    /**
     * Loaded component instances.
     *
     * @var array
     */
    private $components = [];
    
    /**
     * Controller constructor.
     *
     * Initializes `Request`, `Response`, `Session` and `View` helpers and
     * registers the controller instance in `Koshkil::$controller`.
     *
     * @param array $options Optional construction parameters.
     */
    public function __construct($options = []) {
        Configure::write("Templates.folder",$this->templateFolder);
        $this->Request=new Request();
        $this->Response=new Response();
        $this->Session=Session::create();
        $this->Session->start();
        $this->view=new View();
        Koshkil::$controller=&$this;
        
        // Initialize I18n system
        $this->initI18n();
        
        if ($this->Request->php_info==1) {
            phpinfo();
            exit;
        }
    }
    
    /**
     * Initialize the I18n (internationalization) system.
     *
     * Sets up the translation system based on configuration and detects
     * the user's preferred language from various sources (session, config, etc.)
     *
     * @return void
     */
    protected function initI18n() {
        // Get I18n configuration
        $i18nConfig = Configure::read('I18n');
        
        // Initialize I18n with config
        if ($i18nConfig) {
            I18n::initialize($i18nConfig);
        } else {
            // Fallback initialization with defaults
            I18n::initialize([
                'defaultLanguage' => 'es',
                'availableLanguages' => ['es', 'en', 'pt'],
                'cache' => true
            ]);
        }
        
        // Detect and set language
        $language = null;
        
        // Check API parameter (if available in request)
        if ($i18nConfig && isset($i18nConfig['apiParameterName'])) {
            $paramName = $i18nConfig['apiParameterName'];
            if (isset($_REQUEST[$paramName])) {
                $language = $_REQUEST[$paramName];
            }
        }
        
        // Check session if not set by API parameter
        if (!$language) {
            $sessionKey = $i18nConfig['sessionKey'] ?? 'Language.abbreviature';
            $language = $this->Session->read($sessionKey);
        }
        
        // Fall back to default language from config
        if (!$language && $i18nConfig) {
            $language = $i18nConfig['defaultLanguage'] ?? 'es';
        }
        
        // Set the language
        if ($language) {
            I18n::setLanguage($language);
        }
        
        // Auto-load configured domains if enabled
        if ($i18nConfig && isset($i18nConfig['autoload']) && $i18nConfig['autoload']) {
            $autoloadDomains = $i18nConfig['autoloadDomains'] ?? ['common'];
            foreach ($autoloadDomains as $domain) {
                I18n::loadDomain($domain);
            }
        }
    }
    
    /**
     * Load a component into the controller.
     *
     * @param string $component Component identifier in dot notation (e.g. 'sys.component', 'plugins.myplugin.component').
     * @return void
     */
    protected function loadComponent($component) {
        $componentParts = explode(".", $component);
        if (count($componentParts) == 1) {
            array_unshift($componentParts, 'com');
        }
		$environment = $componentParts[0];

		$environmentPaths=[
			'sys'=>'core',
			'plugins'=>'plugins',
			'com'=>'src',
		];
		$path = array(
			$environmentPaths[$environment]
		);

		if ($environment=='plugins') {
			$path[]=$componentParts[1].'/src';
			array_shift($componentParts);
		}
        $path[] = "Controllers/Components";
		$rest = array_shift($componentParts);
		foreach ($componentParts as $idx=>$pathComponent) {
			$path[] = $pathComponent=='widgets'?ucwords($pathComponent):(($environment=='plugins'&&($idx<count($components)-1))?ucwords($pathComponent):$pathComponent);
        }
        $componentName = array_pop($path);
        if (substr($componentName, -9) != "Component") {
            $componentName .= "Component";
        }
        $path[] = $componentName;

        if (Koshkil::uses(implode(".", $path), ['actualPath' => true])) {
            $componentClassName = substr($componentName, 0, -9);
            $this->components[$componentClassName] = new $componentName();
            $this->components[$componentClassName]->initialize($this);
        }
    }

    /**
     * Startup process that initializes the controller lifecycle.
     *
     * Handles database initialization, authentication, permission checks,
     * and executes the controller lifecycle methods.
     *
     * @return Response|false|null Response object to send, false to halt, or null to continue.
     */
    public function startupProcess() {
        if(class_exists("TMUsuariosRoles"))
            $ru=TMUsuariosRoles::first();
        if(class_exists("TMRules"))
            $ru=TMRules::first();
        if(!$this->openAccess) {
            $response=$this->isLoggedIn();
            if($response instanceof Response) {
                return $response;
            } else if(is_bool($response) && $response===true) {
                if ($this->usuario && ($this->usuario instanceof TMUsuarios)) {
                    $result = null;
                    Profiler::profileCallable(function() use (&$result) {
                        $result = $this->checkPermissions();
                    }, "Controller method checkPermissions");
                    if ($result instanceof Response) {
                        return $result;
                    }
                }
                try {
                    $result = null;
                    Profiler::profileCallable(function() use (&$result) {
                        $result = $this->create();
                    }, "Controller method create");
                    if ($result instanceof Response) {
                        return $result;
                    }
                    foreach($this->lifeCycle as $method) {
                        $result = null;
                        Profiler::profileCallable(function() use (&$result, $method) {
                            $result=call_user_func([$this,$method]);
                        }, "Controller method $method");
                        if ($result instanceof Response) {
                            return $result;
                        } else if($result===false) {
                            break;
                        }
                    }
                } catch(ErrorException $e) {
                    $this->view->assign("template",Koshkil::getTemplatesPath(false)."/error/error.tpl");
                    $this->view->assign("error",debug_backtrace());
                }
            } else {
                $this->processLogin();
                WebElements::addScript('/js/common/login.js');
                $this->templateFile="login.tpl";
                return false;
            }
        } else {
            $result=$this->create();
            if ($result instanceof Response) {
                return $result;
            }
            foreach($this->lifeCycle as $method) {
                $result=call_user_func([$this,$method]);
                if ($result instanceof Response) {
                    return $result;
                } else if($result===false) {
                    break;
                }
            }
        }
    }

    /**
     * Check user permissions based on roles and rules.
     *
     * Validates if the current user has the required roles or rules
     * to access the controller. Sets access denied template if unauthorized.
     *
     * @return void
     */
    protected function checkPermissions() {
        $this->usuario->loadPermissions();
        if ((!empty($this->strictRules) && !$this->usuario->hasRules($this->strictRules)) || (!empty($this->rules) && !$this->usuario->hasRoleOrRule($this->roles?:"Superusuario",$this->rules))) {
            $this->view->assign("template",Koshkil::getTemplatesPath(false)."/common/access_denied.tpl");
            $this->lifeCycle=[];
        }
    }

    /**
     * Create hook executed during controller lifecycle.
     *
     * Override this method in child controllers for initialization logic.
     *
     * @return Response|bool|null Response to send, false to halt lifecycle, or null to continue.
     */
    public function create() {}

    /**
     * Dispatch hook executed during controller lifecycle.
     *
     * @return Response|bool|null Response to send, false to halt lifecycle, or null to continue.
     */
    protected function dispatch() {}
    
    /**
     * Init hook executed during controller lifecycle.
     *
     * @return Response|bool|null Response to send, false to halt lifecycle, or null to continue.
     */
    protected function init() {}
    
    /**
     * Run hook executed during controller lifecycle.
     *
     * @return Response|bool|null Response to send, false to halt lifecycle, or null to continue.
     */
    protected function run() {}
    
    /**
     * Process login logic when authentication is required.
     *
     * Override this method to customize login behavior.
     *
     * @return void
     */
    protected function processLogin() {}

    /**
     * Check if a user is currently logged in.
     *
     * @return bool True if logged in or open access, false otherwise.
     */
    protected function isLoggedIn() {
        return $this->openAccess || $this->Session->check($this->sessionUser());
    }

    /**
     * Get the session variable name for the user.
     *
     * @return string Session variable name.
     */
	public function sessionUser() {
		$sessionVar=Configure::read("Session.UserHandler","usuario");
		return $sessionVar;
	}

    /**
     * Shutdown process executed after controller action completes.
     *
     * Override this method for cleanup or post-processing logic.
     *
     * @return Response|null Response object if needed, null otherwise.
     */
    public function shutdownProcess() {
    }

    /**
     * Get the Response object.
     *
     * @return Response The response object.
     */
    public function getResponse() {
        return $this->Response;
    }

    /**
     * Assign variables to the view.
     *
     * @param array $variables Associative array of variables to assign.
     * @return void
     */
    public function set($variables) {
        foreach($variables as $var => $value) {
            $this->view->assign($var,$value);
        }
    }

    /**
     * Get the page title.
     *
     * @return string The page title.
     */
    public function getTitle() {
        return $this->title;
    }

    /**
     * Get the template name for the current view.
     *
     * @return string Template name (controller/action format).
     */
	public function getTemplateName() {
        $vars=$this->view->getTemplateVars();
        $template=isset($vars["template"])?$vars["template"]:null;

        if ($template=="empty.tpl" || !$template) {
            $route=Route::get();

            return $route['controller'].'/'.$route['raw_action'];
		}
        return $template;
    }

    /**
     * Get the breadcrumb array.
     *
     * @return array Breadcrumb items.
     */
    public function getBreadcrumb() {
        return $this->breadcrumb;
    }

    /**
     * Get breadcrumb options.
     *
     * @return array Breadcrumb options.
     */
    public function getBreadcrumbOptions() {
        return $this->bc_options;
    }

    /**
     * Magic getter for accessing loaded components.
     *
     * @param string $var Component name.
     * @return Component|null Component instance or null if not found.
     */
    public function __get($var) {
        if (isset($this->components[$var])) {
            return $this->components[$var];
        }

        return $null;
    }
}