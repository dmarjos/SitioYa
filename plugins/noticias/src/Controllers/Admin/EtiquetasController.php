<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::Uses('sys.tools.utils.stringUtils');
Koshkil::UsesModel('noticias.etiquetas');

class EtiquetasController extends AdminSuperController {

    public function listado($parent='') {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.news', [], 'common'),"link"=>Koshkil::getLink("/admin/noticias/index")],
            ["texto"=>__('breadcrumb.tags', [], 'common')],
            ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true]
        );

        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');

        WebElements::addScript('/noticias/js/admin/etiquetas.js');
        //dump_var($carpeta);
    }
    
    public function editar($id=null) {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.news', [], 'common'),"link"=>Koshkil::getLink("/admin/noticias/index")],
            ["texto"=>__('breadcrumb.tags', [], 'common'),"link"=>'/admin/noticias/etiquetas/listado'],
        );
        WebElements::addScript('/webroot/js/plugins/jquery-ui/jquery-ui.min.js');

        WebElements::addScript('/webroot/js/plugins/select2/select2.js');
        WebElements::addStyle('/webroot/css/plugins/select2/select2.css');

        WebElements::addScript('/noticias/js/admin/etiqueta.js');
        $widgetParameters=[
            'campos'=>[
                "nombre"=>[
                    "label"=>"Nombre",
                    "type"=>"text",
                    "required"=>true
                ],
            ],
        ];
        if($id) {
            $etiqueta=TMEtiquetas::alias('e')->belongsToUser()
                ->find($id);
            if(!$etiqueta) {
                $this->Session->write('error_message',__('errors.tag_not_found','errors'));
                $this->Request->redirect('/admin/noticias/etiquetas/listado'.($parent?'/'.$parent:''));
                return;
            }
            $this->set(['record'=>$etiqueta]);
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>$etiqueta->tag_nombre],
                ["texto"=>__('breadcrumb.edit', [], 'common'),"active"=>true]
            ]);
        } else {
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>__('breadcrumb.new_feminine', [], 'common'),"active"=>true]
            ]);
    
        }

        $cacheFile=Koshkil::getPath('tmp/cache');
        if(!file_exists($_SERVER['DOCUMENT_ROOT'].$cacheFile)) {
            mkdir($_SERVER['DOCUMENT_ROOT'].$cacheFile,0777,true);
        }
        if(!file_exists($_SERVER['DOCUMENT_ROOT'].$cacheFile.'/fontawesome_list.txt')) {
            $htmlFontawesome=file_get_contents('https://fontawesome.com/v4/icons/');
            $icons=preg_match_all('~<i class="fa fa\-([^\b"]*)"~Usi',$htmlFontawesome,$matches,PREG_SET_ORDER);
            $list=[];
            foreach($matches as $match) {
                $actualIcons=explode(" ",$match[1]);
                $list[]="fa-{$actualIcons[0]}";
            }
            file_put_contents($_SERVER['DOCUMENT_ROOT'].$cacheFile.'/fontawesome_list.txt',json_encode($list));
        } else {
            $list=json_decode(file_get_contents($_SERVER['DOCUMENT_ROOT'].$cacheFile.'/fontawesome_list.txt'),true);
        }
        asort($list);
        $this->set(["iconos"=>$list]);

        Configure::write('Widgets.Parameters.MultiLanguage',$widgetParameters);
        //dump_var($carpeta);
    }
    
    public function actualizar() {
        $etiqueta=TMEtiquetas::alias('e')->mainLanguage()
            ->belongsToUser()
            ->where('tag_codigo',$this->Request->id)
            ->first();
        if(!$etiqueta) {
            $this->Session->write('error_message',__('errors.tag_cannot_access','errors'));
            $this->Request->redirect('/admin/noticias/etiquetas/listado');
        }
        if (empty("{$this->Request->nombre[0]}")) {
            Koshkil::setError('nombre-es',true);
            $this->Session->write('error_message',__('errors.complete_required_fields', [], 'errors'));
            return;
        }

        $etiqueta->fill([
            "tag_nombre"=>$this->Request->nombre[0],
            "tag_faicon"=>$this->Request->faicon,
            "tag_url"=>stringUtils::makeUrl($this->Request->nombre[0])
        ])->update();

        foreach($this->Request->nombre as $idi_codigo=>$nombre) {
            if ($idi_codigo==0) continue;
            $tag_idioma=$etiqueta->translation($idi_codigo);
            $nombre=$this->Request->nombre[$idi_codigo];
            $descripcion=$this->Request->descripcion[$idi_codigo];
            if (empty($nombre)) {
                if ($tag_idioma)
                    $tag_idioma->delete();
                continue;
            }
            if (!$tag_idioma) {
                TMEtiquetas::create([
                    "idi_codigo"=>$idi_codigo,
                    "tra_codigo"=>$etiqueta->tag_codigo,
                    "tag_nombre"=>$nombre,
                    "tag_faicon"=>$this->Request->faicon,
                    "tag_url"=>stringUtils::makeUrl($nombre),
                ]);
            } else {
                $tag_idioma->fill([
                    "tag_nombre"=>$nombre,
                    "tag_url"=>stringUtils::makeUrl($nombre),
                ])->update();
            }
        }
        $this->Request->redirect('/admin/noticias/etiquetas/listado');
    }

    public function insertar() {

        if (empty("{$this->Request->nombre[0]}")) {
            Koshkil::setError('nombre-es',true);
            $this->Session->write('error_message',__('errors.complete_required_fields','errors'));
            return;
        }
        $newCategoryData=[
            "tag_nombre"=>$this->Request->nombre[0],
            "tag_url"=>stringUtils::makeUrl($this->Request->nombre[0])
        ];
        $etiqueta=TMEtiquetas::create($newCategoryData);

        foreach($this->Request->nombre as $idi_codigo=>$nombre) {
            if ($idi_codigo==0) continue;
            $nombre=$this->Request->nombre[$idi_codigo];
            $descripcion=$this->Request->descripcion[$idi_codigo];
            if (empty($nombre)) {
                continue;
            }
            TMEtiquetas::create([
                "idi_codigo"=>$idi_codigo,
                "tra_codigo"=>$etiqueta->tag_codigo,
                "tag_nombre"=>$nombre,
                "tag_url"=>stringUtils::makeUrl($nombre),
            ]);
        }
        $this->Request->redirect('/admin/noticias/etiquetas/listado');
    }

    public function eliminar() {
        $etiqueta=TMEtiquetas::alias('e')->mainLanguage()
            ->belongsToUser()
            ->where('tag_codigo',$this->Request->id)
            ->first();
        if(!$etiqueta) {
            $this->Session->write('error_message',__('errors.tag_cannot_access','errors'));
            $this->Request->redirect('/admin/noticias/etiquetas/listado');
        } else {
            $etiqueta->delete();
            $this->Session->write('flash_message',__('messages.tag.deleted','messages'));
            $this->Request->redirect('/admin/noticias/etiquetas/listado');
        }
    }
}