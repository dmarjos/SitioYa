<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::Uses('sys.tools.utils.stringUtils');
Koshkil::UsesModel('imagenes.galerias_imagenes');

class GaleriasController extends AdminSuperController {

    protected function init() {
        $retVal=parent::init();
        $this->loadComponent('Upload');
    }
    public function listado() {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.images', [], 'common'),"link"=>Koshkil::getLink("/admin/imagenes/index")],
            ["texto"=>__('breadcrumb.galleries', [], 'common'),"link"=>""],
            ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true]
        );
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/imagenes/js/admin/galerias.js');
    }
    
    public function editar($id=null) {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.images', [], 'common'),"link"=>Koshkil::getLink("/admin/imagenes/index")],
            ["texto"=>__('breadcrumb.galleries', [], 'common'),"link"=>'/admin/imagenes/galerias/listado'],
        );

        WebElements::addScript('/webroot/js/plugins/jquery-ui/jquery-ui.min.js');

        WebElements::addScript('/webroot/js/plugins/dropzone/dropzone.js');
        WebElements::addStyle('/webroot/css/plugins/dropzone/dropzone.css');
        WebElements::addStyle('/webroot/css/plugins/dropzone/fake-dropzone.css');
        /*
        WebElements::addStyle('https://unpkg.com/dropzone@5/dist/min/dropzone.min.css');
        WebElements::addStyle('/webroot/css/widgets/uploads/styles.css');
        */

        WebElements::addStyle("/webroot/css/plugins/blueimp/css/blueimp-gallery.min.css");
        WebElements::addScript("/webroot/js/plugins/blueimp/jquery.blueimp-gallery.min.js");

        WebElements::addScript('/webroot/js/plugins/jcanvas/jcanvas.min.js');

        WebElements::addScript('/webroot/js/plugins/select2/select2.js');
        WebElements::addStyle('/webroot/css/plugins/select2/select2.css');

        WebElements::addScript('/webroot/js/plugins/koshkil/jquery-upload-preview.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/image-previewer.js');

        WebElements::addScript('/webroot/js/plugins/summernote/summernote.min.js');
        WebElements::addStyle('/webroot/css/plugins/summernote/summernote.css');
        WebElements::addStyle('/webroot/css/plugins/summernote/summernote-bs3.css');

        WebElements::addScript('/webroot/js/plugins/koshkil/components/biblioteca.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/components/multimedia.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/components/summernote.js');

        WebElements::addScript('/webroot/js/plugins/koshkil/components/summernote.js');
        WebElements::addScript('/imagenes/js/admin/galeria.js');

        $uploadsParameters = [
            'grupoBiblioteca'=>'galerias_imagenes',
        ];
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
            $galeria=TMGaleriasImagenes::find($id);
            if(!$galeria) {
                $this->Session->write('error_message',__('errors.gallery_not_found', [], 'errors'));
                $this->Request->redirect('/admin/imagenes/galerias/listado');
                return;
            }
            $this->set(['record'=>$galeria]);
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>$galeria->gim_nombre],
                ["texto"=>__('breadcrumb.edit', [], 'common'),"active"=>true]
            ]);
            $uploadsParameters = array_merge($uploadsParameters, [
                'relacionado' => $id,
                //'record' => $galeria,
            ]);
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
        if ($this->usuario->hasRoleOrRule('Superusuario','subusuarios')) {
            $usuarios=TMUsuarios::where('usr_parent',$this->usuario->usr_codigo)->get();
            $this->set([
                "usuarios"=>$usuarios
            ]);
        }

        $this->set($uploadsParameters);
        //Configure::write('Widgets.Parameters.Uploads', $uploadsParameters);
        Configure::write('Widgets.Parameters.MultiLanguage',$widgetParameters);
        //dump_var($carpeta);
    }
    
    public function actualizar() {
        $galeria=TMGaleriasImagenes::alias('g')->belongsToUser()->where('gim_codigo',$this->Request->id)->first();
        if(!$galeria) {
            $this->Session->write('error_message',__('errors.gallery_cannot_delete', [], 'errors'));
            $this->Request->redirect('/admin/imagenes/galerias/listado');
        }
        if (empty($this->Request->nombre[0])||empty($this->Request->descripcion[0])) {
            if(empty($this->Request->nombre[0])){
                Koshkil::setError('nombre-es',true);
            }
            if(empty($this->Request->descripcion[0])){
                Koshkil::setError('descripcion-es',true);
            }
            $this->Session->write('error_message',__('errors.complete_required_fields', [], 'errors'));
            return;
        }

        $galleryData = [
            "gim_nombre"=>$this->Request->nombre[0],
			"gim_descripcion"=>$this->Request->descripcion[0],
			"cat_codigo"=>$this->Request->cat_codigo,
            "gim_url"=>stringUtils::makeUrl($this->Request->nombre[0])
        ];
        if ($this->usuario->hasRoleOrRule('Superusuario','subusuarios') && !$this->Request->isEmpty('usr_codigo')) {
            $galleryData['usr_codigo'] = $this->Request->get('usr_codigo');
        }

        $galeria->fill($galleryData)->update();

        foreach($this->Request->nombre as $idi_codigo=>$nombre) {
            if ($idi_codigo==0) continue;
            $gim_idioma=$galeria->translation($idi_codigo);
            $nombre=$this->Request->nombre[$idi_codigo];
            $descripcion=$this->Request->descripcion[$idi_codigo];
            if (empty($descripcion) && empty($nombre)) {
                if ($gim_idioma)
                    $gim_idioma->delete();
                continue;
            }
            if (!$gim_idioma) {
                TMGaleriasImagenes::create(array(
                    "idi_codigo"=>$idi_codigo,
                    "tra_codigo"=>$galeria->gim_codigo,
                    "gim_nombre"=>$nombre,
                    "gim_url"=>stringUtils::makeUrl($nombre),
					"gim_descripcion"=>$descripcion
                ));
            } else {
                $gim_idioma->fill(array(
                    "gim_nombre"=>$nombre,
                    "gim_url"=>stringUtils::makeUrl($nombre),
					"gim_descripcion"=>$descripcion
                ))->update();
            }
        }

        if (!$this->processUpload($galeria)) {
            Route::setAction('editar');
            return;
        }
        if ($this->Request->ajax==1) {
            $retVal["status"]="ok";
            $this->jsonize($retVal);
        }
        $this->Request->redirect('/admin/imagenes/galerias/listado');
    }

    public function insertar() {

        if (empty($this->Request->nombre[0])||empty($this->Request->descripcion[0])) {
            if(empty($this->Request->nombre[0])){
                Koshkil::setError('nombre-es',true);
            }
            if(empty($this->Request->descripcion[0])){
                Koshkil::setError('descripcion-es',true);
            }
            $this->Session->write('error_message',__('errors.complete_required_fields', [], 'errors'));
            return;
        }
        $newGalleryData=[
            "gim_nombre"=>$this->Request->nombre[0],
			"gim_descripcion"=>$this->Request->descripcion[0],
			"cat_codigo"=>$this->Request->cat_codigo,
            "gim_fecha"=>date("d/m/Y H:i:s",time()),
            "gim_url"=>stringUtils::makeUrl($this->Request->nombre[0])
        ];
        if ($this->usuario->hasRoleOrRule('Superusuario','subusuarios') && !$this->Request->isEmpty('usr_codigo')) {
            $newGalleryData['usr_codigo'] = $this->Request->get('usr_codigo');
            $galeria=TMGaleriasImagenes::createWithUser($newGalleryData);
        } else {
            $galeria=TMGaleriasImagenes::create($newGalleryData);
        }
        foreach($this->Request->nombre as $idi_codigo=>$nombre) {
            if ($idi_codigo==0) continue;
            $nombre=$this->Request->nombre[$idi_codigo];
            $descripcion=$this->Request->descripcion[$idi_codigo];
            if (empty($descripcion) && empty($nombre)) {
                continue;
            }
            TMGaleriasImagenes::create(array(
                "idi_codigo"=>$idi_codigo,
                "tra_codigo"=>$galeria->gim_codigo,
                "gim_nombre"=>$nombre,
                "gim_url"=>stringUtils::makeUrl($nombre),
                "gim_descripcion"=>$descripcion
            ));
        }
        if (!$this->processUpload($galeria)) {
            Route::setAction('editar');
            return;
        }
        if ($this->Request->ajax==1) {
            $retVal["status"]="ok";
            $this->jsonize($retVal);
        }
        $this->Request->redirect('/admin/imagenes/galerias/listado');
    }

    private function processUpload($galeria) {
        $requirementsFile=array(
            "portada"=>array(
                "min_width"=>100,
                "min_height"=>100,
                "type"=>"image/(jpeg|jpg|png|gif)",
                "max_size"=>"420K"
            )
        );
        $tipo='cabecera';
        if ($this->request["deleted-cabecera"]) {
            if ($galeria->imagenCabecera(true)) $galeria->imagenCabecera(true)->delete();
        }
        $fileOk=fileUtils::uploadedFileIsValid("file_portada",$requirementsFile[$tipo]);
        if($fileOk["status"]!='ok') {
            $this->Session->write('error_message',"La imagen de cabecera es inv&aacute;lida. Motivo: {$fileOk["reason"]}");
            return false;
        }
        $uploadDirectory="/users-uploads/{$galeria->owner()->usr_codigo}/galleries/galerias_cabeceras";
        $uploadedPath=fileUtils::processSingleUpload("file_portada",$galeria,"galerias_cabeceras","image","cabecera",["deleteCurrent"=>true,"uploadDirectory"=>$uploadDirectory]);
        return true;
    }


    public function eliminar() {
        $galeria=TMGaleriasImagenes::alias('g')->belongsToUser()->where('gim_codigo',$this->Request->id)->first();
        if(!$galeria) {
            $this->Session->write('error_message',__('errors.gallery_cannot_delete', [], 'errors'));
            $this->Request->redirect('/admin/imagenes/galerias/listado');
        } else if($galeria->children()->count()>0) {
            $this->Session->write('error_message',__('errors.gallery_has_images', [], 'errors'));
            $this->Request->redirect('/admin/imagenes/galerias/listado');
        } else {
            $galeria->delete();
            $this->Session->write('flash_message',__('messages.gallery_deleted', [], 'common'));
            $this->Request->redirect('/admin/imagenes/galerias/listado');
        }
    }

    private function createTree($categoria,$indent=0) {
        $categoriasFiltro=[];
        $categoriasFiltro[]=["cat_codigo"=>$categoria->cat_codigo,"usr_codigo"=>$categoria->usr_codigo,"cat_nombre"=>stringUtils::padString($categoria->cat_nombre,"&nbsp;&nbsp;",$indent)];
        if ($categoria->children()) {
            foreach($categoria->children() as $child) {
                $categoriasFiltro=array_merge($categoriasFiltro,$this->createTree($child,$indent+1));
            }
        }
        return $categoriasFiltro;
    }
}