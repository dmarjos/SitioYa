<?php
class TModelCarpetasMensajes extends TModel {

    protected $tableName="tbl_carpetas_mensajes";

	public $primaryKeyColumn="msf_codigo";

	protected $fillable=array(
        'usr_codigo',
		'msf_nombre'
    );

    protected function setupTableStructure() {
        $this->table->id('msf_codigo')
            ->belongsTo('usuarios')
            ->varchar('msf_nombre',64,false,'');
	}

    public static function verificarCarpetas($usr_codigo=false) {
        $carpetas=TMCarpetasMensajes::where('usr_codigo',$usr_codigo?$usr_codigo:Koshkil::$controller->usuario->usr_codigo)
            ->get();
        $fld=[];
        foreach($carpetas as $carpeta) {
            $fld["folder_id"][$carpeta->msf_nombre]=$carpeta->msf_codigo;
            $fld["id_folder"][$carpeta->msf_codigo]=$carpeta->msf_nombre;
        }
        foreach(["inbox","enviados","papelera","importantes","borradores"] as $folder) {
            if (!isset($fld["folder_id"][$folder])) {
                $carpeta=TMCarpetasMensajes::create(array(
                    "usr_codigo"=>$usr_codigo?$usr_codigo:Koshkil::$controller->usuario->usr_codigo,
                    "msf_nombre"=>$folder
                ));
                $fld["folder_id"][$carpeta->msf_nombre]=$carpeta->msf_codigo;
                $fld["id_folder"][$carpeta->msf_codigo]=$carpeta->msf_nombre;
            }
        }
        return $fld;
    }
}
