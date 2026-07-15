<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::Uses('sys.tools.utils.stringUtils');
Koshkil::UsesModel('stock.agrupaciones');

class AgrupacionesController extends AdminSuperController {

    public function listado($parent='') {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.stock', [], 'common'),"link"=>Koshkil::getLink("/admin/stock/index")],
        );
        if($parent) {
            $agrupacion=TMAgrupaciones::alias('a')->belongsToUser()->where('grp_codigo',$parent)->first();
            if($agrupacion) {
                $this->breadcrumb=array_merge($this->breadcrumb,[
                    ["texto"=>__('breadcrumb.groupings', [], 'common'),"link"=>'/admin/stock/agrupaciones/listado'],
                    ["texto"=>$agrupacion->grp_nombre],
                    ["texto"=>__('breadcrumb.subcategories', [], 'common'),"active"=>true],
                ]);
                $this->set([
                    'grp_parent'=>$parent
                ]);
            } else {
                $this->Session->write('error_message',__('errors.grouping_not_found', [], 'errors'));
                $this->Request->redirect('/admin/stock/agrupaciones/listado');
            }
        } else {
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>__('breadcrumb.groupings', [], 'common')],
                ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true]
            ]);
        }
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/stock/js/admin/agrupaciones.js');
        //dump_var($carpeta);
    }
    
    public function editar($id=null) {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.stock', [], 'common'),"link"=>Koshkil::getLink("/admin/stock/index")],
            ["texto"=>__('breadcrumb.groupings', [], 'common'),"link"=>'/admin/stock/agrupaciones/listado'],
        );
        if($this->Request->parent) {
            $parent=$this->Request->parent;
            $agrupacion=TMAgrupaciones::alias('a')->belongsToUser()->where('grp_codigo',$this->Request->parent)->first();
            if($agrupacion) {
                $this->breadcrumb=array_merge($this->breadcrumb,[
                    ["texto"=>$agrupacion->grp_nombre],
                ]);
                $this->set([
                    'grp_parent'=>$parent
                ]);
            } else {
                $this->Session->write('error_message',__('errors.grouping_not_found', [], 'errors'));
                $this->Request->redirect('/admin/stock/agrupaciones/listado');
            }
        }
        
        WebElements::addScript('/webroot/js/plugins/jquery-ui/jquery-ui.min.js');

        WebElements::addScript('/webroot/js/plugins/summernote/summernote.min.js');
        WebElements::addStyle('/webroot/css/plugins/summernote/summernote.css');
        WebElements::addStyle('/webroot/css/plugins/summernote/summernote-bs3.css');

        WebElements::addScript('/webroot/js/plugins/koshkil/components/summernote.js');
        WebElements::addScript('/stock/js/admin/agrupacion.js');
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
        if($id) {
            $agrupacion=TMAgrupaciones::find($id);
            if(!$agrupacion) {
                $this->Session->write('error_message',__('errors.grouping_not_found','errors'));
                $this->Request->redirect('/admin/stock/agrupaciones/listado'.($parent?'/'.$parent:''));
                return;
            }
            $this->set(['record'=>$agrupacion]);
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>$agrupacion->grp_nombre],
                ["texto"=>__('breadcrumb.edit', [], 'common'),"active"=>true]
            ]);
        } else {
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>__('breadcrumb.new_feminine', [], 'common'),"active"=>true]
            ]);
    
        }
        Configure::write('Widgets.Parameters.MultiLanguage',$widgetParameters);
        //dump_var($carpeta);
    }
    
    public function actualizar() {
        $agrupacion=TMAgrupaciones::alias('a')->belongsToUser()->where('grp_codigo',$this->Request->id)->first();
        if(!$agrupacion) {
            $this->Session->write('error_message',__('errors.grouping_cannot_access','errors'));
            $this->Request->redirect('/admin/stock/agrupaciones/listado');
        }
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

        $agrupacion->fill(array(
            "grp_nombre"=>$this->Request->nombre[0],
			"grp_descripcion"=>$this->Request->descripcion[0],
            "grp_url"=>stringUtils::makeUrl($this->Request->nombre[0])
        ))->update();

        foreach($this->Request->nombre as $idi_codigo=>$nombre) {
            if ($idi_codigo==0) continue;
            $agrupacion_idioma=$agrupacion->translation($idi_codigo);
            $nombre=$this->Request->nombre[$idi_codigo];
            $descripcion=$this->Request->descripcion[$idi_codigo];
            if (empty($descripcion) && empty($nombre)) {
                if ($agrupacion_idioma)
                    $agrupacion_idioma->delete();
                continue;
            }
            if (!$agrupacion_idioma) {
                TMAgrupaciones::create(array(
                    "idi_codigo"=>$idi_codigo,
                    "tra_codigo"=>$agrupacion->grp_codigo,
                    "grp_nombre"=>$nombre,
                    "grp_url"=>stringUtils::makeUrl($nombre),
					"grp_descripcion"=>$descripcion
                ));
            } else {
                $agrupacion_idioma->fill(array(
                    "grp_nombre"=>$nombre,
                    "grp_url"=>stringUtils::makeUrl($nombre),
					"grp_descripcion"=>$descripcion
                ))->update();
            }
        }
        $parent=$agrupacion->grp_parent;
        $this->Request->redirect('/admin/stock/agrupaciones/listado'.($parent?'/'.$parent:''));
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
            Route::setAction('editar');
            return $this->editar();
        }
        $newCategoryData=[
            "grp_nombre"=>$this->Request->nombre[0],
			"grp_descripcion"=>$this->Request->descripcion[0],
            "grp_url"=>stringUtils::makeUrl($this->Request->nombre[0])
        ];
        if ($this->Request->grp_parent) {
            $parentCategory=TMAgrupaciones::alias('a')->belongsToUser()->where('grp_codigo',$this->Request->grp_parent)->first();
            if(!$parentCategory) {
                $this->Session->write('error_message',__('errors.grouping_cannot_access','errors'));
                $this->Request->redirect('/admin/stock/agrupaciones/listado');
                return;
            }
            $agrupacion=$parentCategory->createAsChild($newCategoryData);
            $parent=$this->Request->grp_parent;
        } else {
            $parent=null;
            $agrupacion=TMAgrupaciones::create($newCategoryData);
        }

        foreach($this->Request->nombre as $idi_codigo=>$nombre) {
            if ($idi_codigo==0) continue;
            $nombre=$this->Request->nombre[$idi_codigo];
            $descripcion=$this->Request->descripcion[$idi_codigo];
            if (empty($descripcion) && empty($nombre)) {
                continue;
            }
            TMAgrupaciones::create(array(
                "idi_codigo"=>$idi_codigo,
                "tra_codigo"=>$agrupacion->grp_codigo,
                "grp_nombre"=>$nombre,
                "grp_url"=>stringUtils::makeUrl($nombre),
                "grp_descripcion"=>$descripcion
            ));
        }
        $this->Request->redirect('/admin/stock/agrupaciones/listado'.($parent?'/'.$parent:''));
    }

    public function eliminar() {
        $agrupacion=TMAgrupaciones::alias('a')->belongsToUser()->where('grp_codigo',$this->Request->id)->first();
        if(!$agrupacion) {
            $this->Session->write('error_message',__('errors.grouping_cannot_access','errors'));
            $this->Request->redirect('/admin/stock/agrupaciones/listado');
        } else if($agrupacion->children()->count()>0) {
            $this->Session->write('error_message',__('errors.grouping_has_children','errors'));
            $this->Request->redirect('/admin/stock/agrupaciones/listado');
        } else {
            $parent=$agrupacion->grp_parent;
            $agrupacion->delete();
            $this->Session->write('flash_message',__('messages.success.deleted','messages'));
            $this->Request->redirect('/admin/stock/agrupaciones/listado'.($parent?'/'.$parent:''));
        }
    }
}