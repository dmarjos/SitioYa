<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::Uses('sys.tools.utils.stringUtils');
Koshkil::Uses('sys.tools.utils.fileUtils');
Koshkil::UsesModel('tablas.paises');

class PaisesController extends AdminSuperController {

    public function listado($parent='') {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.tables', [], 'common')],
            ["texto"=>__('breadcrumb.countries', [], 'common')],
            ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true],
        );
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/tablas/js/admin/paises.js');
        //dump_var($carpeta);
    }
    
    public function editar($id=null) {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.tables', [], 'common')],
            ["texto"=>__('breadcrumb.countries', [], 'common'),"link"=>'/admin/tablas/paises/listado'],
        );
        WebElements::addScript('/webroot/js/plugins/jquery-ui/jquery-ui.min.js');

        WebElements::addScript('/tablas/js/admin/pais.js');
        if($id) {
            $pais=TMPaises::alias('p')->belongsToUser()->where('pai_codigo',$id)->first();
            if(!$pais) {
                $this->Session->write('error_message',__('errors.country_not_found', [], 'errors'));
                $this->Request->redirect('/admin/tablas/paises/listado');
                return;
            }
            $this->set(['record'=>$pais]);
            $pais->asPost('pai_');
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>$pais->pai_nombre],
                ["texto"=>__('breadcrumb.edit', [], 'common'),"active"=>true]
            ]);
        } else {
            $this->breadcrumb=array_merge($this->breadcrumb,[
                ["texto"=>__('breadcrumb.new', [], 'common'),"active"=>true]
            ]);
    
        }
    }
    
    public function actualizar() {
        $pais=TMPaises::alias('p')->belongsToUser()->where('pai_codigo',$this->Request->id)->first();
        if(!$pais) {
            $this->Session->write('error_message',__('errors.country_cannot_delete', [], 'errors'));
            $this->Request->redirect('/admin/tablas/paises/listado');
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

        $pais->fill(array(
            "pai_nombre"=>$this->Request->nombre,
            "pai_abrev"=>$this->Request->abrev,
            "pai_cotizacion"=>$this->Request->cotizacion,
            "pai_moneda"=>$this->Request->moneda,
            "pai_signo"=>$this->Request->signo,
        ))->update();

        $this->Request->redirect('/admin/tablas/paises/listado');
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
        $newCountryData=[
            "pai_nombre"=>$this->Request->nombre,
            "pai_abrev"=>$this->Request->abrev,
            "pai_cotizacion"=>$this->Request->cotizacion,
            "pai_moneda"=>$this->Request->moneda,
            "pai_signo"=>$this->Request->signo,
        ];
        $pais=TMPaises::create($newCountryData);

        $this->Request->redirect('/admin/tablas/paises/listado');
    }

    public function eliminar() {
        $pais=TMPaises::alias('p')->belongsToUser()->where('pai_codigo',$this->Request->id)->first();
        if(!$pais) {
            $this->Session->write('error_message',__('errors.country_cannot_delete', [], 'errors'));
            $this->Request->redirect('/admin/tablas/paises/listado');
        } else {
            $pais->delete();
            $this->Session->write('flash_message',__('messages.country_deleted', [], 'common'));
            $this->Request->redirect('/admin/tablas/paises/listado');
        }
    }
}