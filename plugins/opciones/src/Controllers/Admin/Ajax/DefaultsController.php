<?php
Koshkil::uses('com.AdminAjaxController');

Koshkil::UsesModel('opciones.opciones');

class DefaultsController extends AdminAjaxController {

    public function saveDefaultValue() {
        $varname = $this->Request->variable;
        if(preg_match_all('/^([a-z_\-]*)\[([a-z_\-]*)\]$/si',$varname, $matches, PREG_SET_ORDER)) {
            $pluginName = $matches[0][1];
            $variable =  $matches[0][2];
            $varname = "plugins.{$pluginName}.{$variable}";
        }
        $opcion = TMOpciones::where('opc_variable',$varname)
            ->where('usr_codigo', $this->usuario->parent()->usr_codigo)
            ->where('opc_record', '-1')
            ->first();
        if ($opcion) {
            $opcion->fill([
                'opc_value' => $this->Request->value
            ])->update();
        } else {
            TMOpciones::create([
                'opc_variable' => $varname,
                'opc_value' => $this->Request->value,
                'opc_record' => -1,
            ]);
        }
        $this->jsonize([
            'status' => 'ok'
        ]);
    }

}