<?php
/**
 * View helper that wraps Smarty template engine integration.
 *
 * Responsible for configuring Smarty template directories, assigning
 * template variables and rendering templates/containers used by controllers.
 */
#[AllowDynamicProperties]
class View {

    /**
     * Smarty template engine instance.
     *
     * @var Smarty
     */
    public $Smarty;

    /**
     * View constructor.
     *
     * Initializes Smarty, registers plugins and configures template directories.
     *
     * @return void
     */
    public function __construct() {
        $this->Smarty=new Smarty();
        $this->Smarty->registerPlugin("modifier", "json_encode", "json_encode");
        $this->Smarty->registerPlugin("modifier", "ucwords", "ucwords");
        $this->Smarty->addPluginsDir($_SERVER['DOCUMENT_ROOT'].Koshkil::getPath('/src/Smarty/plugins'));
        $templatesCompileBaseDir=$_SERVER["DOCUMENT_ROOT"]."/tmp/cache/view";
        $templatesCompileBaseDir=str_replace("//","/",$templatesCompileBaseDir);
        
        $globalTemplateFolder=Koshkil::getTemplatesPath('GLOBAL');
        $templatesBaseDir=Koshkil::getTemplatesPath();
        $mainTemplateDir=Koshkil::getTemplatesPath('MAIN');
        
        $this->Smarty->compile_dir=$templatesCompileBaseDir;

        $templatesFolders=[
            $templatesBaseDir,
            $mainTemplateDir
        ];
        if($globalTemplateFolder && $globalTemplateFolder!=$templatesBaseDir) {
            array_unshift($templatesFolders,$globalTemplateFolder);
            array_unshift($templatesFolders,Koshkil::getTemplatesPath('MAIN').'/widgets');
        }
        $route=Route::get();
        if($route['plugin']) {
            //array_unshift($templatesFolders,);
        }
        $this->Smarty->setTemplateDir($templatesFolders);
    }

    /**
     * Assign a variable to the template.
     *
     * @param string $var Variable name.
     * @param mixed $val Value to assign.
     * @return void
     */
    public function assign($var,$val) {
        $this->Smarty->assign($var,$val);
    }

    /**
     * Get all template variables.
     *
     * @return array Associative array of template variables.
     */
    public function getTemplateVars() {
        return $this->Smarty->getTemplateVars();
    }

    /**
     * Render a template into the configured container or directly.
     *
     * @param string $template Template filename or path.
     * @param string|null $container Optional container template to wrap the view.
     * @return void
     */
    public function render($template,$container=null) {
        $this->Smarty->assign("_SERVER",$_SERVER);
        $templateFolder=Configure::read('Templates.folder');
        if(substr($template,0,strlen($templateFolder))==$templateFolder) {
            $template=substr($template,strlen($templateFolder));
        }

        $variables=Koshkil::$controller->view->getTemplateVars();

        if (Koshkil::$controller->Session->check('error_message')) {
            Configure::write('error_message',Koshkil::$controller->Session->read('error_message'));
            Koshkil::$controller->Session->delete('error_message');
        }
        if (Koshkil::$controller->Session->check('flash_message')) {
            Configure::write('flash_message',Koshkil::$controller->Session->read('flash_message'));
            Koshkil::$controller->Session->delete('flash_message');
        }

        foreach($variables as $var => $value) {
            $this->Smarty->assign($var,$value);
        }
        if(!$container) {
            $container=Koshkil::$controller->templateFile;
        }
        if(!$container) {
            $container=Configure::read('Template.MainContainer');
        }
        if($container) {
            $this->Smarty->assign("template",$template);
            $this->Smarty->display($container);
        } else {
            $this->Smarty->display($template);
        }
    }
}