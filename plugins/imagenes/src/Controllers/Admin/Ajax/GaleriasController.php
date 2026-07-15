<?php
Koshkil::uses('com.AdminAjaxController');

Koshkil::UsesModel('imagenes.galerias_imagenes');

class GaleriasController extends AdminAjaxController {

    public function obtenerListado() {
        $galerias=TMGaleriasImagenes::alias('c')
            ->mainLanguage()
            ->belongsToUser()
            ->get();
        $retVal=[
            'rows'=>[]
        ];
        foreach($galerias as $galeria) {
            $retVal['rows'][]=[
                'nombre'=>$galeria->gim_nombre,
                'categoria'=>$galeria->categoria()->cat_nombre,
                'id'=>$galeria->gim_codigo,
                'url'=>$galeria->gim_url,
            ];
        }
        $this->jsonize($retVal);
    }

}