<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::Uses('sys.tools.utils.stringUtils');
Koshkil::UsesModel('stock.categorias');

class CategoriasController extends AdminSuperController {

    public function listado($parent='') {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.stock', [], 'common'),"link"=>Koshkil::getLink("/admin/stock/index")],
        );
        if($parent) {
            $cat=TMCategorias::alias('c')->belongsToUser()->where('cat_codigo',$parent)->first();
            if($cat) {
                $this->breadcrumb=array_merge($this->breadcrumb,[
                    ["texto"=>__('breadcrumb.categories', [], 'common'),"link"=>'/admin/stock/categorias/listado'],
                    ["texto"=>$cat->cat_nombre],
                    ["texto"=>__('breadcrumb.subcategories', [], 'common'),"active"=>true],
                ]);
                $this->set([
                    'cat_parent'=>$parent
                ]);
            } else {
                $this->Session->write('error_message',__('errors.category_not_found','errors'));
                $this->Request->redirect('/admin/stock/categorias/listado');
            }
        } else {
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>__('breadcrumb.categories', [], 'common')],
                ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true]
            ]);
        }
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/stock/js/admin/categorias.js');
        //dump_var($carpeta);
    }
    
    public function editar($id=null) {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.stock', [], 'common'),"link"=>Koshkil::getLink("/admin/stock/index")],
            ["texto"=>__('breadcrumb.categories', [], 'common'),"link"=>'/admin/stock/categorias/listado'],
        );
        if($this->Request->parent) {
            $parent=$this->Request->parent;
            $cat=TMCategorias::alias('c')->belongsToUser()->where('cat_codigo',$this->Request->parent)->first();
            if($cat) {
                $this->breadcrumb=array_merge($this->breadcrumb,[
                    ["texto"=>$cat->cat_nombre],
                ]);
                $this->set([
                    'cat_parent'=>$parent
                ]);
            } else {
                $this->Session->write('error_message',__('errors.category_not_found','errors'));
                $this->Request->redirect('/admin/stock/categorias/listado');
            }
        }
        
        WebElements::addScript('/webroot/js/plugins/jquery-ui/jquery-ui.min.js');

        WebElements::addScript('/webroot/js/plugins/summernote/summernote.min.js');
        WebElements::addStyle('/webroot/css/plugins/summernote/summernote.css');
        WebElements::addStyle('/webroot/css/plugins/summernote/summernote-bs3.css');

        WebElements::addScript('/webroot/js/plugins/koshkil/components/summernote.js');
        WebElements::addScript('/stock/js/admin/categoria.js');
        $widgetParameters=[
            'campos'=>[
                "nombre"=>[
                    "label"=>"Nombre",
                    "type"=>"text",
                    "required"=>true
                ],
                "descripcion"=>[
                    "label"=>"Descripcion",
                    "type"=>"editor",
                    "required"=>true
                ],
            ],
        ];
        $defaults=[
            'products.categories.surchargemp'=>[
                'rules'=>'productos&categorias',
                'module'=>'Productos',
                'section'=>'Categorias',
                'title'=>'Recargo Mercado Pago',
                'model'=>'productos_categorias',
                'textColumn'=>'cat_nombre',
                'validates'=>'^([0-9]{1,2})|([0-9]{1,2}\.[0-9]{1,2})$',
                'type'=>'percentage',
                'size'=>2,
                'default'=>0
            ],
            'products.categories.surchargedecidir'=>[
                'rules'=>'productos&categorias',
                'module'=>'Productos',
                'section'=>'Categorias',
                'title'=>'Recargo Decidir',
                'validates'=>'^([0-9]{1,2})|([0-9]{1,2}\.[0-9]{1,2})$',
                'model'=>'productos_categorias',
                'textColumn'=>'cat_nombre',
                'type'=>'percentage',
                'size'=>2,
                'default'=>0
            ],
            'products.categories.surchargebank'=>[
                'rules'=>'productos&categorias',
                'module'=>'Productos',
                'section'=>'Categorias',
                'title'=>'Recargo Por Transferencia',
                'validates'=>'^([0-9]{1,2})|([0-9]{1,2}\.[0-9]{1,2})$',
                'model'=>'productos_categorias',
                'textColumn'=>'cat_nombre',
                'type'=>'percentage',
                'size'=>2,
                'default'=>0
            ],
        ];
        if($id) {
            $categoria=TMCategorias::find($id);
            if(!$categoria) {
                $this->Session->write('error_message',__('errors.category_not_found','errors'));
                $this->Request->redirect('/admin/stock/categorias/listado'.($parent?'/'.$parent:''));
                return;
            }
            $this->set(['record'=>$categoria]);
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>$categoria->cat_nombre],
                ["texto"=>__('breadcrumb.edit', [], 'common'),"active"=>true]
            ]);
        } else {
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>__('breadcrumb.new_feminine', [], 'common'),"active"=>true]
            ]);
    
        }
        Configure::write('Widgets.Parameters.MultiLanguage',$widgetParameters);
        Configure::write('Widgets.Parameters.Opciones.Defaults',$defaults);
    }
    
    public function actualizar() {
        $categoria=TMCategorias::alias('c')->belongsToUser()->where('cat_codigo',$this->Request->id)->first();
        if(!$categoria) {
            $this->Session->write('error_message',__('errors.category_cannot_access','errors'));
            $this->Request->redirect('/admin/stock/categorias/listado');
        }
        if (empty("{$this->Request->nombre[0]}")||empty("{$this->Request->descripcion[0]}")) {
            if(empty("{$this->Request->nombre[0]}")){
                Koshkil::setError('nombre-es',true);
            }
            if(empty("{$this->Request->descripcion[0]}")){
                Koshkil::setError('descripcion-es',true);
            }
            $this->Session->write('error_message',__('errors.complete_required_fields', [], 'errors'));
            return;
        }

        $categoria->fill(array(
            "cat_nombre"=>$this->Request->nombre[0],
			"cat_descripcion"=>$this->Request->descripcion[0],
            "cat_url"=>stringUtils::makeUrl($this->Request->nombre[0])
        ))->update();

        foreach($this->Request->nombre as $idi_codigo=>$nombre) {
            if ($idi_codigo==0) continue;
            $cat_idioma=$categoria->translation($idi_codigo);
            $nombre=$this->Request->nombre[$idi_codigo];
            $descripcion=$this->Request->descripcion[$idi_codigo];
            if (empty($descripcion) && empty($nombre)) {
                if ($cat_idioma)
                    $cat_idioma->delete();
                continue;
            }
            if (!$cat_idioma) {
                TMCategorias::create(array(
                    "idi_codigo"=>$idi_codigo,
                    "tra_codigo"=>$categoria->cat_codigo,
                    "cat_nombre"=>$nombre,
                    "cat_url"=>stringUtils::makeUrl($nombre),
					"cat_descripcion"=>$descripcion
                ));
            } else {
                $cat_idioma->fill(array(
                    "cat_nombre"=>$nombre,
                    "cat_url"=>stringUtils::makeUrl($nombre),
					"cat_descripcion"=>$descripcion
                ))->update();
            }
        }
        $parent=$categoria->cat_parent;
        $this->Request->redirect('/admin/stock/categorias/listado'.($parent?'/'.$parent:''));
    }

    public function insertar() {

        if (empty("{$this->Request->nombre[0]}")||empty("{$this->Request->descripcion[0]}")) {
            if(empty("{$this->Request->nombre[0]}")){
                Koshkil::setError('nombre-es',true);
            }
            if(empty("{$this->Request->descripcion[0]}")){
                Koshkil::setError('descripcion-es',true);
            }
            $this->Session->write('error_message',__('errors.complete_required_fields','errors'));
            return;
        }
        $newCategoryData=[
            "cat_nombre"=>$this->Request->nombre[0],
			"cat_descripcion"=>$this->Request->descripcion[0],
            "cat_url"=>stringUtils::makeUrl($this->Request->nombre[0])
        ];
        if ($this->Request->cat_parent) {
            $parentCategory=TMCategorias::alias('c')->belongsToUser()->where('cat_codigo',$this->Request->cat_parent)->first();
            if(!$parentCategory) {
                $this->Session->write('error_message',__('errors.category_cannot_access','errors'));
                $this->Request->redirect('/admin/stock/categorias/listado');
                return;
            }
            $categoria=$parentCategory->createAsChild($newCategoryData);
            $parent=$this->Request->cat_parent;
        } else {
            $parent=null;
            $categoria=TMCategorias::create($newCategoryData);
        }

        foreach($this->Request->nombre as $idi_codigo=>$nombre) {
            if ($idi_codigo==0) continue;
            $nombre=$this->Request->nombre[$idi_codigo];
            $descripcion=$this->Request->descripcion[$idi_codigo];
            if (empty($descripcion) && empty($nombre)) {
                continue;
            }
            TMCategorias::create(array(
                "idi_codigo"=>$idi_codigo,
                "tra_codigo"=>$categoria->cat_codigo,
                "cat_nombre"=>$nombre,
                "cat_url"=>stringUtils::makeUrl($nombre),
                "cat_descripcion"=>$descripcion
            ));
        }
        $this->Request->redirect('/admin/stock/categorias/listado'.($parent?'/'.$parent:''));
    }

    public function eliminar() {
        $categoria=TMCategorias::alias('c')->belongsToUser()->where('cat_codigo',$this->Request->id)->first();
        if(!$categoria) {
            $this->Session->write('error_message',__('errors.category_not_found', [], 'errors'));
            $this->Request->redirect('/admin/stock/categorias/listado');
        } else if($categoria->children()->count()>0) {
            $this->Session->write('error_message',__('errors.category_has_children','errors'));
            $this->Request->redirect('/admin/stock/categorias/listado');
        } else {
            $parent=$categoria->cat_parent;
            $categoria->delete();
            $this->Session->write('flash_message',__('messages.success.deleted','messages'));
            $this->Request->redirect('/admin/stock/categorias/listado'.($parent?'/'.$parent:''));
        }
    }
}