<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::usesModel('archivos.archivos');
Koshkil::usesModel('archivos.categorias');
class IndexController extends AdminSuperController {
    
    public function init() {
        $retVal=parent::init();
        $related=$this->usuario->parent()->usr_codigo;
        $shortcuts=[];
        $resumen=[];
        if($this->usuario->hasRules('filesystem')) {
            $shortcuts[]=["titulo"=>"ARCHIVOS","icon"=>"file","url"=>Koshkil::getLink('/admin/archivos/listado')];
            $resumen["archivos"]=["titulo"=>"Archivos","icon"=>"file","cantidad"=>TMArchivos::alias('a')->belongsToUser()->get()->count()];
        }
        if($this->usuario->hasRules('filesystem&categorias')) {
            $shortcuts[]=["titulo"=>"CATEGORIAS","icon"=>"list","url"=>Koshkil::getLink('/admin/archivos/categorias/listado')];
            $resumen["categorias"]=["titulo"=>"Categorias","icon"=>"list","cantidad"=>TMCategorias::alias('c')->belongsToUser()->where('cat_parent',0)->get()->count()];
        }
        $info["resumen"]=$resumen;
        $info["shortcuts"]=$shortcuts;
        $this->set($info);
    }

	public function index(){
        //$this->view->assign("template","index.tpl");
    }

}