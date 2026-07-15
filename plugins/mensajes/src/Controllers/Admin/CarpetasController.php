<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::UsesModel('mensajes.mensajes');
Koshkil::UsesModel('mensajes.carpetas_mensajes');

class CarpetasController extends AdminSuperController {

    public function listado($carpeta='inbox',$tags='') {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.messaging', [], 'common'),"link"=>""],
            ["texto"=>__('breadcrumb.folders', [], 'common'),"link"=>""],
            ["texto"=>ucwords($carpeta),"active"=>true],
        );
        WebElements::addStyle('/mensajes/css/style.css');
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/mensajes/js/admin/carpetas.js');
        //dump_var($carpeta);
    }
    
}