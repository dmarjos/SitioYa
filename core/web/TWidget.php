<?php
/**
 * Base widget class for rendering reusable UI components.
 *
 * Widgets are self-contained UI elements with their own templates,
 * lifecycle methods and view rendering capabilities.
 */
#[AllowDynamicProperties]
class TWidget  {

	/**
	 * View instance for rendering.
	 *
	 * @var View|null
	 */
	protected $view=null;

	/**
	 * Template folder path.
	 *
	 * @var string
	 */
	protected $templateFolder;

	/**
	 * Template file name.
	 *
	 * @var string
	 */
    public $templateFile="";

	/**
	 * Widget parameters.
	 *
	 * @var array|null
	 */
	protected $parameters=null;

	/**
	 * Widget name.
	 *
	 * @var string|null
	 */
	protected $name=null;

	/**
	 * Lifecycle hook names.
	 *
	 * @var array
	 */
	protected $lifeCycle=["init","run"];

	/**
	 * Widget-specific template folder.
	 *
	 * @var string
	 */
	private $widgetTemplateFolder="";

	/**
	 * Plugin name this widget belongs to.
	 *
	 * @var string|null
	 */
	public $pluginName=null;

	/**
	 * TWidget constructor.
	 *
	 * Initializes the widget's view instance.
	 *
	 * @return void
	 */
	public function __construct() {
		$this->view=new View();
	}

	/**
	 * Create hook executed during widget lifecycle.
	 *
	 * Override this method for widget initialization logic.
	 *
	 * @return bool|void False to halt lifecycle, void to continue.
	 */
	protected function create() {}
	
	/**
	 * Init hook executed during widget lifecycle.
	 *
	 * Configures template directories for the widget.
	 *
	 * @return void
	 */
	protected function init() {
		$globalTemplateFolder=Koshkil::getTemplatesPath('GLOBAL');
		$templatesBaseDir=Koshkil::getTemplatesPath();
		$mainTemplateDir=Koshkil::getTemplatesPath('MAIN');
		$templatesFolders=[
			$templatesBaseDir,
			$mainTemplateDir
		];
		if(($this->pluginName && !strpos($templatesBaseDir,"/plugins/{$this->pluginName}/"))) {
			$pluginTemplateFolder=$_SERVER["DOCUMENT_ROOT"].Configure::read("System.BaseFolder")."/plugins/{$this->pluginName}/webroot/templates";
            array_unshift($templatesFolders,$pluginTemplateFolder);
		}
        if($globalTemplateFolder && $globalTemplateFolder!=$templatesBaseDir) {
            array_unshift($templatesFolders,$globalTemplateFolder);
            array_unshift($templatesFolders,Koshkil::getTemplatesPath('MAIN').'/widgets');
        }
		if($runningPlugin=Configure::read('Widgets.Running.Plugin')) {
			$pluginTemplateFolder=$_SERVER["DOCUMENT_ROOT"].Configure::read("System.BaseFolder")."/plugins/{$runningPlugin}/webroot/templates";
			if(!in_array($pluginTemplateFolder,$templatesFolders)) {
				array_unshift($templatesFolders,$pluginTemplateFolder);
			}
		}
        $this->view->Smarty->setTemplateDir($templatesFolders);

	}
	
	/**
	 * Run hook executed during widget lifecycle.
	 *
	 * Override this method for widget execution logic.
	 *
	 * @return void
	 */
	protected function run() {}

	/**
	 * Generate the widget's output by rendering its template.
	 *
	 * @return string Rendered widget HTML.
	 */
	public function output() {
		$templateFile=$this->templateFolder.'/'.substr(strtolower(get_class($this)),1).".tpl";
		$variables=Koshkil::$controller->view->getTemplateVars();
		
        foreach($variables as $var => $value) {
            $this->view->Smarty->assign($var,$value);
        }

		return $this->view->Smarty->fetch($templateFile);
	}

	/**
	 * Execute the widget with given parameters.
	 *
	 * Runs the widget lifecycle (create, init, run) and returns the rendered output.
	 *
	 * @param string $type Widget type identifier.
	 * @param array $params Widget parameters including name and other options.
	 * @return string Rendered widget HTML.
	 */
	public function execute($type,$params=[]) {
		$this->parameters=$params;
		$templateFolder=dirname(implode("/",explode(".",$type)));
		$this->templateFolder="widgets".($templateFolder!='.'?'/'.$templateFolder:'');

		$this->name=$params["name"]??'';
        try {
            if ($this->create()!==false) {
                foreach($this->lifeCycle as $method) {
                    if(call_user_func([$this,$method])===false) {
                        break;
                    }
                }
            }
        } catch(ErrorException $e) {
            $this->view->assign("template","common/error.tpl");
            $this->view->assign("error",debug_backtrace());
        }
        return $this->output();
    }

	/**
	 * Assign variables to the widget's view.
	 *
	 * @param array $vars Associative array of variables to assign.
	 * @return void
	 */
	protected function set($vars) {
		foreach($vars as $key => $val) {
			$this->view->assign($key,$val);
		}
	}
}
