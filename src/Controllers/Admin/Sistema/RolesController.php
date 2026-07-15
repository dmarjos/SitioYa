<?php
Koshkil::Uses('com.AdminSuperController');

class RolesController extends AdminSuperController {

    public function listado() {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.system', [], 'common'),"link"=>""],
            ["texto"=>__('breadcrumb.roles', [], 'common'),"link"=>""],
            ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true],
        );
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/js/admin/sistema/roles.js');
    }

    public function eliminar() {
        $rol=TMRoles::find($this->Request->id);
        if (!$rol) {
            Configure::write('error_message', __('errors.role_not_found', [], 'errors'));
            Route::setAction('listado');
            return $this->listado();
        }
        $rol->delete();
        $this->Request->redirect('/admin/sistema/roles/listado');
    }

    public function actualizar() {
        Route::setAction('editar');
        $rol=TMRoles::find($this->Request->id);
        if (!$rol) {
            Configure::write('error_message', __('errors.role_not_found', [], 'errors'));
            return $this->editar($this->Request->id);
        }
        if ($this->Request->isEmpty('nombre')) {
            Koshkil::setError("nombre");
            Configure::write('error_message', __('errors.required_fields', [], 'errors'));
            return $this->editar($this->Request->id);
        }

        $rol->fill([
            "rol_nombre"=>$this->Request->nombre,
        ]);

        $rol->update();
        $this->Request->redirect('/admin/sistema/roles/listado');
    }

    public function insertar() {
        Route::setAction('editar');
        if (!$this->Request->nombre) {
            Koshkil::setError("nombre");
            Configure::write('error_message', __('errors.required_fields', [], 'errors'));
            return $this->editar();
        }

        $rol=TMRoles::create([
            "rol_nombre"=>$this->Request->nombre,
        ]);

        $this->Request->redirect('/admin/sistema/roles/listado');
    }

    public function editar($id=null) {
        $this->breadcrumb=[            
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.system', [], 'common'),"link"=>""],
            ["texto"=>__('breadcrumb.roles', [], 'common'),"link"=>Koshkil::getLink("/admin/sistema/roles/listado")],
        ];
        if(!$id) {
            $this->breadcrumb+=[
                ["texto"=>__('breadcrumb.add', [], 'common'),"active"=>true],
            ];
        } else {
            $rol=TMRoles::find($id);
            if(!$rol) {
                $this->Session->write('error_message','El rol indicado no existe');
                $this->Request->redirect('/admin/sistema/roles/listado');
                return;
            }
            $rol->asPost('rol_');
            $this->set([
                "rol"=>$rol
            ]);

            $this->breadcrumb+=[
                ["texto"=>$rol->rol_nombre,"link"=>""],
                ["texto"=>__('breadcrumb.edit', [], 'common'),"active"=>true],
            ];
        }

    }
}