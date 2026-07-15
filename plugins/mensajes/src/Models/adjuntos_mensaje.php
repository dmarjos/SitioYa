<?php
Koshkil::Uses('sys.tools.utils.fileUtils');

class TModelAdjuntosMensaje extends TModel {

    protected $tableName="tbl_adjuntos_mensaje";

	public $primaryKeyColumn="att_codigo";

    protected $skipEncoding=["att_content"];
	protected $fillable=array(
        'msg_codigo',
        'att_content',
		'att_mimetype',
		'att_name',
    );

    protected function setupTableStructure() {
        $this->table->id('att_codigo')
            ->belongsTo('mensajes.mensajes')
            ->varchar('att_name',128,false,'')
            ->varchar('att_mimetype',64,false,'')
            ->longblob('att_content',false,'');
	}

    public function getIcon() {
        return fileUtils::getFileIcon($this->att_name,true);
    }

    public function getSize() {
        $fileSizeInBytes=strlen($this->att_content);

        $i = -1;
        $byteUnits = [' kB', ' MB', ' GB', ' TB', 'PB', 'EB', 'ZB', 'YB'];
        do {
            $fileSizeInBytes /= 1024;
            $i++;
        } while ($fileSizeInBytes > 1024);
      
        return sprintf("%1.1f",$fileSizeInBytes).$byteUnits[$i];
    }

}
