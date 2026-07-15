<?php
Koshkil::uses('com.AdminAjaxController');

Koshkil::UsesModel('stock.agrupaciones');

class AgrupacionesController extends AdminAjaxController {

    public function obtenerListado() {
        $parent=$this->Request->parent??'0';
        $agrupaciones=TMAgrupaciones::alias('a')->mainLanguage()
            ->belongsToUser()
            ->where('grp_parent',$parent)
            ->get();
        $retVal=[
            'rows'=>[]
        ];
        foreach($agrupaciones as $categoria) {
            $retVal['rows'][]=[
                'nombre'=>$categoria->grp_nombre,
                'id'=>$categoria->grp_codigo,
                'url'=>$categoria->grp_url,
            ];
        }
        $this->jsonize($retVal);
    }

}