<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::usesModel('multidomain.usuarios_dominios');

class IndexController extends AdminSuperController {
    
    public function init() {
        $retVal=parent::init();
        $related=$this->usuario->parent()->usr_codigo;
        $shortcuts=[];
        if($this->usuario->hasRules('multidominio')) {
            $shortcuts[]=["titulo"=>"Dominios asignados","icon"=>"address-book-o","url"=>Koshkil::getLink('/admin/multidomain/dominios')];
        }
        //dump_var($related);
        $resumen=[];
        if($this->usuario->hasRules('multidominio')) {
            $resumen["multidominio"]=["titulo"=>"Dominios","icon"=>"address-book-o","cantidad"=>TMUsuariosDominios::alias('u')->belongsToUser()->get()->count()];
        }
        $info["resumen"]=$resumen;
        $info["shortcuts"]=$shortcuts;
        $this->set($info);
    }

	public function index(){
    }

	public function listado(){
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.multidomains', [], 'common'),"link"=>"/admin/multidomain/index"],
            ["texto"=>__('breadcrumb.assigned_domains', [], 'common'),"link"=>''],
            ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true],
        );
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/multidomain/js/admin/dominios.js');
    }
}