<?php
Koshkil::uses('com.AdminAjaxController');

Koshkil::UsesModel('tablas.paises');

class PaisesController extends AdminAjaxController {

    public function obtenerListado() {
        $paises=TMPaises::alias('c')
            ->belongsToUser()
            ->get();
        $retVal=[
            'rows'=>[]
        ];
        foreach($paises as $idioma) {
            $retVal['rows'][]=[
                'id'=>$idioma->pai_codigo,
                'nombre'=>$idioma->pai_nombre,
                'abrev'=>$idioma->pai_abrev,
                'moneda'=>$idioma->pai_moneda,
                'cotizacion'=>$idioma->pai_cotizacion,
            ];
        }
        $this->jsonize($retVal);
    }

}