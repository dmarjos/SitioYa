<?php
Koshkil::usesModel('galeria');
Koshkil::usesModel('archivos.archivos');
Koshkil::usesModel('tablas.idiomas');
Koshkil::uses('sys.tools.utils.imageUtils');

class api {

    public function obtenerArchivos() {
        $parameters=Koshkil::$controller->Request->all();
//        dump_var($parameters);
        $user=TMUsuarios::where('usr_user',$parameters["username"])->first();

        $cat_codigo=$parameters["category"]?:'0';
        $usrCodigo=$parameters["user_id"]?:$user->usr_codigo;

        $archivosQB=TMArchivos::strictlyBelongsToUser($usrCodigo);
        if ($cat_codigo!=-1)
            $archivosQB->where('cat_codigo',$cat_codigo);

        $archivos=$archivosQB->get();

        $files=[];

        $imageFullPath="";
        $parent=$user->parent();
        if (!$parent->hasFtp())
            $imageFullPath="http".(Configure::read("Http.Ssl.Force")!==false?"s":"")."://".$_SERVER ["SERVER_NAME"];
        else if ($parent->usr_ftp_url)
            $imageFullPath="//{$parent->usr_ftp_url}";

        foreach($archivos as $archivo) {
            $record=$archivo->record();
            $files[]=array(
                "file_id"=>$archivo->fil_codigo,
                "file_name"=>$archivo->fil_nombre,
                "category_id"=>$archivo->cat_codigo,
				"file_description"=>$archivo->fil_descripcion,
				"file_upload_date"=>$record["fil_creado"],
				"file_link"=>$imageFullPath.$archivo->filePath()
			);
        }
        $retVal = array (
			"files"=>$files
		);
		return $retVal;
    }

    public function obtenerCategoriasArchivos() {
        $parameters=Koshkil::$controller->Request->all();
//        dump_var($parameters);
        $user=TMUsuarios::where('usr_user',$parameters["username"])->first();

        $usrCodigo=$parameters["user_id"]?:$user->usr_codigo;
        $categorias=TMCategorias::strictlyBelongsToUser($usrCodigo)
            ->get()
            ;
        $categories=[];

        foreach($categorias as $categoria) {
            $categories[]=array(
                "category_id"=>$categoria->cat_codigo,
                "category_name"=>$categoria->cat_nombre,
				"category_description"=>$categoria->cat_descripcion,
			);
        }
        $retVal = array (
			"categories"=>$categories
		);
		return $retVal;
    }


}