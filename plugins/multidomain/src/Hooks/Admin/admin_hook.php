<?php 
Koshkil::usesModel('multidomain.usuarios_dominios');
class MultidomainAdminHook {

    public static function init() {
    }

    public static function usuarios_edit($usuario) {
        $dominioUsuario=$usuario->dominioUsuario();
        if($dominioUsuario) {
            $dominioUsuario->asPost('dom_');
        }
        WebElements::addScript('/js/plugins/davidshim/qrcode.js');
        return true;
    }

    public static function usuarios_insert($usuario) {
        if(Koshkil::$controller->Request->isEmpty('dominio')) {
            return true;
        }
        TMUsuariosDominios::createWithUser([
            'dom_dominio' => Koshkil::$controller->Request->dominio,
            'usr_codigo' => $usuario->usr_codigo,
        ]);
        return true;
    }

    public static function usuarios_update($usuario) {
        if(Koshkil::$controller->Request->isEmpty('dominio')) {
            return true;
        }
        $dominioUsuario=$usuario->dominioUsuario();
        $data=[
            'dom_dominio' => Koshkil::$controller->Request->dominio,
        ];
        if($dominioUsuario) {
            $dominioUsuario->fill($data)->update();
        } else {
            $data['usr_codigo'] = $usuario->usr_codigo;
            TMUsuariosDominios::createWithUser($data);
        }
        return true;
    }

    public static function usuarios_delete($usuario) {
        $dominioUsuario=$usuario->dominioUsuario();
        if($dominioUsuario) {
            $dominioUsuario->delete();
        }
        return true;
    }
}