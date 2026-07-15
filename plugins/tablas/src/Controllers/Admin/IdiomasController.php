<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::Uses('sys.tools.utils.stringUtils');
Koshkil::Uses('sys.tools.utils.fileUtils');
Koshkil::UsesModel('tablas.idiomas');

class IdiomasController extends AdminSuperController {

    public function listado($parent='') {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.tables', [], 'common')],
            ["texto"=>__('breadcrumb.languages', [], 'common')],
            ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true],
        );
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/tablas/js/admin/idiomas.js');
        //dump_var($carpeta);
    }
    
    private function processUpload($idioma) {
        $requirementsFile=array(
            "bandera"=>array(
                "min_width"=>32,
                "min_height"=>16,
                "type"=>"image/(jpeg|jpg|png|gif)",
                "max_size"=>"120K"
            )
        );
        $tipo='bandera';
        if ($this->request["deleted-bandera"]) {
            if ($idioma->imagenBandera()) $idioma->imagenBandera()->delete();
        }
        $fileOk=fileUtils::uploadedFileIsValid("file_bandera",$requirementsFile[$tipo]);
        if($fileOk["status"]!='ok') {
            $this->Session->write('error_message',"La imagen de bandera es inv&aacute;lida. Motivo: {$fileOk["reason"]}");
            return false;
        }
        fileUtils::processSingleUpload("file_bandera",$idioma,"idiomas","image","bandera",true);
        return true;
    }

    public function editar($id=null) {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.tables', [], 'common')],
            ["texto"=>__('breadcrumb.languages', [], 'common'),"link"=>'/admin/tablas/idiomas/listado'],
        );
        WebElements::addScript('/webroot/js/plugins/jquery-ui/jquery-ui.min.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/jquery-upload-preview.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/image-previewer.js');

        WebElements::addScript('/tablas/js/admin/idioma.js');
        if($id) {
            $idioma=TMIdiomas::alias('i')->belongsToUser()->where('idi_codigo',$id)->first();
            if(!$idioma) {
                $this->Session->write('error_message',__('errors.language_not_found', [], 'errors'));
                $this->Request->redirect('/admin/tablas/idiomas/listado');
                return;
            }
            $this->set(['record'=>$idioma]);
            $idioma->asPost('idi_');
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>$idioma->idi_nombre],
                ["texto"=>__('breadcrumb.edit', [], 'common'),"active"=>true]
            ]);
        } else {
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>__('breadcrumb.new', [], 'common'),"active"=>true]
            ]);
    
        }
    }
    
    public function actualizar() {
        $idioma=TMIdiomas::alias('i')->belongsToUser()->where('idi_codigo',$this->Request->id)->first();
        if(!$idioma) {
            $this->Session->write('error_message',__('errors.language_cannot_delete', [], 'errors'));
            $this->Request->redirect('/admin/tablas/idiomas/listado');
        }
        if (empty("{$this->Request->nombre}")||empty("{$this->Request->abrev}")) {
            if(empty("{$this->Request->nombre}")){
                Koshkil::setError('nombre',true);
            }
            if(empty("{$this->Request->abrev}")){
                Koshkil::setError('abrev',true);
            }
            $this->Session->write('error_message',__('errors.complete_required_fields', [], 'errors'));
            return;
        }

        $idioma->fill(array(
            "idi_nombre"=>$this->Request->nombre,
			"idi_abrev"=>$this->Request->abrev,
        ))->update();

        if (!$this->processUpload($idioma)) {
            Route::setAction('editar');
            return;
        };

        $this->Request->redirect('/admin/tablas/idiomas/listado');
    }

    public function insertar() {

        if (empty("{$this->Request->nombre}")||empty("{$this->Request->abrev}")) {
            if(empty("{$this->Request->nombre}")){
                Koshkil::setError('nombre',true);
            }
            if(empty("{$this->Request->abrev}")){
                Koshkil::setError('abrev',true);
            }
            $this->Session->write('error_message',__('errors.complete_required_fields', [], 'errors'));
            return;
        }
        $newLanguageData=[
            "idi_nombre"=>$this->Request->nombre,
			"idi_abrev"=>$this->Request->abrev,
        ];
        $idioma=TMIdiomas::create($newLanguageData);

        if (!$this->processUpload($idioma)) {
            Route::setAction('editar');
            return;
        };
        $this->Request->redirect('/admin/tablas/idiomas/listado');
    }

    public function eliminar() {
        $idioma=TMIdiomas::alias('i')->belongsToUser()->where('idi_codigo',$this->Request->id)->first();
        if(!$idioma) {
            $this->Session->write('error_message',__('errors.language_cannot_delete', [], 'errors'));
            $this->Request->redirect('/admin/tablas/idiomas/listado');
        } else {
            $idioma->delete();
            $this->Session->write('flash_message',__('messages.language_deleted', [], 'common'));
            $this->Request->redirect('/admin/tablas/idiomas/listado');
        }
    }
}