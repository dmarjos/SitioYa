<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::Uses('sys.tools.utils.stringUtils');
Koshkil::UsesModel('opciones.opciones');

class IndexController extends AdminSuperController {

    public function index() {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.options', [], 'common')],
            ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true]
        );
        WebElements::addScript('/opciones/js/admin/opciones.js');

        $tabs = [];

        $pluginsDefaults=Configure::read('System.Plugins.Defaults',[]);
        //dump_var($pluginsDefaults);
        $this->set([
            'defaults' => $pluginsDefaults
        ]);
    }
    
}