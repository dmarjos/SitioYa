<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::Uses('sys.tools.utils.stringUtils');
Koshkil::Uses('sys.tools.utils.fileUtils');
Koshkil::Uses('plugins.opciones.components.defaults');
Koshkil::UsesModel('tablas.idiomas');
Koshkil::UsesModel('stock.productos');

class ManagerController extends AdminSuperController {

    private $defaults = [
        'products.products.surchargemp'=>[
            'rules'=>'productos',
            'module'=>'Productos',
            'section'=>'Productos',
            'title'=>'Recargo Mercado Pago',
            'validates'=>'^([0-9]{1,2})|([0-9]{1,2}\.[0-9]{1,2})$',
            'type'=>'percentage',
            'model'=>'productos',
            'textColumn'=>'pro_nombre',
            'size'=>2,
            'default'=>0
        ],
        'products.products.surchargedecidir'=>[
            'rules'=>'productos',
            'module'=>'Productos',
            'section'=>'Productos',
            'title'=>'Recargo Decidir',
            'validates'=>'^([0-9]{1,2})|([0-9]{1,2}\.[0-9]{1,2})$',
            'type'=>'percentage',
            'model'=>'productos',
            'textColumn'=>'pro_nombre',
            'size'=>2,
            'default'=>0
        ],
        'products.products.surchargebank'=>[
            'rules'=>'productos',
            'module'=>'Productos',
            'section'=>'Productos',
            'title'=>'Recargo por Transferencia',
            'validates'=>'^([0-9]{1,2})|([0-9]{1,2}\.[0-9]{1,2})$',
            'type'=>'percentage',
            'model'=>'productos',
            'textColumn'=>'pro_nombre',
            'size'=>2,
            'default'=>0
        ],
    ];

