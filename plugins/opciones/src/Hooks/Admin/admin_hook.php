<?php 
Koshkil::usesModel('opciones.opciones');
Koshkil::uses('sys.tools.utils.stringsUtils');
class OpcionesAdminHook {

    public static function init() {
    }

    public static function usuarios_insert($usuario) {
        if (!Koshkil::$controller->Request->isEmpty('max_quota')) {
            TMOpciones::createWithUser([
                'opc_variable' => 'max_quota',
                'opc_record' => -1,
                'opc_value' => Koshkil::$controller->Request->max_quota,
                'usr_codigo' => $usuario->parent()->usr_codigo
            ]);
        }
        return true;
    }

    public static function usuarios_update($usuario) {
        if (!Koshkil::$controller->Request->isEmpty('max_quota')) {
            $opcion = TMOpciones::where('opc_variable', 'max_quota')
                ->where('opc_record', -1)
                ->where('usr_codigo', $usuario->parent()->usr_codigo)
                ->first();
            if ($opcion) {
                $opcion->fill([
                    'opc_value' => Koshkil::$controller->Request->max_quota,
                ])->update();
            } else {
                TMOpciones::createWithUser([
                    'opc_variable' => 'max_quota',
                    'opc_record' => -1,
                    'opc_value' => Koshkil::$controller->Request->max_quota,
                    'usr_codigo' => $usuario->parent()->usr_codigo
                ]);
            }
        }
        return true;
    }

    public static function usuarios_delete($usuario) {
        $opcion = TMOpciones::where('opc_variable', 'max_quota')
            ->where('opc_record', -1)
            ->where('usr_codigo', $usuario->parent()->usr_codigo)
            ->first();
        if($opcion) {
            $opcion->delete();
        }
        return true;
    }

    public static function usuarios_edit($usuario) {
        $opcion = TMOpciones::where('opc_variable', 'max_quota')
            ->where('opc_record', -1)
            ->where('usr_codigo', $usuario->parent()->usr_codigo)
            ->first();
        if($opcion) {
            Koshkil::setOld('max_quota', $opcion->opc_value);
        }
        Koshkil::$controller->set([
            'factores' => [
                'MB',
                'GB',
            ]
        ]);
        return true;
    }
}