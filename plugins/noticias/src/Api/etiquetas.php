<?php
Koshkil::uses('sys.web.Rest.RestProvider');
Koshkil::UsesModel('noticias.noticias_etiquetas');

class EtiquetasApiController extends RestProvider {

    public function obtenerEtiquetas() {
        $request=Configure::read('Api.Request.Parameters');
        $apiUser=Configure::read('Api.Login.User');

        $parent=$request["parent"];
        $qbEtiquetas=TMEtiquetas::alias('t')->mainLanguage('t')
            ->belongsToUser($apiUser['usr_codigo'],'t')
            ;
        if ($request["language"]) {
            $qbEtiquetas->joinUsing(TMIdiomas::alias('i'),'idi_codigo')
                ->where('idi_abrev',$request["language"]);
        }

        $retVal = array (
			"tags" => array ()
		);
		foreach($qbEtiquetas->get() as $etiqueta) {
            $tag=[
                "tag_id" => $etiqueta->tag_codigo,
                "tag_name" => $etiqueta->tag_nombre,
                "tag_url" => $etiqueta->tag_url,
            ];
			$retVal["tags"][]= $tag;
		}
		return $retVal;
    }

}