    public function listado() {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.stock', [], 'common'),"link"=>Koshkil::getLink("/admin/stock/index")],
            ["texto"=>__('breadcrumb.products', [], 'common'),"link"=>""],
            ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true]
        );
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/stock/js/admin/productos.js');
        //dump_var($carpeta);
    }
    
    public function editar($id=null) {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.stock', [], 'common'),"link"=>Koshkil::getLink("/admin/stock/index")],
            ["texto"=>__('breadcrumb.products', [], 'common'),"link"=>Koshkil::getLink("/admin/stock/productos/listado")],
        );

        WebElements::addScript('/webroot/js/plugins/jquery-ui/jquery-ui.min.js');
        WebElements::addStyle('/webroot/css/plugins/jquery-ui/jquery-ui.min.css');

        WebElements::addScript('/webroot/js/common/dateTimeOptions.js');

        WebElements::addStyle('/webroot/css/plugins/iCheck/custom.css');
        WebElements::addScript('/webroot/js/plugins/iCheck/icheck.min.js');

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

        WebElements::addScript('/webroot/js/plugins/autonumeric/autoNumeric.js');

        WebElements::addScript('/webroot/js/plugins/select2/select2.js');
        WebElements::addStyle('/webroot/css/plugins/select2/select2.css');

        WebElements::addScript('/webroot/js/plugins/koshkil/jquery-upload.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/jquery-upload-preview.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/image-previewer.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/validate.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/ajaxSubmit.js');

        WebElements::addScript('/webroot/js/plugins/koshkil/components/biblioteca.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/components/multimedia.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/components/summernote.js');

        if ($this->usuario->hasRoleOrRule('Superusuario','drivers|talles')) {
            WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
            WebElements::addScript('/js/plugins/koshkil/kootable.js');
        }

        WebElements::addScript('/stock/js/admin/producto.js');

        if ($this->usuario->hasRoleOrRule('Superusuario','drivers')) {
            WebElements::addScript('/stock/js/admin/drivers.js');
        }

        if ($this->usuario->hasRoleOrRule('Superusuario','inmobiliaria')) {
            WebElements::addScript('/stock/js/admin/inmobiliaria.js');
        }
        
        $widgetParameters=[
            'campos'=>[
                "nombre"=>[
                    "label"=>"Nombre",
                    "type"=>"text",
                    "required"=>true
                ],
                "url"=>[
                    "label"=>"URL Corta",
                    "type"=>"text",
                    "required"=>true
                ],
                "descripcion"=>[
                    "label"=>"Descripcion",
                    "type"=>"editor",
                    "required"=>true
                ],
                "keywords"=>[
                    "label"=>"Meta-Keywords",
                    "type"=>"text",
                    "required"=>true
                ],
                "description"=>[
                    "label"=>"Meta Descriptions",
                    "type"=>"text",
                    "required"=>true
                ],
            ],
        ];
        
        if($id) {
            $producto=TMProductos::alias('p')->mainLanguage()->belongsToUser()->where('pro_codigo',$id)->first();
            if(!$producto) {
                $this->Session->write('error_message', __('errors.product_not_found', [], 'errors'));
                $this->Request->redirect('/admin/stock/productos/listado');
            }
            $this->set(['record'=>$producto]);
            $producto->asPost('pro_');
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>$producto->pro_nombre],
                ["texto"=>__('breadcrumb.edit', [], 'common'),"active"=>true]
            ]);
        } else {
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>__('breadcrumb.new', [], 'common'),"active"=>true]
            ]);
            
        }
        
        $agrupaciones=TMAgrupaciones::alias('a')->mainLanguage()->belongsToUser()->order('grp_nombre','asc')->where('grp_parent',0)->get();
        $categorias=TMCategorias::alias('c')->mainLanguage()->belongsToUser()->order('cat_nombre','asc')->where('cat_parent',0)->get();
        $categoriasFiltro=[];
        foreach($categorias as $categoria) {
            $categoriasFiltro=array_merge($categoriasFiltro,$this->createTree($categoria));
        }
        
        $this->set([
            "categorias"=>$categoriasFiltro,
            "agrupaciones"=>$agrupaciones,
            'grupoBiblioteca'=>'productos',
            'relacionado' => $id
        ]);

        /*
        Configure::write('Widgets.Parameters.Uploads',[
            'grupoBiblioteca'=>'productos',
            'relacionado' => $id
        ]);
        */

        Configure::write('Widgets.Parameters.MultiLanguage',$widgetParameters);
        Configure::write('Widgets.Parameters.Opciones.Defaults',$this->defaults);
    }
    
    private function processUpload($producto) {
        $requirementsFile=array(
            "adjunto"=>array(
                "max_size"=>"25M"
            )
        );
        $usr_codigo=Koshkil::$controller->usuario->usr_codigo;
        $relativePath="/webroot/users-uploads/{$usr_codigo}/attachments";
		$uploadDirectory=$_SERVER["DOCUMENT_ROOT"].Koshkil::getPath($relativePath);
        if (!file_exists($uploadDirectory)) {
			fileUtils::mkdir($relativePath);
        }

        if ($this->Request["deleted-adjunto"]) {
			$fileName=$producto->nombreAdjunto();
			if (file_exists($uploadDirectory."/".$fileName) && !is_dir($uploadDirectory."/".$fileName)) {
				@unlink($uploadDirectory."/".$fileName);
			}
            $producto->fill(['pro_adjunto'=>''])->update();
            $user->deleteFtp($relativePath."/".$fileName);
            return true;
        }

        if (!$this->Request->hasFiles()) return true;
        if (!$this->Request->isUploadedFile('file_adjunto')) return false;

        $fileOk=fileUtils::uploadedFileIsValid("file_adjunto",$requirementsFile);
        if($fileOk["status"]!='ok') {
            $this->Session->write('error_message', __('errors.file_invalid_attachment', ['reason' => $fileOk["reason"]], 'errors'));;
            return false;
        }

        /**
         * Eliminar el archivo adjunto actualmente asociado al producto
         */
		$fileName=$producto->nombreAdjunto();
		if ($fileName && file_exists($uploadDirectory."/".$fileName) && !is_dir($uploadDirectory."/".$fileName)) {
			@unlink($uploadDirectory."/".$fileName);
            $user->deleteFtp($relativePath."/".$fileName);
		}

        $uploadedFile=$this->Request->file("file_adjunto");
		$tmp =$uploadedFile['tmp_name'];
		$name = strtolower($uploadedFile['name']);
        $producto->fill(['pro_adjunto'=>$name]);
		$fileName=$producto->nombreAdjunto();
//        dump_var([$fileName,"{$uploadDirectory}/{$fileName}"]);
		if (move_uploaded_file($tmp, "{$uploadDirectory}/{$fileName}")) {
			$producto->update();
            $user->uploadFtp($uploadDirectory."/".$fileName,$relativePath."/".$fileName);
		}
        return true;
    }

    public function actualizar() {
        $producto=TMProductos::alias('p')->mainLanguage()->belongsToUser()->where('pro_codigo',$this->Request->id)->first();
        if(!$producto) {
            $this->Session->write('error_message',__('errors.product_not_found', [], 'errors'));
            $this->Request->redirect('/admin/stock/productos/listado');
        }
        if($this->Request->isEmpty('nombre.0') || $this->Request->isEmpty('descripcion.0') || $this->Request->isEmpty('url.0') || $this->Request->isEmpty('keywords.0') || $this->Request->isEmpty('description.0')) {
            Koshkil::setError('nombre-es',$this->Request->isEmpty('nombre.0'));
            Koshkil::setError('descripcion-es',$this->Request->isEmpty('descripcion.0'));
            Koshkil::setError('url-es',$this->Request->isEmpty('url.0'));
            Koshkil::setError('keywords-es',$this->Request->isEmpty('keywords.0'));
            Koshkil::setError('description-es',$this->Request->isEmpty('description.0'));
            Configure::write('error_message',__('errors.complete_required_fields', [], 'errors'));
            Route::setAction('editar');
            return $this->editar($this->Request->id);
        }

        $slug=$this->Request->url[0];
        $productoSlug=TMProductos::alias('p')->mainLanguage()
            ->belongsToUser()
            ->where('pro_url',$slug)
            ->where('pro_codigo','<>',$this->Request->id)
            ->first();

        if ($productoSlug) {
            Koshkil::setError('url-es',true);
            $this->Session->write('error_message', __('errors.url_in_use', [], 'errors'));
            if ($this->Request->isAjax()) {
                $retVal["status"]="error";
                $retVal["message"]=__('errors.url_in_use', [], 'errors');
                $retVal["fields"]=array(
                    "url-es"=>true,
                );
                $this->jsonize($retVal);
            } else {
                Configure::write('error_message', __('errors.url_in_use', [], 'errors'));
                Koshkil::setError('url-es',true);
                Route::setAction('editar');
                return $this->editar($this->Request->id);
            }
        }
    
        $data=[
            "pro_nombre"=>$this->Request->nombre[0],
            "pro_descripcion"=>$this->Request->descripcion[0],
            "pro_url"=>$this->Request->url[0],
            "pro_keywords"=>$this->Request->keywords[0],
            "pro_description"=>$this->Request->description[0],

            // - Comercial
            "pro_codigo_externo"=>$this->Request->codigo_externo,
            "pro_duracion"=>intVal($this->Request->duracion/5)>0?(intVal($this->Request->duracion/5)*5):5,
            "pro_stock"=>$this->Request->stock,
            "pro_precio"=>stringUtils::number_unformat($this->Request->precio,2,'.',','),
            "pro_precio2"=>stringUtils::number_unformat($this->Request->precio2,2,'.',','),
            "pro_precio2_hasta"=>$this->Request->venc_oferta=='on'?$this->Request->vencimiento_oferta:'0000-00-00',
            // - Opciones
            "pro_estado"=>$this->Request->estado=='on'?'1':'0',
            "pro_destacado"=>$this->Request->destacado=='on'?'1':'0',
            "pro_hot"=>$this->Request->hot=='on'?'1':'0',
            "pro_envio"=>$this->Request->envio=='on'?'1':'0',
            "pro_financiado"=>$this->Request->financiado=='on'?'1':'0',

            // - Categoria & Agrupaciones
            "cat_codigo"=>$this->Request->categoria,
            "pro_agrupaciones"=>implode(",",$agrupaciones?:[]),
        ];
        if ($this->usuario->hasRoleOrRule('Superusuario','inmobiliaria')) {
            $data=array_merge($data, [
                'pro_direccion'=>$this->Request->direccion,
                'pro_ciudad'=>$this->Request->ciudad,
                'pro_provincia'=>$this->Request->provincia,
                'pro_superficie'=>$this->Request->superficie,
                'pro_coordenadas'=>$this->Request->coordenadas,
                "pro_reservado"=>$this->Request->reservado=='on'?'1':'0',
                "pro_vendido"=>$this->Request->vendido=='on'?'1':'0',
            ]);
        }

        $producto->fill($data)->update();

        foreach($this->Request->titulo as $idi_codigo=>$titulo) {
            if ($idi_codigo==0) continue;
            $nombre=$this->Request->nombre[$idi_codigo];
            $descripcion=$this->Request->descripcion[$idi_codigo];
            $url=$this->Request->url[$idi_codigo];
            $keywords=$this->Request->keywords[$idi_codigo];
            $description=$this->Request->description[$idi_codigo];

            $pro_idioma=$producto->translation($idi_codigo);

            if (empty($descripcion) && empty($nombre) && empty($url) && empty($keywords) && empty($description)) {
                if ($pro_idioma)
                    $pro_idioma->delete();
                continue;
            }

            $data=[
                "pro_nombre"=>$nombre,
                "pro_descripcion"=>$descripcion,
                "pro_url"=>$url,
                "pro_keywords"=>$keywords,
                "pro_description"=>$description,

                // - Comercial
                "pro_codigo_externo"=>$this->Request->codigo_externo,
                "pro_stock"=>$this->Request->stock,
                "pro_duracion"=>intVal($this->Request->duracion/5)>0?(intVal($this->Request->duracion/5)*5):5,
                "pro_precio"=>stringUtils::number_unformat($this->Request->precio,2,'.',','),
                "pro_precio2"=>stringUtils::number_unformat($this->Request->precio2,2,'.',','),

                // - Opciones
                "pro_estado"=>$this->Request->estado=='on'?'1':'0',
                "pro_destacado"=>$this->Request->destacado=='on'?'1':'0',
                "pro_hot"=>$this->Request->hot=='on'?'1':'0',
                "pro_envio"=>$this->Request->envio=='on'?'1':'0',
                "pro_financiado"=>$this->Request->financiado=='on'?'1':'0',

                // - Categoria & Agrupaciones
                "cat_codigo"=>$this->Request->categoria,
                "pro_agrupaciones"=>implode(",",$this->Request->agrupacion),
                "idi_codigo"=>$idi_codigo,
                "pro_parent"=>$producto->pro_codigo,
                "pro_indice"=>$producto->pro_indice
            ];
            if ($this->usuario->hasRoleOrRule('Superusuario','inmobiliaria')) {
                $data=array_merge($data, [
                    'pro_direccion'=>$this->Request->direccion,
                    'pro_ciudad'=>$this->Request->ciudad,
                    'pro_provincia'=>$this->Request->provincia,
                    'pro_superficie'=>$this->Request->superficie,
                    'pro_coordenadas'=>$this->Request->coordenadas,
                    "pro_reservado"=>$this->Request->reservado=='on'?'1':'0',
                    "pro_vendido"=>$this->Request->vendido=='on'?'1':'0',
                ]);
            }
    
            if (!$pro_idioma) {
                TMProductos::noEvents(true)->create($data);
            } else {
                $pro_idioma->fill($data)->update();
            }
        }
        if (!$this->processUpload($producto)) return;
        $defaultsOpciones=new DefaultsOpciones($this->defaults);
        $hasErrors=$defaultsOpciones->saveDefaults($this->Request->id);
        if ($hasErrors) {
            $this->Session->write('error_message', __('errors.invalid_value', [], 'errors'));
            if ($_POST["ajax"]==1) {
                $retVal["status"]="error";
                $retVal["message"]=__('errors.invalid_value', [], 'errors');
                $this->jsonize($retVal);
            }
        } else if($this->Request->modulo=='accesorios')
            Koshkil::Redirect('/admin/stock/productos/'.$this->Request->pro_codigo.'/accesorios');
        else
            Koshkil::redirect('/admin/stock/productos/listado');
    }

    public function insertar() {

        if($this->Request->isEmpty('nombre.0') || $this->Request->isEmpty('descripcion.0') || $this->Request->isEmpty('url.0') || $this->Request->isEmpty('keywords.0') || $this->Request->isEmpty('description.0')) {
            Koshkil::setError('nombre-es',$this->Request->isEmpty('nombre.0'));
            Koshkil::setError('descripcion-es',$this->Request->isEmpty('descripcion.0'));
            Koshkil::setError('url-es',$this->Request->isEmpty('url.0'));
            Koshkil::setError('keywords-es',$this->Request->isEmpty('keywords.0'));
            Koshkil::setError('description-es',$this->Request->isEmpty('description.0'));
            Configure::write('error_message',__('errors.complete_required_fields', [], 'errors'));
        }

        $data=[
            "pro_nombre"=>$this->Request->nombre[0],
            "pro_descripcion"=>$this->Request->descripcion[0],
            "pro_url"=>$this->Request->url[0],
            "pro_keywords"=>$this->Request->keywords[0],
            "pro_description"=>$this->Request->description[0],

            // - Comercial
            "pro_codigo_externo"=>$this->Request->codigo_externo,
            "pro_duracion"=>intVal($this->Request->duracion/5)>0?(intVal($this->Request->duracion/5)*5):5,
            "pro_stock"=>$this->Request->stock,
            "pro_precio"=>stringUtils::number_unformat($this->Request->precio,2,'.',','),
            "pro_precio2"=>stringUtils::number_unformat($this->Request->precio2,2,'.',','),
            "pro_precio2_hasta"=>$this->Request->venc_oferta=='on'?$this->Request->vencimiento_oferta:'0000-00-00',
            // - Opciones
            "pro_estado"=>$this->Request->estado=='on'?'1':'0',
            "pro_destacado"=>$this->Request->destacado=='on'?'1':'0',
            "pro_hot"=>$this->Request->hot=='on'?'1':'0',
            "pro_envio"=>$this->Request->envio=='on'?'1':'0',
            "pro_financiado"=>$this->Request->financiado=='on'?'1':'0',

            // - Categoria & Agrupaciones
            "cat_codigo"=>$this->Request->categoria,
            "pro_agrupaciones"=>implode(",",$agrupaciones?:[]),
        ];
        if ($this->usuario->hasRoleOrRule('Superusuario','inmobiliaria')) {
            $data+=[
                'pro_direccion'=>$this->Request->direccion,
                'pro_ciudad'=>$this->Request->ciudad,
                'pro_provincia'=>$this->Request->provincia,
                'pro_superficie'=>$this->Request->superficie,
                'pro_coordenadas'=>$this->Request->coordenadas,
                "pro_reservado"=>$this->Request->reservado=='on'?'1':'0',
                "pro_vendido"=>$this->Request->vendido=='on'?'1':'0',
            ];
        }

        $producto=TMProductos::create($data);

        foreach($this->Request->nombre as $idi_codigo=>$nombre) {
            if ($idi_codigo==0) continue;
            $nombre=$this->Request->nombre[$idi_codigo];
            $descripcion=$this->Request->descripcion[$idi_codigo];
            $url=$this->Request->url[$idi_codigo];
            $keywords=$this->Request->keywords[$idi_codigo];
            $description=$this->Request->description[$idi_codigo];

            $data=[
                "pro_nombre"=>$nombre,
                "pro_descripcion"=>$descripcion,
                "pro_url"=>$url,
                "pro_keywords"=>$keywords,
                "pro_description"=>$description,

                // - Comercial
                "pro_codigo_externo"=>$this->Request->codigo_externo,
                "pro_stock"=>$this->Request->stock,
                "pro_duracion"=>intVal($this->Request->duracion/5)>0?(intVal($this->Request->duracion/5)*5):5,
                "pro_precio"=>stringUtils::number_unformat($this->Request->precio,2,'.',','),
                "pro_precio2"=>stringUtils::number_unformat($this->Request->precio2,2,'.',','),

                // - Opciones
                "pro_estado"=>$this->Request->estado=='on'?'1':'0',
                "pro_destacado"=>$this->Request->destacado=='on'?'1':'0',
                "pro_hot"=>$this->Request->hot=='on'?'1':'0',
                "pro_envio"=>$this->Request->envio=='on'?'1':'0',
                "pro_financiado"=>$this->Request->financiado=='on'?'1':'0',

                // - Categoria & Agrupaciones
                "cat_codigo"=>$this->Request->categoria,
                "pro_agrupaciones"=>implode(",",$this->Request->agrupacion),
                "idi_codigo"=>$idi_codigo,
                "pro_parent"=>$producto->pro_codigo,
                "pro_indice"=>$producto->pro_indice
            ];
            if ($this->usuario->hasRoleOrRule('Superusuario','inmobiliaria')) {
                $data+=[
                    'pro_direccion'=>$this->Request->direccion,
                    'pro_ciudad'=>$this->Request->ciudad,
                    'pro_provincia'=>$this->Request->provincia,
                    'pro_superficie'=>$this->Request->superficie,
                    'pro_coordenadas'=>$this->Request->coordenadas,
                    "pro_reservado"=>$this->Request->reservado=='on'?'1':'0',
                    "pro_vendido"=>$this->Request->vendido=='on'?'1':'0',
                ];
            }
    
            TMProductos::noEvents(true)->create($data);
        }
        if (!$this->processUpload($producto)) return;
        if ($this->Request->ajax==1) {
            $retVal["status"]="ok";
            $this->jsonize($retVal);
        }
        $this->Request->redirect('/admin/stock/productos/listado');
    }

    public function eliminar() {
        $producto=TMProductos::alias('p')->mainLanguage()->belongsToUser()->where('pro_codigo',$this->Request->id)->first();
        if(!$producto) {
            $this->Session->write('error_message', __('errors.product_delete_failed', [], 'errors'));
            $this->Request->redirect('/admin/stock/productos/listado');
        } else {
            $producto->delete();
            $this->Session->write('flash_message', __('messages.product.deleted', [], 'messages'));
            $this->Request->redirect('/admin/stock/productos/listado');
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