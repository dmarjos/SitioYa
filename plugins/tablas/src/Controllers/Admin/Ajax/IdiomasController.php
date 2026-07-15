<?php
Koshkil::uses('com.AdminAjaxController');

Koshkil::UsesModel('tablas.idiomas');

class IdiomasController extends AdminAjaxController {

    public function obtenerListado() {
        $idiomas=TMIdiomas::alias('c')
            ->belongsToUser()
            ->get();
        $retVal=[
            'rows'=>[]
        ];
        foreach($idiomas as $idioma) {
            $retVal['rows'][]=[
                'id'=>$idioma->idi_codigo,
                'nombre'=>$idioma->idi_nombre,
                'abrev'=>$idioma->idi_abrev,
                'bandera'=>$idioma->imagenBandera()
            ];
        }
        $this->jsonize($retVal);
    }

}