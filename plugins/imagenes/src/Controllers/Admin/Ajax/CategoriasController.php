<?php
Koshkil::uses('com.AdminAjaxController');

Koshkil::UsesModel('imagenes.categorias');

class CategoriasController extends AdminAjaxController {

    public function obtenerListado() {
        $parent=$this->Request->parent??'0';
        $categorias=TMCategorias::alias('c')
            ->mainLanguage()
            ->belongsToUser()
            ->where('cat_parent',$parent)
            ->get();
        $retVal=[
            'rows'=>[]
        ];
        foreach($categorias as $categoria) {
            $retVal['rows'][]=[
                'nombre'=>$categoria->cat_nombre,
                'id'=>$categoria->cat_codigo,
                'url'=>$categoria->cat_url,
            ];
        }
        $this->jsonize($retVal);
    }

}