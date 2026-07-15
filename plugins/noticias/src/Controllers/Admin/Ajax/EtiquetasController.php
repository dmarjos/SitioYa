<?php
Koshkil::uses('com.AdminAjaxController');

Koshkil::UsesModel('noticias.etiquetas');

class EtiquetasController extends AdminAjaxController {

    public function obtenerListado() {
        $etiquetas=TMEtiquetas::alias('e')->mainLanguage()
            ->belongsToUser()
            ->get();
        $retVal=[
            'rows'=>[]
        ];
        foreach($etiquetas as $etiqueta) {
            $retVal['rows'][]=[
                'nombre'=>$etiqueta->tag_nombre,
                'icono'=>"<i class=\"fa fa-2x fa-fw {$etiqueta->tag_faicon}\"></i>&nbsp;".$etiqueta->tag_faicon,
                'id'=>$etiqueta->tag_codigo,
                'url'=>$etiqueta->tag_url,
            ];
        }
        $this->jsonize($retVal);
    }

}