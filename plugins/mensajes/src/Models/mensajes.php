<?php
Koshkil::uses("sys.tools.utils.datesUtils");
Koshkil::usesModel('mensajes.carpetas_mensajes');
Koshkil::usesModel('mensajes.adjuntos_mensaje');
Koshkil::usesModel('mensajes.mensajes_destinatarios');

class TModelMensajes extends TModel {

    const MSG_UNREAD        = 0x0001;
	const MSG_READ          = 0x0002;
	const MSG_ANSWERED      = 0x0004;
    const MSG_FORWARDED     = 0x0008;
    const MSG_IMPORTANT     = 0x0010;

    protected $tableName="tbl_mensajes";

	public $primaryKeyColumn="msg_codigo";

	//protected $dates=['msg_enviado'];
    protected $skipEncoding=["msg_cuerpo"];
	protected $fillable=array(
        'usr_codigo',
        'msf_codigo',
		'msg_estado',
		'msg_asunto',
		'msg_cuerpo',
		'msg_autor',
        'msg_enviado',
        'msg_to',
    );

    protected function setupTableStructure() {
        $this->table->id('msg_codigo')
            ->belongsTo('usuarios')
            ->belongsTo('mensajes.carpetas_mensajes')
            ->integer('msg_estado',11,false,'0')
            ->belongsTo('usuarios',['column_name' => 'msg_autor'])
            ->varchar('msg_asunto',64,false,'')
            ->text('msg_cuerpo',false,'')
            ->datetime('msg_enviado',false,'0000-00-00 00:00:00')
            ->text('msg_to',false,'');
	}

    public function remitente() {
        return TMUsuarios::find($this->msg_autor);
    }

    public function destinatario() {
        return TMUsuarios::find($this->usr_codigo);
    }

    public function carpeta() {
        return TMCarpetasMensajes::find($this->msf_codigo);
    }

    public function destinatarios() {
        return TMUsuarios::alias('u')->select('u.*')
            ->joinUsing(TMMensajesDestinatarios::alias('md'),'usr_codigo')
            ->where('md.msg_codigo',$this->msg_codigo)
            ->get();
    }

    public function adjuntos() {
        return TMAdjuntosMensaje::where('msg_codigo',$this->msg_codigo)->get();
    }
    
    public function age() {
        $msgEnviado=new datesUtils($this->internationalDate("msg_enviado"));
        return $msgEnviado->elapsed();
    }

    public static function unreadMessages() {

        return static::where('usr_codigo',Koshkil::$controller->usuario->usr_codigo)
            ->where('(msg_estado & '.TMMensajes::MSG_UNREAD.') <> 0')
            ->where('msf_codigo',Koshkil::$controller->messagesFolders['inbox']??null)
            ->order('msg_enviado')
            ->get();
    }

    public function draftMessages() {
        return TMMensajes::where('msf_codigo',Koshkil::$controller->messagesFolders["folder_id"]['borradores'])->get();
    }
}
