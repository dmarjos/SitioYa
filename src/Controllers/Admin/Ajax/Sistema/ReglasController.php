<?php
Koshkil::uses('com.AdminAjaxController');
Koshkil::usesModel('rules_plugin');

class ReglasController extends AdminAjaxController {

    public function obtenerListado() {
        $where = "rpl.rpl_plugin IS NULL OR rpl.rpl_plugin IN ('".implode("','", PluginsManager::$installedPlugins)."')";
        $rules=TMRules::alias('rul')
            ->joinUsing(TMRulesPlugin::alias('rpl'), 'rul_codigo', "left")
            ->where($where)
            ->distinct()
            ->order("rul.rul_nombre","asc")->get();
        $retVal=[
            "columns"=>[],
            "rows"=>[]
        ];
        foreach($rules as $rule) {
            $retVal['rows'][]=[
                "acciones"=>"",
                "nombre"=>$rule->rul_nombre,
                "clave"=>$rule->rul_clave,
                "atributos"=>$rule->rul_atributos,
                "id"=>$rule->rul_codigo
            ];
        }
        $this->jsonize($retVal);
    }
}