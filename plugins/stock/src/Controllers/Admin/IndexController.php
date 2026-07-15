<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::usesModel('stock.productos');
Koshkil::usesModel('tablas.idiomas');
Koshkil::usesModel('tablas.paises');

class IndexController extends AdminSuperController {
    
    public function init() {
        $retVal=parent::init();
        $related=$this->usuario->parent()->usr_codigo;
        $shortcuts=[];
        if($this->usuario->hasRules('productos')) {
            $shortcuts[]=["titulo"=>"PRODUCTOS","icon"=>"shopping-cart","url"=>Koshkil::getLink('/admin/stock/productos/listado')];
        }
        if($this->usuario->hasRules('stock&categorias')) {
            $shortcuts[]=["titulo"=>"CATEGORIAS","icon"=>"list","url"=>Koshkil::getLink('/admin/stock/categorias/listado')];
        }
        if($this->usuario->hasRules('stock&agrupaciones')) {
            $shortcuts[]=["titulo"=>"AGRUPACIONES","icon"=>"object-group","url"=>Koshkil::getLink('/admin/stock/agrupaciones/listado')];
        }
        if($this->usuario->hasRules('tablas&idiomas')) {
            $shortcuts[]=["titulo"=>"IDIOMAS","icon"=>"language","url"=>Koshkil::getLink('/admin/tablas/idiomas/listado')];
        }
        if($this->usuario->hasRules('tablas&paises')) {
            $shortcuts[]=["titulo"=>"PAISES","icon"=>"flag","url"=>Koshkil::getLink('/admin/tablas/paises/listado')];
        }
        //dump_var($related);
        $resumen=[];
        if($this->usuario->hasRules('productos')) {
            $resumen["productos"]=["titulo"=>"Productos","icon"=>"shopping-cart","cantidad"=>TMProductos::alias('p')->belongsToUser()->get()->count()];
            $resumen["productos_borrador"]=["titulo"=>"Productos No Publicados","icon"=>"shopping-cart","cantidad"=>TMProductos::alias('p')->belongsToUser()->where('pro_estado',0)->get()->count()];
        }
        if($this->usuario->hasRules('stock&categorias')) {
            $resumen["categorias"]=["titulo"=>"Categorias","icon"=>"list","cantidad"=>TMCategorias::alias('c')->belongsToUser()->where('cat_parent',0)->get()->count()];
        }
        if($this->usuario->hasRules('stock&agrupaciones')) {
            $resumen["etiquetas"]=["titulo"=>"Agrupaciones de Productos","icon"=>"object-group","cantidad"=>TMAgrupaciones::alias('a')->belongsToUser()->get()->count()];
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