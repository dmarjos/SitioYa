<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::usesModel('noticias.noticias');
Koshkil::usesModel('noticias.categorias');
Koshkil::usesModel('noticias.etiquetas');
Koshkil::usesModel('tablas.idiomas');
Koshkil::usesModel('tablas.paises');
class IndexController extends AdminSuperController {
    
    public function init() {
        $retVal=parent::init();
        $related=$this->usuario->parent()->usr_codigo;
        $shortcuts=[];
        if($this->usuario->hasRules('noticias')) {
            $shortcuts[]=["titulo"=>"NOTICIAS","icon"=>"newspaper-o","url"=>Koshkil::getLink('/admin/noticias/listado')];
        }
        if($this->usuario->hasRules('noticias&categorias')) {
            $shortcuts[]=["titulo"=>"CATEGORIAS","icon"=>"list","url"=>Koshkil::getLink('/admin/noticias/categorias/listado')];
        }
        if($this->usuario->hasRules('noticias&etiquetas')) {
            $shortcuts[]=["titulo"=>"ETIQUETAS","icon"=>"tag","url"=>Koshkil::getLink('/admin/noticias/etiquetas/listado')];
        }
        if($this->usuario->hasRules('tablas&idiomas')) {
            $shortcuts[]=["titulo"=>"IDIOMAS","icon"=>"language","url"=>Koshkil::getLink('/admin/tablas/idiomas/listado')];
        }
        if($this->usuario->hasRules('tablas&paises')) {
            $shortcuts[]=["titulo"=>"PAISES","icon"=>"flag","url"=>Koshkil::getLink('/admin/tablas/paises/listado')];
        }
        //dump_var($related);
        $resumen=[];
        if($this->usuario->hasRules('noticias')) {
            $resumen["noticias"]=["titulo"=>"Noticias","icon"=>"newspaper-o","cantidad"=>TMNoticias::alias('n')->mainLanguage()->belongsToUser()->get()->count()];
            $resumen["noticias_borrador"]=["titulo"=>"Noticias Borrador","icon"=>"newspaper-o","cantidad"=>TMNoticias::alias('n')->mainLanguage()->belongsToUser()->where('not_estado',0)->get()->count()];
        }
        if($this->usuario->hasRules('noticias&categorias')) {
            $resumen["categorias"]=["titulo"=>"Categorias","icon"=>"list","cantidad"=>TMCategorias::alias('c')->mainLanguage()->belongsToUser()->where('cat_parent',0)->get()->count()];
        }
        if($this->usuario->hasRules('noticias&etiquetas')) {
            $resumen["etiquetas"]=["titulo"=>"Etiquetas","icon"=>"tag","cantidad"=>TMEtiquetas::alias('e')->mainLanguage()->belongsToUser()->get()->count()];
        }
        if($this->usuario->hasRules('tablas&idiomas')) {
            $resumen["idiomas"]=["titulo"=>"Idiomas","icon"=>"language","cantidad"=>TMIdiomas::alias('i')->belongsToUser()->get()->count()];
        }
        if($this->usuario->hasRules('tablas&paises')) {
            $resumen["paises"]=["titulo"=>"Paises","icon"=>"flag","cantidad"=>TMPaises::alias('p')->belongsToUser()->get()->count()];
        }
        $info["resumen"]=$resumen;
        $info["shortcuts"]=$shortcuts;
        $this->set($info);
    }

	public function index(){
        //$this->view->assign("template","index.tpl");
    }
}