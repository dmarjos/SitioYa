<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::Uses('sys.tools.utils.stringUtils');
Koshkil::Uses('sys.tools.utils.fileUtils');
Koshkil::UsesModel('tablas.idiomas');
Koshkil::UsesModel('noticias.categorias');
Koshkil::UsesModel('noticias.noticias');

class ManagerController extends AdminSuperController {

    public function listado($parent='') {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.news', [], 'common'),"link"=>Koshkil::getLink("/admin/noticias/index")],
            ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true]
        );
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/noticias/js/admin/noticias.js');
        //dump_var($carpeta);
    }
    
    public function editar($id=null) {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.news', [], 'common'),"link"=>Koshkil::getLink("/admin/noticias/index")],
        );

        WebElements::addScript('/webroot/js/plugins/jquery-ui/jquery-ui.min.js');
        WebElements::addStyle('/webroot/css/plugins/jquery-ui/jquery-ui.min.css');

        WebElements::addScript('/webroot/js/plugins/tagsinput/jquery.tagsinput.js');

        WebElements::addScript('/webroot/js/common/dateTimeOptions.js');

        WebElements::addStyle('/webroot/css/plugins/abs-checkbox/abs-checkbox.css');

        WebElements::addScript('/webroot/js/plugins/dropzone/dropzone.js');
        WebElements::addStyle('/webroot/css/plugins/dropzone/dropzone.css');
        WebElements::addStyle('/webroot/css/plugins/dropzone/fake-dropzone.css');

        WebElements::addStyle("/webroot/css/plugins/blueimp/css/blueimp-gallery.min.css");
        WebElements::addScript("/webroot/js/plugins/blueimp/jquery.blueimp-gallery.min.js");

        WebElements::addScript('/webroot/js/plugins/jcanvas/jcanvas.min.js');

        WebElements::addScript('/webroot/js/plugins/summernote/summernote.min.js');
        WebElements::addStyle('/webroot/css/plugins/summernote/summernote.css');
        WebElements::addStyle('/webroot/css/plugins/summernote/summernote-bs3.css');

        WebElements::addScript('/webroot/js/plugins/select2/select2.js');
        WebElements::addStyle('/webroot/css/plugins/select2/select2.css');

        WebElements::addScript('/webroot/js/plugins/koshkil/jquery-upload-preview.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/image-previewer.js');

        WebElements::addScript('/webroot/js/plugins/koshkil/components/biblioteca.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/components/multimedia.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/components/summernote.js');
        WebElements::addScript('/noticias/js/admin/noticia.js');
        $widgetParameters=[
            'campos'=>[
                "titulo"=>[
                    "label"=>"Titulo",
                    "type"=>"text",
                    "maxlength"=>70,
                    "threshold"=>10,
                    "hasCounter"=>true,
                    "required"=>true
                ],
                "url"=>[
                    "label"=>"URL",
                    "type"=>"text",
                    "required"=>true
                ],
                "bajada"=>[
                    "label"=>"Descripcion Corta",
                    "maxlength"=>250,
                    "threshold"=>10,
                    "hasCounter"=>true,
                    "type"=>"editor",
                    "required"=>true,
                    "upload"=>true,
                    "group"=>"noticias"
                ],
                "contenido"=>[
                    "label"=>"Cuerpo",
                    "type"=>"editor",
                    "maxlength"=>500,
                    "threshold"=>10,
                    "multimedia"=>true,
                    "required"=>true,
                    "upload"=>true,
                    "group"=>"noticias",
                    "hasCounter"=>true
                ],
                "keywords"=>[
                    "label"=>"Meta Keywords",
                    "maxlength"=>100,
                    "threshold"=>10,
                    "type"=>"textarea",
                    "type"=>"textarea",
                    "hasCounter"=>true,
                    "required"=>true
                ],
                "description"=>[
                    "label"=>"Meta Description",
                    "maxlength"=>400,
                    "threshold"=>10,
                    "type"=>"textarea",
                    "hasCounter"=>true,
                    "required"=>true
                ],
            ],
        ];

        $etiquetasUsuario=TMEtiquetas::alias('nt')->mainLanguage()
            ->alias('nt')
            ->belongsToUser()
            ->where('idi_codigo',0)
            ->get();
        $etiquetasDisponibles=[];
        foreach($etiquetasUsuario as $etiqueta) {
            $etiquetasDisponibles[$etiqueta->tag_nombre]='1';
        }

        if($id) {
            $noticia=TMNoticias::alias('n')->mainLanguage()->belongsToUser()->where('not_codigo',$id)->first();
            if(!$noticia) {
                $this->Session->write('error_message',__('errors.product_not_found','errors'));
                $this->Request->redirect('/admin/noticias/listado');
            }
            $this->set(['record'=>$noticia]);
            $noticia->asPost('not_');
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>$noticia->not_titulo],
                ["texto"=>__('breadcrumb.edit', [], 'common'),"active"=>true]
            ]);
            foreach(explode(",",$noticia->etiquetas()) as $etiqueta) {
                $etiquetasDisponibles[$etiqueta]='0';
            }
        } else {
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>__('breadcrumb.new_feminine', [], 'common'),"active"=>true]
            ]);
    
        }

        $categorias=TMCategorias::alias('c')->mainLanguage()->belongsToUser()->order('cat_nombre','asc')->where('cat_parent',0)->get();
        $categoriasFiltro=[];
        foreach($categorias as $categoria) {
            $categoriasFiltro=array_merge($categoriasFiltro,$this->createTree($categoria));
        }
        $this->set(["categorias"=>$categoriasFiltro]);


        $this->set([
            'etiquetas_disponibles'=>$etiquetasDisponibles,
        ]);

        $this->set([
            'grupoBiblioteca'=>'noticias',
            'relacionado' => $id
        ]);
        
        /*
        Configure::write('Widgets.Parameters.Uploads',[
            'grupoBiblioteca'=>'noticias',
            'relacionado' => $id
        ]);
        */
        Configure::write('Widgets.Parameters.MultiLanguage',$widgetParameters);
        //dump_var($carpeta);
    }
    
    private function processUpload($noticia) {
        $requirementsFile=array(
            "portada"=>array(
                "min_width"=>100,
                "min_height"=>100,
                "type"=>"image/(jpeg|jpg|png|gif)",
                "max_size"=>"420K"
            )
        );
        $tipo='cabecera';
        if ($this->Request["deleted-cabecera"]) {
            if ($noticia->imagenCabecera(true)) $noticia->imagenCabecera(true)->delete();
        }
        $fileOk=fileUtils::uploadedFileIsValid("file_portada",$requirementsFile[$tipo]);
        if($fileOk["status"]!='ok') {
            $this->Session->write('error_message',"La imagen de cabecera es inv&aacute;lida. Motivo: {$fileOk["reason"]}");
            return false;
        }
        $uploadDirectory="/users-uploads/{$noticia->owner()->usr_codigo}/galleries/noticias";
        $uploadedPath=fileUtils::processSingleUpload("file_portada",$noticia,"noticias","image","cabecera",["deleteCurrent"=>true,"uploadDirectory"=>$uploadDirectory]);
        return true;
    }

    private function procesarEtiquetas($idi_codigo) {
        $etiquetas=explode(",",$this->Request->etiquetas);
        $etiquetasUsuario=TMEtiquetas::alias('nt')
            ->belongsToUser()
            ->where('idi_codigo',$idi_codigo)
            ->get();
        $idsEtiquetas=[];
        foreach($etiquetasUsuario as $etiqueta) {
            $idx=array_search($etiqueta->tag_nombre,$etiquetas);
            if ($idx!==false) {
                $idsEtiquetas[]=$etiqueta->tag_codigo;
                unset($etiquetas[$idx]);
            }
        }
        foreach($etiquetas as $etiqueta) {
            if(!trim($etiqueta)) {
                continue;
            }
            $newTag=TMEtiquetas::create([
                'tag_nombre'=>$etiqueta,
                'tag_url'=>stringUtils::makeUrl($etiqueta),
                'idi_codigo'=>$idi_codigo
            ]);
            $idsEtiquetas[]=$newTag->tag_codigo;
        }
        return $idsEtiquetas;
    }

    public function actualizar() {
        $noticia=TMNoticias::alias('n')->mainLanguage()->belongsToUser()->where('not_codigo',$this->Request->id)->first();
        if(!$noticia) {
            $this->Session->write('error_message',__('errors.product_not_found','errors'));
            $this->Request->redirect('/admin/noticias/listado');
        }
        if ($this->Request->isEmpty('titulo.0')||$this->Request->isEmpty('contenido.0')||$this->Request->isEmpty('bajada.0')||$this->Request->isEmpty('url.0')||$this->Request->isEmpty('keywords.0')||$this->Request->isEmpty('description.0')) {
            if ($this->Request->ajax==1) {
                $retVal["status"]="error";
                $retVal["message"]=__('errors.required_fields','errors');
                $retVal["fields"]=array(
                    "titulo-es"=>($this->Request->isEmpty('titulo.0')),
                    "contenido-es"=>($this->Request->isEmpty('contenido.0')),
                    "url-es"=>($this->Request->isEmpty('url.0')),
                    "bajada-es"=>($this->Request->isEmpty('bajada.0')),
                    "keywords-es"=>($this->Request->isEmpty('keywords.0')),
                    "description-es"=>($this->Request->isEmpty('description.0')),
                );
                $this->jsonize($retVal);
            } else {
                Koshkil::setError('titulo-es',$this->Request->isEmpty('titulo.0'));
                Koshkil::setError('contenido-es',$this->Request->isEmpty('contenido.0'));
                Koshkil::setError('bajada-es',$this->Request->isEmpty('bajada.0'));
                Koshkil::setError('url-es',$this->Request->isEmpty('url.0'));
                Koshkil::setError('keywords-es',$this->Request->isEmpty('keywords.0'));
                Koshkil::setError('description-es',$this->Request->isEmpty('description.0'));
                $this->Session->write('error_message',__('errors.complete_required_fields', [], 'errors'));
            }
            return;
        }

        $slug=$this->Request->url[0];
        $noticiaSlug=TMNoticias::alias('n')->mainLanguage()
            ->belongsToUser()
            ->where('not_url',$slug)
            ->where('not_codigo','<>',$this->Request->id)
            ->first();

        if ($noticiaSlug) {
            if($this->Request->isEmpty('url.0')) {
                Koshkil::setError('url-es',true);
            }
            $this->Session->write('error_message',__('errors.url_in_use','errors'));
            if ($this->Request->ajax==1) {
                $retVal["status"]="error";
                $retVal["message"]=__('errors.url_in_use','errors');
                $retVal["fields"]=array(
                    "url-es"=>true,
                );
                $this->jsonize($retVal);
            }
        }
    
        $etiquetas=$this->procesarEtiquetas(0);
        $dataNoticia=[
            "not_titulo"=>$this->Request->titulo[0],
            "not_contenido"=>$this->Request->contenido[0],
            "not_url"=>stringUtils::makeUrl($this->Request->titulo[0]),
            "not_bajada"=>$this->Request->bajada[0],
            "not_keywords"=>$this->Request->keywords[0],
            "not_description"=>$this->Request->description[0],
            "not_estado"=>$this->Request->estado=='on'?'1':'0',
            "not_fecha_publicacion"=>$this->Request->fecha_publicacion,
            "not_latitud"=>$this->Request->latitud,
            "not_longitud"=>$this->Request->longitud,
            "cat_codigo"=>$this->Request->categoria,
            'not_etiquetas'=>$etiquetas,
        ];

        $noticia->fill($dataNoticia)->update();

        foreach($this->Request->titulo as $idi_codigo=>$titulo) {
            if ($idi_codigo==0) continue;
            $not_idioma=$noticia->translation($idi_codigo);
            $titulo=$this->Request->titulo[$idi_codigo];
            $contenido=$this->Request->contenido[$idi_codigo];
            $url=$this->Request->url[$idi_codigo];
            $bajada=$this->Request->bajada[$idi_codigo];
            $keywords=$this->Request->keywords[$idi_codigo];
            $description=$this->Request->description[$idi_codigo];
            if (empty($contenido) && empty($titulo) && empty($url) && empty($bajada) && empty($keywords) && empty($description)) {
                if ($not_idioma)
                    $not_idioma->delete();
                continue;
            }

            $etiquetas=$this->procesarEtiquetas($idi_codigo);
            if (!$not_idioma) {
                TMNoticias::create([
                    "idi_codigo"=>$idi_codigo,
                    "not_parent"=>$noticia->not_codigo,
                    "not_titulo"=>$titulo,
                    "not_url"=>$url,
					"not_contenido"=>$contenido,
                    "not_bajada"=>$bajada,
                    "not_keywords"=>$keywords,
					"not_description"=>$description,
                    'not_etiquetas'=>$etiquetas,
                ]);
            } else {
                $not_idioma->fill([
                    "not_titulo"=>$titulo,
                    "not_url"=>$url,
					"not_contenido"=>$contenido,
                    "not_bajada"=>$bajada,
                    "not_keywords"=>$keywords,
					"not_description"=>$description,
                    'not_etiquetas'=>$etiquetas,
                ])->update();
            }
        }
        if (!$this->processUpload($noticia)) return;
        if ($this->Request->ajax==1) {
            $retVal["status"]="ok";
            $this->jsonize($retVal);
        }
        $this->Request->redirect('/admin/noticias/listado');
    }

    public function insertar() {

        if ($this->Request->isEmpty('titulo.0')||$this->Request->isEmpty('contenido.0')||$this->Request->isEmpty('bajada.0')||$this->Request->isEmpty('url.0')||$this->Request->isEmpty('keywords.0')||$this->Request->isEmpty('description.0')) {
            if ($this->Request->ajax==1) {
                $retVal["status"]="error";
                $retVal["message"]=__('errors.required_fields','errors');
                $retVal["fields"]=array(
                    "titulo-es"=>($this->Request->isEmpty('titulo.0')),
                    "contenido-es"=>($this->Request->isEmpty('contenido.0')),
                    "url-es"=>($this->Request->isEmpty('url.0')),
                    "bajada-es"=>($this->Request->isEmpty('bajada.0')),
                    "keywords-es"=>($this->Request->isEmpty('keywords.0')),
                    "description-es"=>($this->Request->isEmpty('description.0')),
                );
                $this->jsonize($retVal);
            } else {
                Koshkil::setError('titulo-es',$this->Request->isEmpty('titulo.0'));
                Koshkil::setError('contenido-es',$this->Request->isEmpty('contenido.0'));
                Koshkil::setError('bajada-es',$this->Request->isEmpty('bajada.0'));
                Koshkil::setError('url-es',$this->Request->isEmpty('url.0'));
                Koshkil::setError('keywords-es',$this->Request->isEmpty('keywords.0'));
                Koshkil::setError('description-es',$this->Request->isEmpty('description.0'));
                $this->Session->write('error_message',__('errors.required_fields','errors'));
            }
            return;
        }
        $etiquetas=$this->procesarEtiquetas(0);
        $dataNoticia=[
            "not_titulo"=>$this->Request->titulo[0],
            "not_contenido"=>$this->Request->contenido[0],
            "not_url"=>stringUtils::makeUrl($this->Request->titulo[0]),
            "not_bajada"=>$this->Request->bajada[0],
            "not_keywords"=>$this->Request->keywords[0],
            "not_description"=>$this->Request->description[0],
            "not_estado"=>$this->Request->estado=='on'?'1':'0',
            "not_fecha_publicacion"=>$this->Request->fecha_publicacion,
            "not_latitud"=>$this->Request->latitud,
            "not_longitud"=>$this->Request->longitud,
            "cat_codigo"=>$this->Request->categoria,
            'not_etiquetas'=>$etiquetas,
        ];
        $noticia=TMNoticias::create($dataNoticia);

        foreach($this->Request->titulo as $idi_codigo=>$titulo) {
            if ($idi_codigo==0) continue;
            $titulo=$this->Request->titulo[$idi_codigo];
            $descripcion=$this->Request->descripcion[$idi_codigo];
            if (empty($descripcion) && empty($titulo)) {
                continue;
            }
            TMNoticias::create(array(
                "idi_codigo"=>$idi_codigo,
                "tra_codigo"=>$noticia->not_codigo,
                "not_titulo"=>$titulo,
                "not_url"=>stringUtils::makeUrl($titulo),
                "not_descripcion"=>$descripcion
            ));
        }
        if (!$this->processUpload($noticia)) return;
        if ($this->Request->ajax==1) {
            $retVal["status"]="ok";
            $retVal["data"] = [
                "record_id" => $noticia->not_codigo,
            ];
            return $this->jsonize($retVal);
        }
        $this->Request->redirect('/admin/noticias/listado');
    }

    public function eliminar() {
        $noticia=TMNoticias::alias('n')->mainLanguage()->belongsToUser()->where('not_codigo',$this->Request->id)->first();
        if(!$noticia) {
            $this->Session->write('error_message',__('errors.product_not_found','errors'));
            $this->Request->redirect('/admin/noticias/listado');
        } else {
            $noticia->delete();
            $this->Session->write('flash_message',__('messages.success.deleted','messages'));
            $this->Request->redirect('/admin/noticias/listado');
        }
    }

    private function createTree($categoria,$indent=0) {
        $categoriasFiltro=[];
        $categoriasFiltro[]=["cat_codigo"=>$categoria->cat_codigo,"cat_nombre"=>stringUtils::padString($categoria->cat_nombre,"&nbsp;&nbsp;",$indent)];
        if ($categoria->children()) {
            foreach($categoria->children() as $child) {
                $categoriasFiltro=array_merge($categoriasFiltro,$this->createTree($child,$indent+1));
            }
        }
        return $categoriasFiltro;
    }

}