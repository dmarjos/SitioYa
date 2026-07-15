<?php
Koshkil::Uses('com.AdminSuperController');

class ReglasController extends AdminSuperController {

    public function listado() {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.system', [], 'common'),"link"=>""],
            ["texto"=>__('breadcrumb.rules', [], 'common'),"link"=>""],
            ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true],
        );
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/js/admin/sistema/reglas.js');
    }

    public function eliminar() {
        $regla=TMRules::find($this->Request->id);
        if (!$regla) {
            Configure::write('error_message', __('errors.rule_not_found', [], 'errors'));
            return $this->listado();
        }
        $regla->delete();
        $this->Request->redirect('/admin/sistema/reglas/listado');
    }

    public function actualizar() {
        Route::setAction('editar');
        $regla=TMRules::find($this->Request->id);
        if (!$regla) {
            Configure::write('error_message', __('errors.rule_not_found', [], 'errors'));
            return $this->editar($this->Request->id);
        }
        if ($this->Request->isEmpty('nombre') || $this->Request->isEmpty('clave')) {
            Koshkil::setError("nombre");
            Koshkil::setError("clave");
            Configure::write('error_message', __('errors.required_fields', [], 'errors'));
            return $this->editar($this->Request->id);
        }

        if (TMRules::where("rul_clave",$this->Request->clave)->where("rul_codigo",'<>',$this->Request->id)->first()) {
            Configure::write('error_message', __('errors.rule_key_in_use', [], 'errors'));
            return;
        }

        $atributos=0;
        if ($this->Request->a_view) $atributos+=TMRules::VIEW_RECORD;
        if ($this->Request->a_add) $atributos+=TMRules::ADD_RECORD;
        if ($this->Request->a_edit) $atributos+=TMRules::EDIT_RECORD;
        if ($this->Request->a_delete) $atributos+=TMRules::DELETE_RECORD;
        if ($atributos==0) {
            Koshkil::setError("atributos",true);
            Configure::write('error_message', __('errors.rule_attributes_required', [], 'errors'));
            return;
        }
        $regla->fill([
            "rul_nombre"=>$this->Request->nombre,
            "rul_clave"=>$this->Request->clave,
            "rul_atributos"=>$atributos
        ]);

        $regla->update();
        $this->Request->redirect('/admin/sistema/reglas/listado');
    }

    public function insertar() {
        Route::setAction('editar');
        if (!$this->Request->nombre) {
            Koshkil::setError("nombre");
            Configure::write('error_message', __('errors.required_fields', [], 'errors'));
            return $this->editar();
        }

        if (TMRules::where("rul_clave",$this->Request->clave)->first()) {
            Configure::write('error_message', __('errors.rule_key_in_use', [], 'errors'));
            return $this->editar();
        }

        $atributos=0;
        if ($this->Request->a_view) $atributos+=TMRules::VIEW_RECORD;
        if ($this->Request->a_add) $atributos+=TMRules::ADD_RECORD;
        if ($this->Request->a_edit) $atributos+=TMRules::EDIT_RECORD;
        if ($this->Request->a_delete) $atributos+=TMRules::DELETE_RECORD;
        if ($atributos==0) {
            Koshkil::setError("atributos",true);
            Configure::write('error_message', __('errors.rule_attributes_required', [], 'errors'));
            return $this->editar();
        }
        $regla=TMRules::create([
            "rul_nombre"=>$this->Request->nombre,
            "rul_clave"=>$this->Request->clave,
            "rul_atributos"=>$atributos
        ]);

        $this->Request->redirect('/admin/sistema/reglas/listado');
    }

    public function editar($id=null) {
        $this->breadcrumb=[            
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.system', [], 'common'),"link"=>""],
            ["texto"=>__('breadcrumb.rules', [], 'common'),"link"=>Koshkil::getLink("/admin/sistema/reglas/listado")],
        ];
        if(!$id) {
            $this->breadcrumb+=[
                ["texto"=>__('breadcrumb.add', [], 'common'),"active"=>true],
            ];
        } else {
            $regla=TMRules::find($id);
            if(!$regla) {
                $this->Session->write('error_message','La regla indicada no existe');
                $this->Request->redirect('/admin/sistema/reglas/listado');
                return;
            }
            if ($regla->hasAttribute(TMRules::VIEW_RECORD))
                $regla->a_view='1';
            if ($regla->hasAttribute(TMRules::ADD_RECORD))
                $regla->a_add='1';
            if ($regla->hasAttribute(TMRules::EDIT_RECORD))
                $regla->a_edit='1';
            if ($regla->hasAttribute(TMRules::DELETE_RECORD))
                $regla->a_delete='1';

            $regla->asPost('rul_');
            $this->set([
                "regla"=>$regla
            ]);

            $this->breadcrumb+=[
                ["texto"=>$regla->rul_nombre,"link"=>""],
                ["texto"=>__('breadcrumb.edit', [], 'common'),"active"=>true],
            ];
        }

    }
}